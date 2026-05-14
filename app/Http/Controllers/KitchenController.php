<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class KitchenController extends Controller
{
    public function index()
    {
        return view('kitchen.index');
    }

    public function orders()
    {
        $orders = Order::with(['items.product', 'items.presentation', 'mesa'])
            ->whereIn('status', ['en_cocina', 'lista'])
            ->orderByRaw("CASE WHEN status = 'en_cocina' THEN 0 ELSE 1 END")
            ->orderBy('updated_at')
            ->get()
            ->map(fn($o) => [
                'id'           => $o->id,
                'order_number' => $o->order_number,
                'type'         => $o->type,
                'mesa'         => $o->mesa?->numero,
                'status'       => $o->status,
                'minutes_ago'  => $o->updated_at->diffInMinutes(now()),
                'items'        => $o->items->map(fn($i) => [
                    'id'       => $i->id,
                    'product'  => $i->product->name,
                    'pres'     => $i->presentation?->name,
                    'qty'      => $i->quantity,
                    'notes'    => $i->notes,
                    'status'   => $i->status,
                ]),
            ]);

        return response()->json($orders);
    }

    public function markReady(OrderItem $item)
    {
        $item->update(['status' => 'listo']);
        $order = $item->order->load('items');
        $allReady = $order->items->every(fn($i) => in_array($i->status, ['listo', 'entregado']));
        if ($allReady) $order->update(['status' => 'lista']);
        return response()->json(['success' => true, 'order_status' => $order->fresh()->status]);
    }

    public function markOrderReady(Order $orden)
    {
        $orden->update(['status' => 'lista']);
        $orden->items()->whereIn('status', ['en_preparacion', 'pendiente'])->update(['status' => 'listo']);
        return response()->json(['success' => true]);
    }
}
