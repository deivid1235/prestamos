@extends('layouts.admin.app')
@section('title', 'Todos los Préstamos')
@section('js')
@endsection
@section('content')
    <h2 class="flex items-center gap-2 text-sm font-semibold text-slate-700 mb-4">
        <i class="fa-solid fa-chart-pie text-slate-600"></i>
        Reportes de Préstamos y Cuotas
    </h2>

    {{-- FILA 1: 6 tarjetas --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-6">

        <div class="group relative overflow-hidden bg-gradient-to-br from-white to-blue-50 border border-slate-200 border-b-4 border-b-blue-500 rounded-2xl p-4 shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
            <div class="flex items-center justify-between gap-2">
                <div>
                    <p class="text-[11px] font-semibold uppercase text-slate-500">Total Préstamos</p>
                    <h2 class="text-2xl font-extrabold text-slate-800 mt-1">
                        {{ $totalPrestamos }}
                    </h2>
                </div>
                <div class="w-10 h-10 shrink-0 rounded-xl bg-blue-500 text-white shadow-md flex items-center justify-center transition-transform duration-300 group-hover:scale-110 group-hover:rotate-6">
                    <i class="fa-solid fa-hand-holding-dollar text-base"></i>
                </div>
            </div>
        </div>

        <div class="group relative overflow-hidden bg-gradient-to-br from-white to-emerald-50 border border-slate-200 border-b-4 border-b-emerald-500 rounded-2xl p-4 shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
            <div class="flex items-center justify-between gap-2">
                <div>
                    <p class="text-[11px] font-semibold uppercase text-slate-500">Activos</p>
                    <h2 class="text-2xl font-extrabold text-emerald-600 mt-1">
                        {{ $prestamosActivos }}
                    </h2>
                </div>
                <div class="w-10 h-10 shrink-0 rounded-xl bg-emerald-500 text-white shadow-md flex items-center justify-center transition-transform duration-300 group-hover:scale-110 group-hover:rotate-6">
                    <i class="fa-solid fa-circle-check text-base"></i>
                </div>
            </div>
        </div>

        <div class="group relative overflow-hidden bg-gradient-to-br from-white to-rose-50 border border-slate-200 border-b-4 border-b-rose-500 rounded-2xl p-4 shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
            <div class="flex items-center justify-between gap-2">
                <div>
                    <p class="text-[11px] font-semibold uppercase text-slate-500">Inactivos</p>
                    <h2 class="text-2xl font-extrabold text-rose-600 mt-1">
                        {{ $prestamosInactivos }}
                    </h2>
                </div>
                <div class="w-10 h-10 shrink-0 rounded-xl bg-rose-500 text-white shadow-md flex items-center justify-center transition-transform duration-300 group-hover:scale-110 group-hover:rotate-6">
                    <i class="fa-solid fa-circle-xmark text-base"></i>
                </div>
            </div>
        </div>

        <div class="group relative overflow-hidden bg-gradient-to-br from-white to-orange-50 border border-slate-200 border-b-4 border-b-orange-500 rounded-2xl p-4 shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
            <div class="flex items-center justify-between gap-2">
                <div>
                    <p class="text-[11px] font-semibold uppercase text-slate-500">Monto Prestado</p>
                    <h2 class="text-lg font-extrabold text-orange-600 mt-1">
                        S/ {{ number_format($montoTotalPrestado, 2) }}
                    </h2>
                </div>
                <div class="w-10 h-10 shrink-0 rounded-xl bg-orange-500 text-white shadow-md flex items-center justify-center transition-transform duration-300 group-hover:scale-110 group-hover:rotate-6">
                    <i class="fa-solid fa-sack-dollar text-base"></i>
                </div>
            </div>
        </div>

        <div class="group relative overflow-hidden bg-gradient-to-br from-white to-teal-50 border border-slate-200 border-b-4 border-b-teal-500 rounded-2xl p-4 shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
            <div class="flex items-center justify-between gap-2">
                <div>
                    <p class="text-[11px] font-semibold uppercase text-slate-500">Dinero Recaudado</p>
                    <h2 class="text-lg font-extrabold text-teal-600 mt-1">
                        S/ {{ number_format($totalRecaudado, 2) }}
                    </h2>
                </div>
                <div class="w-10 h-10 shrink-0 rounded-xl bg-teal-500 text-white shadow-md flex items-center justify-center transition-transform duration-300 group-hover:scale-110 group-hover:rotate-6">
                    <i class="fa-solid fa-coins text-base"></i>
                </div>
            </div>
        </div>

        <div class="group relative overflow-hidden bg-gradient-to-br from-white to-amber-50 border border-slate-200 border-b-4 border-b-amber-500 rounded-2xl p-4 shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
            <div class="flex items-center justify-between gap-2">
                <div>
                    <p class="text-[11px] font-semibold uppercase text-slate-500">Saldo Pendiente</p>
                    <h2 class="text-lg font-extrabold text-amber-600 mt-1">
                        S/ {{ number_format($saldoPendiente, 2) }}
                    </h2>
                </div>
                <div class="w-10 h-10 shrink-0 rounded-xl bg-amber-500 text-white shadow-md flex items-center justify-center transition-transform duration-300 group-hover:scale-110 group-hover:rotate-6">
                    <i class="fa-solid fa-wallet text-base"></i>
                </div>
            </div>
        </div>

    </div>

    {{-- FILA 2: 5 tarjetas --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4 mb-6">

        <div class="group relative overflow-hidden bg-gradient-to-br from-white to-indigo-50 border border-slate-200 border-b-4 border-b-indigo-500 rounded-2xl p-4 shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
            <p class="text-xs font-semibold uppercase text-slate-500">Total de Cuotas</p>
            <div class="flex items-center justify-between mt-2">
                <h2 class="text-2xl font-extrabold text-indigo-600">
                    {{ $totalCuotas }}
                </h2>
                <div class="w-10 h-10 rounded-xl bg-indigo-500 text-white shadow-md flex items-center justify-center transition-transform duration-300 group-hover:scale-110 group-hover:rotate-6">
                    <i class="fa-solid fa-list-ol text-base"></i>
                </div>
            </div>
        </div>

        <div class="group relative overflow-hidden bg-gradient-to-br from-white to-emerald-50 border border-slate-200 border-b-4 border-b-emerald-500 rounded-2xl p-4 shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
            <p class="text-xs font-semibold uppercase text-slate-500">Cuotas Pagadas</p>
            <div class="flex items-center justify-between mt-2">
                <h2 class="text-2xl font-extrabold text-emerald-600">
                    {{ $cuotasPagadas }}
                </h2>
                <div class="w-10 h-10 rounded-xl bg-emerald-500 text-white shadow-md flex items-center justify-center transition-transform duration-300 group-hover:scale-110 group-hover:rotate-6">
                    <i class="fa-solid fa-circle-check text-base"></i>
                </div>
            </div>
        </div>

        <div class="group relative overflow-hidden bg-gradient-to-br from-white to-blue-50 border border-slate-200 border-b-4 border-b-blue-500 rounded-2xl p-4 shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
            <p class="text-xs font-semibold uppercase text-slate-500">Cuotas Pendientes</p>
            <div class="flex items-center justify-between mt-2">
                <h2 class="text-2xl font-extrabold text-blue-600">
                    {{ $cuotasPendientes }}
                </h2>
                <div class="w-10 h-10 rounded-xl bg-blue-500 text-white shadow-md flex items-center justify-center transition-transform duration-300 group-hover:scale-110 group-hover:rotate-6">
                    <i class="fa-solid fa-clock text-base"></i>
                </div>
            </div>
        </div>

        <div class="group relative overflow-hidden bg-gradient-to-br from-white to-orange-50 border border-slate-200 border-b-4 border-b-orange-500 rounded-2xl p-4 shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
            <p class="text-xs font-semibold uppercase text-slate-500">Cuotas Parciales</p>
            <div class="flex items-center justify-between mt-2">
                <h2 class="text-2xl font-extrabold text-orange-600">
                    {{ $cuotasParciales }}
                </h2>
                <div class="w-10 h-10 rounded-xl bg-orange-500 text-white shadow-md flex items-center justify-center transition-transform duration-300 group-hover:scale-110 group-hover:rotate-6">
                    <i class="fa-solid fa-hourglass-half text-base"></i>
                </div>
            </div>
        </div>

        <div class="group relative overflow-hidden bg-gradient-to-br from-white to-rose-50 border border-slate-200 border-b-4 border-b-rose-500 rounded-2xl p-4 shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
            <p class="text-xs font-semibold uppercase text-slate-500">Cuotas Vencidas</p>
            <div class="flex items-center justify-between mt-2">
                <h2 class="text-2xl font-extrabold text-rose-600">
                    {{ $cuotasVencidas }}
                </h2>
                <div class="w-10 h-10 rounded-xl bg-rose-500 text-white shadow-md flex items-center justify-center transition-transform duration-300 group-hover:scale-110 group-hover:rotate-6 animate-pulse">
                    <i class="fa-solid fa-triangle-exclamation text-base"></i>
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
        <form action="{{ url('/admin/prestamo/reporte') }}" method="GET">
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
                    <a href="{{ url('/admin/prestamo/reporte') }}" class="flex-1 sm:flex-initial text-center px-4 py-2 rounded-lg border border-slate-200 bg-white text-slate-700 text-xs sm:text-sm font-semibold hover:bg-slate-100 transition-colors">
                    Limpiar
                    </a>
                </div>
            </div>
        </form>
    </div>

    <!-- Tabla de préstamos -->
    <div class="mt-5 border border-slate-200/80 rounded-xl overflow-x-auto">
        <table class="w-full min-w-[1200px] table-auto border-collapse text-left text-xs sm:text-sm">
            <thead>
                <tr class="bg-slate-50/90 border-b border-slate-200/80 text-[11px] uppercase tracking-wider text-slate-900">
                    <th class="py-3.5 px-4 font-bold w-14">#</th>
                    <th class="py-3.5 px-4 font-bold">Cliente</th>
                    <th class="py-3.5 px-4 font-bold">Monto del préstamo</th>
                    <th class="py-3.5 px-4 font-bold">Formato de pago</th>
                    <th class="py-3.5 px-4 font-bold">Tasa de interés</th>
                    <th class="py-3.5 px-4 font-bold">Fecha de inicio</th>
                    <th class="py-3.5 px-4 font-bold">Fecha de vencimiento</th>
                    <th class="py-3.5 px-4 font-bold">Estado</th>
                    <th class="py-3.5 px-4 font-bold text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($prestamos as $index => $prestamo)
                    <tr class="hover:bg-slate-50/60 transition-colors">
                        <td class="py-3.5 px-4 text-slate-500 font-medium align-middle">{{ $index + 1 }}</td>
                        <td class="py-3.5 px-4 align-middle">
                            <div class="flex items-center gap-3">
                                @if($prestamo->cliente && $prestamo->cliente->foto)
                                    <img src="{{ asset('storage/' . $prestamo->cliente->foto) }}"
                                        class="w-10 h-10 rounded-full object-cover border border-slate-200 shrink-0"
                                        alt="Foto del cliente">
                                @else
                                    <div class="w-10 h-10 rounded-full bg-slate-100 border border-slate-200 flex items-center justify-center shrink-0">
                                        <i class="fa-solid fa-user text-slate-600 text-sm"></i>
                                    </div>
                                @endif
                                <div class="min-w-0">
                                    <p class="font-bold text-slate-900 uppercase tracking-tight truncate">
                                        {{ $prestamo->cliente->nombre ?? 'Cliente no disponible' }}
                                        {{ $prestamo->cliente->apellidos ?? '' }}
                                    </p>
                                    <p class="text-xs text-slate-400 mt-0.5">
                                        Préstamo N° {{ $prestamo->id }}
                                    </p>
                                </div>
                            </div>
                        </td>
                        <td class="py-3.5 px-4 text-slate-800 font-bold align-middle whitespace-nowrap">
                            S/ {{ number_format($prestamo->monto, 2) }}
                        </td>
                        <td class="py-3.5 px-4 text-slate-600 align-middle whitespace-nowrap">
                            {{ ucfirst($prestamo->formato_pago ?? 'No definido') }}
                        </td>
                        <td class="py-3.5 px-4 text-slate-600 align-middle whitespace-nowrap">
                            {{ number_format($prestamo->tasa_interes, 2) }}%
                        </td>
                        <td class="py-3.5 px-4 text-slate-600 align-middle whitespace-nowrap">
                            {{ $prestamo->fecha_inicio ? \Carbon\Carbon::parse($prestamo->fecha_inicio)->format('d/m/Y') : 'Sin fecha' }}
                        </td>
                        <td class="py-3.5 px-4 text-slate-600 align-middle whitespace-nowrap">
                            {{ $prestamo->fecha_vencimiento ? \Carbon\Carbon::parse($prestamo->fecha_vencimiento)->format('d/m/Y') : 'Sin fecha' }}
                        </td>
                        <td class="py-3.5 px-4 align-middle whitespace-nowrap">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold
                                {{ $prestamo->estado ? 'bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-600/20' : 'bg-rose-50 text-rose-700 ring-1 ring-inset ring-rose-600/20' }}">
                                <span class="relative flex h-2 w-2">
                                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full opacity-75
                                        {{ $prestamo->estado ? 'bg-emerald-400' : 'bg-rose-400' }}"></span>
                                    <span class="relative inline-flex rounded-full h-2 w-2
                                        {{ $prestamo->estado ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                                </span>
                                {{ $prestamo->estado ? 'Activo' : 'Inactivo' }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-right align-middle whitespace-nowrap">
                            <a href="{{ route('admin.prestamo.reporte.pdf', ['prestamo' => $prestamo->id, 'accion' => 'descargar']) }}"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-200 bg-white text-xs font-semibold text-slate-700 hover:bg-neutral-950 hover:text-white hover:border-neutral-950 transition-colors"
                                title="Descargar PDF">
                                <i class="fa-solid fa-file-pdf text-rose-600"></i>
                                <span>PDF</span>
                            </a>
                            <button type="button" onclick="const modal = document.getElementById('modalVerPrestamo{{ $prestamo->id }}'); modal.classList.remove('hidden'); modal.classList.add('flex');"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-200 bg-white text-xs font-semibold text-slate-700 hover:bg-neutral-950 hover:text-white hover:border-neutral-950 transition-colors"
                                title="Visualizar PDF">

                                <i class="fa-solid fa-file-pdf text-rose-600"></i>
                                <span>Ver PDF</span>
                            </button>
                            <div id="modalVerPrestamo{{ $prestamo->id }}" class="hidden fixed inset-0 z-[99999] items-center justify-center p-3 sm:p-5">
                                <div class="absolute inset-0 bg-black/10"
                                    onclick="const modal = document.getElementById('modalVerPrestamo{{ $prestamo->id }}'); modal.classList.add('hidden'); modal.classList.remove('flex');">
                                </div>
                                <div class="relative z-10 bg-white w-full max-w-5xl h-[90vh] mx-auto rounded-2xl shadow-2xl flex flex-col overflow-hidden">
                                    <div class="shrink-0 flex items-center justify-between px-4 sm:px-6 py-4 border-b border-slate-200 bg-white">
                                        <div>
                                            <h2 class="text-base sm:text-lg font-bold text-slate-800">
                                                <i class="fa-solid fa-file-pdf text-red-600 mr-2"></i>
                                                Ficha del préstamo
                                            </h2>
                                            <p class="text-sm text-slate-500">Préstamo N° {{ $prestamo->id }}</p>
                                        </div>
                                        <button type="button" onclick="const modal = document.getElementById('modalVerPrestamo{{ $prestamo->id }}'); modal.classList.add('hidden'); modal.classList.remove('flex');"
                                            class="w-10 h-10 shrink-0 flex items-center justify-center rounded-xl bg-slate-100 hover:bg-red-100 text-slate-600 hover:text-red-600 transition">
                                            <i class="fa-solid fa-xmark text-xl"></i>
                                        </button>
                                    </div>
                                    <div class="flex-1 min-h-0 overflow-hidden bg-slate-200">
                                        <iframe
                                            src="{{ route('admin.prestamo.reporte.pdf', $prestamo->id) }}"
                                            class="w-full h-full border-0 block"
                                            title="Visualizar ficha del préstamo">
                                        </iframe>
                                    </div>

                                </div>
                            </div>

                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="9" class="py-10 text-center text-slate-500">
                            <i class="fa-solid fa-hand-holding-dollar text-3xl mb-2 block text-slate-300"></i>
                            No hay préstamos registrados.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection