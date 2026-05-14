@extends('layouts.app')
@section('title','Nueva Mesa')
@section('page-header')@endsection
@section('page-title','Nueva Mesa')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('mesas.index') }}">Mesas</a></li>
    <li class="breadcrumb-item active">Nueva</li>
@endsection
@section('page-actions')
    <a href="{{ route('mesas.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Volver
    </a>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">Datos de la Mesa</div>
            <div class="card-body">
                <form action="{{ route('mesas.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Número / Identificador <span class="text-danger">*</span></label>
                        <input type="text" name="numero" class="form-control" value="{{ old('numero') }}"
                               placeholder="Ej: 1, A1, Terraza-1" required>
                        <div class="form-text">Identificador único de la mesa.</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nombre / Descripción</label>
                        <input type="text" name="nombre" class="form-control" value="{{ old('nombre') }}"
                               placeholder="Ej: Ventana, Jardín, VIP...">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Capacidad (personas)</label>
                        <input type="number" name="capacidad" class="form-control" min="1" max="20"
                               value="{{ old('capacidad', 4) }}">
                    </div>
                    <div class="d-grid gap-2 mt-4">
                        <button type="submit" class="btn btn-coffee">
                            <i class="bi bi-check-lg me-2"></i>Guardar Mesa
                        </button>
                        <a href="{{ route('mesas.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
