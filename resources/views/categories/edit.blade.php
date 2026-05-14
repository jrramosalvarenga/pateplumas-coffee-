@extends('layouts.app')
@section('title','Editar Categoría')
@section('page-header')@endsection
@section('page-title','Editar: '.$categoria->name)
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('categorias.index') }}">Categorías</a></li>
    <li class="breadcrumb-item active">Editar</li>
@endsection
@section('page-actions')
    <a href="{{ route('categorias.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Volver</a>
@endsection

@section('content')
<div class="row justify-content-center">
<div class="col-md-6">
<form action="{{ route('categorias.update', $categoria) }}" method="POST">
@csrf @method('PUT')
<div class="card">
    <div class="card-header">Datos de la Categoría</div>
    <div class="card-body">
        <div class="mb-3">
            <label class="form-label">Nombre <span class="text-danger">*</span></label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $categoria->name) }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Descripción</label>
            <textarea name="description" class="form-control" rows="2">{{ old('description', $categoria->description) }}</textarea>
        </div>
        <div class="row g-3 mb-3">
            <div class="col-6">
                <label class="form-label">Icono Bootstrap</label>
                <input type="text" name="icon" class="form-control" value="{{ old('icon', $categoria->icon) }}" id="iconInput">
                <div class="mt-2 text-center">
                    <i id="iconPreview" class="{{ old('icon', $categoria->icon) }}" style="font-size:2rem;color:var(--coffee-warm)"></i>
                </div>
            </div>
            <div class="col-6">
                <label class="form-label">Color</label>
                <input type="color" name="color" class="form-control form-control-color"
                       value="{{ old('color', $categoria->color) }}">
            </div>
        </div>
        <div class="row g-3">
            <div class="col-6">
                <label class="form-label">Orden</label>
                <input type="number" name="sort_order" class="form-control" min="0" value="{{ old('sort_order', $categoria->sort_order) }}">
            </div>
            <div class="col-6 d-flex align-items-end">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="active" id="active" {{ $categoria->active ? 'checked' : '' }}>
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
</script>
@endpush
