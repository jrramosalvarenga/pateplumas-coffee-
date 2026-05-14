@extends('layouts.app')
@section('title','Clientes')
@section('page-header')@endsection
@section('page-title','Clientes')
@section('breadcrumb')
    <li class="breadcrumb-item active">Ventas</li>
    <li class="breadcrumb-item active">Clientes</li>
@endsection
@section('page-actions')
    <a href="{{ route('clientes.create') }}" class="btn btn-coffee">
        <i class="bi bi-plus-lg me-1"></i>Nuevo Cliente
    </a>
@endsection

@section('content')
<div class="card">
    <div class="card-body pb-0">
        <form class="row g-2 mb-3" method="GET">
            <div class="col-12 col-md-6">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control"
                           placeholder="Buscar por nombre o teléfono..."
                           value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-6 col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-coffee flex-fill">Buscar</button>
                <a href="{{ route('clientes.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-x-lg"></i>
                </a>
            </div>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Teléfono</th>
                    <th>Correo</th>
                    <th>NIT</th>
                    <th>Estado</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($customers as $customer)
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                                 style="width:36px;height:36px;background:var(--coffee-warm);color:#fff;font-weight:700;font-size:.8rem">
                                {{ strtoupper(substr($customer->name, 0, 2)) }}
                            </div>
                            <div>
                                <div class="fw-600">{{ $customer->name }}</div>
                                @if($customer->address)
                                <small class="text-muted">{{ Str::limit($customer->address, 40) }}</small>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td>{{ $customer->phone ?? '—' }}</td>
                    <td>{{ $customer->email ?? '—' }}</td>
                    <td>{{ $customer->nit ?? '—' }}</td>
                    <td>
                        <span class="badge {{ $customer->active ? 'bg-success' : 'bg-secondary' }}">
                            {{ $customer->active ? 'Activo' : 'Inactivo' }}
                        </span>
                    </td>
                    <td class="text-end">
                        <a href="{{ route('clientes.edit', $customer) }}" class="btn btn-sm btn-outline-secondary me-1">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('clientes.destroy', $customer) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('¿Eliminar este cliente?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-4 text-muted">No se encontraron clientes.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($customers->hasPages())
    <div class="card-footer d-flex justify-content-between align-items-center">
        <small class="text-muted">{{ $customers->firstItem() }}–{{ $customers->lastItem() }} de {{ $customers->total() }}</small>
        {{ $customers->links() }}
    </div>
    @endif
</div>
@endsection
