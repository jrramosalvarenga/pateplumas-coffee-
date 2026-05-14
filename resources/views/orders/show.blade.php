@extends('layouts.app')
@section('title','Orden '.$order->order_number)
@section('page-header')@endsection
@section('page-title','Orden '.$order->order_number)
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('ordenes.index') }}">Órdenes</a></li>
    <li class="breadcrumb-item active">{{ $order->order_number }}</li>
@endsection
@section('page-actions')
    @if(!in_array($order->status, ['facturada','cancelada']))
        @if($order->status !== 'en_cocina')
        <form action="{{ route('ordenes.sendToKitchen', $order) }}" method="POST" class="d-inline">
            @csrf
            <button class="btn btn-warning"><i class="bi bi-fire me-1"></i>Enviar a Cocina</button>
        </form>
        @endif
        @if(!$order->invoice)
        <button class="btn btn-success" onclick="openInvoiceModal()">
            <i class="bi bi-receipt me-1"></i>Facturar
        </button>
        @endif
        <form action="{{ route('ordenes.cancel', $order) }}" method="POST" class="d-inline"
              onsubmit="return confirm('¿Cancelar esta orden?')">
            @csrf
            <button class="btn btn-outline-danger"><i class="bi bi-x-circle me-1"></i>Cancelar</button>
        </form>
    @elseif($order->invoice)
        <a href="{{ route('facturas.print', $order->invoice) }}" target="_blank" class="btn btn-coffee">
            <i class="bi bi-printer me-1"></i>Imprimir Factura
        </a>
    @endif
    <a href="{{ route('ordenes.kitchenTicket', $order) }}" target="_blank" class="btn btn-outline-warning">
        <i class="bi bi-printer me-1"></i>Ticket Cocina
    </a>
    <a href="{{ route('ordenes.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Volver
    </a>
@endsection

