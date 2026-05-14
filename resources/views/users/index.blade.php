@extends('layouts.app')
@section('title','Usuarios')
@section('page-header')@endsection
@section('page-title','Usuarios y Seguridad')
@section('breadcrumb')
    <li class="breadcrumb-item active">Administración</li>
    <li class="breadcrumb-item active">Usuarios</li>
@endsection
@section('page-actions')
    <a href="{{ route('usuarios.create') }}" class="btn btn-coffee"><i class="bi bi-plus-lg me-1"></i>Nuevo Usuario</a>
@endsection

@section('content')
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Avatar</th>
                    <th>Nombre</th>
                    <th>Correo</th>
                    <th>Teléfono</th>
                    <th>Rol</th>
                    <th>Estado</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <td>
                        <div class="rounded-circle d-flex align-items-center justify-content-center"
                             style="width:38px;height:38px;background:var(--coffee-warm);color:#fff;font-weight:700">
                            {{ strtoupper(substr($user->name,0,2)) }}
                        </div>
                    </td>
                    <td class="fw-600">
                        {{ $user->name }}
                        @if($user->id === auth()->id())
                        <span class="badge bg-primary ms-1" style="font-size:.65rem">Tú</span>
                        @endif
                    </td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->phone ?? '—' }}</td>
                    <td>
                        @if($user->role)
                        <span class="badge" style="background:var(--coffee-warm)">{{ $user->role->name }}</span>
                        @else
                        <span class="text-muted small">Sin rol</span>
                        @endif
                    </td>
                    <td>
                        <span class="badge {{ $user->active ? 'bg-success' : 'bg-secondary' }}">
                            {{ $user->active ? 'Activo' : 'Inactivo' }}
                        </span>
                    </td>
                    <td class="text-end">
                        <a href="{{ route('usuarios.edit', $user) }}" class="btn btn-sm btn-outline-secondary me-1">
                            <i class="bi bi-pencil"></i>
                        </a>
                        @if($user->id !== auth()->id())
                        <form action="{{ route('usuarios.destroy', $user) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('¿Eliminar este usuario?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-4 text-muted">No hay usuarios registrados.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
