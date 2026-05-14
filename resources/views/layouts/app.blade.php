<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — Patepluma's Coffee</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}">

    <!-- Bootstrap 5.3.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --coffee-darkest: #1A0F0A;
            --coffee-dark:    #2C1810;
            --coffee-medium:  #6B3A2A;
            --coffee-warm:    #8B4513;
            --coffee-light:   #A0522D;
            --coffee-accent:  #D2691E;
            --coffee-gold:    #C8860A;
            --coffee-cream:   #F5DEB3;
            --bg-main:        #F0EBE3;
            --bg-card:        #FFFFFF;
            --sidebar-width:  260px;
            --navbar-height:  56px;
            --text-muted-c:   #8B7355;
            --border-c:       #E0D0BC;
        }
        * { box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg-main);
            color: #2C1810;
            min-height: 100vh;
        }

        /* === NAVBAR === */
        .top-navbar {
            position: fixed; top: 0; left: 0; right: 0; z-index: 1040;
            height: var(--navbar-height);
            background: var(--coffee-dark);
            display: flex; align-items: center; padding: 0 1rem;
            box-shadow: 0 2px 8px rgba(0,0,0,.4);
        }
        .top-navbar .brand {
            display: flex; align-items: center; gap: .6rem;
            text-decoration: none; color: var(--coffee-cream);
            font-weight: 700; font-size: 1rem; white-space: nowrap;
        }
        .top-navbar .brand img { width: 36px; height: 36px; border-radius: 50%; object-fit: cover; }
        .top-navbar .brand .tagline { font-size: .65rem; color: var(--coffee-gold); font-style: italic; line-height: 1; }
        .navbar-divider { width: 1px; height: 28px; background: rgba(255,255,255,.15); margin: 0 .75rem; }
        .btn-sidebar-toggle {
            background: none; border: none; color: var(--coffee-cream);
            font-size: 1.2rem; padding: .25rem .5rem; border-radius: 6px;
            cursor: pointer; transition: background .2s;
        }
        .btn-sidebar-toggle:hover { background: rgba(255,255,255,.1); }
        .navbar-right { margin-left: auto; display: flex; align-items: center; gap: .5rem; }
        .user-badge {
            display: flex; align-items: center; gap: .5rem; cursor: pointer;
            padding: .3rem .6rem; border-radius: 8px; transition: background .2s;
            color: var(--coffee-cream); text-decoration: none;
        }
        .user-badge:hover { background: rgba(255,255,255,.1); }
        .user-badge .avatar-circle {
            width: 32px; height: 32px; border-radius: 50%;
            background: var(--coffee-warm); display: flex; align-items: center;
            justify-content: center; font-weight: 600; font-size: .8rem; color: #fff;
        }

        /* === SIDEBAR === */
        .sidebar {
            position: fixed; top: var(--navbar-height); left: 0; bottom: 0; z-index: 1030;
            width: var(--sidebar-width);
            background: var(--coffee-darkest);
            overflow-y: auto; overflow-x: hidden;
            transition: transform .3s ease, width .3s ease;
            scrollbar-width: thin; scrollbar-color: var(--coffee-medium) transparent;
        }
        .sidebar.collapsed { transform: translateX(calc(-1 * var(--sidebar-width))); }
        .sidebar-section { padding: .5rem 0; }
        .sidebar-heading {
            padding: .5rem 1.2rem .25rem;
            font-size: .65rem; font-weight: 600; letter-spacing: .08em;
            text-transform: uppercase; color: rgba(245,222,179,.35);
        }
        .sidebar-link {
            display: flex; align-items: center; gap: .75rem;
            padding: .55rem 1.2rem; text-decoration: none;
            color: rgba(245,222,179,.75); font-size: .875rem; font-weight: 500;
            border-radius: 0 8px 8px 0; margin: 1px .5rem 1px 0;
            transition: all .2s; position: relative;
        }
        .sidebar-link:hover { background: rgba(139,69,19,.3); color: var(--coffee-cream); }
        .sidebar-link.active {
            background: var(--coffee-warm);
            color: #fff;
            box-shadow: 0 2px 8px rgba(139,69,19,.4);
        }
        .sidebar-link .bi { font-size: 1.05rem; min-width: 20px; text-align: center; }
        .sidebar-link .badge-pill {
            margin-left: auto; background: var(--coffee-gold);
            color: #fff; border-radius: 20px; padding: .15rem .5rem;
            font-size: .7rem; font-weight: 600;
        }
        .sidebar-separator { height: 1px; background: rgba(255,255,255,.06); margin: .5rem 1rem; }

        /* === MAIN CONTENT === */
        .main-content {
            margin-left: var(--sidebar-width);
            margin-top: var(--navbar-height);
            min-height: calc(100vh - var(--navbar-height));
            transition: margin-left .3s ease;
            padding: 0;
        }
        .main-content.expanded { margin-left: 0; }

        /* === PAGE HEADER === */
        .page-header {
            background: #fff;
            border-bottom: 1px solid var(--border-c);
            padding: .8rem 1.5rem;
            display: flex; align-items: center; justify-content: space-between;
            flex-wrap: wrap; gap: .5rem;
        }
        .page-title { font-size: 1.15rem; font-weight: 600; color: var(--coffee-dark); margin: 0; }
        .breadcrumb { margin: 0; font-size: .8rem; }
        .breadcrumb-item + .breadcrumb-item::before { color: var(--text-muted-c); }
        .breadcrumb-item a { color: var(--coffee-warm); text-decoration: none; }
        .breadcrumb-item.active { color: var(--text-muted-c); }

        /* === CONTENT BODY === */
        .content-body { padding: 1.25rem 1.5rem; }

        /* === CARDS === */
        .card { border: 1px solid var(--border-c); box-shadow: 0 1px 4px rgba(0,0,0,.06); border-radius: 10px; }
        .card-header { background: #fff; border-bottom: 1px solid var(--border-c); font-weight: 600; border-radius: 10px 10px 0 0 !important; }

        /* === STAT CARDS === */
        .stat-card {
            background: #fff; border-radius: 12px; padding: 1.2rem;
            border: 1px solid var(--border-c);
            box-shadow: 0 2px 8px rgba(0,0,0,.05);
            transition: transform .2s, box-shadow .2s;
        }
        .stat-card:hover { transform: translateY(-2px); box-shadow: 0 4px 16px rgba(0,0,0,.1); }
        .stat-icon {
            width: 48px; height: 48px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.4rem;
        }
        .stat-value { font-size: 1.5rem; font-weight: 700; color: var(--coffee-dark); }
        .stat-label { font-size: .8rem; color: var(--text-muted-c); }

        /* === TABLES === */
        .table { font-size: .875rem; }
        .table thead th {
            background: #FAF5EF; color: var(--coffee-medium);
            border-bottom: 2px solid var(--border-c);
            font-weight: 600; font-size: .8rem;
            text-transform: uppercase; letter-spacing: .04em;
        }
        .table tbody tr:hover { background: #FDF9F5; }

        /* === BUTTONS === */
        .btn-coffee {
            background: var(--coffee-warm); color: #fff; border: none;
            transition: background .2s, transform .1s;
        }
        .btn-coffee:hover { background: var(--coffee-medium); color: #fff; }
        .btn-coffee:active { transform: scale(.98); }

        /* === FORMS === */
        .form-control:focus, .form-select:focus {
            border-color: var(--coffee-warm);
            box-shadow: 0 0 0 .2rem rgba(139,69,19,.15);
        }
        .form-label { font-weight: 500; font-size: .875rem; color: var(--coffee-dark); }

        /* === ALERTS === */
        .alert { border-radius: 8px; font-size: .875rem; }

        /* === STATUS BADGES === */
        .status-badge {
            padding: .25rem .65rem; border-radius: 20px;
            font-size: .75rem; font-weight: 600; display: inline-flex;
            align-items: center; gap: .3rem;
        }

        /* === RESPONSIVE === */
        @media (max-width: 768px) {
            .sidebar { transform: translateX(calc(-1 * var(--sidebar-width))); }
            .sidebar.mobile-open { transform: translateX(0); }
            .main-content { margin-left: 0 !important; }
            .content-body { padding: .75rem; }
            .page-header { padding: .6rem .75rem; }
        }

        /* === OVERLAY mobile === */
        .sidebar-overlay {
            display: none; position: fixed; inset: 0; z-index: 1025;
            background: rgba(0,0,0,.5);
        }
        .sidebar-overlay.show { display: block; }

        /* === TOASTS === */
        .toast-container { position: fixed; bottom: 1.5rem; right: 1.5rem; z-index: 9999; }

        /* === KITCHEN SPECIFIC === */
        .kitchen-card { border-radius: 12px; border: 2px solid var(--border-c); background: #fff; }
        .kitchen-card.urgent { border-color: #dc3545; animation: pulse-border 1.5s infinite; }
        @keyframes pulse-border { 0%,100% { border-color: #dc3545; } 50% { border-color: #ff9999; } }

        /* === PRODUCT CARD === */
        .product-card {
            border: 1px solid var(--border-c); border-radius: 10px;
            overflow: hidden; transition: all .2s; cursor: pointer;
            background: #fff;
        }
        .product-card:hover {
            border-color: var(--coffee-warm);
            box-shadow: 0 4px 16px rgba(139,69,19,.15);
            transform: translateY(-2px);
        }
        .product-card img {
            width: 100%; aspect-ratio: 1; object-fit: cover;
        }
        .product-card.unavailable { opacity: .55; cursor: not-allowed; }

        /* Scrollbar */
        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: var(--coffee-light); border-radius: 3px; }
    </style>

    @stack('styles')
</head>
<body>

{{-- TOP NAVBAR --}}
<nav class="top-navbar">
    <button class="btn-sidebar-toggle" id="sidebarToggle" title="Menú">
        <i class="bi bi-list"></i>
    </button>
    <div class="navbar-divider"></div>
    <a href="{{ route('dashboard') }}" class="brand">
        <img src="{{ asset('images/logo.jpg') }}" alt="Logo" onerror="this.style.display='none'">
        <div>
            <div>Patepluma's Coffee</div>
            <div class="tagline">Hecho con amor</div>
        </div>
    </a>

    <div class="navbar-right">
        {{-- Notificaciones cocina --}}
        @php $kitchenCount = \App\Models\Order::where('status','en_cocina')->count(); @endphp
        @if($kitchenCount > 0)
        <a href="{{ route('cocina.index') }}" class="user-badge" title="Órdenes en cocina">
            <i class="bi bi-bell-fill text-warning"></i>
            <span class="badge bg-warning text-dark">{{ $kitchenCount }}</span>
        </a>
        @endif

        {{-- User dropdown --}}
        <div class="dropdown">
            <a class="user-badge dropdown-toggle" data-bs-toggle="dropdown" role="button">
                <div class="avatar-circle">{{ strtoupper(substr(Auth::user()->name,0,2)) }}</div>
                <div class="d-none d-md-block text-start">
                    <div style="font-size:.8rem;font-weight:600;line-height:1.2">{{ Auth::user()->name }}</div>
                    <div style="font-size:.7rem;color:var(--coffee-gold)">{{ Auth::user()->role?->name ?? 'Sistema' }}</div>
                </div>
            </a>
            <ul class="dropdown-menu dropdown-menu-end shadow" style="min-width:180px">
                <li><a class="dropdown-item" href="{{ route('usuarios.edit', Auth::id()) }}"><i class="bi bi-person me-2"></i>Mi Perfil</a></li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger">
                            <i class="bi bi-box-arrow-right me-2"></i>Cerrar Sesión
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</nav>

{{-- SIDEBAR OVERLAY (mobile) --}}
<div class="sidebar-overlay" id="sidebarOverlay"></div>

{{-- SIDEBAR --}}
<aside class="sidebar" id="mainSidebar">
    <div class="sidebar-section pt-2">

        {{-- Dashboard --}}
        <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> <span>Dashboard</span>
        </a>

        <div class="sidebar-separator"></div>
        <div class="sidebar-heading">Ventas</div>

        <a href="{{ route('pos') }}" class="sidebar-link {{ request()->routeIs('pos') ? 'active' : '' }}">
            <i class="bi bi-cart3"></i> <span>Punto de Venta</span>
        </a>
        <a href="{{ route('ordenes.index') }}" class="sidebar-link {{ request()->routeIs('ordenes.*') ? 'active' : '' }}">
            <i class="bi bi-receipt"></i> <span>Órdenes</span>
            @php $openOrds = \App\Models\Order::whereNotIn('status',['facturada','cancelada'])->count(); @endphp
            @if($openOrds > 0)<span class="badge-pill">{{ $openOrds }}</span>@endif
        </a>
        <div class="d-flex align-items-center" style="margin:1px .5rem 1px 0">
            <a href="{{ route('clientes.index') }}" class="sidebar-link flex-grow-1 {{ request()->routeIs('clientes.*') ? 'active' : '' }}" style="margin:0;border-radius:0 0 0 0">
                <i class="bi bi-people"></i> <span>Clientes</span>
            </a>
            <a href="{{ route('clientes.create') }}" class="sidebar-link px-2" style="margin:0;border-radius:0 8px 8px 0" title="Nuevo cliente">
                <i class="bi bi-plus-lg"></i>
            </a>
        </div>

        <div class="sidebar-separator"></div>
        <div class="sidebar-heading">Operaciones</div>

        <a href="{{ route('cocina.index') }}" class="sidebar-link {{ request()->routeIs('cocina.*') ? 'active' : '' }}">
            <i class="bi bi-fire"></i> <span>Cocina</span>
            @if($kitchenCount > 0)<span class="badge-pill">{{ $kitchenCount }}</span>@endif
        </a>
        <a href="{{ route('caja.index') }}" class="sidebar-link {{ request()->routeIs('caja.*') ? 'active' : '' }}">
            <i class="bi bi-cash-register"></i> <span>Caja</span>
        </a>
        <div class="d-flex align-items-center" style="margin:1px .5rem 1px 0">
            <a href="{{ route('mesas.index') }}" class="sidebar-link flex-grow-1 {{ request()->routeIs('mesas.*') ? 'active' : '' }}" style="margin:0;border-radius:0 0 0 0">
                <i class="bi bi-layout-three-columns"></i> <span>Mesas</span>
            </a>
            <a href="{{ route('mesas.create') }}" class="sidebar-link px-2" style="margin:0;border-radius:0 8px 8px 0" title="Nueva mesa">
                <i class="bi bi-plus-lg"></i>
            </a>
        </div>

        <div class="sidebar-separator"></div>
        <div class="sidebar-heading">Catálogo</div>

        <div class="d-flex align-items-center" style="margin:1px .5rem 1px 0">
            <a href="{{ route('productos.index') }}" class="sidebar-link flex-grow-1 {{ request()->routeIs('productos.*') ? 'active' : '' }}" style="margin:0;border-radius:8px 0 0 8px">
                <i class="bi bi-box-seam"></i> <span>Productos</span>
            </a>
            <a href="{{ route('productos.create') }}" class="sidebar-link px-2" style="margin:0;border-radius:0 8px 8px 0" title="Nuevo producto">
                <i class="bi bi-plus-lg"></i>
            </a>
        </div>
        <div class="d-flex align-items-center" style="margin:1px .5rem 1px 0">
            <a href="{{ route('categorias.index') }}" class="sidebar-link flex-grow-1 {{ request()->routeIs('categorias.*') ? 'active' : '' }}" style="margin:0;border-radius:8px 0 0 8px">
                <i class="bi bi-tags"></i> <span>Categorías</span>
            </a>
            <a href="{{ route('categorias.create') }}" class="sidebar-link px-2" style="margin:0;border-radius:0 8px 8px 0" title="Nueva categoría">
                <i class="bi bi-plus-lg"></i>
            </a>
        </div>
        <div class="d-flex align-items-center" style="margin:1px .5rem 1px 0">
            <a href="{{ route('presentaciones.index') }}" class="sidebar-link flex-grow-1 {{ request()->routeIs('presentaciones.*') ? 'active' : '' }}" style="margin:0;border-radius:8px 0 0 8px">
                <i class="bi bi-cup-straw"></i> <span>Presentaciones</span>
            </a>
            <a href="{{ route('presentaciones.create') }}" class="sidebar-link px-2" style="margin:0;border-radius:0 8px 8px 0" title="Nueva presentación">
                <i class="bi bi-plus-lg"></i>
            </a>
        </div>

        <div class="sidebar-separator"></div>
        <div class="sidebar-heading">Finanzas</div>

        <div class="d-flex align-items-center" style="margin:1px .5rem 1px 0">
            <a href="{{ route('gastos.index') }}" class="sidebar-link flex-grow-1 {{ request()->routeIs('gastos.*') ? 'active' : '' }}" style="margin:0;border-radius:8px 0 0 8px">
                <i class="bi bi-wallet2"></i> <span>Gastos</span>
            </a>
            <a href="{{ route('gastos.create') }}" class="sidebar-link px-2" style="margin:0;border-radius:0 8px 8px 0" title="Nuevo gasto">
                <i class="bi bi-plus-lg"></i>
            </a>
        </div>
        <a href="{{ route('gastos.statement') }}" class="sidebar-link {{ request()->is('gastos/estado-cuenta*') ? 'active' : '' }}">
            <i class="bi bi-file-earmark-bar-graph"></i> <span>Estado de Cuenta</span>
        </a>

        <div class="sidebar-separator"></div>
        <div class="sidebar-heading">Análisis</div>

        <a href="{{ route('reportes.index') }}" class="sidebar-link {{ request()->routeIs('reportes.*') ? 'active' : '' }}">
            <i class="bi bi-bar-chart-line"></i> <span>Reportes</span>
        </a>

        @if(Auth::user()->isAdmin())
        <div class="sidebar-separator"></div>
        <div class="sidebar-heading">Administración</div>
        <a href="{{ route('usuarios.index') }}" class="sidebar-link {{ request()->routeIs('usuarios.*') ? 'active' : '' }}">
            <i class="bi bi-shield-lock"></i> <span>Usuarios y Roles</span>
        </a>
        @endif

        <div class="sidebar-separator"></div>
        <div class="px-3 pb-3 pt-1 text-center" style="font-size:.65rem;color:rgba(245,222,179,.25)">
            <div>9224-4801</div>
            <div class="mt-1 d-flex justify-content-center gap-2">
                <i class="bi bi-facebook"></i>
                <i class="bi bi-instagram"></i>
                <i class="bi bi-tiktok"></i>
            </div>
        </div>
    </div>
</aside>

{{-- MAIN CONTENT --}}
<main class="main-content" id="mainContent">
    {{-- PAGE HEADER --}}
    @hasSection('page-header')
    <div class="page-header">
        <div>
            <h1 class="page-title">@yield('page-title', 'Dashboard')</h1>
            @hasSection('breadcrumb')
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
                    @yield('breadcrumb')
                </ol>
            </nav>
            @endif
        </div>
        <div class="d-flex gap-2 flex-wrap">
            @yield('page-actions')
        </div>
    </div>
    @endif

    <div class="content-body">
        {{-- Flash messages --}}
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif
        @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif
        @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle me-2"></i>
            <ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        @yield('content')
    </div>
</main>

{{-- Toast container --}}
<div class="toast-container" id="toastContainer"></div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
const sidebar = document.getElementById('mainSidebar');
const mainContent = document.getElementById('mainContent');
const overlay = document.getElementById('sidebarOverlay');
const toggleBtn = document.getElementById('sidebarToggle');
const isMobile = () => window.innerWidth < 769;

function toggleSidebar() {
    if (isMobile()) {
        sidebar.classList.toggle('mobile-open');
        overlay.classList.toggle('show');
    } else {
        sidebar.classList.toggle('collapsed');
        mainContent.classList.toggle('expanded');
    }
}

toggleBtn.addEventListener('click', toggleSidebar);
overlay.addEventListener('click', () => {
    sidebar.classList.remove('mobile-open');
    overlay.classList.remove('show');
});

function showToast(msg, type = 'success') {
    const id = 'toast' + Date.now();
    const icons = { success: 'check-circle-fill', error: 'x-circle-fill', warning: 'exclamation-triangle-fill', info: 'info-circle-fill' };
    const colors = { success: 'bg-success', error: 'bg-danger', warning: 'bg-warning text-dark', info: 'bg-info text-dark' };
    document.getElementById('toastContainer').insertAdjacentHTML('beforeend', `
        <div id="${id}" class="toast align-items-center text-white ${colors[type] || colors.success} border-0" role="alert">
            <div class="d-flex">
                <div class="toast-body"><i class="bi bi-${icons[type]||icons.success} me-2"></i>${msg}</div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>`);
    new bootstrap.Toast(document.getElementById(id), { delay: 3500 }).show();
}
</script>

@stack('scripts')
</body>
</html>
