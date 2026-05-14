<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InvoiceController extends Controller
{
    public function store(Request $request, Order $orden)
    {
        if ($orden->invoice) return back()->with('error', 'Esta orden ya fue facturada.');

        $data = $request->validate([
            'customer_name'  => 'required|string|max:120',
            'customer_nit'   => 'nullable|string|max:20',
            'payment_method' => 'required|in:efectivo,tarjeta,transferencia,mixto',
            'amount_paid'    => 'required|numeric|min:0',
        ]);

        $invoice = Invoice::create([
            'invoice_number' => Invoice::generateNumber(),
            'order_id'       => $orden->id,
            'user_id'        => Auth::id(),
            'customer_name'  => $data['customer_name'],
            'customer_nit'   => $data['customer_nit'] ?? 'CF',
            'subtotal'       => $orden->subtotal,
            'tax_rate'       => 12.00,
            'tax_amount'     => $orden->tax_amount,
            'discount'       => $orden->discount,
            'total'          => $orden->total,
            'payment_method' => $data['payment_method'],
            'amount_paid'    => $data['amount_paid'],
            'change_amount'  => max(0, $data['amount_paid'] - $orden->total),
        ]);

        $orden->update(['status' => 'facturada']);
        if ($orden->mesa_id) {
            \App\Models\Mesa::find($orden->mesa_id)?->update(['estado' => 'disponible']);
        }

        return redirect()->route('facturas.print', $invoice)
            ->with('success', "Factura {$invoice->invoice_number} generada.");
    }

    public function show(Invoice $factura)
    {
        $factura->load(['order.items.product', 'order.items.presentation', 'order.mesa', 'user']);
        return view('invoices.show', compact('factura'));
    }

    public function print(Invoice $factura)
    {
        $factura->load(['order.items.product', 'order.items.presentation', 'order.mesa']);
        if (!$factura->printed_at) $factura->update(['printed_at' => now()]);
        return view('invoices.thermal', compact('factura'));
    }
}
