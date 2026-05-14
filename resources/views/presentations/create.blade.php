@extends('layouts.app')
@section('title','Nueva Presentación')
@section('page-header')@endsection
@section('page-title','Nueva Presentación')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('presentaciones.index') }}">Presentaciones</a></li>
    <li class="breadcrumb-item active">Nueva</li>
@endsection
@section('page-actions')
    <a href="{{ route('presentaciones.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Volver</a>
@endsection
@section('content')
<div class="row justify-content-center"><div class="col-md-5">
<form action="{{ route('presentaciones.store') }}" method="POST">
@csrf
<div class="card">
    <div class="card-header">Datos de la Presentación</div>
    <div class="card-body">
        <div class="mb-3">
            <label class="form-label">Nombre <span class="text-danger">*</span></label>
            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required placeholder="Ej: 8 onzas">
        </div>
        <div class="row g-3 mb-3">
            <div class="col-6">
                <label class="form-label">Tamaño</label>
                <input type="text" name="size" class="form-control" value="{{ old('size') }}" placeholder="8">
            </div>
            <div class="col-6">
                <label class="form-label">Unidad</label>
                <input type="text" name="unit" class="form-control" value="{{ old('unit') }}" placeholder="onzas">
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label">Descripción</label>
            <textarea name="description" class="form-control" rows="2">{{ old('description') }}</textarea>
        </div>
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" name="active" id="active" checked>
            <label class="form-check-label" for="active">Activa</label>
        </div>
    </div>
    <div class="card-footer d-flex gap-2">
        <button type="submit" class="btn btn-coffee"><i class="bi bi-check-lg me-1"></i>Guardar</button>
        <a href="{{ route('presentaciones.index') }}" class="btn btn-outline-secondary">Cancelar</a>
    </div>
</div>
</form>
</div></div>
@endsection
