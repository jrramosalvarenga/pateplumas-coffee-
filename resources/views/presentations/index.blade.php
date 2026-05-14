@extends('layouts.app')
@section('title','Presentaciones')
@section('page-header')@endsection
@section('page-title','Presentaciones')
@section('breadcrumb')
    <li class="breadcrumb-item active">Catálogo</li>
    <li class="breadcrumb-item active">Presentaciones</li>
@endsection
@section('page-actions')
    <a href="{{ route('presentaciones.create') }}" class="btn btn-coffee"><i class="bi bi-plus-lg me-1"></i>Nueva Presentación</a>
@endsection

@section('content')
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Tamaño</th>
                    <th>Unidad</th>
                    <th>Descripción</th>
                    <th>Estado</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($presentations as $p)
                <tr>
                    <td class="fw-600">{{ $p->name }}</td>
                    <td>{{ $p->size ?? '—' }}</td>
                    <td>{{ $p->unit ?? '—' }}</td>
                    <td class="text-muted small">{{ $p->description ?? '—' }}</td>
                    <td><span class="badge {{ $p->active ? 'bg-success' : 'bg-secondary' }}">{{ $p->active ? 'Activa' : 'Inactiva' }}</span></td>
                    <td class="text-end">
                        <a href="{{ route('presentaciones.edit', $p) }}" class="btn btn-sm btn-outline-secondary me-1">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('presentaciones.destroy', $p) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('¿Eliminar?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-4 text-muted">No hay presentaciones. <a href="{{ route('presentaciones.create') }}">Crear primera</a></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
