@extends('layouts.app')
@section('title','Reportes')
@section('page-header')@endsection
@section('page-title','Reportes de Ventas')
@section('breadcrumb')
    <li class="breadcrumb-item active">Análisis</li>
    <li class="breadcrumb-item active">Reportes</li>
@endsection

@section('content')
{{-- Filter --}}
<div class="card mb-4">
    <div class="card-body py-2">
        <form class="row g-2 align-items-end" method="GET">
            <div class="col-auto">
                <label class="form-label mb-1" style="font-size:.8rem">Desde</label>
                <input type="date" name="from" class="form-control form-control-sm" value="{{ $from }}">
            </div>
            <div class="col-auto">
                <label class="form-label mb-1" style="font-size:.8rem">Hasta</label>
                <input type="date" name="to" class="form-control form-control-sm" value="{{ $to }}">
            </div>
            <div class="col-auto d-flex gap-2">
                <button type="submit" class="btn btn-coffee btn-sm">Filtrar</button>
                <a href="?from={{ now()->startOfMonth()->format('Y-m-d') }}&to={{ now()->format('Y-m-d') }}" class="btn btn-outline-secondary btn-sm">Este Mes</a>
                <a href="?from={{ now()->format('Y-m-d') }}&to={{ now()->format('Y-m-d') }}" class="btn btn-outline-secondary btn-sm">Hoy</a>
            </div>
        </form>
    </div>
</div>

{{-- Summary cards --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-icon mb-2" style="background:#FFF0E6"><i class="bi bi-currency-dollar" style="color:#D2691E;font-size:1.3rem"></i></div>
            <div class="stat-value">L {{ number_format($totalSales, 2) }}</div>
            <div class="stat-label">Total Ventas</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-icon mb-2" style="background:#E8F5E9"><i class="bi bi-receipt" style="color:#2E7D32;font-size:1.3rem"></i></div>
            <div class="stat-value">{{ $totalOrders }}</div>
            <div class="stat-label">Facturas Emitidas</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-icon mb-2" style="background:#E3F2FD"><i class="bi bi-ticket-perforated" style="color:#1565C0;font-size:1.3rem"></i></div>
            <div class="stat-value">L {{ number_format($avgTicket, 2) }}</div>
            <div class="stat-label">Ticket Promedio</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-icon mb-2" style="background:#FFEBEE"><i class="bi bi-x-circle" style="color:#C62828;font-size:1.3rem"></i></div>
            <div class="stat-value">{{ $cancelledOrders }}</div>
            <div class="stat-label">Órdenes Canceladas</div>
        </div>
    </div>
</div>

<div class="row g-3">
    {{-- Sales by payment --}}
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-pie-chart me-2" style="color:var(--coffee-warm)"></i>Ventas por Método de Pago</div>
            <div class="card-body">
                @forelse($paymentSummary as $ps)
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <div class="fw-600">{{ ucfirst($ps->payment_method) }}</div>
                        <small class="text-muted">{{ $ps->count }} transacciones</small>
                    </div>
                    <div class="text-end">
                        <div class="fw-700" style="color:var(--coffee-warm)">L {{ number_format($ps->total, 2) }}</div>
                        <small class="text-muted">{{ $totalSales > 0 ? number_format($ps->total / $totalSales * 100, 1) : 0 }}%</small>
                    </div>
                </div>
                <div class="progress mb-1" style="height:6px">
                    <div class="progress-bar" style="width:{{ $totalSales > 0 ? $ps->total / $totalSales * 100 : 0 }}%;background:var(--coffee-warm)"></div>
                </div>
                @empty
                <div class="text-center text-muted py-3">Sin datos en el período</div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Daily sales --}}
    <div class="col-md-8">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-bar-chart me-2" style="color:var(--coffee-warm)"></i>Ventas Diarias</div>
            <div class="card-body p-0">
                @if($dailySales->isEmpty())
                <div class="text-center text-muted py-4">Sin ventas en el período seleccionado</div>
                @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr><th>Fecha</th><th>Facturas</th><th class="text-end">Total</th></tr>
                        </thead>
                        <tbody>
                            @foreach($dailySales as $day)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($day->date)->format('d/m/Y') }}</td>
                                <td>{{ $day->count }}</td>
                                <td class="text-end fw-600" style="color:var(--coffee-warm)">L {{ number_format($day->total, 2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="table-light fw-700">
                                <td>TOTAL</td>
                                <td>{{ $dailySales->sum('count') }}</td>
                                <td class="text-end">L {{ number_format($dailySales->sum('total'), 2) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Top products --}}
    <div class="col-12">
        <div class="card">
            <div class="card-header"><i class="bi bi-trophy me-2" style="color:var(--coffee-gold)"></i>Productos más Vendidos</div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th></th>
                            <th>Producto</th>
                            <th>Categoría</th>
                            <th>Cantidad Vendida</th>
                            <th class="text-end">Ingresos</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($topProducts as $i => $product)
                        <tr>
                            <td>
                                @if($i < 3)
                                <span style="font-size:1.2rem">{{ ['🥇','🥈','🥉'][$i] }}</span>
                                @else
                                <span class="text-muted">{{ $i+1 }}</span>
                                @endif
                            </td>
                            <td>
                                <img src="{{ $product->image_url }}"
                                     onerror="this.src='https://placehold.co/36x36/F5DEB3/8B4513?text=☕'"
                                     class="rounded-2" style="width:36px;height:36px;object-fit:cover">
                            </td>
                            <td class="fw-600">{{ $product->name }}</td>
                            <td>{{ $product->category->name }}</td>
                            <td>
                                <div class="progress" style="height:8px;max-width:120px;display:inline-flex;width:100%">
                                    <div class="progress-bar" style="width:{{ $topProducts->first()->sold_qty > 0 ? $product->sold_qty / $topProducts->first()->sold_qty * 100 : 0 }}%;background:var(--coffee-warm)"></div>
                                </div>
                                <span class="ms-2">{{ $product->sold_qty }}</span>
                            </td>
                            <td class="text-end fw-600" style="color:var(--coffee-warm)">
                                L {{ number_format($product->revenue ?? 0, 2) }}
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="text-center py-3 text-muted">Sin datos en el período</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
