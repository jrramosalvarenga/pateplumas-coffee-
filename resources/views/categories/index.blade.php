@extends('layouts.app')
@section('title','Categorías')
@section('page-header')@endsection
@section('page-title','Categorías')
@section('breadcrumb')
    <li class="breadcrumb-item active">Catálogo</li>
    <li class="breadcrumb-item active">Categorías</li>
@endsection
@section('page-actions')
    <a href="{{ route('categorias.create') }}" class="btn btn-coffee"><i class="bi bi-plus-lg me-1"></i>Nueva Categoría</a>
@endsection

@section('content')
<div class="row g-3">
    @forelse($categories as $cat)
    <div class="col-6 col-md-3 col-lg-2">
        <div class="card text-center h-100 position-relative">
            <div class="card-body py-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto mb-2"
                     style="width:52px;height:52px;background:{{ $cat->color }}20;border:2px solid {{ $cat->color }}">
                    <i class="{{ $cat->icon ?: 'bi bi-grid' }}" style="font-size:1.4rem;color:{{ $cat->color }}"></i>
                </div>
                <div class="fw-600" style="font-size:.9rem">{{ $cat->name }}</div>
                <div class="text-muted" style="font-size:.75rem">{{ $cat->products_count }} productos</div>
                <div class="mt-2">
                    <span class="badge {{ $cat->active ? 'bg-success' : 'bg-secondary' }}" style="font-size:.7rem">
                        {{ $cat->active ? 'Activa' : 'Inactiva' }}
                    </span>
                </div>
            </div>
            <div class="card-footer p-1 d-flex gap-1 justify-content-center">
                <a href="{{ route('categorias.edit', $cat) }}" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-pencil"></i>
                </a>
                @if($cat->products_count == 0)
                <form action="{{ route('categorias.destroy', $cat) }}" method="POST"
                      onsubmit="return confirm('¿Eliminar esta categoría?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                </form>
                @endif
            </div>
        </div>
    </div>
    @empty
    <div class="col-12 text-center py-5 text-muted">
        <i class="bi bi-tags fs-2 d-block mb-2"></i>No hay categorías. <a href="{{ route('categorias.create') }}">Crear primera categoría</a>
    </div>
    @endforelse
</div>
@endsection
