@php $editing = isset($gasto); @endphp

<div class="row g-3">
    {{-- Categoría --}}
    <div class="col-12">
        <label class="form-label fw-600">Categoría <span class="text-danger">*</span></label>
        <div class="row g-2">
            @foreach(\App\Models\Expense::$categories as $val => $label)
            <div class="col-6 col-md-4">
                <input type="radio" class="btn-check" name="category" id="cat_{{ $val }}"
                       value="{{ $val }}"
                       {{ old('category', $editing ? $gasto->category : '') === $val ? 'checked' : '' }}>
                <label class="btn btn-outline-secondary w-100 text-start" for="cat_{{ $val }}" style="font-size:.85rem">
                    <i class="bi {{ \App\Models\Expense::$categoryIcons[$val] ?? 'bi-tag' }} me-1"></i>
                    {{ $label }}
                </label>
            </div>
            @endforeach
        </div>
        @error('category')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>

    {{-- Descripción --}}
    <div class="col-12">
        <label class="form-label fw-600">Descripción <span class="text-danger">*</span></label>
        <input type="text" name="description" class="form-control @error('description') is-invalid @enderror"
               placeholder="Ej: Compra de insumos para la semana"
               value="{{ old('description', $editing ? $gasto->description : '') }}">
        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    {{-- Proveedor / Empresa --}}
    <div class="col-12 col-md-6">
        <label class="form-label fw-600">Proveedor / Empresa</label>
        <input type="text" name="supplier" class="form-control @error('supplier') is-invalid @enderror"
               placeholder="Ej: Supermercado La Colonia"
               value="{{ old('supplier', $editing ? $gasto->supplier : '') }}">
        @error('supplier')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    {{-- No. de recibo --}}
    <div class="col-12 col-md-6">
        <label class="form-label fw-600">Nro. de Recibo / Referencia</label>
        <input type="text" name="receipt_number" class="form-control @error('receipt_number') is-invalid @enderror"
               placeholder="Opcional"
               value="{{ old('receipt_number', $editing ? $gasto->receipt_number : '') }}">
        @error('receipt_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    {{-- Monto --}}
    <div class="col-12 col-md-4">
        <label class="form-label fw-600">Monto (L) <span class="text-danger">*</span></label>
        <div class="input-group">
            <span class="input-group-text">L</span>
            <input type="number" name="amount" class="form-control @error('amount') is-invalid @enderror"
                   step="0.01" min="0.01" placeholder="0.00"
                   value="{{ old('amount', $editing ? $gasto->amount : '') }}">
        </div>
        @error('amount')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>

    {{-- Método de pago --}}
    <div class="col-12 col-md-4">
        <label class="form-label fw-600">Método de Pago <span class="text-danger">*</span></label>
        <select name="payment_method" class="form-select @error('payment_method') is-invalid @enderror">
            @foreach(\App\Models\Expense::$paymentMethods as $val => $label)
                <option value="{{ $val }}" {{ old('payment_method', $editing ? $gasto->payment_method : 'efectivo') === $val ? 'selected' : '' }}>
                    {{ $label }}
                </option>
            @endforeach
        </select>
        @error('payment_method')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    {{-- Fecha --}}
    <div class="col-12 col-md-4">
        <label class="form-label fw-600">Fecha del Gasto <span class="text-danger">*</span></label>
        <input type="date" name="expense_date" class="form-control @error('expense_date') is-invalid @enderror"
               value="{{ old('expense_date', $editing ? $gasto->expense_date->format('Y-m-d') : now()->format('Y-m-d')) }}">
        @error('expense_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    {{-- Notas --}}
    <div class="col-12">
        <label class="form-label fw-600">Notas adicionales</label>
        <textarea name="notes" class="form-control" rows="2"
                  placeholder="Observaciones opcionales...">{{ old('notes', $editing ? $gasto->notes : '') }}</textarea>
    </div>
</div>
