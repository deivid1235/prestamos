@extends('layouts.admin.app')
@section('title', 'Cliente')
@section('js')
@endsection
@section('content')
   
<h1 class="flex items-center gap-2 text-sm font-semibold text-slate-700 mb-4">
    <i class="fa-solid fa-chart-pie text-slate-600"></i>
    Reportes de Clientes
</h1>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-6">
    <div class="group relative overflow-hidden bg-gradient-to-br from-white via-white to-blue-50/70 border border-slate-200/90 border-b-4 border-b-blue-500 rounded-2xl p-4 shadow-[0_8px_20px_-6px_rgba(37,99,235,0.18)] hover:shadow-[0_16px_28px_-6px_rgba(37,99,235,0.28)] transition-all duration-300 ease-out hover:-translate-y-1.5 active:translate-y-0.5 cursor-default">
        <div class="absolute -right-6 -bottom-6 w-24 h-24 rounded-full bg-blue-500/5 group-hover:scale-150 transition-transform duration-500 pointer-events-none"></div>
        <div class="relative flex items-center justify-between">
            <div>
                <div class="flex items-center gap-1.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Total de Clientes</p>
                </div>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-800 mt-1.5 tracking-tight transition-transform duration-300 group-hover:translate-x-0.5">
                    {{ $totalClientes }}
                </h2>
            </div>
            <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-blue-500 to-blue-600 text-white shadow-lg shadow-blue-500/35 ring-1 ring-white/40 flex items-center justify-center transition-all duration-300 group-hover:scale-110 group-hover:rotate-6">
                <i class="fa-solid fa-users text-lg"></i>
            </div>
        </div>
    </div>
    <div class="group relative overflow-hidden bg-gradient-to-br from-white via-white to-emerald-50/70 border border-slate-200/90 border-b-4 border-b-emerald-500 rounded-2xl p-4 shadow-[0_8px_20px_-6px_rgba(16,185,129,0.18)] hover:shadow-[0_16px_28px_-6px_rgba(16,185,129,0.28)] transition-all duration-300 ease-out hover:-translate-y-1.5 active:translate-y-0.5 cursor-default">
        <div class="absolute -right-6 -bottom-6 w-24 h-24 rounded-full bg-emerald-500/5 group-hover:scale-150 transition-transform duration-500 pointer-events-none"></div>
        <div class="relative flex items-center justify-between">
            <div>
                <div class="flex items-center gap-1.5">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                    </span>
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Clientes Activos</p>
                </div>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-emerald-600 mt-1.5 tracking-tight transition-transform duration-300 group-hover:translate-x-0.5">
                    {{ $clientesActivos }}
                </h2>
            </div>
            <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-emerald-500 to-emerald-600 text-white shadow-lg shadow-emerald-500/35 ring-1 ring-white/40 flex items-center justify-center transition-all duration-300 group-hover:scale-110 group-hover:rotate-6">
                <i class="fa-solid fa-user-check text-lg"></i>
            </div>
        </div>
    </div>

    <div class="group relative overflow-hidden bg-gradient-to-br from-white via-white to-rose-50/70 border border-slate-200/90 border-b-4 border-b-rose-500 rounded-2xl p-4 shadow-[0_8px_20px_-6px_rgba(244,63,94,0.18)] hover:shadow-[0_16px_28px_-6px_rgba(244,63,94,0.28)] transition-all duration-300 ease-out hover:-translate-y-1.5 active:translate-y-0.5 cursor-default">
        <div class="absolute -right-6 -bottom-6 w-24 h-24 rounded-full bg-rose-500/5 group-hover:scale-150 transition-transform duration-500 pointer-events-none"></div>
        <div class="relative flex items-center justify-between">
            <div>
                <div class="flex items-center gap-1.5">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-rose-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-rose-500"></span>
                    </span>
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Clientes Inactivos</p>
                </div>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-rose-600 mt-1.5 tracking-tight transition-transform duration-300 group-hover:translate-x-0.5">
                    {{ $clientesInactivos }}
                </h2>
            </div>
            <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-rose-500 to-rose-600 text-white shadow-lg shadow-rose-500/35 ring-1 ring-white/40 flex items-center justify-center transition-all duration-300 group-hover:scale-110 group-hover:-rotate-6">
                <i class="fa-solid fa-user-xmark text-lg"></i>
            </div>
        </div>
    </div>
    <div class="group relative overflow-hidden bg-gradient-to-br from-white via-white to-orange-50/70 border border-slate-200/90 border-b-4 border-b-orange-500 rounded-2xl p-4 shadow-[0_8px_20px_-6px_rgba(249,115,22,0.18)] hover:shadow-[0_16px_28px_-6px_rgba(249,115,22,0.28)] transition-all duration-300 ease-out hover:-translate-y-1.5 active:translate-y-0.5 cursor-default">
        <div class="absolute -right-6 -bottom-6 w-24 h-24 rounded-full bg-orange-500/5 group-hover:scale-150 transition-transform duration-500 pointer-events-none"></div>
        <div class="relative flex items-center justify-between">
            <div>
                <div class="flex items-center gap-1.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-orange-500"></span>
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Tipos de Clientes</p>
                </div>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-orange-600 mt-1.5 tracking-tight transition-transform duration-300 group-hover:translate-x-0.5">
                    {{ $totalTiposClientes }}
                </h2>
            </div>
            <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-orange-500 to-orange-600 text-white shadow-lg shadow-orange-500/35 ring-1 ring-white/40 flex items-center justify-center transition-all duration-300 group-hover:scale-110 group-hover:rotate-6">
                <i class="fa-solid fa-layer-group text-lg"></i>
            </div>
        </div>
    </div>
