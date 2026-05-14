@extends('layouts.app')
@section('title','Nuevo Producto')
@section('page-header')@endsection
@section('page-title','Nuevo Producto')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('productos.index') }}">Productos</a></li>
    <li class="breadcrumb-item active">Nuevo</li>
@endsection
@section('page-actions')
    <a href="{{ route('productos.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Volver</a>
@endsection

@section('content')
<form action="{{ route('productos.store') }}" method="POST" enctype="multipart/form-data">
@csrf
<div class="row g-3">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">Información del Producto</div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label">Nombre del Producto <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Categoría <span class="text-danger">*</span></label>
                        <select name="category_id" class="form-select" required>
                            <option value="">Seleccionar...</option>
                            @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Descripción</label>
                        <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Precio Base (Q) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">L</span>
                            <input type="number" name="base_price" class="form-control" step="0.01" min="0"
                                   value="{{ old('base_price', 0) }}" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Orden</label>
                        <input type="number" name="sort_order" class="form-control" min="0" value="{{ old('sort_order', 0) }}">
                    </div>
                    <div class="col-md-4 d-flex flex-column justify-content-end">
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" type="checkbox" name="available" id="available" checked>
                            <label class="form-check-label" for="available">Disponible para vender</label>
                        </div>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="active" id="active" checked>
                            <label class="form-check-label" for="active">Activo</label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Presentaciones --}}
        <div class="card mt-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Presentaciones y Precios</span>
                <small class="text-muted">Si no tiene presentaciones, se usa el precio base</small>
            </div>
            <div class="card-body" id="presentationsContainer">
                @foreach($presentations as $pres)
                <div class="row g-2 align-items-center mb-2">
                    <div class="col-1">
                        <input type="checkbox" class="form-check-input pres-check" data-id="{{ $pres->id }}" id="pres_{{ $pres->id }}">
                    </div>
                    <div class="col-5">
                        <label class="form-check-label" for="pres_{{ $pres->id }}">
                            <strong>{{ $pres->name }}</strong>
                            @if($pres->size) <small class="text-muted">({{ $pres->size }} {{ $pres->unit }})</small> @endif
                        </label>
                        <input type="hidden" name="presentations[]" value="{{ $pres->id }}" class="pres-id-hidden" disabled>
                    </div>
                    <div class="col-5">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text">L</span>
                            <input type="number" class="form-control pres-price" name="presentation_prices[]"
                                   step="0.01" min="0" placeholder="0.00" disabled>
                        </div>
                    </div>
                </div>
                @endforeach
                @if($presentations->isEmpty())
                <p class="text-muted small">No hay presentaciones registradas. <a href="{{ route('presentaciones.create') }}">Agregar presentación</a></p>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-4">
        {{-- Imagen --}}
        <div class="card">
            <div class="card-header">Imagen del Producto</div>
            <div class="card-body text-center">
                <div id="imagePreview" class="mb-3 p-3 rounded-3" style="background:#FAF5EF;min-height:160px;display:flex;align-items:center;justify-content:center">
                    <div id="placeholderIcon">
                        <i class="bi bi-image" style="font-size:3rem;color:var(--coffee-warm);opacity:.4"></i>
                        <div class="small text-muted mt-1">Sin imagen</div>
                    </div>
                    <img id="previewImg" style="max-width:100%;max-height:200px;border-radius:8px;display:none">
                </div>
                <input type="file" name="image" id="imageInput" class="form-control" accept="image/*">
                <small class="text-muted">JPG, PNG — Máx. 2MB</small>
            </div>
        </div>

        {{-- Submit --}}
        <div class="d-grid gap-2 mt-3">
            <button type="submit" class="btn btn-coffee btn-lg">
                <i class="bi bi-check-lg me-2"></i>Guardar Producto
            </button>
            <a href="{{ route('productos.index') }}" class="btn btn-outline-secondary">Cancelar</a>
        </div>
    </div>
</div>
</form>
@endsection

@push('scripts')
<script>
// Image preview
document.getElementById('imageInput').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = function(ev) {
        document.getElementById('placeholderIcon').style.display = 'none';
        const img = document.getElementById('previewImg');
        img.src = ev.target.result;
        img.style.display = 'block';
    };
    reader.readAsDataURL(file);
});

// Presentations checkboxes → enable/disable price inputs
document.querySelectorAll('.pres-check').forEach(function(cb) {
    cb.addEventListener('change', function() {
        const row = this.closest('.row');
        const priceInput = row.querySelector('.pres-price');
        const idHidden = row.querySelector('.pres-id-hidden');
        priceInput.disabled = !this.checked;
        idHidden.disabled = !this.checked;
    });
});
</script>
@endpush
