@extends('layouts.app')
@section('title','Estado de Cuenta')
@section('page-header')@endsection
@section('page-title','Estado de Cuenta — Gastos')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('gastos.index') }}">Gastos</a></li>
    <li class="breadcrumb-item active">Estado de Cuenta</li>
@endsection
@section('page-actions')
    <button onclick="window.print()" class="btn btn-outline-secondary">
        <i class="bi bi-printer me-1"></i>Imprimir
    </button>
    <a href="{{ route('gastos.create') }}" class="btn btn-coffee">
        <i class="bi bi-plus-lg me-1"></i>Nuevo Gasto
    </a>
@endsection

@push('styles')
<style>
@media print {
    .sidebar, .top-navbar, .page-header, .no-print, .btn { display: none !important; }
    .main-content { margin: 0 !important; padding: 0 !important; }
    .card { border: none !important; box-shadow: none !important; }
    .print-header { display: block !important; }
}
.print-header { display: none; }
.stat-card { border-radius: 12px; padding: 1rem 1.2rem; border: 1px solid #eee; }
.stat-icon { width: 40px; height: 40px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.1rem; }
</style>
@endpush

@section('content')

{{-- Filtro de periodo --}}
<div class="card mb-4 no-print">
    <div class="card-body">
        <form class="row g-2 align-items-end" method="GET">
            <div class="col-12 col-md-auto">
                <label class="form-label fw-600 mb-1">Periodo</label>
                <div class="d-flex gap-2 align-items-center">
                    <input type="date" name="date_from" class="form-control" value="{{ $dateFrom }}">
                    <span class="text-muted">—</span>
                    <input type="date" name="date_to" class="form-control" value="{{ $dateTo }}">
                    <button type="submit" class="btn btn-coffee px-4">
                        <i class="bi bi-funnel me-1"></i>Filtrar
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Encabezado para impresión --}}
<div class="print-header mb-4">
    <h4 class="fw-700">Patepluma's Coffee — Estado de Cuenta de Gastos</h4>
    <p class="text-muted">Periodo: {{ \Carbon\Carbon::parse($dateFrom)->format('d/m/Y') }} al {{ \Carbon\Carbon::parse($dateTo)->format('d/m/Y') }}</p>
</div>

@if($expenses->isEmpty())
<div class="text-center py-5 text-muted">
    <i class="bi bi-inbox fs-1 d-block mb-3"></i>
    <h5>Sin gastos en este periodo</h5>
    <p>Ajusta el rango de fechas o <a href="{{ route('gastos.create') }}">registra un gasto</a>.</p>
</div>
@else

{{-- Resumen por categoría --}}
<div class="row g-3 mb-4">
    @foreach($byCategory as $cat)
    <div class="col-12 col-sm-6 col-xl-4">
        <div class="stat-card d-flex align-items-center gap-3">
            <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                <i class="bi {{ $cat['icon'] }}"></i>
            </div>
            <div class="flex-grow-1">
                <div class="fw-600" style="font-size:.9rem">{{ $cat['label'] }}</div>
                <div class="text-muted" style="font-size:.75rem">{{ $cat['count'] }} {{ $cat['count'] === 1 ? 'gasto' : 'gastos' }}</div>
            </div>
            <div class="fw-700 text-end">L {{ number_format($cat['total'], 2) }}</div>
        </div>
    </div>
    @endforeach
</div>

{{-- Total general --}}
<div class="card mb-4" style="border: 2px solid #F9A825">
    <div class="card-body d-flex justify-content-between align-items-center py-3">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-calculator fs-4 text-warning"></i>
            <span class="fw-700 fs-5">Total del Periodo</span>
            <span class="text-muted" style="font-size:.85rem">
                ({{ \Carbon\Carbon::parse($dateFrom)->format('d/m/Y') }} — {{ \Carbon\Carbon::parse($dateTo)->format('d/m/Y') }})
            </span>
        </div>
        <span class="fw-700 fs-4 text-warning">L {{ number_format($grandTotal, 2) }}</span>
    </div>
</div>

{{-- Detalle de gastos --}}
<div class="card">
    <div class="card-header fw-600 bg-transparent">
        <i class="bi bi-list-ul me-1"></i>Detalle de Gastos
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Nro.</th>
                    <th>Fecha</th>
                    <th>Categoría</th>
                    <th>Descripción</th>
                    <th>Proveedor</th>
                    <th>Recibo</th>
                    <th>Método</th>
                    <th class="text-end">Monto</th>
                </tr>
            </thead>
            <tbody>
                @php $currentDate = null; $dayTotal = 0; @endphp
                @foreach($expenses as $gasto)
                    @if($currentDate !== $gasto->expense_date->format('Y-m-d'))
                        @if($currentDate !== null)
                        <tr class="table-light">
                            <td colspan="7" class="text-end fw-600 py-1" style="font-size:.8rem">Subtotal {{ \Carbon\Carbon::parse($currentDate)->format('d/m/Y') }}</td>
                            <td class="text-end fw-600 py-1">L {{ number_format($dayTotal, 2) }}</td>
                        </tr>
                        @endif
                        @php $currentDate = $gasto->expense_date->format('Y-m-d'); $dayTotal = 0; @endphp
                        <tr>
                            <td colspan="8" class="py-1 px-3" style="background:#FFF8E1;font-size:.8rem;font-weight:600;color:#7D4E00">
                                <i class="bi bi-calendar3 me-1"></i>{{ $gasto->expense_date->format('l, d \d\e F \d\e Y') }}
                            </td>
                        </tr>
                    @endif
                    @php $dayTotal += $gasto->amount; @endphp
                <tr>
                    <td><span class="text-muted" style="font-size:.78rem">{{ $gasto->expense_number }}</span></td>
                    <td style="font-size:.85rem">{{ $gasto->expense_date->format('d/m/Y') }}</td>
                    <td>
                        <span class="d-flex align-items-center gap-1">
                            <i class="bi {{ $gasto->category_icon }} text-muted" style="font-size:.8rem"></i>
                            <span style="font-size:.82rem">{{ $gasto->category_label }}</span>
                        </span>
                    </td>
                    <td style="font-size:.88rem">{{ $gasto->description }}</td>
                    <td style="font-size:.82rem;color:#888">{{ $gasto->supplier ?? '—' }}</td>
                    <td style="font-size:.78rem;color:#888">{{ $gasto->receipt_number ?? '—' }}</td>
                    <td style="font-size:.8rem">{{ $gasto->payment_method_label }}</td>
                    <td class="text-end fw-600">L {{ number_format($gasto->amount, 2) }}</td>
                </tr>
                @endforeach
                @if($currentDate !== null)
                <tr class="table-light">
                    <td colspan="7" class="text-end fw-600 py-1" style="font-size:.8rem">Subtotal {{ \Carbon\Carbon::parse($currentDate)->format('d/m/Y') }}</td>
                    <td class="text-end fw-600 py-1">L {{ number_format($dayTotal, 2) }}</td>
                </tr>
                @endif
            </tbody>
            <tfoot>
                <tr style="background:#FFF3CD">
                    <td colspan="7" class="text-end fw-700 py-2">TOTAL GENERAL</td>
                    <td class="text-end fw-700 py-2 text-warning" style="font-size:1.05rem">L {{ number_format($grandTotal, 2) }}</td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
@endif
@endsection
