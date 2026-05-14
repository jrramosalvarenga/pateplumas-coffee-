@extends('layouts.app')
@section('title','Editar Gasto')
@section('page-header')@endsection
@section('page-title','Editar Gasto')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('gastos.index') }}">Gastos</a></li>
    <li class="breadcrumb-item active">{{ $gasto->expense_number }}</li>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-lg-7">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('gastos.update', $gasto) }}" method="POST" id="expenseForm" novalidate>
                    @csrf @method('PUT')
                    @include('expenses._form', ['gasto' => $gasto])
                    <div id="categoryError" class="alert alert-danger py-2 mt-3" style="display:none">
                        <i class="bi bi-exclamation-circle me-1"></i>Selecciona una categoría.
                    </div>
                    <div class="d-flex gap-2 mt-3">
                        <button type="submit" class="btn btn-coffee flex-fill">
                            <i class="bi bi-save me-1"></i>Guardar Cambios
                        </button>
                        <a href="{{ route('gastos.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                    </div>
                </form>

@push('scripts')
<script>
document.getElementById('expenseForm').addEventListener('submit', function(e) {
    const selected = document.querySelector('input[name="category"]:checked');
    const errorBox = document.getElementById('categoryError');
    if (!selected) {
        e.preventDefault();
        errorBox.style.display = 'block';
        errorBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
    } else {
        errorBox.style.display = 'none';
    }
});
document.querySelectorAll('input[name="category"]').forEach(r => {
    r.addEventListener('change', () => {
        document.getElementById('categoryError').style.display = 'none';
    });
});
</script>
@endpush
            </div>
        </div>
    </div>
</div>
@endsection
