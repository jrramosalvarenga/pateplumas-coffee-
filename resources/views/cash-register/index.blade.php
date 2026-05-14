@extends('layouts.app')
@section('title','Caja')
@section('page-header')@endsection
@section('page-title','Gestión de Caja')
@section('breadcrumb')
    <li class="breadcrumb-item active">Operaciones</li>
    <li class="breadcrumb-item active">Caja</li>
@endsection
@section('page-actions')
    <a href="{{ route('caja.history') }}" class="btn btn-outline-secondary">
        <i class="bi bi-clock-history me-1"></i>Historial
    </a>
@endsection

@section('content')
@if($openCashRegister)
{{-- CAJA ABIERTA --}}
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-card" style="border-left: 4px solid #2E7D32">
            <div class="d-flex align-items-center gap-3 mb-2">
                <div class="stat-icon" style="background:#E8F5E9"><i class="bi bi-cash-register" style="color:#2E7D32;font-size:1.5rem"></i></div>
                <div>
                    <div class="stat-value text-success">ABIERTA</div>
                    <div class="stat-label">Caja en sesión</div>
                </div>
            </div>
            <hr>
            <dl class="row mb-0" style="font-size:.875rem">
                <dt class="col-6">Cajero:</dt><dd class="col-6">{{ $openCashRegister->user->name }}</dd>
                <dt class="col-6">Apertura:</dt><dd class="col-6">{{ $openCashRegister->opened_at->format('h:i A') }}</dd>
                <dt class="col-6">Fondo:</dt><dd class="col-6 fw-600">L {{ number_format($openCashRegister->opening_amount, 2) }}</dd>
            </dl>
        </div>
    </div>

    @if($todaySummary)
    @foreach($todaySummary as $summary)
    <div class="col-md-2">
        <div class="stat-card text-center">
            <div class="stat-label mb-1">{{ ucfirst($summary->payment_method) }}</div>
            <div class="stat-value" style="font-size:1.2rem">L {{ number_format($summary->total, 2) }}</div>
            <div style="font-size:.75rem;color:#888">{{ $summary->count }} facturas</div>
        </div>
    </div>
    @endforeach
    @endif
</div>

{{-- CERRAR CAJA --}}
<div class="row justify-content-center">
<div class="col-md-6">
<div class="card" style="border:2px solid #dc3545">
    <div class="card-header" style="background:#FFEBEE;color:#C62828">
        <i class="bi bi-lock me-2"></i>Cerrar Caja
    </div>
    <div class="card-body">
        <div class="alert alert-warning py-2">
            <i class="bi bi-exclamation-triangle me-1"></i>
            Asegúrate de contar físicamente el dinero antes de cerrar.
        </div>
        <form action="{{ route('caja.close') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-600">Monto Contado en Caja (Q)</label>
                <div class="input-group input-group-lg">
                    <span class="input-group-text">L</span>
                    <input type="number" name="closing_amount" class="form-control" step="0.01" min="0" required>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Notas del cierre</label>
                <textarea name="closing_notes" class="form-control" rows="2" placeholder="Observaciones..."></textarea>
            </div>
            <button type="submit" class="btn btn-danger w-100" onclick="return confirm('¿Confirmar cierre de caja?')">
                <i class="bi bi-lock me-2"></i>Confirmar Cierre de Caja
            </button>
        </form>
    </div>
</div>
</div>
</div>

@else
{{-- CAJA CERRADA - APERTURA --}}
<div class="row justify-content-center">
<div class="col-md-5">
<div class="card" style="border:2px solid #2E7D32">
    <div class="card-header" style="background:#E8F5E9;color:#1B5E20">
        <i class="bi bi-unlock me-2"></i>Apertura de Caja
    </div>
    <div class="card-body">
        <div class="text-center mb-4 py-3">
            <i class="bi bi-cash-register" style="font-size:3rem;color:var(--coffee-warm)"></i>
            <h5 class="mt-2">Iniciar Turno</h5>
            <p class="text-muted small">{{ now()->format('l, d \d\e F Y · h:i A') }}</p>
        </div>
        <form action="{{ route('caja.open') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-600">Fondo de Apertura (Q) <span class="text-danger">*</span></label>
                <div class="input-group input-group-lg">
                    <span class="input-group-text">L</span>
                    <input type="number" name="opening_amount" class="form-control" step="0.01" min="0"
                           value="0.00" required autofocus>
                </div>
                <small class="text-muted">Dinero en efectivo disponible al iniciar el turno</small>
            </div>
            <div class="mb-3">
                <label class="form-label">Notas</label>
                <textarea name="opening_notes" class="form-control" rows="2" placeholder="Observaciones..."></textarea>
            </div>
            <button type="submit" class="btn btn-success w-100 btn-lg">
                <i class="bi bi-unlock me-2"></i>Abrir Caja
            </button>
        </form>
    </div>
</div>
</div>
</div>
@endif
@endsection
