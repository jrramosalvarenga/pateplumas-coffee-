@extends('layouts.app')
@section('title','Punto de Venta')

@push('styles')
<style>
.pos-layout { display: flex; height: calc(100vh - var(--navbar-height)); overflow: hidden; }
.pos-products { flex: 1; overflow-y: auto; background: var(--bg-main); }
.pos-cart { width: 380px; min-width: 340px; background: #fff; border-left: 1px solid var(--border-c);
    display: flex; flex-direction: column; }
.pos-header { padding: .75rem 1rem; background: var(--coffee-dark); color: #fff;
    display: flex; align-items: center; gap: .5rem; }
.cat-tabs { display: flex; gap: .5rem; padding: .75rem 1rem; overflow-x: auto;
    background: #fff; border-bottom: 1px solid var(--border-c); }
.cat-tabs::-webkit-scrollbar { height: 3px; }
.cat-tab {
    padding: .35rem .85rem; border-radius: 20px; cursor: pointer; white-space: nowrap;
    border: 2px solid var(--border-c); background: #fff; font-size: .8rem; font-weight: 500;
    transition: all .2s; color: #5a4030;
}
.cat-tab:hover { border-color: var(--coffee-warm); color: var(--coffee-warm); }
.cat-tab.active { background: var(--coffee-warm); color: #fff; border-color: var(--coffee-warm); }
.product-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(130px, 1fr)); gap: .75rem; padding: 1rem; }
.pos-product-card {
    background: #fff; border-radius: 10px; border: 2px solid var(--border-c);
    cursor: pointer; transition: all .2s; overflow: hidden;
}
.pos-product-card:hover { border-color: var(--coffee-warm); transform: translateY(-2px); box-shadow: 0 4px 12px rgba(139,69,19,.15); }
.pos-product-card img { width: 100%; aspect-ratio: 1; object-fit: cover; }
.pos-product-card .prod-info { padding: .5rem; }
.pos-product-card .prod-name { font-size: .8rem; font-weight: 600; color: #2C1810; line-height: 1.2; }
.pos-product-card .prod-price { font-size: .85rem; font-weight: 700; color: var(--coffee-warm); }

/* Cart */
.cart-header { padding: .75rem 1rem; border-bottom: 1px solid var(--border-c); }
.cart-items { flex: 1; overflow-y: auto; padding: .5rem; }
.cart-item { display: flex; align-items: center; gap: .5rem; padding: .5rem;
    border-radius: 8px; border: 1px solid var(--border-c); margin-bottom: .4rem;
    background: #FAFAFA; }
.cart-item .item-name { font-size: .82rem; font-weight: 600; color: #2C1810; }
.cart-item .item-pres { font-size: .72rem; color: #888; }
.cart-item .item-price { font-size: .82rem; font-weight: 700; color: var(--coffee-warm); }
.qty-btn { width: 26px; height: 26px; border-radius: 6px; border: 1px solid var(--border-c);
    background: #fff; cursor: pointer; font-size: .9rem; font-weight: 700;
    display: flex; align-items: center; justify-content: center; transition: all .15s; }
.qty-btn:hover { background: var(--coffee-warm); color: #fff; border-color: var(--coffee-warm); }
.cart-footer { padding: .75rem 1rem; border-top: 2px solid var(--border-c); background: #FAF5EF; }
.cart-total { font-size: 1.3rem; font-weight: 700; color: var(--coffee-dark); }

@media(max-width:768px) {
    .pos-layout { flex-direction: column; }
    .pos-products { height: 55vh; }
    .pos-cart { width: 100%; height: 45vh; min-width: unset; border-left: none; border-top: 2px solid var(--border-c); }
}
</style>
@endpush

@section('content')
@unless($openCash)
<div class="alert alert-warning m-3">
    <i class="bi bi-cash-register me-2"></i>
    <strong>Caja no abierta.</strong> Para registrar ventas debes <a href="{{ route('caja.index') }}">abrir la caja</a> primero.
</div>
@endunless

@php $mesasDisponibles = $mesas->filter(fn($m) => $m->isAvailable())->count(); @endphp
@if($mesasDisponibles === 0 && $mesas->count() > 0)
<div class="alert alert-warning d-flex align-items-center gap-2 mx-3 mt-2 mb-0 py-2">
    <i class="bi bi-exclamation-triangle-fill fs-5"></i>
    <div>
        <strong>Todas las mesas están ocupadas.</strong>
        Podés crear una orden <strong>Para Llevar</strong>, o
        <a href="{{ route('ordenes.index') }}" class="alert-link">facturar una orden pendiente</a> para liberar mesa.
    </div>
</div>
@endif

<div class="pos-layout" id="posLayout">
    {{-- LEFT: Products --}}
    <div class="pos-products">
        {{-- Category tabs --}}
        <div class="cat-tabs">
            <button class="cat-tab active" data-cat="all">Todos</button>
            @foreach($categories as $cat)
            <button class="cat-tab" data-cat="{{ $cat->id }}"
                    style="--c:{{ $cat->color }}">{{ $cat->name }}</button>
            @endforeach
        </div>

        {{-- Search --}}
        <div class="px-3 pt-2 pb-1">
            <div class="input-group input-group-sm">
                <span class="input-group-text"><i class="bi bi-search"></i></span>
                <input type="text" id="productSearch" class="form-control" placeholder="Buscar producto...">
            </div>
        </div>

        {{-- Product grid --}}
        <div class="product-grid" id="productGrid">
            @foreach($categories as $cat)
                @foreach($cat->products as $product)
                <div class="pos-product-card" data-cat="{{ $cat->id }}"
                     data-name="{{ strtolower($product->name) }}"
                     onclick="openProductModal({{ $product->toJson() }})">
                    <img src="{{ $product->image_url }}"
                         onerror="this.src='https://placehold.co/130x130/F5DEB3/8B4513?text=☕'">
                    <div class="prod-info">
                        <div class="prod-name">{{ $product->name }}</div>
                        <div class="prod-price">L {{ number_format($product->base_price, 2) }}</div>
                    </div>
                </div>
                @endforeach
            @endforeach
        </div>
    </div>

    {{-- RIGHT: Cart --}}
    <div class="pos-cart">
        <div class="cart-header">
            {{-- Order type --}}
            <div class="row g-2 mb-2">
                <div class="col-6">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="orderType" id="typeMesa" value="mesa" checked>
                        <label class="form-check-label fw-600" for="typeMesa">
                            <i class="bi bi-layout-three-columns me-1"></i>Mesa
                        </label>
                    </div>
                </div>
                <div class="col-6">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="orderType" id="typeLlevar" value="para_llevar">
                        <label class="form-check-label fw-600" for="typeLlevar">
                            <i class="bi bi-bag me-1"></i>Para Llevar
                        </label>
                    </div>
                </div>
            </div>
            <div id="mesaSection">
                <select class="form-select form-select-sm" id="mesaSelect">
                    <option value="">Seleccionar mesa...</option>
                    @foreach($mesas as $mesa)
                    <option value="{{ $mesa->id }}" {{ !$mesa->isAvailable() ? 'disabled' : '' }}>
                        Mesa {{ $mesa->numero }} — {{ $mesa->nombre ?? 'Sin nombre' }}
                        {{ !$mesa->isAvailable() ? '(Ocupada)' : '' }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="mt-2">
                <select class="form-select form-select-sm" id="customerSelect">
                    <option value="">Cliente: Consumidor Final</option>
                </select>
            </div>
        </div>

        {{-- Cart items --}}
        <div class="cart-items" id="cartItems">
            <div id="emptyCart" class="text-center py-4 text-muted">
                <i class="bi bi-cart3 fs-2 d-block mb-2"></i>
                <small>Selecciona productos del menú</small>
            </div>
        </div>

        {{-- Cart footer --}}
        <div class="cart-footer">
            <div class="d-flex justify-content-between mb-1">
                <span class="text-muted" style="font-size:.85rem">Subtotal</span>
                <span id="cartSubtotal" style="font-size:.85rem">L 0.00</span>
            </div>
            <div class="d-flex justify-content-between mb-2">
                <span class="text-muted" style="font-size:.85rem">IVA (12%)</span>
                <span id="cartTax" style="font-size:.85rem">L 0.00</span>
            </div>
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="fw-700" style="font-size:1rem">TOTAL</span>
                <span class="cart-total" id="cartTotal">L 0.00</span>
            </div>
            <textarea id="orderNotes" class="form-control form-control-sm mb-2"
                      rows="1" placeholder="Notas (opcional)..."></textarea>
            <div class="d-grid gap-2">
                <button class="btn btn-coffee btn-lg fw-700" id="btnCreateOrder" {{ !$openCash ? 'disabled' : '' }}>
                    <i class="bi bi-send me-2"></i>Crear Orden & Enviar a Cocina
                </button>
                <button class="btn btn-outline-secondary btn-sm" id="btnClearCart">
                    <i class="bi bi-trash me-1"></i>Limpiar
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Product Modal: select presentation --}}
<div class="modal fade" id="productModal" tabindex="-1">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header py-2" style="background:var(--coffee-dark);color:#fff;border:none">
                <h6 class="modal-title" id="modalProductName"></h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center pb-1">
                <img id="modalProductImg" class="rounded-3 mb-3" style="width:100px;height:100px;object-fit:cover">
                <div id="modalPresentations"></div>
                <div class="mt-3">
                    <label class="form-label" style="font-size:.8rem">Notas del item</label>
                    <input type="text" id="modalItemNotes" class="form-control form-control-sm" placeholder="Sin cebolla, extra azúcar...">
                </div>
                <div class="d-flex align-items-center justify-content-center gap-3 mt-3">
                    <button class="qty-btn" onclick="changeModalQty(-1)">−</button>
                    <span id="modalQty" style="font-size:1.1rem;font-weight:700;min-width:30px">1</span>
                    <button class="qty-btn" onclick="changeModalQty(1)">+</button>
                </div>
            </div>
            <div class="modal-footer py-2" style="border:none">
                <button class="btn btn-coffee w-100 fw-600" id="btnAddToCart">
                    <i class="bi bi-cart-plus me-2"></i>Agregar al pedido — <span id="modalItemTotal">L 0.00</span>
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let cart = [];
let currentProduct = null;
let currentPresentation = null;
let modalQty = 1;
let productModal = null;

document.addEventListener('DOMContentLoaded', function() {
    productModal = new bootstrap.Modal(document.getElementById('productModal'), { backdrop: true, keyboard: true });
    document.getElementById('productModal').addEventListener('hidden.bs.modal', function() {
        currentProduct = null;
    });

    // Si no hay mesas disponibles, cambiar a "Para Llevar" automáticamente
    const mesaOptions = document.querySelectorAll('#mesaSelect option:not([value=""])');
    const availableMesas = [...mesaOptions].filter(o => !o.disabled);
    if (availableMesas.length === 0) {
        document.getElementById('typeLlevar').checked = true;
        document.getElementById('typeMesa').checked = false;
        const mesaSection = document.getElementById('mesaSection');
        if (mesaSection) mesaSection.style.display = 'none';
    }
});

// ── Category filter ─────────────────────────────────────
document.querySelectorAll('.cat-tab').forEach(tab => {
    tab.addEventListener('click', function() {
        document.querySelectorAll('.cat-tab').forEach(t => t.classList.remove('active'));
        this.classList.add('active');
        const cat = this.dataset.cat;
        document.querySelectorAll('.pos-product-card').forEach(card => {
            card.style.display = (cat === 'all' || card.dataset.cat === cat) ? 'block' : 'none';
        });
    });
});

// ── Product search ───────────────────────────────────────
document.getElementById('productSearch').addEventListener('input', function() {
    const q = this.value.toLowerCase();
    document.querySelectorAll('.pos-product-card').forEach(card => {
        card.style.display = card.dataset.name.includes(q) ? 'block' : 'none';
    });
});

// ── Order type toggle ────────────────────────────────────
document.querySelectorAll('input[name=orderType]').forEach(r => {
    r.addEventListener('change', function() {
        const sec = document.getElementById('mesaSection');
        if (sec) sec.style.display = this.value === 'mesa' ? 'block' : 'none';
    });
});

// ── Product modal ────────────────────────────────────────
function openProductModal(product) {
    currentProduct = product;
    currentPresentation = null;
    modalQty = 1;
    document.getElementById('modalProductName').textContent = product.name;
    document.getElementById('modalProductImg').src = product.image_url;
    document.getElementById('modalProductImg').onerror = function() {
        this.src = 'https://placehold.co/100x100/F5DEB3/8B4513?text=☕';
    };
    document.getElementById('modalItemNotes').value = '';
    document.getElementById('modalQty').textContent = 1;

    const presDiv = document.getElementById('modalPresentations');
    presDiv.innerHTML = '';

    if (product.presentations && product.presentations.length > 0) {
        presDiv.innerHTML = '<div class="fw-600 mb-2" style="font-size:.8rem;color:#666">Selecciona presentación:</div>';
        product.presentations.forEach(p => {
            const btn = document.createElement('button');
            btn.className = 'btn btn-outline-secondary btn-sm me-1 mb-1 pres-btn';
            btn.textContent = `${p.name} — L ${parseFloat(p.price).toFixed(2)}`;
            btn.dataset.presId = p.id;
            btn.dataset.presName = p.name;
            btn.dataset.price = p.price;
            btn.addEventListener('click', function() {
                document.querySelectorAll('.pres-btn').forEach(b => b.classList.remove('btn-coffee','text-white'));
                this.classList.add('btn-coffee', 'text-white');
                currentPresentation = { id: parseInt(this.dataset.presId), name: this.dataset.presName, price: parseFloat(this.dataset.price) };
                updateModalTotal();
            });
            presDiv.appendChild(btn);
        });
        currentPresentation = null;
    } else {
        currentPresentation = { id: null, name: null, price: parseFloat(product.base_price) };
        presDiv.innerHTML = `<div class="badge" style="background:var(--coffee-warm);color:#fff;font-size:.9rem">L ${parseFloat(product.base_price).toFixed(2)}</div>`;
    }

    updateModalTotal();
    productModal.show();
}

function changeModalQty(delta) {
    modalQty = Math.max(1, modalQty + delta);
    document.getElementById('modalQty').textContent = modalQty;
    updateModalTotal();
}

function updateModalTotal() {
    if (!currentPresentation && (!currentProduct?.presentations || currentProduct.presentations.length > 0)) {
        document.getElementById('modalItemTotal').textContent = 'Selecciona presentación';
        return;
    }
    const price = currentPresentation ? currentPresentation.price : parseFloat(currentProduct.base_price);
    document.getElementById('modalItemTotal').textContent = `L ${(price * modalQty).toFixed(2)}`;
}

document.getElementById('btnAddToCart').addEventListener('click', function() {
    if (!currentProduct) return;
    const price = currentPresentation ? currentPresentation.price : parseFloat(currentProduct.base_price);
    if (!currentPresentation && currentProduct.presentations && currentProduct.presentations.length > 0) {
        showToast('Selecciona una presentación', 'warning'); return;
    }
    const itemToAdd = {
        product_id:        currentProduct.id,
        product_name:      currentProduct.name,
        image_url:         currentProduct.image_url,
        presentation_id:   currentPresentation?.id ?? null,
        presentation_name: currentPresentation?.name ?? null,
        quantity:          modalQty,
        unit_price:        price,
        notes:             document.getElementById('modalItemNotes').value,
    };
    const productName = currentProduct.name;
    cart.push(itemToAdd);
    productModal.hide();
    renderCart();
    showToast(`${productName} agregado al pedido`);
});

// ── Cart rendering ───────────────────────────────────────
function renderCart() {
    const container = document.getElementById('cartItems');
    const empty = document.getElementById('emptyCart');
    if (cart.length === 0) { empty.style.display = 'block'; container.innerHTML = ''; container.appendChild(empty); updateCartTotals(); return; }
    empty.style.display = 'none';

    let html = '';
    cart.forEach((item, i) => {
        html += `<div class="cart-item">
            <img src="${item.image_url}" onerror="this.src='https://placehold.co/36x36/F5DEB3/8B4513?text=☕'"
                 class="rounded-2" style="width:36px;height:36px;object-fit:cover;flex-shrink:0">
            <div class="flex-grow-1 min-width-0">
                <div class="item-name text-truncate">${item.product_name}</div>
                <div class="item-pres">${item.presentation_name || 'Sin presentación'}${item.notes ? ' · '+item.notes : ''}</div>
            </div>
            <div class="d-flex align-items-center gap-1 flex-shrink-0">
                <button class="qty-btn" onclick="updateCartQty(${i}, -1)">−</button>
                <span style="min-width:18px;text-align:center;font-size:.85rem;font-weight:600">${item.quantity}</span>
                <button class="qty-btn" onclick="updateCartQty(${i}, 1)">+</button>
            </div>
            <div class="text-end flex-shrink-0" style="min-width:60px">
                <div class="item-price">L ${(item.unit_price*item.quantity).toFixed(2)}</div>
                <button class="btn btn-sm p-0" style="color:#dc3545;font-size:.8rem" onclick="removeCartItem(${i})">
                    <i class="bi bi-x-circle"></i>
                </button>
            </div>
        </div>`;
    });
    container.innerHTML = html;
    updateCartTotals();
}

function updateCartQty(i, delta) {
    cart[i].quantity = Math.max(1, cart[i].quantity + delta);
    renderCart();
}

function removeCartItem(i) {
    cart.splice(i, 1);
    renderCart();
}

function updateCartTotals() {
    const subtotal = cart.reduce((s, i) => s + i.unit_price * i.quantity, 0);
    const tax      = subtotal * 0.12;
    const total    = subtotal + tax;
    document.getElementById('cartSubtotal').textContent = `L ${subtotal.toFixed(2)}`;
    document.getElementById('cartTax').textContent      = `L ${tax.toFixed(2)}`;
    document.getElementById('cartTotal').textContent    = `L ${total.toFixed(2)}`;
}

// ── Clear cart ───────────────────────────────────────────
document.getElementById('btnClearCart').addEventListener('click', function() {
    if (!cart.length) return;
    if (confirm('¿Limpiar el pedido?')) { cart = []; renderCart(); }
});

// ── Create order ─────────────────────────────────────────
document.getElementById('btnCreateOrder').addEventListener('click', async function() {
    if (!cart.length) { showToast('Agrega productos al pedido', 'warning'); return; }
    const type = document.querySelector('input[name=orderType]:checked').value;
    const mesaId = document.getElementById('mesaSelect').value;
    if (type === 'mesa' && !mesaId) { showToast('Selecciona una mesa', 'warning'); return; }

    this.disabled = true;
    this.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Procesando...';

    try {
        const res = await fetch('{{ route("ordenes.store") }}', {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: JSON.stringify({
                type,
                mesa_id: mesaId || null,
                customer_id: document.getElementById('customerSelect').value || null,
                notes: document.getElementById('orderNotes').value,
                items: cart.map(i => ({
                    product_id:      i.product_id,
                    presentation_id: i.presentation_id,
                    quantity:        i.quantity,
                    unit_price:      i.unit_price,
                    notes:           i.notes,
                })),
            }),
        });

        const text = await res.text();
        let data;
        try {
            data = JSON.parse(text);
        } catch (_) {
            console.error('Respuesta no JSON:', text.substring(0, 500));
            showToast('Error del servidor. Revisa la consola del navegador.', 'error');
            return;
        }

        if (!res.ok) {
            const msg = data.message || (data.errors ? Object.values(data.errors).flat().join(', ') : 'Error al crear la orden');
            showToast(msg, 'error');
            return;
        }

        if (data.success) {
            cart = [];
            renderCart();
            showToast('Orden creada — imprimiendo ticket de cocina...', 'success');
            window.open(data.ticket_url, '_blank');
            setTimeout(() => window.location.href = data.redirect, 1000);
        } else {
            showToast(data.message || 'Error al crear la orden', 'error');
        }
    } catch(e) {
        console.error('Error fetch:', e);
        showToast('Error de conexión: ' + e.message, 'error');
    } finally {
        this.disabled = false;
        this.innerHTML = '<i class="bi bi-send me-2"></i>Crear Orden & Enviar a Cocina';
    }
});
</script>
@endpush
