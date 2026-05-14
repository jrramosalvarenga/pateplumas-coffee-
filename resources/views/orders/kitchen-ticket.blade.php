<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ticket Cocina — {{ $order->order_number }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Courier New', monospace;
            font-size: 13px;
            width: 80mm;
            margin: 0 auto;
            padding: 4mm;
            color: #000;
            background: #fff;
        }
        .center  { text-align: center; }
        .right   { text-align: right; }
        .bold    { font-weight: bold; }
        .line    { border-top: 1px dashed #000; margin: 5px 0; }
        .double  { border-top: 3px solid #000; margin: 5px 0; }
        .label   { font-size: 10px; text-transform: uppercase; letter-spacing: 1px; }
        .big     { font-size: 22px; font-weight: bold; }
        .order-type { font-size: 16px; font-weight: bold; border: 2px solid #000; padding: 3px 8px; display: inline-block; margin: 4px 0; }
        .item-row   { margin: 5px 0; }
        .qty        { font-size: 18px; font-weight: bold; display: inline-block; min-width: 20px; }
        .item-name  { font-size: 14px; font-weight: bold; }
        .item-pres  { font-size: 11px; padding-left: 24px; }
        .item-notes { font-size: 11px; padding-left: 24px; font-style: italic; border-left: 2px solid #000; margin-left: 4px; }
        .footer     { font-size: 10px; text-align: center; margin-top: 8px; }

        @media print {
            body { width: 80mm; margin: 0; padding: 4mm; }
            @page { size: 80mm auto; margin: 0; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>

{{-- Encabezado --}}
<div class="center">
    <img src="{{ asset('images/logo.jpg') }}"
         style="width:28mm;height:28mm;object-fit:cover;border-radius:50%;display:block;margin:0 auto 3px;filter:grayscale(100%) contrast(1.1);">
    <div class="label">*** TICKET DE COCINA ***</div>
    <div class="big">{{ $order->order_number }}</div>
    <div class="label">{{ now()->format('d/m/Y  H:i:s') }}</div>
</div>

<div class="double"></div>

{{-- Tipo de orden --}}
<div class="center">
    @if($order->type === 'mesa' && $order->mesa)
        <div class="order-type">MESA {{ $order->mesa->numero }}
            @if($order->mesa->nombre) — {{ $order->mesa->nombre }}@endif
        </div>
    @else
        <div class="order-type">PARA LLEVAR</div>
    @endif
</div>

<div class="double"></div>

{{-- Ítems --}}
@foreach($order->items as $item)
<div class="item-row">
    <span class="qty">{{ $item->quantity }}x</span>
    <span class="item-name">{{ strtoupper($item->product->name) }}</span>
    @if($item->presentation)
    <div class="item-pres">({{ $item->presentation->name }})</div>
    @endif
    @if($item->notes)
    <div class="item-notes">⚠ {{ $item->notes }}</div>
    @endif
</div>
<div class="line"></div>
@endforeach

@if($order->notes)
<div style="margin-top:6px">
    <div class="bold label">Notas generales:</div>
    <div style="font-size:12px;margin-top:2px">{{ $order->notes }}</div>
</div>
<div class="line"></div>
@endif

<div class="footer">
    Hora: {{ now()->format('H:i') }} &nbsp;|&nbsp; Cajero: {{ $order->user->name ?? '—' }}
</div>

{{-- Botón de impresión manual (no imprime en papel) --}}
<div class="no-print" style="margin-top:12px;text-align:center">
    <button onclick="window.print()" style="padding:6px 20px;font-size:13px;cursor:pointer">
        Imprimir de nuevo
    </button>
    <button onclick="window.close()" style="padding:6px 20px;font-size:13px;cursor:pointer;margin-left:8px">
        Cerrar
    </button>
</div>

<script>
    window.onload = function() {
        window.print();
    };
</script>
</body>
</html>
