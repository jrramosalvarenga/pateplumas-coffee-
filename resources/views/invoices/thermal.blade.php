<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Factura {{ $factura->invoice_number }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Courier New', monospace;
            font-size: 12px;
            width: 80mm;
            margin: 0 auto;
            padding: 4mm;
            color: #000;
            background: #fff;
        }
        .center { text-align: center; }
        .right { text-align: right; }
        .bold { font-weight: bold; }
        .line { border-top: 1px dashed #000; margin: 4px 0; }
        .double-line { border-top: 2px solid #000; margin: 4px 0; }
        .logo { font-size: 16px; font-weight: bold; letter-spacing: 1px; }
        .tagline { font-size: 10px; font-style: italic; }
        table { width: 100%; border-collapse: collapse; }
        td { padding: 1px 0; vertical-align: top; }
        .total-row td { font-weight: bold; font-size: 13px; }
        .grand-total td { font-size: 16px; font-weight: bold; }
        .footer { font-size: 10px; text-align: center; margin-top: 6px; }

        @media print {
            body { width: 80mm; margin: 0; padding: 4mm; }
            @page { size: 80mm auto; margin: 0; }
        }
    </style>
</head>
<body>

<div class="center">
    <img src="{{ asset('images/logo.jpg') }}"
         style="width:30mm;height:30mm;object-fit:cover;border-radius:50%;display:block;margin:0 auto 4px;filter:grayscale(100%) contrast(1.1);">
    <div style="font-size:10px">San Francisco de la Paz, Olancho.</div>
    <div style="font-size:10px">Bo. Guacaste, media cuadra al norte</div>
    <div style="font-size:10px">del Depósito Coca Cola</div>
    <div style="margin-top:2px;font-size:10px">Tel: 9224-4801</div>
</div>

<div class="double-line"></div>

<table>
    <tr>
        <td>Factura N°:</td>
        <td class="right bold">{{ $factura->invoice_number }}</td>
    </tr>
    <tr>
        <td>Fecha:</td>
        <td class="right">{{ $factura->created_at->format('d/m/Y h:i A') }}</td>
    </tr>
    <tr>
        <td>Cajero:</td>
        <td class="right">{{ $factura->order->user->name ?? '—' }}</td>
    </tr>
    @if($factura->order->mesa)
    <tr>
        <td>Mesa:</td>
        <td class="right">{{ $factura->order->mesa->numero }}</td>
    </tr>
    @endif
    <tr>
        <td>Orden:</td>
        <td class="right">{{ $factura->order->order_number }}</td>
    </tr>
</table>

<div class="line"></div>

<table>
    <tr>
        <td colspan="2"><strong>Cliente:</strong> {{ $factura->customer_name }}</td>
    </tr>
    <tr>
        <td colspan="2">NIT: {{ $factura->customer_nit }}</td>
    </tr>
</table>

<div class="line"></div>

<table>
    <tr>
        <td class="bold" style="width:50%">Producto</td>
        <td class="bold center" style="width:15%">Cant</td>
        <td class="bold right" style="width:17%">P.U.</td>
        <td class="bold right" style="width:18%">Total</td>
    </tr>
</table>
<div class="line"></div>

<table>
    @foreach($factura->order->items as $item)
    <tr>
        <td colspan="4" class="bold">{{ $item->product->name }}
            @if($item->presentation) ({{ $item->presentation->name }})@endif
        </td>
    </tr>
    @if($item->notes)
    <tr><td colspan="4" style="font-size:10px;padding-left:4px">  {{ $item->notes }}</td></tr>
    @endif
    <tr>
        <td style="width:50%;padding-left:4px"></td>
        <td class="center" style="width:15%">{{ $item->quantity }}</td>
        <td class="right" style="width:17%">{{ number_format($item->unit_price, 2) }}</td>
        <td class="right" style="width:18%">{{ number_format($item->subtotal, 2) }}</td>
    </tr>
    @endforeach
</table>

<div class="line"></div>

<table>
    <tr>
        <td>Subtotal:</td>
        <td class="right">L {{ number_format($factura->subtotal, 2) }}</td>
    </tr>
    <tr>
        <td>IVA ({{ number_format($factura->tax_rate, 0) }}%):</td>
        <td class="right">L {{ number_format($factura->tax_amount, 2) }}</td>
    </tr>
    @if($factura->discount > 0)
    <tr>
        <td>Descuento:</td>
        <td class="right">-L {{ number_format($factura->discount, 2) }}</td>
    </tr>
    @endif
</table>

<div class="double-line"></div>

<table>
    <tr class="grand-total">
        <td>TOTAL:</td>
        <td class="right">L {{ number_format($factura->total, 2) }}</td>
    </tr>
</table>

<div class="line"></div>

<table>
    <tr>
        <td>Pago ({{ ucfirst($factura->payment_method) }}):</td>
        <td class="right">L {{ number_format($factura->amount_paid, 2) }}</td>
    </tr>
    <tr class="bold">
        <td>Vuelto:</td>
        <td class="right">L {{ number_format($factura->change_amount, 2) }}</td>
    </tr>
</table>

<div class="double-line"></div>

<div class="footer">
    <div>¡Gracias por su visita!</div>
    <div>Vuelva pronto</div>
    <div style="margin-top:4px">{{ $factura->created_at->format('d/m/Y H:i:s') }}</div>
</div>

<script>window.onload = function() { window.print(); }</script>
</body>
</html>
