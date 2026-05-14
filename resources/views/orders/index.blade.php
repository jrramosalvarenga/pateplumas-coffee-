@extends('layouts.app')
@section('title','Órdenes')
@section('page-header')@endsection
@section('page-title','Órdenes')
@section('breadcrumb')
    <li class="breadcrumb-item active">Ventas</li>
    <li class="breadcrumb-item active">Órdenes</li>
@endsection
@section('page-actions')
    <a href="{{ route('pos') }}" class="btn btn-coffee"><i class="bi bi-plus-lg me-1"></i>Nueva Orden</a>
@endsection

@section('content')
<div class="card">
    <div class="card-body pb-0">
        <form class="row g-2 mb-3" method="GET">
            <div class="col-12 col-md-4">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control" placeholder="Nro. orden..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-6 col-md-3">
                <select name="status" class="form-select">
                    <option value="">Todos los estados</option>
                    @foreach(['abierta'=>'Abierta','en_cocina'=>'En Cocina','lista'=>'Lista','entregada'=>'Entregada','facturada'=>'Facturada','cancelada'=>'Cancelada'] as $val => $label)
                    <option value="{{ $val }}" {{ request('status') == $val ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <input type="date" name="date" class="form-control" value="{{ request('date', now()->format('Y-m-d')) }}">
            </div>
            <div class="col-12 col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-coffee flex-fill">Buscar</button>
                <a href="{{ route('ordenes.index') }}" class="btn btn-outline-secondary"><i class="bi bi-x-lg"></i></a>
            </div>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Orden</th>
                    <th>Tipo / Mesa</th>
                    <th>Items</th>
                    <th>Total</th>
                    <th>Estado</th>
                    <th>Hora</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                <tr>
                    <td class="fw-600">{{ $order->order_number }}</td>
                    <td>
                        @if($order->type === 'mesa' && $order->mesa)
                            <i class="bi bi-layout-three-columns me-1 text-muted"></i>Mesa {{ $order->mesa->numero }}
                        @else
                            <i class="bi bi-bag me-1 text-muted"></i>Para Llevar
                        @endif
                    </td>
                    <td>{{ $order->items()->count() }}</td>
                    <td><strong>L {{ number_format($order->total, 2) }}</strong></td>
                    <td><span class="badge {{ $order->status_badge }}">{{ $order->status_label }}</span></td>
                    <td><small class="text-muted">{{ $order->created_at->format('h:i A') }}</small></td>
                    <td class="text-end">
                        <div class="d-flex gap-1 justify-content-end">
                            {{-- Facturar directo --}}
                            @if(!in_array($order->status, ['facturada','cancelada']) && !$order->invoice)
                            <button class="btn btn-sm btn-success"
                                    onclick="openQuickInvoice({{ $order->id }}, '{{ $order->order_number }}', {{ $order->total }}, '{{ $order->customer?->name ?? 'Consumidor Final' }}', '{{ $order->customer?->nit ?? 'CF' }}')"
                                    title="Facturar">
                                <i class="bi bi-receipt me-1"></i>Facturar
                            </button>
                            @elseif($order->invoice)
                            <a href="{{ route('facturas.print', $order->invoice) }}" target="_blank"
                               class="btn btn-sm btn-outline-success" title="Imprimir factura">
                                <i class="bi bi-printer"></i>
                            </a>
                            @endif

                            {{-- Ticket cocina --}}
                            @if(!in_array($order->status, ['facturada','cancelada']))
                            <a href="{{ route('ordenes.kitchenTicket', $order) }}" target="_blank"
                               class="btn btn-sm btn-outline-warning" title="Ticket cocina">
                                <i class="bi bi-receipt-cutoff"></i>
                            </a>
                            @endif

                            {{-- Ver detalle --}}
                            <a href="{{ route('ordenes.show', $order) }}" class="btn btn-sm btn-outline-secondary" title="Ver detalle">
                                <i class="bi bi-eye"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-4 text-muted">No hay órdenes con esos filtros.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($orders->hasPages())
    <div class="card-footer">{{ $orders->links() }}</div>
    @endif
</div>

{{-- Modal de facturación rápida --}}
<div class="modal fade" id="quickInvoiceModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="quickInvoiceForm" method="POST">
                @csrf
                <div class="modal-header" style="background:var(--coffee-dark);color:#fff;border:none">
                    <h5 class="modal-title"><i class="bi bi-receipt me-2"></i>Facturar <span id="qi_number"></span></h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-600">Nombre del Cliente</label>
                        <input type="text" name="customer_name" id="qi_customer" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-600">NIT</label>
                        <input type="text" name="customer_nit" id="qi_nit" class="form-control" placeholder="CF">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-600">Método de Pago</label>
                        <select name="payment_method" class="form-select">
                            <option value="efectivo">Efectivo</option>
                            <option value="tarjeta">Tarjeta</option>
                            <option value="transferencia">Transferencia</option>
                            <option value="mixto">Mixto</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-600">Monto Recibido (L)</label>
                        <div class="input-group">
                            <span class="input-group-text">L</span>
                            <input type="number" name="amount_paid" id="qi_paid" class="form-control"
                                   step="0.01" min="0">
                        </div>
                    </div>
                    <div class="p-3 rounded-3" style="background:#FAF5EF;border:1px solid var(--border-c)">
                        <div class="d-flex justify-content-between fw-700 fs-5">
                            <span>Total:</span>
                            <span id="qi_total_display">L 0.00</span>
                        </div>
                        <div class="d-flex justify-content-between mt-1 text-muted">
                            <span>Vuelto:</span>
                            <span id="qi_change">L 0.00</span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-success fw-600">
                        <i class="bi bi-check-lg me-1"></i>Confirmar y Facturar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let qiTotal = 0;
const qiModal = new bootstrap.Modal(document.getElementById('quickInvoiceModal'));

function openQuickInvoice(orderId, orderNumber, total, customerName, nit) {
    qiTotal = total;
    document.getElementById('qi_number').textContent = orderNumber;
    document.getElementById('qi_customer').value = customerName;
    document.getElementById('qi_nit').value = nit;
    document.getElementById('qi_paid').value = total.toFixed(2);
    document.getElementById('qi_paid').min = total;
    document.getElementById('qi_total_display').textContent = 'L ' + total.toFixed(2);
    document.getElementById('qi_change').textContent = 'L 0.00';
    document.getElementById('quickInvoiceForm').action = '/ordenes/' + orderId + '/facturar';
    qiModal.show();
}

document.getElementById('qi_paid').addEventListener('input', function() {
    const paid = parseFloat(this.value) || 0;
    const change = Math.max(0, paid - qiTotal);
    document.getElementById('qi_change').textContent = 'L ' + change.toFixed(2);
});
</script>
@endpush
