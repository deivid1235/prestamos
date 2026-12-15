@extends('layouts.admin.app')
@section('title', 'Todas las cuotas de préstamos')
@section('js')
@endsection
@section('content')
    <h2 class="flex items-center gap-2 text-sm font-semibold text-slate-700 mb-4">
        <i class="fa-solid fa-chart-pie text-slate-600"></i>
        Reportes de Cuotas de préstamos
    </h2>

    {{-- FILA 1: 6 tarjetas --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-5">
        <div class="group relative overflow-hidden bg-gradient-to-br from-white to-indigo-50 border border-slate-200 border-b-4 border-b-indigo-500 rounded-2xl p-4 shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
            <div class="flex items-center justify-between gap-2">
                <div>
                    <p class="text-[11px] font-semibold uppercase text-slate-500">Total Cuotas</p>
                    <h2 class="text-2xl font-extrabold text-indigo-600 mt-1">
                        {{ $totalCuotas ?? 0 }}
                    </h2>
                </div>
                <div class="w-10 h-10 shrink-0 rounded-xl bg-indigo-500 text-white shadow-md flex items-center justify-center transition-transform duration-300 group-hover:scale-110 group-hover:rotate-6">
                    <i class="fa-solid fa-list-ol text-base"></i>
                </div>
            </div>
        </div>

        <div class="group relative overflow-hidden bg-gradient-to-br from-white to-emerald-50 border border-slate-200 border-b-4 border-b-emerald-500 rounded-2xl p-4 shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
            <div class="flex items-center justify-between gap-2">
                <div>
                    <p class="text-[11px] font-semibold uppercase text-slate-500">Pagadas</p>
                    <h2 class="text-2xl font-extrabold text-emerald-600 mt-1">
                        {{ $cuotasPagadas ?? 0 }}
                    </h2>
                </div>
                <div class="w-10 h-10 shrink-0 rounded-xl bg-emerald-500 text-white shadow-md flex items-center justify-center transition-transform duration-300 group-hover:scale-110 group-hover:rotate-6">
                    <i class="fa-solid fa-circle-check text-base"></i>
                </div>
            </div>
        </div>

        <div class="group relative overflow-hidden bg-gradient-to-br from-white to-blue-50 border border-slate-200 border-b-4 border-b-blue-500 rounded-2xl p-4 shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
            <div class="flex items-center justify-between gap-2">
                <div>
                    <p class="text-[11px] font-semibold uppercase text-slate-500">Pendientes</p>
                    <h2 class="text-2xl font-extrabold text-blue-600 mt-1">
                        {{ $cuotasPendientes ?? 0 }}
                    </h2>
                </div>
                <div class="w-10 h-10 shrink-0 rounded-xl bg-blue-500 text-white shadow-md flex items-center justify-center transition-transform duration-300 group-hover:scale-110 group-hover:rotate-6">
                    <i class="fa-solid fa-clock text-base"></i>
                </div>
            </div>
        </div>

        <div class="group relative overflow-hidden bg-gradient-to-br from-white to-orange-50 border border-slate-200 border-b-4 border-b-orange-500 rounded-2xl p-4 shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
            <div class="flex items-center justify-between gap-2">
                <div>
                    <p class="text-[11px] font-semibold uppercase text-slate-500">Parciales</p>
                    <h2 class="text-2xl font-extrabold text-orange-600 mt-1">
                        {{ $cuotasParciales ?? 0 }}
                    </h2>
                </div>
                <div class="w-10 h-10 shrink-0 rounded-xl bg-orange-500 text-white shadow-md flex items-center justify-center transition-transform duration-300 group-hover:scale-110 group-hover:rotate-6">
                    <i class="fa-solid fa-hourglass-half text-base"></i>
                </div>
            </div>
        </div>

        <div class="group relative overflow-hidden bg-gradient-to-br from-white to-rose-50 border border-slate-200 border-b-4 border-b-rose-500 rounded-2xl p-4 shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
            <div class="flex items-center justify-between gap-2">
                <div>
                    <p class="text-[11px] font-semibold uppercase text-slate-500">Vencidas</p>
                    <h2 class="text-2xl font-extrabold text-rose-600 mt-1">
                        {{ $cuotasVencidas ?? 0 }}
                    </h2>
                </div>
                <div class="w-10 h-10 shrink-0 rounded-xl bg-rose-500 text-white shadow-md flex items-center justify-center transition-transform duration-300 group-hover:scale-110 group-hover:rotate-6 animate-pulse">
                    <i class="fa-solid fa-triangle-exclamation text-base"></i>
                </div>
            </div>
        </div>

        <div class="group relative overflow-hidden bg-gradient-to-br from-white to-violet-50 border border-slate-200 border-b-4 border-b-violet-500 rounded-2xl p-4 shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
            <div class="flex items-center justify-between gap-2">
                <div>
                    <p class="text-[11px] font-semibold uppercase text-slate-500">Total Cuotas (S/)</p>
                    <h2 class="text-lg font-extrabold text-violet-600 mt-1">
                        S/ {{ number_format($montoTotalCuotas ?? 0, 2) }}
                    </h2>
                </div>
                <div class="w-10 h-10 shrink-0 rounded-xl bg-violet-500 text-white shadow-md flex items-center justify-center transition-transform duration-300 group-hover:scale-110 group-hover:rotate-6">
                    <i class="fa-solid fa-file-invoice-dollar text-base"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- FILA 2: 5 tarjetas --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4 mb-6">
        <div class="group relative overflow-hidden bg-gradient-to-br from-white to-blue-50 border border-slate-200 border-b-4 border-b-blue-500 rounded-2xl p-4 shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
            <div class="flex items-center justify-between gap-2">
                <div>
                    <p class="text-[11px] font-semibold uppercase text-slate-500">Total Capital</p>
                    <h2 class="text-xl font-extrabold text-blue-600 mt-1">
                        S/ {{ number_format($totalCapital ?? 0, 2) }}
                    </h2>
                </div>
                <div class="w-10 h-10 shrink-0 rounded-xl bg-blue-500 text-white shadow-md flex items-center justify-center transition-transform duration-300 group-hover:scale-110 group-hover:rotate-6">
                    <i class="fa-solid fa-landmark text-base"></i>
                </div>
            </div>
        </div>

        <div class="group relative overflow-hidden bg-gradient-to-br from-white to-amber-50 border border-slate-200 border-b-4 border-b-amber-500 rounded-2xl p-4 shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
            <div class="flex items-center justify-between gap-2">
                <div>
                    <p class="text-[11px] font-semibold uppercase text-slate-500">Total Interés</p>
                    <h2 class="text-xl font-extrabold text-amber-600 mt-1">
                        S/ {{ number_format($totalInteres ?? 0, 2) }}
                    </h2>
                </div>
                <div class="w-10 h-10 shrink-0 rounded-xl bg-amber-500 text-white shadow-md flex items-center justify-center transition-transform duration-300 group-hover:scale-110 group-hover:rotate-6">
                    <i class="fa-solid fa-percent text-base"></i>
                </div>
            </div>
        </div>

        <div class="group relative overflow-hidden bg-gradient-to-br from-white to-teal-50 border border-slate-200 border-b-4 border-b-teal-500 rounded-2xl p-4 shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
            <div class="flex items-center justify-between gap-2">
                <div>
                    <p class="text-[11px] font-semibold uppercase text-slate-500">Monto Pagado</p>
                    <h2 class="text-xl font-extrabold text-teal-600 mt-1">
                        S/ {{ number_format($totalPagado ?? 0, 2) }}
                    </h2>
                </div>
                <div class="w-10 h-10 shrink-0 rounded-xl bg-teal-500 text-white shadow-md flex items-center justify-center transition-transform duration-300 group-hover:scale-110 group-hover:rotate-6">
                    <i class="fa-solid fa-coins text-base"></i>
                </div>
            </div>
        </div>

        <div class="group relative overflow-hidden bg-gradient-to-br from-white to-rose-50 border border-slate-200 border-b-4 border-b-rose-500 rounded-2xl p-4 shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
            <div class="flex items-center justify-between gap-2">
                <div>
                    <p class="text-[11px] font-semibold uppercase text-slate-500">Saldo Pendiente</p>
                    <h2 class="text-xl font-extrabold text-rose-600 mt-1">
                        S/ {{ number_format($saldoPendiente ?? 0, 2) }}
                    </h2>
                </div>
                <div class="w-10 h-10 shrink-0 rounded-xl bg-rose-500 text-white shadow-md flex items-center justify-center transition-transform duration-300 group-hover:scale-110 group-hover:rotate-6">
                    <i class="fa-solid fa-wallet text-base"></i>
                </div>
            </div>
        </div>

        <div class="group relative overflow-hidden bg-gradient-to-br from-white to-orange-50 border border-slate-200 border-b-4 border-b-orange-500 rounded-2xl p-4 shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
            <div class="flex items-center justify-between gap-2">
                <div>
                    <p class="text-[11px] font-semibold uppercase text-slate-500">Monto Vencido</p>
                    <h2 class="text-xl font-extrabold text-orange-600 mt-1">
                        S/ {{ number_format($montoVencido ?? 0, 2) }}
                    </h2>
                </div>
                <div class="w-10 h-10 shrink-0 rounded-xl bg-orange-500 text-white shadow-md flex items-center justify-center transition-transform duration-300 group-hover:scale-110 group-hover:rotate-6">
                    <i class="fa-solid fa-circle-exclamation text-base"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="bg-white border border-slate-200/80 rounded-2xl shadow-[0_4px_16px_rgba(15,23,42,0.04)] p-4 sm:p-6">
    <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
        <button type="button"
                onclick="document.getElementById('panelFiltros').classList.toggle('hidden')"
                class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-lg border border-slate-200 bg-white text-slate-700 text-xs sm:text-sm font-semibold hover:bg-neutral-950 hover:text-white hover:border-neutral-950 transition-colors cursor-pointer">
            <i class="fa-solid fa-filter text-xs"></i>
            <span>Mostrar filtros</span>
        </button>
    </div>
    <div id="panelFiltros" class="{{ request()->filled('buscar') ? '' : 'hidden' }} mt-4 p-4 rounded-xl bg-slate-50/90 border border-slate-200/70">
        <form action="{{ url('/admin/cuota/reporte') }}" method="GET">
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
                    <a href="{{ url('/admin/cuota/reporte') }}" class="flex-1 sm:flex-initial text-center px-4 py-2 rounded-lg border border-slate-200 bg-white text-slate-700 text-xs sm:text-sm font-semibold hover:bg-slate-100 transition-colors">
                    Limpiar
                    </a>
                </div>
            </div>
        </form>
    </div>
   
    <!-- Tabla de resumen de préstamos -->
    <div class="mt-5 border border-slate-200/80 rounded-xl overflow-x-auto">
        <table class="w-full min-w-[1200px] table-auto border-collapse text-left text-xs sm:text-sm">
            <thead>
                <tr class="bg-slate-50/90 border-b border-slate-200/80 text-[11px] uppercase tracking-wider text-slate-900">
                    <th class="py-3.5 px-4 font-bold">#</th>
                    <th class="py-3.5 px-4 font-bold">Cliente</th>
                    <th class="py-3.5 px-4 font-bold">N° Cuotas</th>
                    <th class="py-3.5 px-4 font-bold">Capital</th>
                    <th class="py-3.5 px-4 font-bold">Intereses</th>
                    <th class="py-3.5 px-4 font-bold">Total a pagar</th>
                    <th class="py-3.5 px-4 font-bold">Total pagado</th>
                    <th class="py-3.5 px-4 font-bold">Saldo pendiente</th>
                    <th class="py-3.5 px-4 font-bold">Estado</th>
                    <th class="py-3.5 px-4 font-bold text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200/70">
                @forelse($prestamos as $prestamo)
                    @php
                        $cantidadCuotas = $prestamo->cuotas->count();
                        $totalCapital = $prestamo->cuotas->sum('monto_capital');
                        $totalIntereses = $prestamo->cuotas->sum('monto_interes');
                        $totalPagar = $prestamo->cuotas->sum('monto_cuota');
                        $totalPagado = $prestamo->cuotas->sum('monto_pagado');
                        $saldoPendiente = $prestamo->cuotas->sum('saldo_pendiente');
                    @endphp
                    <tr class="hover:bg-slate-50/70 transition-colors">
                        <td class="py-3 px-4 font-medium text-slate-600">{{ $prestamo->id }}</td>
                        <td class="py-3 px-4">
                            <div class="font-semibold text-slate-800">
                                {{ $prestamo->cliente->nombre ?? 'Sin cliente' }}
                                {{ $prestamo->cliente->apellidos ?? '' }}
                            </div>
                            <div class="text-xs text-slate-500">Préstamo #{{ $prestamo->id }}</div>
                        </td>
                        <td class="py-3 px-4 text-center">
                            <span class="px-2.5 py-1 rounded-lg bg-blue-50 text-blue-700 font-bold">{{ $cantidadCuotas }}</span>
                        </td>
                        <td class="py-3 px-4 font-medium text-slate-700">S/ {{ number_format($totalCapital, 2) }}</td>
                        <td class="py-3 px-4 text-slate-700">S/ {{ number_format($totalIntereses, 2) }}</td>
                        <td class="py-3 px-4 font-bold text-slate-800">S/ {{ number_format($totalPagar, 2) }}</td>
                        <td class="py-3 px-4 font-semibold text-emerald-600">S/ {{ number_format($totalPagado, 2) }}</td>
                        <td class="py-3 px-4 font-semibold text-rose-600">S/ {{ number_format($saldoPendiente, 2) }}</td>
                        <td class="py-3 px-4">
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold uppercase
                                {{ $saldoPendiente <= 0 ? 'bg-emerald-100 text-emerald-700' : 'bg-blue-100 text-blue-700' }}">
                                {{ $saldoPendiente <= 0 ? 'Cancelado' : 'Pendiente' }}
                            </span>
                        </td>
                        <td class="py-3 px-4 text-right">
                            <div class="inline-flex items-center justify-end gap-2">
                                <button type="button" onclick="document.getElementById('modalCuotas{{ $prestamo->id }}').classList.remove('hidden')"
                                    class="group inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold shadow-sm hover:shadow-md transition-all duration-200 hover:-translate-y-0.5 active:scale-95 cursor-pointer">
                                    <i class="fa-solid fa-list-check text-xs transition-transform duration-200 group-hover:scale-110"></i>
                                    <span>Ver cuotas</span>
                                </button>

                                <div id="modalCuotas{{ $prestamo->id }}"
                                    class="hidden fixed inset-0 z-[99999] flex items-center justify-center p-3 sm:p-6">
                                    <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-[1px] transition-opacity"
                                        onclick="document.getElementById('modalCuotas{{ $prestamo->id }}').classList.add('hidden')">
                                    </div>
                                    <div class="relative z-10 w-full max-w-6xl max-h-[90vh] mx-auto bg-white border border-slate-200 rounded-2xl shadow-2xl flex flex-col overflow-hidden">
                                        <div class="flex items-center justify-between gap-4 px-5 sm:px-7 py-4 border-b border-slate-200 bg-slate-50">
                                            <div>
                                                <h2 class="text-lg sm:text-xl font-bold text-slate-800 flex items-center gap-2">
                                                    <i class="fa-solid fa-money-check-dollar text-blue-600"></i>
                                                    Detalle de cuotas
                                                </h2>
                                                <p class="text-xs sm:text-sm text-slate-500 mt-1">
                                                    Préstamo #{{ $prestamo->id }} &bull;
                                                    <span class="font-medium text-slate-700">
                                                        {{ $prestamo->cliente->nombre ?? 'Sin cliente' }}
                                                        {{ $prestamo->cliente->apellidos ?? '' }}
                                                    </span>
                                                </p>
                                            </div>
                                            <button type="button"
                                                onclick="document.getElementById('modalCuotas{{ $prestamo->id }}').classList.add('hidden')"
                                                class="w-9 h-9 flex items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-500 hover:text-rose-600 hover:border-rose-200 hover:bg-rose-50 transition-all duration-200 cursor-pointer">
                                                <i class="fa-solid fa-xmark text-base"></i>
                                            </button>
                                        </div>
                                        @php
                                            $cuotasCliente = $prestamo->cuotas->sortBy('numero_cuota');
                                            $totalCapital = $cuotasCliente->sum('monto_capital');
                                            $totalIntereses = $cuotasCliente->sum('monto_interes');
                                            $totalCuotas = $cuotasCliente->sum('monto_cuota');
                                            $totalPagado = $cuotasCliente->sum('monto_pagado');
                                            $totalSaldo = $cuotasCliente->sum('saldo_pendiente');
                                        @endphp

                                        <!-- RESUMEN -->
                                        <div class="px-5 sm:px-7 pt-5 pb-4 grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3 bg-white">

                                            <div class="p-3.5 rounded-xl bg-blue-50/80 border border-blue-200/80 text-center">
                                                <p class="text-[11px] font-bold text-blue-600 uppercase tracking-wider">N° Cuotas</p>
                                                <p class="text-xl font-extrabold text-blue-900 mt-1">
                                                    {{ $cuotasCliente->count() }}
                                                </p>
                                            </div>

                                            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 text-center">
                                                <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Capital</p>
                                                <p class="text-base sm:text-lg font-extrabold text-slate-800 mt-1">
                                                    S/ {{ number_format($totalCapital, 2) }}
                                                </p>
                                            </div>

                                            <div class="p-3.5 rounded-xl bg-orange-50/80 border border-orange-200/80 text-center">
                                                <p class="text-[11px] font-bold text-orange-600 uppercase tracking-wider">Intereses</p>
                                                <p class="text-base sm:text-lg font-extrabold text-orange-700 mt-1">
                                                    S/ {{ number_format($totalIntereses, 2) }}
                                                </p>
                                            </div>

                                            <div class="p-3.5 rounded-xl bg-emerald-50/80 border border-emerald-200/80 text-center">
                                                <p class="text-[11px] font-bold text-emerald-600 uppercase tracking-wider">Total pagado</p>
                                                <p class="text-base sm:text-lg font-extrabold text-emerald-700 mt-1">
                                                    S/ {{ number_format($totalPagado, 2) }}
                                                </p>
                                            </div>

                                            <div class="col-span-2 sm:col-span-1 p-3.5 rounded-xl bg-rose-50/80 border border-rose-200/80 text-center">
                                                <p class="text-[11px] font-bold text-rose-600 uppercase tracking-wider">Saldo pendiente</p>
                                                <p class="text-base sm:text-lg font-extrabold text-rose-700 mt-1">
                                                    S/ {{ number_format($totalSaldo, 2) }}
                                                </p>
                                            </div>

                                        </div>
                                        <!-- TABLA -->
                                        <div class="flex-1 overflow-auto px-5 sm:px-7 pb-5">
                                            <div class="border border-slate-200 rounded-xl overflow-x-auto">
                                                <table class="w-full min-w-[980px] text-sm border-collapse">
                                                    <thead class="sticky top-0 bg-slate-100 border-b border-slate-200 z-10">
                                                        <tr class="text-[11px] font-bold uppercase tracking-wider text-slate-600">
                                                            <th class="px-4 py-3 text-center">N°</th>
                                                            <th class="px-4 py-3 text-center">Vencimiento</th>
                                                            <th class="px-4 py-3 text-right">Capital</th>
                                                            <th class="px-4 py-3 text-right">Interés</th>
                                                            <th class="px-4 py-3 text-right">Monto cuota</th>
                                                            <th class="px-4 py-3 text-right">Pagado</th>
                                                            <th class="px-4 py-3 text-right">Saldo pendiente</th>
                                                            <th class="px-4 py-3 text-center">Estado</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="divide-y divide-slate-100 bg-white">
                                                        @forelse($cuotasCliente as $cuota)
                                                            <tr class="hover:bg-slate-50/90 transition-colors">
                                                                <td class="px-4 py-3 text-center font-bold text-slate-700">
                                                                    {{ $cuota->numero_cuota }}
                                                                </td>
                                                                <td class="px-4 py-3 text-center text-slate-600">
                                                                    {{ \Carbon\Carbon::parse($cuota->fecha_vencimiento)->format('d/m/Y') }}
                                                                </td>
                                                                <td class="px-4 py-3 text-right text-slate-700">
                                                                    S/ {{ number_format($cuota->monto_capital, 2) }}
                                                                </td>
                                                                <td class="px-4 py-3 text-right text-slate-700">
                                                                    S/ {{ number_format($cuota->monto_interes, 2) }}
                                                                </td>
                                                                <td class="px-4 py-3 text-right font-bold text-slate-800">
                                                                    S/ {{ number_format($cuota->monto_cuota, 2) }}
                                                                </td>
                                                                <td class="px-4 py-3 text-right font-semibold text-emerald-600">
                                                                    S/ {{ number_format($cuota->monto_pagado, 2) }}
                                                                </td>
                                                                <td class="px-4 py-3 text-right font-semibold text-rose-600">
                                                                    S/ {{ number_format($cuota->saldo_pendiente, 2) }}
                                                                </td>
                                                                <td class="px-4 py-3 text-center">
                                                                    <span class="inline-flex items-center justify-center px-2.5 py-1 rounded-full text-xs font-bold uppercase
                                                                        {{ $cuota->estado === 'pagada'
                                                                            ? 'bg-emerald-100 text-emerald-700'
                                                                            : ($cuota->estado === 'vencida'
                                                                                ? 'bg-rose-100 text-rose-700'
                                                                                : ($cuota->estado === 'parcial'
                                                                                    ? 'bg-orange-100 text-orange-700'
                                                                                    : 'bg-blue-100 text-blue-700')) }}">
                                                                        {{ $cuota->estado }}
                                                                    </span>
                                                                </td>
                                                            </tr>
                                                        @empty

                                                            <tr>
                                                                <td colspan="8" class="py-10 text-center text-slate-400">
                                                                    <i class="fa-solid fa-receipt text-3xl mb-3 block"></i>
                                                                    Este préstamo todavía no tiene cuotas registradas.
                                                                </td>
                                                            </tr>
                                                        @endforelse
                                                    </tbody>
                                                    @if($cuotasCliente->isNotEmpty())
                                                        <tfoot class="bg-slate-50 border-t-2 border-slate-200">
                                                            <tr class="font-extrabold text-slate-800 text-sm">
                                                                <td colspan="2" class="px-4 py-3.5 text-right uppercase text-xs tracking-wider text-slate-600">
                                                                    Totales:
                                                                </td>
                                                                <td class="px-4 py-3.5 text-right">
                                                                    S/ {{ number_format($totalCapital, 2) }}
                                                                </td>
                                                                <td class="px-4 py-3.5 text-right">
                                                                    S/ {{ number_format($totalIntereses, 2) }}
                                                                </td>
                                                                <td class="px-4 py-3.5 text-right">
                                                                    S/ {{ number_format($totalCuotas, 2) }}
                                                                </td>
                                                                <td class="px-4 py-3.5 text-right text-emerald-600">
                                                                    S/ {{ number_format($totalPagado, 2) }}
                                                                </td>
                                                                <td class="px-4 py-3.5 text-right text-rose-600">
                                                                    S/ {{ number_format($totalSaldo, 2) }}
                                                                </td>
                                                                <td></td>
                                                            </tr>
                                                        </tfoot>
                                                    @endif
                                                </table>
                                            </div>
                                        </div>
                                        <!-- PIE -->
                                        <div class="flex flex-col sm:flex-row justify-between items-center gap-3 px-5 sm:px-7 py-4 border-t border-slate-200 bg-slate-50">
                                            <p class="text-xs text-slate-500 text-center sm:text-left">
                                                Mostrando {{ $cuotasCliente->count() }} cuotas de este préstamo.
                                            </p>
                                            <button type="button" onclick="document.getElementById('modalCuotas{{ $prestamo->id }}').classList.add('hidden')"
                                                class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 px-5 py-2 rounded-lg bg-white hover:bg-slate-100 text-slate-700 border border-slate-300 text-xs sm:text-sm font-semibold shadow-sm transition-all duration-200 active:scale-95 cursor-pointer">
                                                <i class="fa-solid fa-xmark text-xs"></i>
                                                <span>Cerrar</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <a href="{{ route('admin.cuota.reporte.pdf', ['prestamo' => $prestamo->id, 'accion' => 'descargar']) }}" target="_blank"
                                    class="group inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold shadow-sm hover:shadow-md transition-all duration-200 hover:-translate-y-0.5 active:scale-95">
                                    <i class="fa-solid fa-file-pdf text-xs transition-transform duration-200 group-hover:scale-110 group-hover:-rotate-6"></i>
                                    <span>PDF</span>
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" class="py-6 px-4 text-center text-slate-500">
                            No se encontraron préstamos registrados.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>



   

@endsection