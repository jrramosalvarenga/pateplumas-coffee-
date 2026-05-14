@extends('layouts.app')
@section('title','Editar Mesa '.$mesa->numero)
@section('page-header')@endsection
@section('page-title','Editar Mesa '.$mesa->numero)
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('mesas.index') }}">Mesas</a></li>
    <li class="breadcrumb-item active">Editar</li>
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
                <form action="{{ route('mesas.update', $mesa) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Número / Identificador <span class="text-danger">*</span></label>
                        <input type="text" name="numero" class="form-control"
                               value="{{ old('numero', $mesa->numero) }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nombre / Descripción</label>
                        <input type="text" name="nombre" class="form-control"
                               value="{{ old('nombre', $mesa->nombre) }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Capacidad (personas)</label>
                        <input type="number" name="capacidad" class="form-control" min="1" max="20"
                               value="{{ old('capacidad', $mesa->capacidad) }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Estado</label>
                        <select name="estado" class="form-select">
                            <option value="disponible" {{ $mesa->estado === 'disponible' ? 'selected' : '' }}>Disponible</option>
                            <option value="ocupada"    {{ $mesa->estado === 'ocupada'    ? 'selected' : '' }}>Ocupada</option>
                            <option value="reservada"  {{ $mesa->estado === 'reservada'  ? 'selected' : '' }}>Reservada</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="active" id="active"
                                   {{ $mesa->active ? 'checked' : '' }}>
                            <label class="form-check-label" for="active">Mesa activa</label>
                        </div>
                    </div>
                    <div class="d-grid gap-2 mt-4">
                        <button type="submit" class="btn btn-coffee">
                            <i class="bi bi-check-lg me-2"></i>Actualizar Mesa
                        </button>
                        <a href="{{ route('mesas.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
