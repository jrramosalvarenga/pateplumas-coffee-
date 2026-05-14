@extends('layouts.app')
@section('title','Nueva Categoría')
@section('page-header')@endsection
@section('page-title','Nueva Categoría')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('categorias.index') }}">Categorías</a></li>
    <li class="breadcrumb-item active">Nueva</li>
@endsection
@section('page-actions')
    <a href="{{ route('categorias.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Volver</a>
@endsection

@section('content')
<div class="row justify-content-center">
<div class="col-md-6">
<form action="{{ route('categorias.store') }}" method="POST">
@csrf
<div class="card">
    <div class="card-header">Datos de la Categoría</div>
    <div class="card-body">
        <div class="mb-3">
            <label class="form-label">Nombre <span class="text-danger">*</span></label>
            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required
                   placeholder="Ej: Bebidas Frías">
        </div>
        <div class="mb-3">
            <label class="form-label">Descripción</label>
            <textarea name="description" class="form-control" rows="2">{{ old('description') }}</textarea>
        </div>
        <div class="row g-3 mb-3">
            <div class="col-6">
                <label class="form-label">Icono Bootstrap <small class="text-muted">(bi-xxx)</small></label>
                <input type="text" name="icon" class="form-control" value="{{ old('icon', 'bi bi-grid') }}"
                       placeholder="bi bi-cup-straw" id="iconInput">
                <div class="mt-2 text-center">
                    <i id="iconPreview" class="{{ old('icon', 'bi bi-grid') }}" style="font-size:2rem;color:var(--coffee-warm)"></i>
                </div>
            </div>
            <div class="col-6">
                <label class="form-label">Color</label>
                <div class="d-flex gap-2 align-items-center">
                    <input type="color" name="color" class="form-control form-control-color" value="{{ old('color', '#8B4513') }}" style="width:60px">
                    <div class="row g-1 flex-fill">
                        @foreach(['#8B4513','#2E86AB','#E84855','#3BB273','#F4C430','#A020F0','#FF6B35','#1A535C'] as $c)
                        <div class="col-3">
                            <div class="rounded cursor-pointer color-swatch" data-color="{{ $c }}"
                                 style="width:100%;aspect-ratio:1;background:{{ $c }};cursor:pointer;border-radius:4px;border:2px solid transparent"></div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        <div class="row g-3 mb-3">
            <div class="col-6">
                <label class="form-label">Orden</label>
                <input type="number" name="sort_order" class="form-control" min="0" value="{{ old('sort_order', 0) }}">
            </div>
            <div class="col-6 d-flex align-items-end">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="active" id="active" checked>
                    <label class="form-check-label" for="active">Activa</label>
                </div>
            </div>
        </div>
    </div>
    <div class="card-footer d-flex gap-2">
        <button type="submit" class="btn btn-coffee"><i class="bi bi-check-lg me-1"></i>Guardar</button>
        <a href="{{ route('categorias.index') }}" class="btn btn-outline-secondary">Cancelar</a>
    </div>
</div>
</form>
</div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('iconInput').addEventListener('input', function() {
    document.getElementById('iconPreview').className = this.value;
});
document.querySelectorAll('.color-swatch').forEach(function(el) {
    el.addEventListener('click', function() {
        document.querySelector('input[name=color]').value = this.dataset.color;
        document.querySelectorAll('.color-swatch').forEach(s => s.style.border = '2px solid transparent');
        this.style.border = '2px solid #2C1810';
    });
});
</script>
@endpush
