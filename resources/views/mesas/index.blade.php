@extends('layouts.app')
@section('title','Mesas')
@section('page-header')@endsection
@section('page-title','Mesas')
@section('breadcrumb')
    <li class="breadcrumb-item active">Operaciones</li>
    <li class="breadcrumb-item active">Mesas</li>
@endsection
@section('page-actions')
    <a href="{{ route('mesas.create') }}" class="btn btn-coffee">
        <i class="bi bi-plus-lg me-1"></i>Nueva Mesa
    </a>
@endsection

@section('content')
<div class="row g-3">
    @forelse($mesas as $mesa)
    <div class="col-6 col-md-4 col-lg-3">
        <div class="card h-100" style="border-color:{{ $mesa->estado === 'disponible' ? '#198754' : ($mesa->estado === 'ocupada' ? '#dc3545' : '#ffc107') }};border-width:2px">
            <div class="card-body text-center py-3">
                <div class="mb-2" style="font-size:2.5rem">
                    <i class="bi bi-layout-three-columns" style="color:{{ $mesa->estado === 'disponible' ? '#198754' : ($mesa->estado === 'ocupada' ? '#dc3545' : '#ffc107') }}"></i>
                </div>
                <h5 class="card-title mb-1">Mesa {{ $mesa->numero }}</h5>
                @if($mesa->nombre)
                <div class="text-muted small mb-1">{{ $mesa->nombre }}</div>
                @endif
                <div class="text-muted small mb-2">
                    <i class="bi bi-people me-1"></i>Cap. {{ $mesa->capacidad ?? '—' }}
                </div>
                <span class="badge rounded-pill
                    {{ $mesa->estado === 'disponible' ? 'bg-success' : ($mesa->estado === 'ocupada' ? 'bg-danger' : 'bg-warning text-dark') }}
                    mb-2">
                    {{ ucfirst($mesa->estado) }}
                </span>

                @if($mesa->activeOrder)
                <div class="mt-2">
                    <a href="{{ route('ordenes.show', $mesa->activeOrder) }}" class="btn btn-sm btn-outline-danger w-100">
                        <i class="bi bi-receipt me-1"></i>{{ $mesa->activeOrder->order_number }}
                    </a>
                </div>
                @elseif($mesa->estado === 'ocupada')
                <div class="mt-2">
                    <form action="{{ route('mesas.release', $mesa) }}" method="POST">
                        @csrf
                        <button class="btn btn-sm btn-warning w-100" onclick="return confirm('¿Liberar mesa {{ $mesa->numero }}?')">
                            <i class="bi bi-unlock me-1"></i>Liberar Mesa
                        </button>
                    </form>
                </div>
                @endif
            </div>
            <div class="card-footer bg-transparent d-flex gap-1 justify-content-center py-2">
                <a href="{{ route('mesas.edit', $mesa) }}" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-pencil"></i>
                </a>
                @if(!$mesa->activeOrder)
                <form action="{{ route('mesas.destroy', $mesa) }}" method="POST"
                      onsubmit="return confirm('¿Eliminar mesa {{ $mesa->numero }}?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                </form>
                @endif
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="bi bi-layout-three-columns" style="font-size:3rem;color:var(--coffee-warm);opacity:.4"></i>
                <p class="mt-3 text-muted">No hay mesas registradas.</p>
                <a href="{{ route('mesas.create') }}" class="btn btn-coffee">
                    <i class="bi bi-plus-lg me-1"></i>Agregar Mesa
                </a>
            </div>
        </div>
    </div>
    @endforelse
</div>

@if(count($mesas) > 0)
<div class="mt-3 d-flex gap-3 flex-wrap">
    <span><span class="badge bg-success">Disponible</span></span>
    <span><span class="badge bg-danger">Ocupada</span></span>
    <span><span class="badge bg-warning text-dark">Reservada</span></span>
</div>
@endif
@endsection
