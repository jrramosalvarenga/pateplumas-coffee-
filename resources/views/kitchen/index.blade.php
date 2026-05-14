@extends('layouts.app')
@section('title','Monitor de Cocina')

@push('styles')
<style>
/* Secciones */
.kitchen-section-title {
    display: flex; align-items: center; gap: .6rem;
    font-size: 1rem; font-weight: 700; letter-spacing: .04em;
    padding: .5rem .75rem; border-radius: 8px; margin-bottom: .75rem;
}
.kitchen-section-title.preparing {
    background: #FFF3CD; color: #7D4E00;
    border-left: 4px solid #F9A825;
}
.kitchen-section-title.ready {
    background: #E8F5E9; color: #2E7D32;
    border-left: 4px solid #4CAF50;
}

/* Grids */
.kitchen-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px,1fr)); gap: 1.1rem; }
.kitchen-grid-ready { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px,1fr)); gap: .75rem; opacity: .85; }

/* Cards en preparación — más prominentes */
.kitchen-card {
    border-radius: 12px; border: 2px solid #ddd;
    background: #fff; overflow: hidden;
    transition: box-shadow .2s;
}
.kitchen-card.status-en_cocina {
    border-color: #F9A825;
    box-shadow: 0 4px 18px rgba(249,168,37,.25);
}
.kitchen-card.status-lista {
    border-color: #81C784;
    box-shadow: none;
}
.kitchen-card.urgent {
    border-color: #dc3545 !important;
    box-shadow: 0 4px 18px rgba(220,53,69,.3);
    animation: pulse-urgent 1.8s ease-in-out infinite;
}
@keyframes pulse-urgent {
    0%,100% { box-shadow: 0 4px 18px rgba(220,53,69,.3); }
    50%      { box-shadow: 0 4px 28px rgba(220,53,69,.6); }
}

.k-header { padding: .7rem 1rem; display: flex; justify-content: space-between; align-items: center; }
.k-header.en_cocina { background: #FFF8E1; }
.k-header.lista      { background: #F1F8E9; }

.k-order-number { font-size: 1.05rem; font-weight: 700; }
.k-order-number.en_cocina { color: #7D4E00; }
.k-order-number.lista      { color: #2E7D32; }

.k-body { padding: .75rem 1rem; }
.k-item { display: flex; align-items: center; gap: .5rem; padding: .4rem 0; border-bottom: 1px solid #F0EBE3; }
.k-item:last-child { border-bottom: none; }
.k-item.listo .k-qty, .k-item.listo .k-name { text-decoration: line-through; opacity: .45; }
.k-qty  { font-weight: 800; font-size: 1.05rem; min-width: 26px; color: #6B3A2A; }
.k-name { font-size: .9rem; font-weight: 600; }
.k-pres  { font-size: .75rem; color: #888; }
.k-notes { font-size: .75rem; color: #E57C00; font-style: italic; }

.timer-badge { font-size: .75rem; padding: .2rem .5rem; border-radius: 20px; }
.timer-badge.ok     { background: #E8F5E9; color: #2E7D32; }
.timer-badge.warn   { background: #FFF3E0; color: #E65100; }
.timer-badge.urgent { background: #FFEBEE; color: #C62828; font-weight: 700; }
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

{{-- Sección: en preparación --}}
<div id="sectionPreparing" style="display:none" class="mb-4">
    <div class="kitchen-section-title preparing">
        <i class="bi bi-fire fs-5"></i>
        <span>En Preparación</span>
        <span class="badge bg-warning text-dark ms-1" id="countPreparing">0</span>
    </div>
    <div id="gridPreparing" class="kitchen-grid"></div>
</div>

{{-- Sección: listas --}}
<div id="sectionReady" style="display:none" class="mb-4">
    <div class="kitchen-section-title ready">
        <i class="bi bi-check-circle fs-5"></i>
        <span>Listas para entregar</span>
        <span class="badge bg-success ms-1" id="countReady">0</span>
    </div>
    <div id="gridReady" class="kitchen-grid-ready"></div>
</div>

{{-- Loading --}}
<div id="loadingState" class="text-center py-5 text-muted">
    <div class="spinner-border text-secondary mb-2"></div>
    <div>Cargando órdenes...</div>
</div>

{{-- Sin órdenes --}}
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

function buildCard(order) {
    const isUrgent = order.minutes_ago >= 15 && order.status === 'en_cocina';
    const timerClass = order.minutes_ago >= 15 ? 'urgent' : order.minutes_ago >= 8 ? 'warn' : 'ok';
    const items = order.items.map(item => `
        <div class="k-item ${item.status}">
            <span class="k-qty">${item.qty}×</span>
            <div class="flex-grow-1">
                <div class="k-name">${item.product}</div>
                ${item.pres  ? `<div class="k-pres">${item.pres}</div>` : ''}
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
                <div class="k-order-number ${order.status}">${order.order_number}</div>
                <div style="font-size:.75rem;color:#666">
                    ${order.type === 'mesa'
                        ? `<i class="bi bi-layout-three-columns me-1"></i>Mesa ${order.mesa || '?'}`
                        : '<i class="bi bi-bag me-1"></i>Para Llevar'}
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
}

function renderOrders(orders) {
    const loading       = document.getElementById('loadingState');
    const noOrders      = document.getElementById('noOrders');
    const secPreparing  = document.getElementById('sectionPreparing');
    const secReady      = document.getElementById('sectionReady');
    const gridPreparing = document.getElementById('gridPreparing');
    const gridReady     = document.getElementById('gridReady');

    loading.style.display = 'none';

    if (!orders.length) {
        secPreparing.style.display = 'none';
        secReady.style.display     = 'none';
        noOrders.style.display     = 'block';
        return;
    }
    noOrders.style.display = 'none';

    const preparing = orders.filter(o => o.status === 'en_cocina');
    const ready     = orders.filter(o => o.status === 'lista');

    if (preparing.length) {
        secPreparing.style.display = 'block';
        gridPreparing.innerHTML    = preparing.map(buildCard).join('');
        document.getElementById('countPreparing').textContent = preparing.length;
    } else {
        secPreparing.style.display = 'none';
    }

    if (ready.length) {
        secReady.style.display = 'block';
        gridReady.innerHTML    = ready.map(buildCard).join('');
        document.getElementById('countReady').textContent = ready.length;
    } else {
        secReady.style.display = 'none';
    }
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
