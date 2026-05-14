@extends('layouts.app')
@section('title','Factura '.$factura->invoice_number)
@section('page-header')@endsection
@section('page-title','Factura '.$factura->invoice_number)
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('ordenes.index') }}">Órdenes</a></li>
    <li class="breadcrumb-item active">{{ $factura->invoice_number }}</li>
@endsection
@section('page-actions')
    <a href="{{ route('facturas.print', $factura) }}" target="_blank" class="btn btn-coffee">
        <i class="bi bi-printer me-1"></i>Imprimir
    </a>
    <a href="{{ route('ordenes.show', $factura->order) }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Ver Orden
    </a>
@endsection

@section('content')
<div class="row g-3 justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-receipt me-2"></i>Detalle de Factura</span>
                <span class="badge bg-success fs-6">{{ $factura->invoice_number }}</span>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-6">
                        <h6 class="text-muted small text-uppercase fw-600 mb-2">Emisor</h6>
                        <div class="fw-700 fs-5" style="color:var(--coffee-dark)">Patepluma's Coffee</div>
                        <div class="text-muted small">9224-4801</div>
                    </div>
                    <div class="col-6 text-end">
                        <h6 class="text-muted small text-uppercase fw-600 mb-2">Fecha</h6>
                        <div class="fw-600">{{ $factura->created_at->format('d/m/Y') }}</div>
                        <div class="text-muted small">{{ $factura->created_at->format('h:i A') }}</div>
                        @if($factura->order->mesa)
                        <div class="text-muted small mt-1">Mesa {{ $factura->order->mesa->numero }}</div>
                        @endif
                    </div>
                </div>

                <div class="p-3 rounded-3 mb-4" style="background:#FAF5EF;border:1px solid var(--border-c)">
                    <h6 class="text-muted small text-uppercase fw-600 mb-2">Cliente</h6>
                    <div class="fw-600">{{ $factura->customer_name }}</div>
                    <div class="text-muted small">NIT: {{ $factura->customer_nit }}</div>
                </div>

                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>Producto</th>
                                <th>Presentación</th>
                                <th class="text-center">Cant.</th>
                                <th class="text-end">P.Unit.</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($factura->order->items as $item)
                            <tr>
                                <td>
                                    <div class="fw-600">{{ $item->product->name }}</div>
                                    @if($item->notes)<small class="text-muted">{{ $item->notes }}</small>@endif
                                </td>
                                <td>{{ $item->presentation?->name ?? '—' }}</td>
                                <td class="text-center">{{ $item->quantity }}</td>
                                <td class="text-end">L {{ number_format($item->unit_price, 2) }}</td>
                                <td class="text-end fw-600">L {{ number_format($item->subtotal, 2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="table-light">
                                <td colspan="4" class="text-end fw-600">Subtotal:</td>
                                <td class="text-end">L {{ number_format($factura->subtotal, 2) }}</td>
                            </tr>
                            <tr class="table-light">
                                <td colspan="4" class="text-end fw-600">IVA ({{ number_format($factura->tax_rate, 0) }}%):</td>
                                <td class="text-end">L {{ number_format($factura->tax_amount, 2) }}</td>
                            </tr>
                            @if($factura->discount > 0)
                            <tr class="table-light">
                                <td colspan="4" class="text-end fw-600">Descuento:</td>
                                <td class="text-end text-danger">-L {{ number_format($factura->discount, 2) }}</td>
                            </tr>
                            @endif
                            <tr>
                                <td colspan="4" class="text-end fw-700 fs-6">TOTAL:</td>
                                <td class="text-end fw-700 fs-5" style="color:var(--coffee-warm)">L {{ number_format($factura->total, 2) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div class="row mt-2">
                    <div class="col-md-6">
                        <div class="p-3 rounded-3" style="background:#FAF5EF;border:1px solid var(--border-c)">
                            <h6 class="text-muted small text-uppercase fw-600 mb-2">Pago</h6>
                            <div class="d-flex justify-content-between">
                                <span class="text-muted small">Método:</span>
                                <span class="fw-600">{{ ucfirst($factura->payment_method) }}</span>
                            </div>
                            <div class="d-flex justify-content-between mt-1">
                                <span class="text-muted small">Recibido:</span>
                                <span class="fw-600">L {{ number_format($factura->amount_paid, 2) }}</span>
                            </div>
                            <div class="d-flex justify-content-between mt-1">
                                <span class="text-muted small">Vuelto:</span>
                                <span class="fw-600 text-success">L {{ number_format($factura->change_amount, 2) }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 text-end d-flex flex-column justify-content-end">
                        <div class="text-muted small">Atendido por: {{ $factura->user->name }}</div>
                        @if($factura->printed_at)
                        <div class="text-muted small">Impreso: {{ $factura->printed_at->format('d/m/Y h:i A') }}</div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
