@extends('layouts.app')
@section('title','Gastos')
@section('page-header')@endsection
@section('page-title','Registro de Gastos')
@section('breadcrumb')
    <li class="breadcrumb-item active">Finanzas</li>
    <li class="breadcrumb-item active">Gastos</li>
@endsection
@section('page-actions')
    <a href="{{ route('gastos.statement') }}" class="btn btn-outline-secondary">
        <i class="bi bi-file-earmark-bar-graph me-1"></i>Estado de Cuenta
    </a>
    <a href="{{ route('gastos.create') }}" class="btn btn-coffee">
        <i class="bi bi-plus-lg me-1"></i>Nuevo Gasto
    </a>
@endsection

@section('content')
<div class="card">
    <div class="card-body pb-0">
        <form class="row g-2 mb-3" method="GET">
            <div class="col-12 col-md-3">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control" placeholder="Descripción, proveedor..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-6 col-md-2">
                <select name="category" class="form-select">
                    <option value="">Todas las categorías</option>
                    @foreach(\App\Models\Expense::$categories as $val => $label)
                        <option value="{{ $val }}" {{ request('category') === $val ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <select name="payment_method" class="form-select">
                    <option value="">Método de pago</option>
                    @foreach(\App\Models\Expense::$paymentMethods as $val => $label)
                        <option value="{{ $val }}" {{ request('payment_method') === $val ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}" title="Desde">
            </div>
            <div class="col-6 col-md-2">
                <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}" title="Hasta">
            </div>
            <div class="col-12 col-md-1 d-flex gap-1">
                <button type="submit" class="btn btn-coffee flex-fill"><i class="bi bi-search"></i></button>
                <a href="{{ route('gastos.index') }}" class="btn btn-outline-secondary"><i class="bi bi-x-lg"></i></a>
            </div>
        </form>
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
                    <th>Método</th>
                    <th class="text-end">Monto</th>
                    <th>Registrado por</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($expenses as $gasto)
                <tr>
                    <td><span class="fw-600 text-muted" style="font-size:.8rem">{{ $gasto->expense_number }}</span></td>
                    <td><span style="font-size:.85rem">{{ $gasto->expense_date->format('d/m/Y') }}</span></td>
                    <td>
                        <span class="d-flex align-items-center gap-1">
                            <i class="bi {{ $gasto->category_icon }} text-muted"></i>
                            <span style="font-size:.85rem">{{ $gasto->category_label }}</span>
                        </span>
                    </td>
                    <td>{{ $gasto->description }}</td>
                    <td><span class="text-muted" style="font-size:.85rem">{{ $gasto->supplier ?? '—' }}</span></td>
                    <td>
                        <span class="badge
                            {{ $gasto->payment_method === 'efectivo' ? 'bg-success' : ($gasto->payment_method === 'tarjeta' ? 'bg-primary' : 'bg-info') }}
                            bg-opacity-10
                            {{ $gasto->payment_method === 'efectivo' ? 'text-success' : ($gasto->payment_method === 'tarjeta' ? 'text-primary' : 'text-info') }}">
                            {{ $gasto->payment_method_label }}
                        </span>
                    </td>
                    <td class="text-end fw-700">L {{ number_format($gasto->amount, 2) }}</td>
                    <td><span class="text-muted" style="font-size:.8rem">{{ $gasto->user->name }}</span></td>
                    <td class="text-end">
                        <a href="{{ route('gastos.edit', $gasto) }}" class="btn btn-sm btn-outline-secondary me-1">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('gastos.destroy', $gasto) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('¿Eliminar este gasto?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center py-5 text-muted">
                        <i class="bi bi-receipt fs-2 d-block mb-2"></i>
                        No hay gastos registrados con esos filtros.
                    </td>
                </tr>
                @endforelse
            </tbody>
            @if($expenses->count())
            <tfoot>
                <tr class="table-light">
                    <td colspan="6" class="text-end fw-600">Total en esta página:</td>
                    <td class="text-end fw-700">L {{ number_format($total, 2) }}</td>
                    <td colspan="2"></td>
                </tr>
            </tfoot>
            @endif
        </table>
    </div>

    @if($expenses->hasPages())
    <div class="card-footer">{{ $expenses->links() }}</div>
    @endif
</div>
@endsection
