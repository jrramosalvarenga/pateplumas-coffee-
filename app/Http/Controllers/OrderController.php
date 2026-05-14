<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\CashRegister;
use App\Models\Mesa;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function pos()
    {
        $categories = Category::with(['products' => fn($q) => $q->where('active', true)->where('available', true)->orderBy('sort_order')])
            ->where('active', true)->orderBy('sort_order')->get();
        $mesas      = Mesa::where('active', true)->orderBy('numero')->get();
        $openCash   = CashRegister::where('status', 'open')->where('user_id', Auth::id())->latest()->first();
        return view('pos.index', compact('categories', 'mesas', 'openCash'));
    }

    public function index(Request $request)
    {
        $orders = Order::with(['mesa', 'user', 'customer'])
            ->when($request->status, fn($q, $s) => $q->where('status', $s))
            ->when($request->search, fn($q, $s) => $q->where('order_number', 'like', "%$s%"))
            ->when($request->date, fn($q, $d) => $q->whereDate('created_at', $d))
            ->latest()
            ->paginate(20)
            ->withQueryString();
        return view('orders.index', compact('orders'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'type'        => 'required|in:mesa,para_llevar',
            'mesa_id'     => 'nullable|exists:mesas,id',
            'customer_id' => 'nullable|exists:customers,id',
            'notes'       => 'nullable|string',
            'items'       => 'required|array|min:1',
            'items.*.product_id'      => 'required|exists:products,id',
            'items.*.presentation_id' => 'nullable|exists:presentations,id',
            'items.*.quantity'        => 'required|integer|min:1',
            'items.*.unit_price'      => 'required|numeric|min:0',
            'items.*.notes'           => 'nullable|string',
        ]);

        $openCash = CashRegister::where('status', 'open')->where('user_id', Auth::id())->first();

        $order = DB::transaction(function () use ($data, $openCash) {
            $order = Order::create([
                'order_number'     => Order::generateNumber(),
                'cash_register_id' => $openCash?->id,
                'mesa_id'          => $data['mesa_id'] ?? null,
                'customer_id'      => $data['customer_id'] ?? null,
                'user_id'          => Auth::id(),
                'type'             => $data['type'],
                'notes'            => $data['notes'] ?? null,
                'status'           => 'en_cocina',
                'subtotal'         => 0, 'tax_amount' => 0, 'discount' => 0, 'total' => 0,
            ]);

            foreach ($data['items'] as $item) {
                $subtotal = $item['unit_price'] * $item['quantity'];
                $order->items()->create([
                    'product_id'      => $item['product_id'],
                    'presentation_id' => $item['presentation_id'] ?? null,
                    'quantity'        => $item['quantity'],
                    'unit_price'      => $item['unit_price'],
                    'subtotal'        => $subtotal,
                    'notes'           => $item['notes'] ?? null,
                    'status'          => 'pendiente',
                ]);
            }

            $order->recalculate();

            if ($data['mesa_id'] ?? false) {
                Mesa::where('id', $data['mesa_id'])->update(['estado' => 'ocupada']);
            }

            return $order;
        });

        if ($request->expectsJson()) {
            return response()->json([
                'success'    => true,
                'order'      => $order->load('items'),
                'redirect'   => route('ordenes.show', $order),
                'ticket_url' => route('ordenes.kitchenTicket', $order),
            ]);
        }

        return redirect()->route('ordenes.show', $order)->with('success', "Orden {$order->order_number} creada.");
    }

    public function show(Order $ordene)
    {
        $ordene->load(['items.product', 'items.presentation', 'mesa', 'customer', 'user', 'invoice']);
        return view('orders.show', ['order' => $ordene]);
    }

    public function sendToKitchen(Order $ordene)
    {
        $ordene->update(['status' => 'en_cocina']);
        $ordene->items()->where('status', 'pendiente')->update(['status' => 'en_preparacion']);
        return back()->with('success', 'Orden enviada a cocina.');
    }

    public function cancel(Order $ordene)
    {
        if (in_array($ordene->status, ['facturada'])) {
            return back()->with('error', 'No se puede cancelar una orden ya facturada.');
        }
        $ordene->update(['status' => 'cancelada']);
        if ($ordene->mesa_id) {
            Mesa::find($ordene->mesa_id)?->update(['estado' => 'disponible']);
        }
        return back()->with('success', 'Orden cancelada.');
    }

    public function getItems(Order $ordene)
    {
        return response()->json($ordene->items()->with(['product', 'presentation'])->get());
    }

    public function addItem(Request $request, Order $ordene)
    {
        $data = $request->validate([
            'product_id'      => 'required|exists:products,id',
            'presentation_id' => 'nullable|exists:presentations,id',
            'quantity'        => 'required|integer|min:1',
            'unit_price'      => 'required|numeric|min:0',
            'notes'           => 'nullable|string',
        ]);

        $data['subtotal'] = $data['unit_price'] * $data['quantity'];
        $data['status']   = 'pendiente';
        $item = $ordene->items()->create($data);
        $ordene->recalculate();

        return response()->json(['success' => true, 'item' => $item->load(['product', 'presentation']), 'order' => $ordene->fresh()]);
    }

    public function removeItem(OrderItem $item)
    {
        $order = $item->order;
        $item->delete();
        $order->recalculate();
        return response()->json(['success' => true, 'order' => $order->fresh()]);
    }

    public function updateItemQty(Request $request, OrderItem $item)
    {
        $request->validate(['quantity' => 'required|integer|min:1']);
        $item->update([
            'quantity' => $request->quantity,
            'subtotal' => $item->unit_price * $request->quantity,
        ]);
        $item->order->recalculate();
        return response()->json(['success' => true, 'item' => $item->fresh(), 'order' => $item->order->fresh()]);
    }

    public function kitchenTicket(Order $ordene)
    {
        $ordene->load(['items.product', 'items.presentation', 'mesa']);
        return view('orders.kitchen-ticket', ['order' => $ordene]);
    }

    public function edit(Order $ordene) { return redirect()->route('pos'); }
    public function update(Request $request, Order $ordene) { return redirect()->route('ordenes.show', $ordene); }
    public function destroy(Order $ordene) { return redirect()->route('ordenes.index'); }
    public function create() { return redirect()->route('pos'); }
}
