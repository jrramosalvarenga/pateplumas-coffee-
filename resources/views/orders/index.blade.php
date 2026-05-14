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
                    <th>Cliente</th>
                    <th>Cajero</th>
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
                    <td>{{ $order->customer?->name ?? 'Consumidor Final' }}</td>
                    <td>{{ $order->user->name }}</td>
                    <td>{{ $order->items()->count() }}</td>
                    <td><strong>L {{ number_format($order->total, 2) }}</strong></td>
                    <td><span class="status-badge {{ $order->status_badge }}">{{ $order->status_label }}</span></td>
                    <td><small class="text-muted">{{ $order->created_at->format('h:i A') }}</small></td>
                    <td class="text-end">
                        <a href="{{ route('ordenes.show', $order) }}" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-eye"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="9" class="text-center py-4 text-muted">No hay órdenes con esos filtros.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($orders->hasPages())
    <div class="card-footer">{{ $orders->links() }}</div>
    @endif
</div>
@endsection
