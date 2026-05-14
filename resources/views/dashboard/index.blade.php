@extends('layouts.app')

@section('title', 'Dashboard')

@section('page-header')
@endsection
@section('page-title', 'Dashboard')
@section('breadcrumb')
    <li class="breadcrumb-item active">Inicio</li>
@endsection
@section('page-actions')
    <span class="text-muted" style="font-size:.8rem"><i class="bi bi-calendar3 me-1"></i>{{ now()->format('l, d \d\e F Y') }}</span>
@endsection

@section('content')

{{-- Caja alerta --}}
@unless($openCashRegister)
<div class="alert d-flex align-items-center gap-3 mb-4" style="background:#FFF3CD;border:1px solid #FFCF56;border-radius:12px">
    <i class="bi bi-cash-register fs-4 text-warning"></i>
    <div class="flex-grow-1">
        <strong>Caja no iniciada.</strong> Para registrar ventas debe abrir la caja primero.
    </div>
    <a href="{{ route('caja.index') }}" class="btn btn-warning btn-sm">Abrir Caja</a>
</div>
@endunless

{{-- STAT CARDS --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="d-flex align-items-start justify-content-between mb-2">
                <div class="stat-icon" style="background:#FFF0E6"><i class="bi bi-currency-dollar" style="color:#D2691E"></i></div>
                <span class="badge" style="background:#FFF0E6;color:#D2691E;font-size:.7rem">HOY</span>
            </div>
            <div class="stat-value">L {{ number_format($todaySales,2) }}</div>
            <div class="stat-label">Ventas del día</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="d-flex align-items-start justify-content-between mb-2">
                <div class="stat-icon" style="background:#E8F5E9"><i class="bi bi-receipt" style="color:#2E7D32"></i></div>
                <span class="badge" style="background:#E8F5E9;color:#2E7D32;font-size:.7rem">HOY</span>
            </div>
            <div class="stat-value">{{ $todayOrders }}</div>
            <div class="stat-label">Órdenes facturadas</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="d-flex align-items-start justify-content-between mb-2">
                <div class="stat-icon" style="background:#FFF8E1"><i class="bi bi-hourglass-split" style="color:#F9A825"></i></div>
                @if($openOrders > 0)<span class="badge bg-warning text-dark" style="font-size:.7rem">{{ $openOrders }}</span>@endif
            </div>
            <div class="stat-value">{{ $openOrders }}</div>
            <div class="stat-label">Órdenes abiertas</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="d-flex align-items-start justify-content-between mb-2">
                <div class="stat-icon" style="background:#FCE4EC"><i class="bi bi-fire" style="color:#C62828"></i></div>
                @if($kitchenOrders > 0)<span class="badge bg-danger" style="font-size:.7rem">{{ $kitchenOrders }}</span>@endif
            </div>
            <div class="stat-value">{{ $kitchenOrders }}</div>
            <div class="stat-label">En cocina</div>
        </div>
    </div>
</div>

<div class="row g-3">
    {{-- QUICK ACTIONS --}}
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center gap-2 py-2">
                <i class="bi bi-lightning-charge" style="color:var(--coffee-warm)"></i>
                Acciones Rápidas
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('pos') }}" class="btn btn-coffee btn-lg">
                        <i class="bi bi-cart3 me-2"></i>Nueva Orden
                    </a>
                    <a href="{{ route('cocina.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-fire me-2"></i>Monitor de Cocina
                        @if($kitchenOrders > 0)<span class="badge bg-danger ms-1">{{ $kitchenOrders }}</span>@endif
                    </a>
                    <a href="{{ route('caja.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-cash-register me-2"></i>Gestión de Caja
                    </a>
                    <a href="{{ route('reportes.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-bar-chart-line me-2"></i>Ver Reportes
                    </a>
                </div>

                @if($openCashRegister)
                <div class="mt-3 p-3 rounded-3" style="background:#F0FFF4;border:1px solid #A8D5B5">
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <i class="bi bi-check-circle-fill text-success"></i>
                        <strong style="font-size:.85rem">Caja Abierta</strong>
                    </div>
                    <div style="font-size:.8rem;color:#555">
                        Apertura: <strong>L {{ number_format($openCashRegister->opening_amount,2) }}</strong><br>
                        Por: {{ $openCashRegister->user->name }}<br>
                        Desde: {{ $openCashRegister->opened_at->format('h:i A') }}
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>

    {{-- RECENT ORDERS --}}
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between py-2">
                <span class="d-flex align-items-center gap-2">
                    <i class="bi bi-clock-history" style="color:var(--coffee-warm)"></i>Órdenes Recientes
                </span>
                <a href="{{ route('ordenes.index') }}" class="btn btn-sm btn-coffee">Ver todas</a>
            </div>
            <div class="card-body p-0">
                @if($recentOrders->isEmpty())
                <div class="text-center py-4 text-muted">
                    <i class="bi bi-receipt fs-2 d-block mb-2"></i>No hay órdenes hoy
                </div>
                @else
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Orden</th>
                                <th>Mesa / Tipo</th>
                                <th>Items</th>
                                <th>Total</th>
                                <th>Estado</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentOrders as $order)
                            <tr>
                                <td class="fw-600">{{ $order->order_number }}</td>
                                <td>
                                    @if($order->type === 'mesa' && $order->mesa)
                                        <i class="bi bi-layout-three-columns me-1"></i>Mesa {{ $order->mesa->numero }}
                                    @else
                                        <i class="bi bi-bag me-1"></i>Para Llevar
                                    @endif
                                </td>
                                <td>{{ $order->items->count() }} productos</td>
                                <td><strong>L {{ number_format($order->total,2) }}</strong></td>
                                <td>
                                    <span class="status-badge {{ $order->status_badge }}">
                                        {{ $order->status_label }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('ordenes.show', $order) }}" class="btn btn-sm btn-outline-secondary">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @endif
            </div>
        </div>
    </div>

    {{-- TOP PRODUCTS --}}
    @if($topProducts->isNotEmpty())
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex align-items-center gap-2 py-2">
                <i class="bi bi-trophy" style="color:var(--coffee-gold)"></i>Top Productos del Día
            </div>
            <div class="card-body">
                <div class="row g-2">
                    @foreach($topProducts as $i => $product)
                    <div class="col-6 col-md-2">
                        <div class="text-center p-2 rounded-3" style="background:#FAF5EF;border:1px solid var(--border-c)">
                            <div style="font-size:1.2rem;font-weight:700;color:var(--coffee-warm)">#{{ $i+1 }}</div>
                            @if($product->image)
                            <img src="{{ asset('storage/'.$product->image) }}" class="rounded-circle my-1"
                                 style="width:48px;height:48px;object-fit:cover">
                            @else
                            <div class="rounded-circle bg-white d-flex align-items-center justify-content-center mx-auto my-1"
                                 style="width:48px;height:48px;border:1px solid var(--border-c)">
                                <i class="bi bi-cup-straw" style="color:var(--coffee-warm)"></i>
                            </div>
                            @endif
                            <div style="font-size:.8rem;font-weight:600;color:#2C1810">{{ Str::limit($product->name,14) }}</div>
                            <div class="badge" style="background:var(--coffee-warm);color:#fff;font-size:.7rem">
                                {{ $product->sold_count }} vendidos
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
