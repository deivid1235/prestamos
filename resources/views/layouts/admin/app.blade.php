<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
    @yield('title', 'SistemaTienda')
    </title>
    <link rel="stylesheet"href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet"href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.4.3/dist/css/tom-select.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.4.3/dist/js/tom-select.complete.min.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @yield('css')

</head>

<style>
    /*Dashboard */
    :root {
        --active-pink: {{ $estiloActivo->color ?? '#269ad5' }};
        --text-main: #1e2a4a;
        --text-soft: #56618a;
        --sidebar-bg: #ffffff;
        --hover-bg: #f0f6ff;
    }

    * {
        font-family: 'Poppins', sans-serif;
    }

    body {
        margin: 0;
        background: #f4f6f9;
    }
    .sidebar-left {
        position: fixed;
        left: 0;
        top: 0;
        width: 270px;
        height: 100vh;
        background: var(--sidebar-bg);
        box-shadow: 2px 0 18px rgba(233, 234, 238, 0.06);
        z-index: 1000;
        display: flex;
        flex-direction: column;
    }
    .sidebar-header {
        height: 90px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .sidebar-header img {
        max-width: 56px;
        max-height: 56px;
        object-fit: contain;
    }

    .nano {
        flex: 1;
        overflow-y: auto;
        display: flex;
        flex-direction: column;
    }

    .nano::-webkit-scrollbar {
        width: 4px;
    }

    .nano::-webkit-scrollbar-thumb {
        background: #e5e7f5;
        border-radius: 10px;
    }

    .nano-content {
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .nav-main {
        list-style: none;
        padding: 6px 14px;
        margin: 0;
        flex: 1;
    }

    .nav-main > li {
        list-style: none;
        margin-bottom: 4px;
    }

    .nav-link {
        display: flex;
        align-items: center;
        gap: 13px;
        color: var(--text-main);
        text-decoration: none;
        padding: 11px 14px;
        border-radius: 12px;
        font-size: 14.5px;
        font-weight: 500;
        transition: background .15s ease, color .15s ease;
    }

    .nav-link i {
        width: 20px;
        text-align: center;
        font-size: 16px;
        color: var(--text-soft);
        flex-shrink: 0;
    }

    .nav-link .chevron {
        margin-left: auto;
        font-size: 12px;
        color: #b7bfd9;
    }

    .nav-link .badge-beta {
        margin-left: auto;
        margin-right: 6px;
        background: #ffb020;
        color: #fff;
        font-size: 10px;
        font-weight: 700;
        padding: 2px 8px;
        border-radius: 20px;
        letter-spacing: .3px;
    }

    .nav-link:hover {
        background: var(--hover-bg);
        color: var(--active-pink);
    }

    .nav-link:hover i,
    .nav-link:hover .chevron {
        color: var(--active-pink);
        
    }

    /* Active / selected item -> pink */
    .nav-active > .nav-link,
    .nav-link.is-active {
        background: var(--active-pink);
        color: #fff;
    }

    .nav-active > .nav-link i,
    .nav-link.is-active i,
    .nav-active > .nav-link .chevron,
    .nav-link.is-active .chevron {
        color: #fff;
    }

    .nav-parent > .nav-link {
        font-weight: 500;
    }

    .nav-children {
        display: none;
        list-style: none;
        padding-left: 18px;
        margin: 2px 0 4px 0;
    }

    .nav-parent:hover > .nav-children {
        display: block;
    }

    .nav-children .nav-link {
        font-size: 13.5px;
        padding: 8px 14px;
    }

    .sidebar-footer {
        border-top: 1px solid #eef0f7;
        padding: 16px 14px 22px 14px;
        flex-shrink: 0;
    }

    .sidebar-footer .nav-link {
        color: var(--text-white);
    }
    .topbar {
        position: fixed;
        top: 0;
        left: 270px;
        right: 0;
        height: 70px;
        background: #fff;
        box-shadow: 0 2px 12px rgba(30, 42, 74, .05);
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 22px;
        gap: 14px;
        z-index: 900;
        transition: left .25s ease;
    }

    .topbar-left {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 0;
    }

    .sidebar-toggle {
        background: none;
        border: none;
        width: 38px;
        height: 38px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--text-soft);
        font-size: 16px;
        cursor: pointer;
        flex-shrink: 0;
    }

    .sidebar-toggle:hover {
        background: var(--hover-bg);
        color: var(--active-pink);
    }

    .topbar-shortcuts {
        display: flex;
        align-items: center;
        gap: 8px;
        overflow-x: auto;
        scrollbar-width: none;
    }

    .topbar-shortcuts::-webkit-scrollbar {
        display: none;
    }

    .shortcut-btn {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 3px;
        min-width: 54px;
        padding: 6px 10px;
        border-radius: 10px;
        background: #f4f5fb;
        color: var(--text-soft);
        text-decoration: none;
        font-size: 10.5px;
        font-weight: 600;
        flex-shrink: 0;
    }

    .shortcut-btn i {
        font-size: 15px;
        color: var(--text-main);
    }

    .shortcut-btn:hover {
        background: var(--hover-bg);
        color: var(--active-pink);
    }

    .shortcut-btn:hover i {
        color: var(--active-pink);
    }

    .topbar-right {
        display: flex;
        align-items: center;
        gap: 16px;
        flex-shrink: 0;
    }

    .demo-badge {
        background: linear-gradient(135deg, #269ad5);
        color: #fff;
        border-radius: 12px;
        padding: 6px 16px;
        text-align: center;
        line-height: 1.25;
        flex-shrink: 0;
    }

    .demo-badge strong {
        display: block;
        font-size: 12.5px;
        font-weight: 700;
    }

    .demo-badge span {
        display: block;
        font-size: 10px;
        opacity: .9;
    }

    .icon-btn {
        position: relative;
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--text-main);
        font-size: 17px;
        flex-shrink: 0;
    }

    .icon-btn:hover {
        background: var(--hover-bg);
    }

    .icon-btn .count {
        position: absolute;
        top: 2px;
        right: 2px;
        min-width: 16px;
        height: 16px;
        padding: 0 3px;
        border-radius: 20px;
        background: #3f6fff;
        color: #fff;
        font-size: 9.5px;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .icon-btn.notif .count {
        background: #1bc405;
    }

    .admin-block {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-shrink: 0;
    }

    .admin-text {
        text-align: right;
        line-height: 1.25;
    }

    .admin-text strong {
        display: block;
        font-size: 13px;
        color: var(--text-main);
    }

    .admin-text span {
        display: block;
        font-size: 11px;
        color: var(--text-soft);
    }

    .admin-avatar {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: #eef0f7;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--text-soft);
        font-size: 18px;
        flex-shrink: 0;
    }

    .sidebar-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(20, 24, 42, .45);
        z-index: 999;
    }

    .main-content {
        margin-left: 270px;
        margin-top: 70px;
        min-height: calc(100vh - 70px);
        padding: 25px;
        transition: margin-left .25s ease;
    }
    body.sidebar-collapsed .sidebar-left {
        left: -270px;
    }

    body.sidebar-collapsed .topbar {
        left: 0;
    }

    body.sidebar-collapsed .main-content {
        margin-left: 0;
    }

    .sidebar-toggle i {
        transition: transform .25s ease;
    }

    body.sidebar-collapsed .sidebar-toggle i {
        transform: rotate(180deg);
    }

    @media (max-width: 991.98px) {
        .sidebar-left {
            box-shadow: 4px 0 24px rgba(20, 24, 42, .18);
        }

        body:not(.sidebar-collapsed) .sidebar-overlay {
            display: block;
        }

        .topbar {
            left: 0;
            padding: 0 14px;
            gap: 8px;
        }

        .main-content {
            margin-left: 0;
            padding: 16px;
        }

        .topbar-shortcuts {
            display: none;
        }

        .admin-text {
            display: none;
        }

        .demo-badge span {
            display: none;
        }

        .demo-badge {
            padding: 6px 10px;
        }

        .demo-badge strong {
            font-size: 10.5px;
        }
    }         
</style>

<body>
    <div id="sidebarOverlay" class="sidebar-overlay"></div>
        <aside id="sidebar-left" class="sidebar-left">
            <div class="sidebar-header">
                <a href="{{ route('dashboard') }}" class="logo">
                    <img src="{{ asset('image/logo.jpeg') }}" alt="Logo">
                </a>
            </div>
            <div class="nano">
                <div class="nano-content">
                    <nav id="menu" class="nav-main-wrapper">
                        <ul class="nav-main">
                            @can('admin.dashboard') 
                                <li class="{{ request()->routeIs('dashboard') ? 'nav-active' : '' }}">
                                    <a class="nav-link" href="{{ route('dashboard') }}">
                                        <i class="fa-regular fa-compass"></i>
                                        <span>DASHBOARD</span>
                                    </a>
                                </li>
                            @endcan

                            {{-- CLIENTES --}}
                            <li class="nav-parent {{ request()->routeIs('admin.cliente','admin.cliente.reporte') ? 'nav-expanded' : '' }}"
                                style="{{ request()->routeIs( 'admin.cliente','admin.cliente.reporte') ? 'display: block;' : '' }}">
                                <a class="nav-link" href="#">
                                    <i class="fas fa-users"></i>
                                    <span>Clientes</span>
                                    <i class="fas fa-chevron-down chevron"></i>
                                </a>
                                <ul class="nav-children"
                                    style="{{ request()->routeIs() ? 'display: block !important;' : '' }}">

                                    <li class="{{ request()->routeIs() ? 'nav-active' : '' }}">
                                        <a class="nav-link" href="">
                                            <i class="fas fa-list-ul"></i>
                                            <span>Lista de Clientes</span>
                                        </a>
                                    </li>
                                </ul>
                                <ul class="nav-children"
                                    style="{{ request()->routeIs('admin.cliente') ? 'display: block !important;' : '' }}">
                                    <li class="{{ request()->routeIs('admin.cliente') ? 'nav-active' : '' }}">
                                        <a class="nav-link" href="{{ route('admin.cliente') }}">
                                            <i class="fas fa-user-plus"></i>
                                            <span>Nuevo Cliente</span>
                                        </a>
                                    </li>
                                </ul>
                                <ul class="nav-children"
                                    style="{{ request()->routeIs('admin.cliente.reporte') ? 'display: block !important;' : '' }}">
                                    <li class="{{ request()->routeIs('admin.cliente.reporte') ? 'nav-active' : '' }}">
                                        <a class="nav-link" href="{{ route('admin.cliente.reporte') }}">
                                            <i class="fas fa-user-plus"></i>
                                            <span>Reporte</span>
                                        </a>
                                    </li>
                                </ul>
                            </li>

                            {{-- PRÉSTAMOS --}}
                            <li class="nav-parent {{ request()->routeIs('admin.prestamo','admin.prestamo.create','admin.prestamo.reporte','admin.prestamo.cuota') ? 'nav-expanded' : '' }}"
                                style="{{ request()->routeIs('admin.prestamo.index') ? 'display: block;' : '' }}">
                                <a class="nav-link" href="#">
                                    <i class="fas fa-hand-holding-dollar"></i>
                                    <span>Préstamos</span>
                                    <i class="fas fa-chevron-down chevron"></i>
                                </a>

                                <ul class="nav-children"
                                    style="{{ request()->routeIs('admin.prestamo') ? 'display: block !important;' : '' }}">
                                    <li class="{{ request()->routeIs('admin.prestamo') ? 'nav-active' : '' }}">
                                        <a class="nav-link" href="{{ route('admin.prestamo') }}">
                                            <i class="fas fa-file-invoice-dollar"></i>
                                            <span>Todos los Préstamos</span>
                                        </a>
                                    </li>
                                </ul>

                                <ul class="nav-children"
                                    style="{{ request()->routeIs('admin.prestamo.create') ? 'display: block !important;' : '' }}">
                                    <li class="{{ request()->routeIs('admin.prestamo.create') ? 'nav-active' : '' }}">
                                        <a class="nav-link" href="{{ route('admin.prestamo.create') }}">
                                            <i class="fas fa-circle-plus"></i>
                                            <span>Nuevo Préstamo</span>
                                        </a>
                                    </li>
                                </ul>

                                <ul class="nav-children"
                                    style="{{ request()->routeIs('admin.prestamo.reporte') ? 'display: block !important;' : '' }}">
                                    <li class="{{ request()->routeIs('admin.prestamo.reporte') ? 'nav-active' : '' }}">
                                        <a class="nav-link" href="{{ route('admin.prestamo.reporte') }}">
                                            <i class="fas fa-circle-check"></i>
                                            <span>Reporte de Préstamos</span>
                                        </a>
                                    </li>
                                </ul>

                                <ul class="nav-children"
                                    style="{{ request()->routeIs('admin.cuota.reporte') ? 'display: block !important;' : '' }}">
                                    <li class="{{ request()->routeIs('admin.cuota.reporte') ? 'nav-active' : '' }}">
                                        <a class="nav-link" href="{{ route('admin.cuota.reporte') }}">
                                            <i class="fas fa-circle-exclamation"></i>
                                            <span>Reporte de Cuotas de Préstamos </span>
                                        </a>
                                    </li>
                                </ul>

                            </li>


                            {{-- PAGOS --}}
                            <li class="nav-parent">
                                <a class="nav-link" href="#">
                                    <i class="fas fa-money-bill-wave"></i>
                                    <span>Pagos</span>
                                    <i class="fas fa-chevron-down chevron"></i>
                                </a>
                                <ul class="nav-children">
                                    <li><a class="nav-link" href="#"><i class="fas fa-cash-register"></i> <span>Registro de Pagos</span></a></li>
                                    <li><a class="nav-link" href="#"><i class="fas fa-clock"></i> <span>Pagos Pendientes</span></a></li>
                                </ul>
                            </li>

                            {{-- FACTURACIÓN --}}
                            <li class="nav-parent">
                                <a class="nav-link" href="#">
                                    <i class="fas fa-file-invoice"></i>
                                    <span>Facturación</span>
                                    <i class="fas fa-chevron-down chevron"></i>
                                </a>
                                <ul class="nav-children">
                                    <li><a class="nav-link" href="#"><i class="fas fa-file-lines"></i> <span>Nueva Factura</span></a></li>
                                    <li><a class="nav-link" href="#"><i class="fas fa-receipt"></i> <span>Nueva Boleta</span></a></li>
                                    <li><a class="nav-link" href="#"><i class="fas fa-list-check"></i> <span>Lista de Comprobantes</span></a></li>
                                </ul>
                            </li>

                            {{-- CAJA --}}
                            <li class="nav-parent">
                                <a class="nav-link" href="#">
                                    <i class="fas fa-cash-register"></i>
                                    <span>Caja</span>
                                    <i class="fas fa-chevron-down chevron"></i>
                                </a>
                                <ul class="nav-children">
                                    <li><a class="nav-link" href="#"><i class="fas fa-lock"></i> <span>Abrir Caja</span></a></li>
                                    <li><a class="nav-link" href="#"><i class="fas fa-clock-rotate-left"></i> <span>Historial de Caja</span></a></li>
                                </ul>
                            </li>

                            {{-- USUARIOS --}}
                            <li class="nav-parent {{ request()->routeIs('admin.usuario') ? 'nav-expanded' : '' }}"
                                style="{{ request()->routeIs('admin.usuario') ? 'display: block;' : '' }}">
                                <a class="nav-link" href="#">
                                    <i class="fas fa-users"></i>
                                    <span>Usuarios</span>
                                    <i class="fas fa-chevron-down chevron"></i>
                                </a>

                                <ul class="nav-children"
                                    style="{{ request()->routeIs('admin.usuario') ? 'display: block !important;' : '' }}">

                                    <li class="{{ request()->routeIs('admin.usuario') ? 'nav-active' : '' }}">
                                        <a class="nav-link" href="{{ route('admin.usuario') }}">
                                            <i class="fas fa-user-plus"></i>
                                            <span>Gestión de Usuarios</span>
                                        </a>
                                    </li>

                                </ul>
                            </li>
                            {{-- SUCURSALES --}}
                            <li class="nav-parent {{ request()->routeIs('admin.sucursal') ? 'nav-expanded' : '' }}"
                                style="{{ request()->routeIs('admin.sucursal') ? 'display: block;' : '' }}">

                                <a class="nav-link" href="#">
                                    <i class="fas fa-building"></i>
                                    <span>Sucursales</span>
                                    <i class="fas fa-chevron-down chevron"></i>
                                </a>
                                <ul class="nav-children"
                                    style="{{ request()->routeIs('admin.sucursal') ? 'display: block !important;' : '' }}">
                                    <li class="{{ request()->routeIs('admin.sucursal') ? 'nav-active' : '' }}">
                                        <a class="nav-link" href="{{ route('admin.sucursal') }}">
                                            <i class="fas fa-plus-circle"></i>
                                            <span>Gestión de Sucursales</span>
                                        </a>
                                    </li>
                                </ul>
                            </li>

                        </ul>
                    </nav>
                </div>
            </div>

            <!-- CONTENEDOR PRINCIPAL -->
            <div class="relative">
                <button type="button" onclick="document.getElementById('configuracionMenu').classList.toggle('hidden')"
                    class="flex items-center gap-3 px-3 py-2 text-gray-700 text-sm font-medium w-full">
                    <i class="fa-solid fa-gear text-gray-500 text-lg"></i>
                    <span>Configuración y más</span>
                </button>
                <!-- MENÚ DESPLEGABLE -->
                <div id="configuracionMenu" class="hidden absolute bottom-full left-0 mb-2 w-72 bg-white rounded-xl shadow-xl border border-gray-200 p-2 z-50">
                    <a href="{{ route('configuracion.menu') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-gray-50 text-gray-700 text-sm font-medium transition-colors">
                        <i class="fa-solid fa-briefcase text-gray-600 w-5 text-base"></i>
                        <span>Configuraciones Globales</span>
                    </a>
                </div>
            </div>
        </aside>

    </div>
    </aside>
    <header class="topbar">
        <div class="topbar-left">
            <button id="sidebarToggle" class="sidebar-toggle group transition-transform duration-200 hover:scale-105 active:scale-95" type="button" aria-label="Mostrar/ocultar menú">
                <i class="fas fa-bars transition-transform duration-200 group-hover:rotate-90"></i>
            </button>
        </div>
        <div class="topbar-right">
            <div class="demo-badge">
                <strong>Modo: DEMO</strong>
                <span>Conectado a SUNAT</span>
            </div>
            
            <a href="#" class="icon-btn notif">
                <i class="fas fa-bell"></i>
                <span class="count">4</span>
            </a>

            <div class="admin-block" style="position: relative; cursor: pointer;" onclick="document.getElementById('logoutMenu').classList.toggle('d-none')">
                <div class="admin-text">
                    <strong>{{ Auth::user()->name }}</strong>
                    <span>{{ Auth::user()->email }}</span>
                </div>
                <div class="admin-avatar">
                    <i class="fas fa-circle-user"></i>
                </div>
                <!-- Menú desplegable -->
                <div id="logoutMenu" class="d-none" style="position: absolute; top: 50px; right: 0; background: white; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,.15); min-width: 220px; z-index: 9999; overflow: hidden; font-family: sans-serif;">
                    <!-- Sección Cambiar Sucursal -->
                    <div style="border-top: 1px solid #eaeaea; border-bottom: 1px solid #eaeaea; padding: 12px 16px;">
                        <span style="display: block; font-size: 12px; color: #666; margin-bottom: 6px;">Cambiar Sucursal:</span>
                        <select style="width: 100%; padding: 8px 12px; border: 1px solid #ccc; border-radius: 6px; background: #fff; font-size: 14px; outline: none; cursor: pointer;">
                            <option value="principal">Oficina Principal</option>
                            <!-- Agrega más sucursales aquí si las necesitas -->
                        </select>
                    </div>

                    <!-- Cerrar Sesión -->
                    <div style="padding: 4px 0;">
                        <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                            @csrf
                            <button type="submit"
                                style="width: 100%; border: none; background: none; padding: 10px 16px; text-align: left; cursor: pointer; display: flex; align-items: center; color: #333; font-size: 14px;" onmouseover="this.style.background='#f8f9fa'" onmouseout="this.style.background='transparent'">
                                <i class="fas fa-right-from-bracket" style="width: 20px; margin-right: 10px; color: #666;"></i>
                                Cerrar Sesión
                            </button>
                        </form>
                    </div>

                </div>
            </div>

        </div>

    </header>
    <main class="main-content">
        @yield('content')
    </main>

    @yield('js')
    {{-- ================= MENSAJE FLOTANTE DE ÉXITO ================= --}}
    @if (session('success'))
        <div id="alertaExito"
            class="fixed top-4 left-1/2 -translate-x-1/2 z-[9999]">
            <div class="flex items-center gap-2 bg-green-50 border border-green-100
                        text-green-600 text-sm font-medium px-5 py-2.5
                        rounded-lg shadow-sm">
                <i class="fa-solid fa-circle-check text-green-500"></i>
                <span>{{ session('success') }}</span>
            </div>
        </div>
    @endif

    {{-- ================= MENSAJE FLOTANTE DE ERROR ================= --}}
    @if (session('error'))
        <div id="alertaError"
            class="fixed top-4 left-1/2 -translate-x-1/2 z-[9999]">
            <div class="flex items-center gap-2 bg-red-50 border border-red-100
                        text-red-600 text-sm font-medium px-5 py-2.5
                        rounded-lg shadow-sm">
                <i class="fa-solid fa-circle-exclamation text-red-500"></i>
                <span>{{ session('error') }}</span>
            </div>
        </div>
    @endif

    {{-- ================= MODAL DE ELIMINACIÓN ================= --}}
    <div id="modalEliminar"
        class="hidden fixed inset-0 z-[99999] flex items-start justify-center pt-24">

        <div class="absolute inset-0 bg-black/20"
            onclick="cerrarModalEliminar()"></div>

        <div class="relative bg-white rounded-2xl shadow-xl w-full max-w-md mx-4 p-6">
            <div class="flex items-center justify-between mb-5">
                <h2 class="text-lg font-semibold text-slate-800">Eliminar</h2>

                <button type="button" onclick="cerrarModalEliminar()"
                    class="text-slate-400 hover:text-slate-600">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <div class="flex items-center gap-3 mb-8">
                <i class="fa-solid fa-triangle-exclamation text-amber-500 text-lg"></i>
                <p class="text-sm text-slate-600">
                    ¿Desea eliminar el registro?
                </p>
            </div>

            <form id="formEliminar" action="#" method="POST">
                @csrf
                @method('DELETE')

                <div class="flex justify-end gap-3">
                    <button type="button" onclick="cerrarModalEliminar()"
                        class="px-4 py-2 rounded-md border border-slate-200 text-slate-600 text-sm font-semibold hover:bg-slate-50">
                        Cancelar
                    </button>

                    <button type="submit"
                        class="px-4 py-2 rounded-md bg-[#D50000] hover:bg-red-700 text-white text-sm font-semibold">
                        Eliminar
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- ================= FUNCIONES JAVASCRIPT ================= --}}
    <script>
        window.confirmarEliminar = function(url) {
            const modal = document.getElementById('modalEliminar');
            const formulario = document.getElementById('formEliminar');

            if (modal && formulario) {
                formulario.action = url;
                modal.classList.remove('hidden');
            }
        };

        window.cerrarModalEliminar = function() {
            const modal = document.getElementById('modalEliminar');

            if (modal) {
                modal.classList.add('hidden');
            }
        };

        document.addEventListener('DOMContentLoaded', function() {
            ['alertaExito', 'alertaError'].forEach(function(id) {
                const alerta = document.getElementById(id);

                if (alerta) {
                    setTimeout(function() {
                        alerta.style.transition = 'opacity .4s ease';
                        alerta.style.opacity = '0';

                        setTimeout(function() {
                            alerta.remove();
                        }, 400);
                    }, 3000);
                }
            });
        });
    </script>

    <script>
        (function () {
            const toggleBtn = document.getElementById('sidebarToggle');
            const overlay   = document.getElementById('sidebarOverlay');
            if (window.innerWidth <= 991.98) {
                document.body.classList.add('sidebar-collapsed');
            }
            toggleBtn.addEventListener('click', function () {
                document.body.classList.toggle('sidebar-collapsed');
            });
            overlay.addEventListener('click', function () {
                document.body.classList.add('sidebar-collapsed');
            });
            document.querySelectorAll('.nav-link').forEach(function (link) {
                link.addEventListener('click', function () {
                    document.querySelectorAll('.nav-link.is-active')
                        .forEach(function (el) { el.classList.remove('is-active'); });
                    link.classList.add('is-active');
                });
            });
            window.addEventListener('resize', function () {
                if (window.innerWidth > 991.98) {
                    document.body.classList.remove('sidebar-collapsed');
                } else {
                    document.body.classList.add('sidebar-collapsed');
                }
            });
        })();
    </script>

</body>
</html>