@section('content')
<div class="row g-3">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-receipt me-2"></i>Detalle de la Orden</span>
                <span class="status-badge {{ $order->status_badge }}">{{ $order->status_label }}</span>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th></th>
                            <th>Producto</th>
                            <th>Presentación</th>
                            <th>P.Unit</th>
                            <th>Cant.</th>
                            <th class="text-end">Subtotal</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $item)
                        <tr>
                            <td>
                                <img src="{{ $item->product->image_url }}"
                                     onerror="this.src='https://placehold.co/36x36/F5DEB3/8B4513?text=☕'"
                                     class="rounded-2" style="width:36px;height:36px;object-fit:cover">
                            </td>
                            <td>
                                <div class="fw-600">{{ $item->product->name }}</div>
                                @if($item->notes)<small class="text-muted">{{ $item->notes }}</small>@endif
                            </td>
                            <td>{{ $item->presentation?->name ?? '—' }}</td>
                            <td>L {{ number_format($item->unit_price, 2) }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td class="text-end fw-600">L {{ number_format($item->subtotal, 2) }}</td>
                            <td><span class="badge {{ $item->status_badge }}">{{ ucfirst(str_replace('_',' ',$item->status)) }}</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="table-light">
                            <td colspan="5" class="text-end fw-600">Subtotal:</td>
                            <td class="text-end">L {{ number_format($order->subtotal, 2) }}</td>
                            <td></td>
                        </tr>
                        <tr class="table-light">
                            <td colspan="5" class="text-end fw-600">IVA (12%):</td>
                            <td class="text-end">L {{ number_format($order->tax_amount, 2) }}</td>
                            <td></td>
                        </tr>
                        @if($order->discount > 0)
                        <tr class="table-light">
                            <td colspan="5" class="text-end fw-600">Descuento:</td>
                            <td class="text-end text-danger">-L {{ number_format($order->discount, 2) }}</td>
                            <td></td>
                        </tr>
                        @endif
                        <tr>
                            <td colspan="5" class="text-end fw-700 fs-6">TOTAL:</td>
                            <td class="text-end fw-700 fs-5" style="color:var(--coffee-warm)">L {{ number_format($order->total, 2) }}</td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card mb-3">
            <div class="card-header">Información</div>
            <div class="card-body">
                <dl class="row mb-0" style="font-size:.875rem">
                    <dt class="col-5">Tipo:</dt>
                    <dd class="col-7">{{ $order->type === 'mesa' ? 'Mesa' : 'Para Llevar' }}</dd>
                    @if($order->mesa)
                    <dt class="col-5">Mesa:</dt>
                    <dd class="col-7">{{ $order->mesa->numero }} — {{ $order->mesa->nombre }}</dd>
                    @endif
                    @if($order->customer)
                    <dt class="col-5">Cliente:</dt>
                    <dd class="col-7">{{ $order->customer->name }}</dd>
                    @endif
                    <dt class="col-5">Cajero:</dt>
                    <dd class="col-7">{{ $order->user->name }}</dd>
                    <dt class="col-5">Fecha:</dt>
                    <dd class="col-7">{{ $order->created_at->format('d/m/Y h:i A') }}</dd>
                    @if($order->notes)
                    <dt class="col-5">Notas:</dt>
                    <dd class="col-7">{{ $order->notes }}</dd>
                    @endif
                </dl>
            </div>
        </div>

        @if($order->invoice)
        <div class="card" style="border-color:#198754">
            <div class="card-header" style="color:#198754"><i class="bi bi-check-circle me-2"></i>Facturado</div>
            <div class="card-body">
                <dl class="row mb-2" style="font-size:.875rem">
                    <dt class="col-6">Factura N°:</dt>
                    <dd class="col-6 fw-600">{{ $order->invoice->invoice_number }}</dd>
                    <dt class="col-6">Cliente:</dt>
                    <dd class="col-6">{{ $order->invoice->customer_name }}</dd>
                    <dt class="col-6">Pago:</dt>
                    <dd class="col-6">{{ ucfirst($order->invoice->payment_method) }}</dd>
                    <dt class="col-6">Total:</dt>
                    <dd class="col-6 fw-700">L {{ number_format($order->invoice->total, 2) }}</dd>
                </dl>
                <a href="{{ route('facturas.print', $order->invoice) }}" target="_blank" class="btn btn-coffee w-100 btn-sm">
                    <i class="bi bi-printer me-1"></i>Reimprimir Factura
                </a>
            </div>
        </div>
        @endif
    </div>
</div>

{{-- Invoice Modal --}}
@if(!$order->invoice && !in_array($order->status, ['cancelada']))
<div class="modal fade" id="invoiceModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('facturas.store', $order) }}" method="POST">
                @csrf
                <div class="modal-header" style="background:var(--coffee-dark);color:#fff;border:none">
                    <h5 class="modal-title"><i class="bi bi-receipt me-2"></i>Facturar Orden</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nombre del Cliente</label>
                        <input type="text" name="customer_name" class="form-control"
                               value="{{ $order->customer?->name ?? 'Consumidor Final' }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">NIT</label>
                        <input type="text" name="customer_nit" class="form-control"
                               value="{{ $order->customer?->nit ?? 'CF' }}" placeholder="CF">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Método de Pago</label>
                        <select name="payment_method" class="form-select">
                            <option value="efectivo">Efectivo</option>
                            <option value="tarjeta">Tarjeta</option>
                            <option value="transferencia">Transferencia</option>
                            <option value="mixto">Mixto</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Monto Recibido (Q)</label>
                        <div class="input-group">
                            <span class="input-group-text">L</span>
                            <input type="number" name="amount_paid" class="form-control" step="0.01" min="{{ $order->total }}"
                                   value="{{ $order->total }}" id="amountPaid">
                        </div>
                    </div>
                    <div class="p-3 rounded-3" style="background:#FAF5EF;border:1px solid var(--border-c)">
                        <div class="d-flex justify-content-between">
                            <span>Total:</span>
                            <strong>L {{ number_format($order->total, 2) }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mt-1">
                            <span>Vuelto:</span>
                            <strong id="changeDisplay">L 0.00</strong>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-coffee">
                        <i class="bi bi-check-lg me-1"></i>Confirmar y Facturar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
function openInvoiceModal() {
    const el = document.getElementById('invoiceModal');
    if (el) {
        new bootstrap.Modal(el).show();
    }
}

const amountPaid = document.getElementById('amountPaid');
if (amountPaid) {
    const total = {{ $order->total ?? 0 }};
    amountPaid.addEventListener('input', function() {
        const paid = parseFloat(this.value) || 0;
        const changeEl = document.getElementById('changeDisplay');
        if (changeEl) changeEl.textContent = `L ${Math.max(0, paid - total).toFixed(2)}`;
    });
}
</script>
@endpush
