@extends('layouts.app')
@section('title','Monitor de Cocina')

@push('styles')
<style>
.kitchen-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px,1fr)); gap: 1rem; }
.kitchen-card { border-radius: 12px; border: 2px solid var(--border-c); background: #fff; overflow: hidden; }
.kitchen-card.status-en_cocina { border-color: #F9A825; }
.kitchen-card.status-lista { border-color: #2E7D32; }
.kitchen-card.urgent { border-color: #dc3545; }
.k-header { padding: .6rem 1rem; display: flex; justify-content: space-between; align-items: center; }
.k-header.en_cocina { background: #FFF8E1; }
.k-header.lista { background: #E8F5E9; }
.k-body { padding: .75rem 1rem; }
.k-item { display: flex; align-items: center; gap: .5rem; padding: .35rem 0; border-bottom: 1px solid #F0EBE3; }
.k-item:last-child { border-bottom: none; }
.k-item.listo .k-qty, .k-item.listo .k-name { text-decoration: line-through; opacity: .5; }
.k-qty { font-weight: 700; font-size: 1rem; min-width: 24px; color: var(--coffee-warm); }
.k-name { font-size: .875rem; font-weight: 600; }
.k-pres { font-size: .75rem; color: #888; }
.k-notes { font-size: .75rem; color: #E57C00; font-style: italic; }
.timer-badge { font-size: .75rem; padding: .2rem .5rem; border-radius: 20px; }
.timer-badge.ok { background: #E8F5E9; color: #2E7D32; }
.timer-badge.warn { background: #FFF3E0; color: #E65100; }
.timer-badge.urgent { background: #FFEBEE; color: #C62828; }
</style>
@endpush

@section('page-header')@endsection
@section('page-title','Monitor de Cocina')
@section('page-actions')
    <span class="badge bg-warning text-dark" id="pendingCount">Cargando...</span>
    <button class="btn btn-outline-secondary btn-sm" onclick="loadOrders()">
        <i class="bi bi-arrow-clockwise"></i> Actualizar
    </button>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div class="d-flex gap-2">
        <span class="badge bg-warning text-dark py-2 px-3"><i class="bi bi-fire me-1"></i>En Preparación</span>
        <span class="badge bg-success py-2 px-3"><i class="bi bi-check2 me-1"></i>Lista para entregar</span>
    </div>
    <small class="text-muted">Actualiza cada 15 seg. | <span id="lastUpdate">—</span></small>
</div>

<div id="kitchenGrid" class="kitchen-grid">
    <div class="text-center py-5 text-muted col-span-all">
        <div class="spinner-border text-secondary mb-2"></div>
        <div>Cargando órdenes...</div>
    </div>
</div>

<div id="noOrders" class="text-center py-5 text-muted" style="display:none">
    <i class="bi bi-check-circle-fill fs-1 text-success d-block mb-3"></i>
    <h5>¡Todo listo!</h5>
    <p>No hay órdenes pendientes en este momento.</p>
</div>
@endsection

@push('scripts')
<script>
let autoRefresh;

async function loadOrders() {
    try {
        const res = await fetch('{{ route("cocina.orders") }}');
        const orders = await res.json();
        renderOrders(orders);
        document.getElementById('lastUpdate').textContent = new Date().toLocaleTimeString('es');
        document.getElementById('pendingCount').textContent = orders.filter(o => o.status === 'en_cocina').length + ' en preparación';
    } catch(e) {
        console.error(e);
    }
}

function renderOrders(orders) {
    const grid = document.getElementById('kitchenGrid');
    const noOrders = document.getElementById('noOrders');

    if (!orders.length) {
        grid.style.display = 'none';
        noOrders.style.display = 'block';
        return;
    }
    grid.style.display = 'grid';
    noOrders.style.display = 'none';

    grid.innerHTML = orders.map(order => {
        const isUrgent = order.minutes_ago >= 15 && order.status === 'en_cocina';
        const timerClass = order.minutes_ago >= 15 ? 'urgent' : order.minutes_ago >= 8 ? 'warn' : 'ok';
        const items = order.items.map(item => `
            <div class="k-item ${item.status}">
                <span class="k-qty">${item.qty}×</span>
                <div class="flex-grow-1">
                    <div class="k-name">${item.product}</div>
                    ${item.pres ? `<div class="k-pres">${item.pres}</div>` : ''}
                    ${item.notes ? `<div class="k-notes"><i class="bi bi-info-circle me-1"></i>${item.notes}</div>` : ''}
                </div>
                ${item.status !== 'listo' && item.status !== 'entregado' ? `
                <button class="btn btn-sm btn-outline-success" onclick="markItemReady(${item.id})">
                    <i class="bi bi-check2"></i>
                </button>` : '<i class="bi bi-check-circle-fill text-success"></i>'}
            </div>
        `).join('');

        return `
        <div class="kitchen-card status-${order.status} ${isUrgent ? 'urgent' : ''}" id="order-${order.id}">
            <div class="k-header ${order.status}">
                <div>
                    <div class="fw-700">${order.order_number}</div>
                    <div style="font-size:.75rem;color:#666">
                        ${order.type === 'mesa' ? `<i class="bi bi-layout-three-columns me-1"></i>Mesa ${order.mesa || '?'}` : '<i class="bi bi-bag me-1"></i>Para Llevar'}
                    </div>
                </div>
                <div class="text-end">
                    <div class="timer-badge ${timerClass}">
                        <i class="bi bi-clock me-1"></i>${order.minutes_ago} min
                    </div>
                    ${order.status === 'en_cocina' ? `
                    <button class="btn btn-success btn-sm mt-1" onclick="markOrderReady(${order.id})">
                        <i class="bi bi-check-all me-1"></i>Todo Listo
                    </button>` : `<span class="badge bg-success mt-1">Lista</span>`}
                </div>
            </div>
            <div class="k-body">${items}</div>
        </div>`;
    }).join('');
}

async function markItemReady(itemId) {
    const res = await fetch(`/cocina/items/${itemId}/listo`, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content }
    });
    if ((await res.json()).success) loadOrders();
}

async function markOrderReady(orderId) {
    const res = await fetch(`/cocina/ordenes/${orderId}/lista`, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content }
    });
    if ((await res.json()).success) loadOrders();
}

loadOrders();
autoRefresh = setInterval(loadOrders, 15000);
</script>
@endpush
