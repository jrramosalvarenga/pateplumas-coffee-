@extends('layouts.app')
@section('title','Productos')
@section('page-header')@endsection
@section('page-title','Productos')
@section('breadcrumb')
    <li class="breadcrumb-item active">Catálogo</li>
    <li class="breadcrumb-item active">Productos</li>
@endsection
@section('page-actions')
    <a href="{{ route('productos.create') }}" class="btn btn-coffee">
        <i class="bi bi-plus-lg me-1"></i>Nuevo Producto
    </a>
@endsection

@section('content')
<div class="card">
    <div class="card-body pb-0">
        <form class="row g-2 mb-3" method="GET">
            <div class="col-12 col-md-5">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control" placeholder="Buscar producto..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-6 col-md-3">
                <select name="category_id" class="form-select">
                    <option value="">Todas las categorías</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <select name="active" class="form-select">
                    <option value="">Todos</option>
                    <option value="1" {{ request('active') === '1' ? 'selected' : '' }}>Activos</option>
                    <option value="0" {{ request('active') === '0' ? 'selected' : '' }}>Inactivos</option>
                </select>
            </div>
            <div class="col-12 col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-coffee flex-fill">Filtrar</button>
                <a href="{{ route('productos.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-x-lg"></i>
                </a>
            </div>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th style="width:60px"></th>
                    <th>Nombre</th>
                    <th>Categoría</th>
                    <th>Precio Base</th>
                    <th>Presentaciones</th>
                    <th>Disponible</th>
                    <th>Estado</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                <tr>
                    <td>
                        <img src="{{ $product->image_url }}"
                             onerror="this.src='https://placehold.co/48x48/F5DEB3/8B4513?text=☕'"
                             class="rounded-2" style="width:48px;height:48px;object-fit:cover">
                    </td>
                    <td>
                        <div class="fw-600">{{ $product->name }}</div>
                        @if($product->description)
                        <small class="text-muted">{{ Str::limit($product->description, 50) }}</small>
                        @endif
                    </td>
                    <td>
                        <span class="badge rounded-pill" style="background:{{ $product->category->color }};color:#fff">
                            {{ $product->category->name }}
                        </span>
                    </td>
                    <td>L {{ number_format($product->base_price, 2) }}</td>
                    <td>
                        @php $ppCount = $product->productPresentations()->count(); @endphp
                        @if($ppCount > 0)
                            <span class="badge bg-info text-dark">{{ $ppCount }} presentaciones</span>
                        @else
                            <span class="text-muted small">—</span>
                        @endif
                    </td>
                    <td>
                        <div class="form-check form-switch">
                            <input class="form-check-input toggle-available" type="checkbox"
                                   data-id="{{ $product->id }}"
                                   {{ $product->available ? 'checked' : '' }}>
                        </div>
                    </td>
                    <td>
                        <span class="badge {{ $product->active ? 'bg-success' : 'bg-secondary' }}">
                            {{ $product->active ? 'Activo' : 'Inactivo' }}
                        </span>
                    </td>
                    <td class="text-end">
                        <a href="{{ route('productos.edit', $product) }}" class="btn btn-sm btn-outline-secondary me-1">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('productos.destroy', $product) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('¿Eliminar este producto?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center py-4 text-muted">No se encontraron productos.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($products->hasPages())
    <div class="card-footer d-flex justify-content-between align-items-center">
        <small class="text-muted">{{ $products->firstItem() }}–{{ $products->lastItem() }} de {{ $products->total() }}</small>
        {{ $products->links() }}
    </div>
    @endif
</div>
@endsection
