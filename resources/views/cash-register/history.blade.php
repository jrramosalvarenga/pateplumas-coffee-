@extends('layouts.app')
@section('title','Historial de Caja')
@section('page-header')@endsection
@section('page-title','Historial de Caja')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('caja.index') }}">Caja</a></li>
    <li class="breadcrumb-item active">Historial</li>
@endsection
@section('page-actions')
    <a href="{{ route('caja.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Volver</a>
@endsection

@section('content')
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Cajero</th>
                    <th>Apertura</th>
                    <th>Cierre</th>
                    <th>Fondo</th>
                    <th>Cierre Real</th>
                    <th>Esperado</th>
                    <th>Diferencia</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                @forelse($registers as $reg)
                <tr>
                    <td>{{ $reg->user->name }}</td>
                    <td><small>{{ $reg->opened_at->format('d/m/Y h:i A') }}</small></td>
                    <td><small>{{ $reg->closed_at?->format('d/m/Y h:i A') ?? '—' }}</small></td>
                    <td>L {{ number_format($reg->opening_amount, 2) }}</td>
                    <td>{{ $reg->closing_amount ? 'L '.number_format($reg->closing_amount,2) : '—' }}</td>
                    <td>{{ $reg->expected_amount ? 'L '.number_format($reg->expected_amount,2) : '—' }}</td>
                    <td>
                        @if($reg->difference !== null)
                            <span class="{{ $reg->difference >= 0 ? 'text-success' : 'text-danger' }} fw-600">
                                {{ $reg->difference >= 0 ? '+' : '' }}L {{ number_format($reg->difference, 2) }}
                            </span>
                        @else —
                        @endif
                    </td>
                    <td>
                        <span class="badge {{ $reg->status === 'open' ? 'bg-success' : 'bg-secondary' }}">
                            {{ $reg->status === 'open' ? 'Abierta' : 'Cerrada' }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center py-4 text-muted">No hay registros de caja.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($registers->hasPages())
    <div class="card-footer">{{ $registers->links() }}</div>
    @endif
</div>
@endsection