</div>

<div class="bg-white border border-slate-200/80 rounded-2xl shadow-[0_4px_16px_rgba(15,23,42,0.04)] p-4 sm:p-6">
    <!-- Botón de filtros -->
    <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
        <button type="button"
                onclick="document.getElementById('panelFiltros').classList.toggle('hidden')"
                class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-lg border border-slate-200 bg-white text-slate-700 text-xs sm:text-sm font-semibold hover:bg-neutral-950 hover:text-white hover:border-neutral-950 transition-colors cursor-pointer">
            <i class="fa-solid fa-filter text-xs"></i>
            <span>Mostrar filtros</span>
        </button>
    </div>

    <!-- Panel de búsqueda -->
    <div id="panelFiltros" class="{{ request()->filled('buscar') ? '' : 'hidden' }} mt-4 p-4 rounded-xl bg-slate-50/90 border border-slate-200/70">
        <form action="{{ url('/admin/cliente/reporte') }}" method="GET">
            <div class="flex flex-col sm:flex-row gap-3 items-stretch sm:items-center">
                <div class="relative w-full sm:flex-1 sm:max-w-xl">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                    <input type="text" id="buscador" name="buscar" value="{{ request('buscar') }}" placeholder="Buscar cliente, documento o correo..."
                    class="w-full pl-9 pr-4 py-2 rounded-lg border border-slate-200 bg-white text-sm text-slate-700 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-900">
                </div>
                <div class="flex gap-2 w-full sm:w-auto">
                    <button type="submit" class="flex-1 sm:flex-initial px-4 py-2 rounded-lg bg-neutral-950 text-white text-xs sm:text-sm font-semibold hover:bg-neutral-800 transition-colors cursor-pointer"
                    style="background-color: var(--active-pink);">
                        Buscar
                    </button>
                    <a href="{{ url('/admin/cliente/reporte') }}" class="flex-1 sm:flex-initial text-center px-4 py-2 rounded-lg border border-slate-200 bg-white text-slate-700 text-xs sm:text-sm font-semibold hover:bg-slate-100 transition-colors">
                    Limpiar
                    </a>
                </div>
            </div>
        </form>
    </div>

    <!-- Tabla de clientes -->
    <div class="mt-5 border border-slate-200/80 rounded-xl overflow-x-auto">
        <table class="w-full min-w-[1000px] table-auto border-collapse text-left text-xs sm:text-sm">
            <thead>
                <tr class="bg-slate-50/90 border-b border-slate-200/80 text-[11px] uppercase tracking-wider text-slate-900">
                    <th class="py-3.5 px-4 font-bold w-14">#</th>
                    <th class="py-3.5 px-4 font-bold">Cliente</th>
                    <th class="py-3.5 px-4 font-bold">Documento</th>
                    <th class="py-3.5 px-4 font-bold">Teléfono</th>
                    <th class="py-3.5 px-4 font-bold">Correo electrónico</th>
                    <th class="py-3.5 px-4 font-bold">Tipo de cliente</th>
                    <th class="py-3.5 px-4 font-bold">Estado</th>
                    <th class="py-3.5 px-4 font-bold text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($clientes as $index => $cliente)
                    <tr class="hover:bg-slate-50/60 transition-colors">
                        <td class="py-3.5 px-4 text-slate-500 font-medium align-middle">
                            {{ $index + 1 }}
                        </td>

                        <td class="py-3.5 px-4 align-middle">
                            <div class="flex items-center gap-3">
                                @if($cliente->foto)
                                    <img src="{{ asset('storage/' . $cliente->foto) }}"  class="w-10 h-10 rounded-full object-cover border border-slate-200 shrink-0" alt="Foto del cliente">
                                @else
                                    <div class="w-10 h-10 rounded-full bg-slate-100 border border-slate-200 flex items-center justify-center shrink-0">
                                        <i class="fa-solid fa-user text-slate-600 text-sm"></i>
                                    </div>
                                @endif
                                <div class="min-w-0">
                                    <p class="font-bold text-slate-900 uppercase tracking-tight truncate">{{ $cliente->nombre }} {{ $cliente->apellidos }}</p>
                                    <p class="text-xs text-slate-400 mt-0.5">ID: {{ $cliente->id }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="py-3.5 px-4 text-slate-600 font-medium align-middle whitespace-nowrap">{{ $cliente->numero_documento }}</td>
                        <td class="py-3.5 px-4 text-slate-600 align-middle whitespace-nowrap">{{ $cliente->telefono_personal }}</td>
                        <td class="py-3.5 px-4 text-slate-600 align-middle">{{ $cliente->correo_electronico ?? 'Sin correo' }}</td>
                        <td class="py-3.5 px-4 text-slate-700 align-middle whitespace-nowrap">{{ $cliente->tipoCliente->nombre ?? 'Sin categoría' }}</td>
                        <td class="py-3.5 px-4 align-middle whitespace-nowrap">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold
                                {{ $cliente->estado ? 'bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-600/20' : 'bg-rose-50 text-rose-700 ring-1 ring-inset ring-rose-600/20' }}">
                                <span class="relative flex h-2 w-2">
                                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full opacity-75
                                        {{ $cliente->estado ? 'bg-emerald-400' : 'bg-rose-400' }}"></span>
                                    <span class="relative inline-flex rounded-full h-2 w-2
                                        {{ $cliente->estado ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                                </span>
                                {{ $cliente->estado ? 'Activo' : 'Inactivo' }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-right align-middle whitespace-nowrap">
                            <a href="{{ route('admin.cliente.reporte.pdf', ['cliente' => $cliente->id, 'accion' => 'descargar']) }}"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-200 bg-white text-xs font-semibold text-slate-700 hover:bg-neutral-950 hover:text-white hover:border-neutral-950 transition-colors"
                                title="Descargar PDF">
                                <i class="fa-solid fa-file-pdf text-rose-600"></i>
                                <span>PDF</span>
                            </a>
                            
                            <button type="button" onclick="const modal = document.getElementById('modalVerCliente{{ $cliente->id }}'); modal.classList.remove('hidden'); modal.classList.add('flex');"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-200 bg-white text-xs font-semibold text-slate-700 hover:bg-neutral-950 hover:text-white hover:border-neutral-950 transition-colors"
                                title="Visualizar PDF">

                                <i class="fa-solid fa-file-pdf text-rose-600"></i>
                                <span>Ver PDF</span>
                            </button>

                            <div id="modalVerCliente{{ $cliente->id }}" class="hidden fixed inset-0 z-[99999] items-center justify-center p-3 sm:p-5">
                                <div class="absolute inset-0 bg-black/10"
                                    onclick=" const modal = document.getElementById('modalVerCliente{{ $cliente->id }}'); modal.classList.add('hidden');modal.classList.remove('flex');">
                                </div>
                                <div class="relative z-10 bg-white w-full max-w-5xl h-[90vh] mx-auto rounded-2xl shadow-2xl flex flex-col overflow-hidden">
                                    <div class="shrink-0 flex items-center justify-between px-4 sm:px-6 py-4 border-b border-slate-200 bg-white">
                                        <div>
                                            <h2 class="text-base sm:text-lg font-bold text-slate-800">
                                                <i class="fa-solid fa-file-pdf text-red-600 mr-2"></i>
                                                Ficha del cliente
                                            </h2>
                                            <p class="text-sm text-slate-500">Cliente N° {{ $cliente->id }}</p>
                                        </div>
                                        <button type="button" onclick=" const modal = document.getElementById('modalVerCliente{{ $cliente->id }}'); modal.classList.add('hidden');modal.classList.remove('flex');"
                                            class="w-10 h-10 shrink-0 flex items-center justify-center rounded-xl bg-slate-100 hover:bg-red-100 text-slate-600 hover:text-red-600 transition">
                                            <i class="fa-solid fa-xmark text-xl"></i>
                                        </button>
                                    </div>
                                    <div class="flex-1 min-h-0 overflow-hidden bg-slate-200">
                                        <iframe src="{{ route('admin.cliente.reporte.pdf', $cliente->id) }}"
                                            class="w-full h-full border-0 block" title="Visualizar ficha del cliente">
                                        </iframe>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="py-10 text-center text-slate-500">
                            <i class="fa-solid fa-users text-3xl mb-2 block text-slate-300"></i>
                            No hay clientes registrados.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection