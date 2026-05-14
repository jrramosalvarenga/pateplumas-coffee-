@extends('layouts.app')
@section('title','Editar Producto')
@section('page-header')@endsection
@section('page-title','Editar: '.$producto->name)
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('productos.index') }}">Productos</a></li>
    <li class="breadcrumb-item active">Editar</li>
@endsection
@section('page-actions')
    <a href="{{ route('productos.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Volver</a>
@endsection

@section('content')
<form action="{{ route('productos.update', $producto) }}" method="POST" enctype="multipart/form-data">
@csrf @method('PUT')
<div class="row g-3">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">Información del Producto</div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label">Nombre <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $producto->name) }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Categoría <span class="text-danger">*</span></label>
                        <select name="category_id" class="form-select" required>
                            @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ $producto->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Descripción</label>
                        <textarea name="description" class="form-control" rows="3">{{ old('description', $producto->description) }}</textarea>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Precio Base (Q)</label>
                        <div class="input-group">
                            <span class="input-group-text">L</span>
                            <input type="number" name="base_price" class="form-control" step="0.01" min="0"
                                   value="{{ old('base_price', $producto->base_price) }}">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Orden</label>
                        <input type="number" name="sort_order" class="form-control" min="0" value="{{ old('sort_order', $producto->sort_order) }}">
                    </div>
                    <div class="col-md-4 d-flex flex-column justify-content-end">
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" type="checkbox" name="available" id="available" {{ $producto->available ? 'checked' : '' }}>
                            <label class="form-check-label" for="available">Disponible</label>
                        </div>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="active" id="active" {{ $producto->active ? 'checked' : '' }}>
                            <label class="form-check-label" for="active">Activo</label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header">Presentaciones y Precios</div>
            <div class="card-body">
                @php
                    $activePps = $producto->productPresentations->keyBy('presentation_id');
                @endphp
                @foreach($presentations as $pres)
                @php $pp = $activePps->get($pres->id); @endphp
                <div class="row g-2 align-items-center mb-2">
                    <div class="col-1">
                        <input type="checkbox" class="form-check-input pres-check" data-id="{{ $pres->id }}"
                               id="pres_{{ $pres->id }}" {{ $pp ? 'checked' : '' }}>
                    </div>
                    <div class="col-5">
                        <label class="form-check-label" for="pres_{{ $pres->id }}">
                            <strong>{{ $pres->name }}</strong>
                            @if($pres->size) <small class="text-muted">({{ $pres->size }} {{ $pres->unit }})</small> @endif
                        </label>
                        <input type="hidden" name="presentations[]" value="{{ $pres->id }}" class="pres-id-hidden" {{ $pp ? '' : 'disabled' }}>
                    </div>
                    <div class="col-5">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text">L</span>
                            <input type="number" class="form-control pres-price" name="presentation_prices[]"
                                   step="0.01" min="0" placeholder="0.00"
                                   value="{{ $pp ? $pp->price : '' }}" {{ $pp ? '' : 'disabled' }}>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">Imagen</div>
            <div class="card-body text-center">
                <div class="mb-3">
                    <img id="previewImg" src="{{ $producto->image_url }}"
                         onerror="this.src='https://placehold.co/200x200/F5DEB3/8B4513?text=☕'"
                         class="rounded-3" style="max-width:100%;max-height:200px;object-fit:cover">
                </div>
                <input type="file" name="image" id="imageInput" class="form-control" accept="image/*">
                <small class="text-muted">Dejar vacío para mantener la actual</small>
            </div>
        </div>
        <div class="d-grid gap-2 mt-3">
            <button type="submit" class="btn btn-coffee btn-lg">
                <i class="bi bi-check-lg me-2"></i>Guardar Cambios
            </button>
            <a href="{{ route('productos.index') }}" class="btn btn-outline-secondary">Cancelar</a>
        </div>
    </div>
</div>
</form>
@endsection

@push('scripts')
<script>
document.getElementById('imageInput').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = ev => { document.getElementById('previewImg').src = ev.target.result; };
    reader.readAsDataURL(file);
});
document.querySelectorAll('.pres-check').forEach(function(cb) {
    cb.addEventListener('change', function() {
        const row = this.closest('.row');
        row.querySelector('.pres-price').disabled = !this.checked;
        row.querySelector('.pres-id-hidden').disabled = !this.checked;
    });
});
</script>
@endpush
