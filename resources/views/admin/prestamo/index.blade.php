@extends('layouts.admin.app')
@section('title', 'Prestamo')
@section('js')
@endsection
@section('content')
    <h1 class="flex items-center gap-2 text-sm font-semibold text-slate-700 mb-4">
        <i class="fa-solid fa-hand-holding-dollar text-slate-600"></i>
        Préstamos
    </h1>

    <div class="bg-white rounded-3xl shadow-md p-6">
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3 mb-4">
            <button type="button" onclick="document.getElementById('panelFiltros').classList.toggle('hidden')" 
                class="inline-flex items-center gap-2 px-4 py-2 rounded-md border border-slate-200 text-slate-600 text-sm font-semibold hover:bg-slate-50" >
                <i class="fa-solid fa-filter"></i> Mostrar filtros 
            </button>
            <button type="button" onclick="document.getElementById('modalNuevoPrestamo').classList.remove('hidden')"
                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2.5 sm:py-2 rounded-md text-white text-sm font-semibold shrink-0 hover:opacity-90 transition-opacity"
                style="background-color: var(--active-pink);"><i class="fa-solid fa-circle-plus"></i>Nuevo
            </button>

        </div>

        <div class="overflow-x-auto mt-4">
            <div id="panelFiltros" class="{{ request()->filled('buscar') ? '' : 'hidden' }} mt-4 p-4 rounded-xl bg-slate-50 border border-slate-100">
                    <form action="{{ url('/admin/prestamo') }}" method="GET">
                        <div class="flex flex-col sm:flex-row gap-3 items-center">
                            <div class="relative w-full sm:flex-1 sm:max-w-xl">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                    </svg>
                                </div>
                                <input type="text" id="buscador" name="buscar" value="{{ request('buscar') }}" placeholder="Buscar vendedor..."
                                class="w-full pl-9 pr-4 py-2.5 sm:py-2 rounded-md border border-slate-200 bg-white text-sm text-slate-700 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                            </div>
                            <div class="flex gap-2 w-full sm:w-auto">
                                <button type="submit" class="px-4 py-2 rounded-md text-white text-sm font-semibold" style="background-color: var(--active-pink);">
                                    Buscar
                                </button>
                                <a href="{{ url('/admin/prestamo') }}"class="px-4 py-2 rounded-md border border-slate-200 text-slate-600 text-sm font-semibold hover:bg-white">
                                    Limpiar
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <br>
            <div class="w-full overflow-x-auto">
                <table class="w-full min-w-[1000px] table-auto border-collapse text-left text-xs sm:text-sm">
                    <thead>
                        <tr class="bg-slate-50/80 border-b border-slate-200 text-xs uppercase tracking-wider text-slate-900">
                            <th class="py-3.5 px-4 font-bold w-16">#</th>
                            <th class="py-3.5 px-4 font-bold">Cliente</th>
                            <th class="py-3.5 px-4 font-bold">Monto</th>
                            <th class="py-3.5 px-4 font-bold">Formato de pago</th>
                            <th class="py-3.5 px-4 font-bold">Tasa de interés</th>
                            <th class="py-3.5 px-4 font-bold">Plazo</th>
                            <th class="py-3.5 px-4 font-bold">Fecha de inicio</th>
                            <th class="py-3.5 px-4 font-bold">Fecha de vencimiento</th>
                            <th class="py-3.5 px-4 font-bold">Estado</th>
                            <th class="py-3.5 px-4 font-bold text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($prestamos as $index => $prestamo)
                            <tr class="hover:bg-slate-50/70 transition-colors">
                                <td class="py-3.5 px-4 text-slate-500 font-medium">
                                    {{ $prestamos->firstItem() + $index }}
                                </td>
                                {{-- Cliente --}}
                                <td class="py-3.5 px-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-full flex items-center justify-center"
                                            style="background-color: #e5f3fb; color: #269ad5;">
                                            <i class="fa-solid fa-user"></i>
                                        </div>
                                        <div>
                                            <p class="font-semibold text-slate-700">{{ $prestamo->cliente->nombre ?? '' }}
                                                {{ $prestamo->cliente->apellidos ?? '' }}
                                            </p>
                                            <p class="text-xs text-slate-400">
                                                {{ $prestamo->cliente->numero_documento ?? 'Sin documento' }}
                                            </p>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3.5 px-4 font-semibold text-slate-700">
                                    S/ {{ number_format($prestamo->monto, 2) }}
                                </td>
                                <td class="py-3.5 px-4 text-slate-600">
                                    <span class="inline-flex items-center gap-1.5">
                                        <i class="fa-solid fa-calendar-days" style="color: #269ad5;"></i>
                                        {{ ucfirst($prestamo->formato_pago ?? 'No definido') }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-slate-600">
                                    {{ number_format($prestamo->tasa_interes, 2) }}%
                                </td>
                                <td class="py-3.5 px-4 text-slate-600">
                                    {{ $prestamo->plazoPrestamo->cantidad ?? 'N/D' }} cuotas
                                </td>
                                <td class="py-3.5 px-4 text-slate-600">
                                    {{ $prestamo->fecha_inicio ? \Carbon\Carbon::parse($prestamo->fecha_inicio)->format('d/m/Y') : 'N/D' }}
                                </td>
                                <td class="py-3.5 px-4 text-slate-600">
                                    {{ $prestamo->fecha_vencimiento ? \Carbon\Carbon::parse($prestamo->fecha_vencimiento)->format('d/m/Y') : 'N/D' }}
                                </td>
                                <td class="py-3.5 px-4">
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
                                <td class="py-4 px-4">
                                    <div class="flex justify-end">
                                        <button type="button" popovertarget="popCliente{{ $prestamo->id }}" style="anchor-name: --btn-prestamo-{{ $prestamo->id }};"
                                            class="flex items-center justify-center w-9 h-9 rounded-lg cursor-pointer text-slate-600 hover:bg-slate-100 hover:text-slate-900 transition-colors border border-slate-300 shrink-0">
                                            <i class="fa-solid fa-ellipsis-vertical text-lg"></i>
                                        </button>
                                        <div id="popCliente{{ $prestamo->id }}" popover
                                            style="position-anchor: --btn-prestamo-{{ $prestamo->id }}; bottom: calc(anchor(top) + 8px); right: anchor(right); left: auto; top: auto;"
                                            class="m-0 p-1 w-48 bg-white rounded-lg shadow-xl border border-slate-200">
                                            <button type="button"  onclick="document.getElementById('modalVerPrestamo{{ $prestamo->id }}').classList.remove('hidden')"
                                                class="w-full flex items-center gap-3 px-4 py-2 text-sm text-slate-700 hover:bg-slate-100 rounded-md text-left">
                                                <i class="fa-solid fa-eye w-4 text-black"></i>
                                                Ver
                                            </button>

                                            <div id="modalVerPrestamo{{ $prestamo->id }}" class="hidden fixed inset-0 z-[99999] flex items-start justify-center pt-6 sm:pt-12 overflow-y-auto">
                                                <div class="absolute inset-0 bg-black/10" onclick="document.getElementById('modalVerPrestamo{{ $prestamo->id }}').classList.add('hidden')">
                                                </div>
                                                <div class="relative bg-white rounded-2xl shadow-xl w-full max-w-5xl mx-3 sm:mx-4 p-4 sm:p-6 my-4 sm:my-0">
                                                    <div class="flex items-center justify-between mb-4">
                                                        <h2 class="text-xl font-semibold text-slate-800">
                                                            Ver Préstamo
                                                        </h2>
                                                        <button type="button" onclick="document.getElementById('modalVerPrestamo{{ $prestamo->id }}').classList.add('hidden')"
                                                            class="text-slate-400 hover:text-slate-600 text-lg">
                                                            <i class="fa-solid fa-xmark"></i>
                                                        </button>
                                                    </div>
                                                    <div>
                                                        <input type="radio" name="vtab_prestamo_{{ $prestamo->id }}" id="vtab1_{{ $prestamo->id }}" class="peer/vtab1 hidden" checked>
                                                        <input type="radio" name="vtab_prestamo_{{ $prestamo->id }}" id="vtab2_{{ $prestamo->id }}" class="peer/vtab2 hidden">
                                                        <input type="radio" name="vtab_prestamo_{{ $prestamo->id }}" id="vtab3_{{ $prestamo->id }}" class="peer/vtab3 hidden">
                                                        <input type="radio" name="vtab_prestamo_{{ $prestamo->id }}" id="vtab4_{{ $prestamo->id }}" class="peer/vtab4 hidden">
                                                        <input type="radio" name="vtab_prestamo_{{ $prestamo->id }}" id="vtab5_{{ $prestamo->id }}" class="peer/vtab5 hidden">
                                                        <input type="radio" name="vtab_prestamo_{{ $prestamo->id }}" id="vtab6_{{ $prestamo->id }}" class="peer/vtab6 hidden">
                                                        <div class="flex flex-row flex-nowrap border-b border-slate-200 mb-6 gap-6 overflow-x-auto scrollbar-thin">
                                                            <label for="vtab1_{{ $prestamo->id }}" class="pb-3 text-sm font-semibold cursor-pointer transition-all whitespace-nowrap shrink-0
                                                                peer-checked/vtab1:text-indigo-600 peer-checked/vtab1:border-b-2 peer-checked/vtab1:border-indigo-600 text-slate-500 hover:text-slate-800 border-b-2 border-transparent">
                                                                <i class="fa-solid fa-user-check mr-1.5"></i>
                                                                Cliente y Perfil
                                                            </label>
                                                            <label for="vtab2_{{ $prestamo->id }}" class="pb-3 text-sm font-semibold cursor-pointer transition-all whitespace-nowrap shrink-0
                                                                peer-checked/vtab2:text-indigo-600 peer-checked/vtab2:border-b-2 peer-checked/vtab2:border-indigo-600 text-slate-500 hover:text-slate-800 border-b-2 border-transparent">
                                                                <i class="fa-solid fa-hand-holding-dollar mr-1.5"></i>
                                                                Préstamo y Plazos
                                                            </label>
                                                            <label for="vtab3_{{ $prestamo->id }}" class="pb-3 text-sm font-semibold cursor-pointer transition-all whitespace-nowrap shrink-0
                                                                peer-checked/vtab3:text-indigo-600 peer-checked/vtab3:border-b-2 peer-checked/vtab3:border-indigo-600 text-slate-500 hover:text-slate-800 border-b-2 border-transparent">
                                                                <i class="fa-solid fa-shield-halved mr-1.5"></i>
                                                                Garantía
                                                            </label>
                                                            <label for="vtab4_{{ $prestamo->id }}" class="pb-3 text-sm font-semibold cursor-pointer transition-all whitespace-nowrap shrink-0
                                                                peer-checked/vtab4:text-indigo-600 peer-checked/vtab4:border-b-2 peer-checked/vtab4:border-indigo-600 text-slate-500 hover:text-slate-800 border-b-2 border-transparent">
                                                                <i class="fa-solid fa-folder-open mr-1.5"></i>
                                                                Archivos / Fotos
                                                            </label>
                                                            <label for="vtab6_{{ $prestamo->id }}" class="pb-3 text-sm font-semibold cursor-pointer transition-all whitespace-nowrap shrink-0
                                                                peer-checked/vtab6:text-indigo-600 peer-checked/vtab6:border-b-2 peer-checked/vtab6:border-indigo-600 text-slate-500 hover:text-slate-800 border-b-2 border-transparent">
                                                                <i class="fa-solid fa-calendar-alt mr-1.5"></i>
                                                                Cuotas de Préstamo
                                                            </label>
                                                            <label for="vtab5_{{ $prestamo->id }}" class="pb-3 text-sm font-semibold cursor-pointer transition-all whitespace-nowrap shrink-0
                                                                peer-checked/vtab5:text-indigo-600 peer-checked/vtab5:border-b-2 peer-checked/vtab5:border-indigo-600 text-slate-500 hover:text-slate-800 border-b-2 border-transparent">
                                                                <i class="fa-solid fa-circle-info mr-1.5"></i>
                                                                Otros
                                                            </label>
                                                        </div>
                                                        <div class="hidden peer-checked/vtab1:block space-y-4">
                                                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                                <div>
                                                                    <label class="block text-sm font-medium text-slate-700 mb-1">Cliente</label>
                                                                    @php $cliVer = collect($clientes ?? [])->firstWhere('id', $prestamo->cliente_id); @endphp
                                                                    <input type="text" readonly value="{{ $cliVer ? $cliVer->nombre . ' ' . $cliVer->apellidos . ' (' . $cliVer->numero_documento . ')' : '—' }}" class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none">
                                                                </div>
                                                                <div>
                                                                    <label class="block text-sm font-medium text-slate-700 mb-1">Estado Civil</label>
                                                                    <input type="text" readonly value="{{ optional(collect($estadosCiviles ?? [])->firstWhere('id', $prestamo->estado_civil_id))->nombre ?? '—' }}" class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none">
                                                                </div>
                                                                <div>
                                                                    <label class="block text-sm font-medium text-slate-700 mb-1">Ocupación</label>
                                                                    <input type="text" readonly value="{{ $prestamo->ocupacion ?: '—' }}" class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none">
                                                                </div>
                                                                <div>
                                                                    <label class="block text-sm font-medium text-slate-700 mb-1">Ingreso Mensual</label>
                                                                    <input type="text" readonly value="{{ $prestamo->ingreso_mensual !== null ? 'S/ ' . number_format($prestamo->ingreso_mensual, 2) : '—' }}" class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none">
                                                                </div>
                                                                <div>
                                                                    <label class="block text-sm font-medium text-slate-700 mb-1">Lugar de Trabajo</label>
                                                                    <input type="text" readonly value="{{ $prestamo->lugar_trabajo ?: '—' }}" class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none">
                                                                </div>
                                                                <div>
                                                                    <label class="block text-sm font-medium text-slate-700 mb-1">Teléfono</label>
                                                                    <input type="text" readonly value="{{ $prestamo->telefono ?: '—' }}" class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none">
                                                                </div>
                                                                <div class="md:col-span-2">
                                                                    <label class="block text-sm font-medium text-slate-700 mb-1">Nombre del Aval</label>
                                                                    <input type="text" readonly value="{{ $prestamo->nombre_aval ?: '—' }}" class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="hidden peer-checked/vtab2:block space-y-4">
                                                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                                <div>
                                                                    <label class="block text-sm font-medium text-slate-700 mb-1">Monto del Préstamo</label>
                                                                    <input type="text" readonly value="S/ {{ number_format($prestamo->monto, 2) }}" class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none">
                                                                </div>
                                                                <div>
                                                                    <label class="block text-sm font-medium text-slate-700 mb-1">Formato de Pago</label>
                                                                    <input type="text" readonly value="{{ $prestamo->formato_pago ?: '—' }}" class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none">
                                                                </div>
                                                                <div>
                                                                    <label class="block text-sm font-medium text-slate-700 mb-1">Tipo de Interés</label>
                                                                    <input type="text" readonly value="{{ optional(collect($tiposInteres ?? [])->firstWhere('id', $prestamo->tipo_interes_id))->nombre ?? '—' }}" class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none">
                                                                </div>
                                                                <div>
                                                                    <label class="block text-sm font-medium text-slate-700 mb-1">Tasa de Interés (%)</label>
                                                                    <input type="text" readonly value="{{ $prestamo->tasa_interes !== null ? number_format($prestamo->tasa_interes, 2) . ' %' : '—' }}" class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none">
                                                                </div>
                                                                <div>
                                                                    <label class="block text-sm font-medium text-slate-700 mb-1">Plazo de Préstamo</label>
                                                                    @php $plazoVer = collect($plazosPrestamo ?? [])->firstWhere('id', $prestamo->plazo_prestamo_id); @endphp
                                                                    <input type="text" readonly value="{{ $plazoVer ? $plazoVer->nombre . ' (' . $plazoVer->cantidad . ' ' . $plazoVer->unidad_id . ')' : '—' }}" class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none">
                                                                </div>
                                                                <div>
                                                                    <label class="block text-sm font-medium text-slate-700 mb-1">Propósito del Préstamo</label>
                                                                    <input type="text" readonly value="{{ $prestamo->proposito_prestamo ?: '—' }}" class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none">
                                                                </div>
                                                                <div>
                                                                    <label class="block text-sm font-medium text-slate-700 mb-1">Fecha de Inicio</label>
                                                                    <input type="text" readonly value="{{ $prestamo->fecha_inicio ? \Carbon\Carbon::parse($prestamo->fecha_inicio)->format('d/m/Y') : '—' }}" class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none">
                                                                </div>
                                                                <div>
                                                                    <label class="block text-sm font-medium text-slate-700 mb-1">Fecha Primer Pago</label>
                                                                    <input type="text" readonly value="{{ $prestamo->fecha_primer_pago ? \Carbon\Carbon::parse($prestamo->fecha_primer_pago)->format('d/m/Y') : '—' }}" class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none">
                                                                </div>
                                                                <div>
                                                                    <label class="block text-sm font-medium text-slate-700 mb-1">Fecha de Vencimiento</label>
                                                                    <input type="text" readonly value="{{ $prestamo->fecha_vencimiento ? \Carbon\Carbon::parse($prestamo->fecha_vencimiento)->format('d/m/Y') : '—' }}" class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="hidden peer-checked/vtab3:block space-y-4">
                                                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                                <div>
                                                                    <label class="block text-sm font-medium text-slate-700 mb-1">Tipo de Garantía</label>
                                                                    <input type="text" readonly value="{{ optional(collect($tiposGarantia ?? [])->firstWhere('id', $prestamo->tipo_garantia_id))->nombre ?? '—' }}" class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none">
                                                                </div>

                                                                <div>
                                                                    <label class="block text-sm font-medium text-slate-700 mb-1">Valor Estimado</label>
                                                                    <input type="text" readonly value="{{ $prestamo->valor_estimado !== null ? 'S/ ' . number_format($prestamo->valor_estimado, 2) : '—' }}" class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="hidden peer-checked/vtab4:block space-y-5">
                                                            @php
                                                                $archivosVer = [
                                                                    'foto_garantia'  => ['Foto de Garantía', 'Vista previa garantía'],
                                                                    'dni_foto'       => ['Foto DNI', 'Vista previa DNI'],
                                                                    'foto_vivienda'  => ['Foto de Vivienda', 'Vista previa vivienda'],
                                                                    'recibo_luz'     => ['Recibo de Luz', 'Vista previa recibo de luz'],
                                                                    'foto_adicional' => ['Foto Adicional', 'Vista previa adicional'],
                                                                ];
                                                            @endphp
                                                            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                                                                @foreach($archivosVer as $campo => [$titulo, $alt])
                                                                    @php $rutaVer = $prestamo->{$campo} ?? null; @endphp
                                                                    <div>
                                                                        <p class="block text-sm font-medium text-slate-700 mb-2">{{ $titulo }}</p>
                                                                        <div class="relative w-36 h-40">
                                                                            @if(!empty($rutaVer))
                                                                                <a href="{{ asset('storage/' . $rutaVer) }}" target="_blank"
                                                                                    class="block w-full h-full rounded-2xl border-2 border-slate-200 bg-white overflow-hidden hover:border-indigo-400 transition">
                                                                                    <img src="{{ asset('storage/' . $rutaVer) }}" class="w-full h-full object-cover" alt="{{ $alt }}">
                                                                                </a>
                                                                            @else
                                                                                <div class="flex flex-col items-center justify-center w-full h-full rounded-2xl border-2 border-dashed border-slate-300 bg-slate-50">
                                                                                    <i class="fa-regular fa-image text-xl text-slate-400 mb-1.5"></i>
                                                                                    <span class="text-xs font-medium text-slate-400">Sin imagen</span>
                                                                                </div>
                                                                            @endif
                                                                        </div>
                                                                    </div>
                                                                @endforeach
                                                            </div>
                                                        </div>
                                                        <div class="hidden peer-checked/vtab6:block space-y-6">
                                                            <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
                                                                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 p-4 border-b border-slate-200">
                                                                    <div>
                                                                        <h3 class="text-base font-semibold text-slate-800">
                                                                            <i class="fas fa-calendar-alt text-indigo-600 mr-2"></i>
                                                                            Cronograma de Cuotas
                                                                        </h3>
                                                                        <p class="text-xs text-slate-500 mt-1">
                                                                            Detalle completo de las cuotas registradas del préstamo.
                                                                        </p>
                                                                    </div>
                                                                    <span class="inline-flex items-center px-3 py-2 rounded-lg bg-indigo-50 text-indigo-700 text-sm font-semibold">
                                                                        <i class="fas fa-list-ol mr-2"></i>
                                                                        {{ $prestamo->cuotas->count() }} cuotas
                                                                    </span>
                                                                </div>
                                                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 p-4">
                                                                    <div class="bg-blue-50 border border-blue-100 rounded-lg p-3">
                                                                        <p class="text-xs text-blue-600 font-medium">Total capital</p>
                                                                        <p class="text-lg font-bold text-blue-800 mt-1">S/ {{ number_format($prestamo->cuotas->sum('monto_capital'), 2) }}</p>
                                                                    </div>
                                                                    <div class="bg-amber-50 border border-amber-100 rounded-lg p-3">
                                                                        <p class="text-xs text-amber-600 font-medium">Total intereses</p>
                                                                        <p class="text-lg font-bold text-amber-800 mt-1">S/ {{ number_format($prestamo->cuotas->sum('monto_interes'), 2) }}</p>
                                                                    </div>
                                                                    <div class="bg-emerald-50 border border-emerald-100 rounded-lg p-3">
                                                                        <p class="text-xs text-emerald-600 font-medium">Total a pagar</p>
                                                                        <p class="text-lg font-bold text-emerald-800 mt-1">S/ {{ number_format($prestamo->cuotas->sum('monto_cuota'), 2) }}</p>
                                                                    </div>
                                                                </div>
                                                                <div class="px-4 pb-4">
                                                                    <div class="border border-slate-200 rounded-lg overflow-hidden">
                                                                        <div class="overflow-x-auto overflow-y-auto max-h-[200px]">
                                                                            <table class="w-full min-w-[1100px] text-sm text-left whitespace-nowrap">
                                                                                <thead class="sticky top-0 z-10 bg-slate-100 text-slate-600 uppercase text-xs shadow-sm">
                                                                                    <tr>
                                                                                        <th class="px-4 py-3 text-center">N°</th>
                                                                                        <th class="px-4 py-3">Vencimiento</th>
                                                                                        <th class="px-4 py-3 text-right">Capital</th>
                                                                                        <th class="px-4 py-3 text-right">Interés</th>
                                                                                        <th class="px-4 py-3 text-right">Cuota total</th>
                                                                                        <th class="px-4 py-3 text-right">Pagado</th>
                                                                                        <th class="px-4 py-3 text-right">Saldo pendiente</th>
                                                                                        <th class="px-4 py-3 text-center">Estado</th>
                                                                                    </tr>
                                                                                </thead>
                                                                                <tbody class="divide-y divide-slate-100">
                                                                                    @forelse($prestamo->cuotas as $cuota)
                                                                                        <tr class="hover:bg-slate-50">
                                                                                            <td class="px-4 py-3 text-center font-semibold">{{ $cuota->numero_cuota }}</td>
                                                                                            <td class="px-4 py-3">{{ \Carbon\Carbon::parse($cuota->fecha_vencimiento)->format('d/m/Y') }}</td>
                                                                                            <td class="px-4 py-3 text-right">S/ {{ number_format($cuota->monto_capital, 2) }}</td>
                                                                                            <td class="px-4 py-3 text-right">S/ {{ number_format($cuota->monto_interes, 2) }}</td>
                                                                                            <td class="px-4 py-3 text-right font-semibold">S/ {{ number_format($cuota->monto_cuota, 2) }}</td>
                                                                                            <td class="px-4 py-3 text-right text-emerald-700">S/ {{ number_format($cuota->monto_pagado, 2) }}</td>
                                                                                            <td class="px-4 py-3 text-right font-semibold text-red-600">S/ {{ number_format($cuota->saldo_pendiente, 2) }}</td>
                                                                                            <td class="px-4 py-3 text-center">
                                                                                                @if($cuota->estado === 'pagado')
                                                                                                    <span class="px-2 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700">Pagado</span>
                                                                                                @elseif($cuota->estado === 'parcial')
                                                                                                    <span class="px-2 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-700">Parcial</span>
                                                                                                @else
                                                                                                    <span class="px-2 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">Pendiente</span>
                                                                                                @endif
                                                                                            </td>
                                                                                        </tr>
                                                                                    @empty
                                                                                        <tr>
                                                                                            <td colspan="8" class="px-4 py-10 text-center text-slate-400">
                                                                                                <i class="fas fa-calendar-times text-3xl mb-2"></i>
                                                                                                <p>No hay cuotas registradas para este préstamo.</p>
                                                                                            </td>
                                                                                        </tr>
                                                                                    @endforelse
                                                                                </tbody>
                                                                                <tfoot class="sticky bottom-0 bg-slate-100 font-bold text-slate-800 border-t border-slate-200">
                                                                                    <tr>
                                                                                        <td colspan="2" class="px-4 py-3">TOTALES</td>
                                                                                        <td class="px-4 py-3 text-right">S/ {{ number_format($prestamo->cuotas->sum('monto_capital'), 2) }}</td>
                                                                                        <td class="px-4 py-3 text-right">S/ {{ number_format($prestamo->cuotas->sum('monto_interes'), 2) }}</td>
                                                                                        <td class="px-4 py-3 text-right">S/ {{ number_format($prestamo->cuotas->sum('monto_cuota'), 2) }}</td>
                                                                                        <td colspan="3"></td>
                                                                                    </tr>
                                                                                </tfoot>
                                                                            </table>
                                                                        </div>
                                                                    </div>
                                                                    <p class="text-xs text-slate-400 mt-2">
                                                                        <i class="fas fa-info-circle mr-1"></i>
                                                                        Desliza la tabla horizontal o verticalmente para visualizar todas las cuotas.
                                                                    </p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="hidden peer-checked/vtab5:block space-y-5">
                                                            <div>
                                                                <label class="block text-sm font-medium text-slate-700 mb-1">Nota / Observaciones</label>
                                                                <textarea rows="3" readonly class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none">{{ $prestamo->nota }}</textarea>
                                                            </div>
                                                            <div>
                                                                <label class="block text-sm font-medium text-slate-700 mb-2">Estado</label>
                                                                @if($prestamo->estado)
                                                                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700">Activo</span>
                                                                @else
                                                                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-slate-200 text-slate-600">Inactivo</span>
                                                                @endif
                                                            </div>
                                                        </div>

                                                        <div class="flex justify-end gap-3 mt-8 pt-4 border-t border-slate-100">
                                                            <button type="button" onclick="document.getElementById('modalVerPrestamo{{ $prestamo->id }}').classList.add('hidden')"
                                                                class="px-5 py-2 rounded-md border border-slate-300 text-slate-700 text-sm font-medium hover:bg-slate-50">
                                                                Cerrar
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <button type="button"  onclick="document.getElementById('modalEditarPrestamo{{ $prestamo->id }}').classList.remove('hidden')"
                                                class="w-full flex items-center gap-3 px-4 py-2 text-sm text-slate-700 hover:bg-slate-100 rounded-md text-left">
                                                <i class="fa-solid fa-pen-to-square w-4 text-black"></i>
                                                Editar
                                            </button>

                                            <div id="modalEditarPrestamo{{ $prestamo->id }}" class="hidden fixed inset-0 z-[99999] flex items-start justify-center pt-6 sm:pt-12 overflow-y-auto">
                                                <div class="absolute inset-0 bg-black/10" onclick="document.getElementById('modalEditarPrestamo{{ $prestamo->id }}').classList.add('hidden')">
                                                </div>
                                                <div class="relative bg-white rounded-2xl shadow-xl w-full max-w-5xl mx-3 sm:mx-4 p-4 sm:p-6 my-4 sm:my-0">
                                                    <div class="flex items-center justify-between mb-4">
                                                        <h2 class="text-xl font-semibold text-slate-800">
                                                            Editar Préstamo
                                                        </h2>
                                                        <button type="button" onclick="document.getElementById('modalEditarPrestamo{{ $prestamo->id }}').classList.add('hidden')"
                                                            class="text-slate-400 hover:text-slate-600 text-lg">
                                                            <i class="fa-solid fa-xmark"></i>
                                                        </button>
                                                    </div>

                                                    <form action="{{ route('admin.prestamo.update', $prestamo->id) }}" method="POST" enctype="multipart/form-data">
                                                        @csrf
                                                        @method('PUT')

                                                        <input type="hidden" name="cuotas_json" id="cuotas_json_{{ $prestamo->id }}"  value="{{ json_encode($prestamo->cuotas) }}">
                                                        
                                                        <input type="radio" name="tab_prestamo_{{ $prestamo->id }}" id="ptab1_{{ $prestamo->id }}" class="peer/ptab1 hidden" checked>
                                                        <input type="radio" name="tab_prestamo_{{ $prestamo->id }}" id="ptab2_{{ $prestamo->id }}" class="peer/ptab2 hidden">
                                                        <input type="radio" name="tab_prestamo_{{ $prestamo->id }}" id="ptab3_{{ $prestamo->id }}" class="peer/ptab3 hidden">
                                                        <input type="radio" name="tab_prestamo_{{ $prestamo->id }}" id="ptab4_{{ $prestamo->id }}" class="peer/ptab4 hidden">
                                                        <input type="radio" name="tab_prestamo_{{ $prestamo->id }}" id="ptab5_{{ $prestamo->id }}" class="peer/ptab5 hidden">
                                                        <input type="radio" name="tab_prestamo_{{ $prestamo->id }}" id="ptab6_{{ $prestamo->id }}" class="peer/ptab6 hidden">

                                                        <div class="flex flex-row flex-nowrap border-b border-slate-200 mb-6 gap-6 overflow-x-auto scrollbar-thin">
                                                            <label for="ptab1_{{ $prestamo->id }}" class="pb-3 text-sm font-semibold cursor-pointer transition-all whitespace-nowrap shrink-0
                                                                peer-checked/ptab1:text-indigo-600 peer-checked/ptab1:border-b-2 peer-checked/ptab1:border-indigo-600 text-slate-500 hover:text-slate-800 border-b-2 border-transparent">
                                                                <i class="fa-solid fa-user-check mr-1.5"></i>
                                                                Cliente y Perfil
                                                            </label>
                                                            <label for="ptab2_{{ $prestamo->id }}" class="pb-3 text-sm font-semibold cursor-pointer transition-all whitespace-nowrap shrink-0
                                                                peer-checked/ptab2:text-indigo-600 peer-checked/ptab2:border-b-2 peer-checked/ptab2:border-indigo-600 text-slate-500 hover:text-slate-800 border-b-2 border-transparent">
                                                                <i class="fa-solid fa-hand-holding-dollar mr-1.5"></i>
                                                                Préstamo y Plazos
                                                            </label>
                                                            <label for="ptab3_{{ $prestamo->id }}" class="pb-3 text-sm font-semibold cursor-pointer transition-all whitespace-nowrap shrink-0
                                                                peer-checked/ptab3:text-indigo-600 peer-checked/ptab3:border-b-2 peer-checked/ptab3:border-indigo-600 text-slate-500 hover:text-slate-800 border-b-2 border-transparent">
                                                                <i class="fa-solid fa-shield-halved mr-1.5"></i>
                                                                Garantía
                                                            </label>
                                                            <label for="ptab4_{{ $prestamo->id }}" class="pb-3 text-sm font-semibold cursor-pointer transition-all whitespace-nowrap shrink-0
                                                                peer-checked/ptab4:text-indigo-600 peer-checked/ptab4:border-b-2 peer-checked/ptab4:border-indigo-600 text-slate-500 hover:text-slate-800 border-b-2 border-transparent">
                                                                <i class="fa-solid fa-folder-open mr-1.5"></i>
                                                                Archivos / Fotos
                                                            </label>
                                                            <label for="ptab6_{{ $prestamo->id }}" class="pb-3 text-sm font-semibold cursor-pointer transition-all whitespace-nowrap shrink-0
                                                                peer-checked/ptab6:text-indigo-600 peer-checked/ptab6:border-b-2 peer-checked/ptab6:border-indigo-600 text-slate-500 hover:text-slate-800 border-b-2 border-transparent">
                                                                <i class="fa-solid fa-calendar-alt mr-1.5"></i>
                                                                Cuotas de Préstamo
                                                            </label>
                                                            <label for="ptab5_{{ $prestamo->id }}" class="pb-3 text-sm font-semibold cursor-pointer transition-all whitespace-nowrap shrink-0
                                                                peer-checked/ptab5:text-indigo-600 peer-checked/ptab5:border-b-2 peer-checked/ptab5:border-indigo-600 text-slate-500 hover:text-slate-800 border-b-2 border-transparent">
                                                                <i class="fa-solid fa-circle-info mr-1.5"></i>
                                                                Otros
                                                            </label>
                                                        </div>

                                                        {{-- TAB 1: CLIENTE Y PERFIL --}}
                                                        <div class="hidden peer-checked/ptab1:block space-y-4">
                                                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                                <div>
                                                                    <label for="cliente_id" class="block text-sm font-medium text-slate-700 mb-1">Cliente <span class="text-red-500">*</span></label>
                                                                    <select id="cliente_id" name="cliente_id" required class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                                                        <option value="">Seleccione un cliente...</option>
                                                                        @foreach($clientes ?? [] as $cli)
                                                                            <option value="{{ $cli->id }}" {{ $prestamo->cliente_id == $cli->id ? 'selected' : '' }}>{{ $cli->nombre }} {{ $cli->apellidos }} ({{ $cli->numero_documento }})</option>
                                                                        @endforeach
                                                                    </select>
                                                                </div>

                                                                <div>
                                                                    <label for="estado_civil_id" class="block text-sm font-medium text-slate-700 mb-1">Estado Civil <span class="text-red-500">*</span></label>
                                                                    <select id="estado_civil_id" name="estado_civil_id" required class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                                                        <option value="">Seleccione estado civil...</option>
                                                                        @foreach($estadosCiviles ?? [] as $ec)
                                                                            <option value="{{ $ec->id }}" {{ $prestamo->estado_civil_id == $ec->id ? 'selected' : '' }}>{{ $ec->nombre }}</option>
                                                                        @endforeach
                                                                    </select>
                                                                </div>

                                                                <div>
                                                                    <label for="ocupacion" class="block text-sm font-medium text-slate-700 mb-1">Ocupación</label>
                                                                    <input type="text" id="ocupacion" name="ocupacion" maxlength="100" value="{{ old('ocupacion', $prestamo->ocupacion) }}" class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                                                </div>

                                                                <div>
                                                                    <label for="ingreso_mensual" class="block text-sm font-medium text-slate-700 mb-1">Ingreso Mensual</label>
                                                                    <input type="number" step="0.01" min="0" id="ingreso_mensual" name="ingreso_mensual" placeholder="0.00" value="{{ old('ingreso_mensual', $prestamo->ingreso_mensual) }}" class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                                                </div>

                                                                <div>
                                                                    <label for="lugar_trabajo" class="block text-sm font-medium text-slate-700 mb-1">Lugar de Trabajo</label>
                                                                    <input type="text" id="lugar_trabajo" name="lugar_trabajo" maxlength="150" value="{{ old('lugar_trabajo', $prestamo->lugar_trabajo) }}" class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                                                </div>

                                                                <div>
                                                                    <label for="telefono" class="block text-sm font-medium text-slate-700 mb-1">Teléfono</label>
                                                                    <input type="text" id="telefono" name="telefono" maxlength="20" value="{{ old('telefono', $prestamo->telefono) }}" class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                                                </div>

                                                                <div class="md:col-span-2">
                                                                    <label for="nombre_aval" class="block text-sm font-medium text-slate-700 mb-1">Nombre del Aval</label>
                                                                    <input type="text" id="nombre_aval" name="nombre_aval" maxlength="150" value="{{ old('nombre_aval', $prestamo->nombre_aval) }}" class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                                                </div>
                                                            </div>
                                                        </div>

                                                        {{-- TAB 2: PRÉSTAMO Y PLAZOS --}}
                                                        <div class="hidden peer-checked/ptab2:block space-y-4">
                                                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                                <div>
                                                                    <label for="monto" class="block text-sm font-medium text-slate-700 mb-1">Monto del Préstamo <span class="text-red-500">*</span></label>
                                                                    <input type="number" step="0.01" min="0" id="monto" name="monto" placeholder="0.00" required value="{{ old('monto', $prestamo->monto) }}" class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                                                </div>

                                                                <div>
                                                                    <label for="formato_pago" class="block text-sm font-medium text-slate-700 mb-1">Formato de Pago</label>
                                                                    <input type="text" id="formato_pago" name="formato_pago" maxlength="50" placeholder="Ej. Diario, Semanal, Mensual" value="{{ old('formato_pago', $prestamo->formato_pago) }}" class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                                                </div>

                                                                <div>
                                                                    <label for="tipo_interes_id" class="block text-sm font-medium text-slate-700 mb-1">Tipo de Interés <span class="text-red-500">*</span></label>
                                                                    <select id="tipo_interes_id" name="tipo_interes_id" required class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                                                        <option value="">Seleccione tipo de interés...</option>
                                                                        @foreach($tiposInteres ?? [] as $ti)
                                                                            <option value="{{ $ti->id }}" data-tipo="{{ strtolower($ti->nombre) }}" {{ $prestamo->tipo_interes_id == $ti->id ? 'selected' : '' }}>{{ $ti->nombre }}</option>
                                                                        @endforeach
                                                                    </select>
                                                                </div>

                                                                <div>
                                                                    <label for="tasa_interes" class="block text-sm font-medium text-slate-700 mb-1">Tasa de Interés (%)</label>
                                                                    <input type="number" step="0.01" min="0" id="tasa_interes" name="tasa_interes" placeholder="0.00" value="{{ old('tasa_interes', $prestamo->tasa_interes) }}" class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                                                </div>

                                                                <div>
                                                                    <label for="plazo_prestamo_id" class="block text-sm font-medium text-slate-700 mb-1">Plazo de Préstamo <span class="text-red-500">*</span></label>
                                                                    <select id="plazo_prestamo_id" name="plazo_prestamo_id" required class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                                                        <option value="">Seleccione plazo...</option>
                                                                        @foreach($plazosPrestamo ?? [] as $pp)
                                                                            <option value="{{ $pp->id }}" data-cantidad="{{ $pp->cantidad }}" {{ $prestamo->plazo_prestamo_id == $pp->id ? 'selected' : '' }}>{{ $pp->nombre }} ({{ $pp->cantidad }} {{ $pp->unidad_id }})</option>
                                                                        @endforeach
                                                                    </select>
                                                                </div>

                                                                <div>
                                                                    <label for="proposito_prestamo" class="block text-sm font-medium text-slate-700 mb-1">Propósito del Préstamo</label>
                                                                    <input type="text" id="proposito_prestamo" name="proposito_prestamo" maxlength="255" value="{{ old('proposito_prestamo', $prestamo->proposito_prestamo) }}" class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                                                </div>

                                                                <div>
                                                                    <label for="fecha_inicio" class="block text-sm font-medium text-slate-700 mb-1">Fecha de Inicio</label>
                                                                    <input type="date" id="fecha_inicio" name="fecha_inicio" value="{{ old('fecha_inicio', $prestamo->fecha_inicio ? \Carbon\Carbon::parse($prestamo->fecha_inicio)->format('Y-m-d') : '') }}" class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                                                </div>

                                                                <div>
                                                                    <label for="fecha_primer_pago" class="block text-sm font-medium text-slate-700 mb-1">Fecha Primer Pago</label>
                                                                    <input type="date" id="fecha_primer_pago" name="fecha_primer_pago" value="{{ old('fecha_primer_pago', $prestamo->fecha_primer_pago ? \Carbon\Carbon::parse($prestamo->fecha_primer_pago)->format('Y-m-d') : '') }}" class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                                                </div>

                                                                <div>
                                                                    <label for="fecha_vencimiento" class="block text-sm font-medium text-slate-700 mb-1">Fecha de Vencimiento</label>
                                                                    <input type="date" id="fecha_vencimiento" name="fecha_vencimiento" value="{{ old('fecha_vencimiento', $prestamo->fecha_vencimiento ? \Carbon\Carbon::parse($prestamo->fecha_vencimiento)->format('Y-m-d') : '') }}" class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                                                </div>
                                                            </div>
                                                        </div>

                                                        {{-- TAB 3: GARANTÍA --}}
                                                        <div class="hidden peer-checked/ptab3:block space-y-4">
                                                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                                <div>
                                                                    <label for="tipo_garantia_id" class="block text-sm font-medium text-slate-700 mb-1">Tipo de Garantía <span class="text-red-500">*</span></label>
                                                                    <select id="tipo_garantia_id" name="tipo_garantia_id" required class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                                                        <option value="">Seleccione tipo de garantía...</option>
                                                                        @foreach($tiposGarantia ?? [] as $tg)
                                                                            <option value="{{ $tg->id }}" {{ $prestamo->tipo_garantia_id == $tg->id ? 'selected' : '' }}>{{ $tg->nombre }}</option>
                                                                        @endforeach
                                                                    </select>
                                                                </div>

                                                                <div>
                                                                    <label for="valor_estimado" class="block text-sm font-medium text-slate-700 mb-1">Valor Estimado</label>
                                                                    <input type="number" step="0.01" min="0" id="valor_estimado" name="valor_estimado" placeholder="0.00" value="{{ old('valor_estimado', $prestamo->valor_estimado) }}" class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                                                </div>
                                                            </div>
                                                        </div>

                                                        {{-- TAB 4: ARCHIVOS / FOTOS --}}
                                                        <div class="hidden peer-checked/ptab4:block space-y-5">
                                                            @php
                                                                $archivos = [
                                                                    'foto_garantia'  => ['Foto de Garantía', 'Vista previa garantía'],
                                                                    'dni_foto'       => ['Foto DNI', 'Vista previa DNI'],
                                                                    'foto_vivienda'  => ['Foto de Vivienda', 'Vista previa vivienda'],
                                                                    'recibo_luz'     => ['Recibo de Luz', 'Vista previa recibo de luz'],
                                                                    'foto_adicional' => ['Foto Adicional', 'Vista previa adicional'],
                                                                ];
                                                            @endphp
                                                            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                                                                @foreach($archivos as $campo => [$titulo, $alt])
                                                                    @php
                                                                        $slug  = str_replace('_', '-', $campo);
                                                                        $ruta  = $prestamo->{$campo} ?? null;
                                                                        $tiene = !empty($ruta);
                                                                    @endphp
                                                                    <div>
                                                                        <label for="{{ $campo }}" class="block text-sm font-medium text-slate-700 mb-2">{{ $titulo }}</label>
                                                                        <div class="relative w-36 h-40">
                                                                            <label for="{{ $campo }}" class="group relative flex flex-col items-center justify-center w-full h-full rounded-2xl border-2 border-dashed border-slate-300 bg-white hover:border-indigo-400 hover:bg-slate-50/60 transition cursor-pointer overflow-hidden">
                                                                                <img id="preview-{{ $slug }}"
                                                                                    src="{{ $tiene ? asset('storage/' . $ruta) : '' }}"
                                                                                    class="{{ $tiene ? '' : 'hidden' }} w-full h-full object-cover absolute inset-0" alt="{{ $alt }}">
                                                                                <div id="placeholder-{{ $slug }}" class="{{ $tiene ? 'hidden' : 'flex' }} flex-col items-center justify-center">
                                                                                    <i class="fa-solid fa-plus text-xl text-slate-400 group-hover:text-indigo-500 mb-1.5 transition"></i>
                                                                                    <span class="text-xs font-medium text-slate-400 group-hover:text-slate-600 transition">Subir imagen</span>
                                                                                </div>
                                                                                <input type="file" id="{{ $campo }}" name="{{ $campo }}" accept="image/png,image/jpeg,image/webp" class="sr-only">
                                                                            </label>
                                                                            <button type="button" id="eliminar-{{ $slug }}"
                                                                                class="{{ $tiene ? 'flex' : 'hidden' }} absolute -top-2 -right-2 z-10 w-7 h-7 rounded-full bg-red-500 text-white shadow-md hover:bg-red-600 transition items-center justify-center">
                                                                                <i class="fa-solid fa-xmark text-sm"></i>
                                                                            </button>
                                                                        </div>
                                                                        <p class="text-xs text-slate-400 mt-2">PNG, JPG o WEBP.</p>
                                                                    </div>
                                                                @endforeach
                                                            </div>
                                                        </div>

                                                        {{-- TAB 6: CUOTAS DE PRÉSTAMO --}}
                                                        <div class="hidden peer-checked/ptab6:block space-y-6">
                                                            <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
                                                                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 p-4 border-b border-slate-200">
                                                                    <div>
                                                                        <h3 class="text-base font-semibold text-slate-800">
                                                                            <i class="fas fa-calendar-alt text-indigo-600 mr-2"></i>
                                                                            Cronograma de Cuotas
                                                                        </h3>
                                                                        <p class="text-xs text-slate-500 mt-1">
                                                                            Detalle completo de las cuotas registradas del préstamo.
                                                                        </p>
                                                                    </div>
                                                                    <button type="button" class="btnGenerarCuotas inline-flex items-center justify-center px-4 py-2 text-white rounded-lg text-sm font-medium hover:opacity-90 transition shadow-sm"
                                                                        data-prestamo-id="{{ $prestamo->id }}"
                                                                        style="background-color: var(--active-pink);">
                                                                        <i class="fas fa-sync-alt mr-2"></i>
                                                                        Regenerar cuotas
                                                                    </button>
                                                                    <span class="inline-flex items-center px-3 py-2 rounded-lg bg-indigo-50 text-indigo-700 text-sm font-semibold">
                                                                        <i class="fas fa-list-ol mr-2"></i>
                                                                        <span id="cantidadCuotas{{ $prestamo->id }}">
                                                                            {{ $prestamo->cuotas->count() }} cuotas
                                                                        </span>
                                                                    </span>
                                                                </div>
                                                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 p-4">
                                                                    <div class="bg-blue-50 border border-blue-100 rounded-lg p-3">
                                                                        <p class="text-xs text-blue-600 font-medium">Total capital</p>
                                                                        <p id="totalCapital{{ $prestamo->id }}"
                                                                        class="text-lg font-bold text-blue-800 mt-1">
                                                                            S/ 0.00
                                                                        </p>
                                                                    </div>
                                                                    <div class="bg-amber-50 border border-amber-100 rounded-lg p-3">
                                                                        <p class="text-xs text-amber-600 font-medium">Total intereses</p>
                                                                        <p id="totalInteres{{ $prestamo->id }}"
                                                                        class="text-lg font-bold text-amber-800 mt-1">
                                                                            S/ 0.00
                                                                        </p>
                                                                    </div>
                                                                    <div class="bg-emerald-50 border border-emerald-100 rounded-lg p-3">
                                                                        <p class="text-xs text-emerald-600 font-medium">Total a pagar</p>
                                                                        <p id="totalCuotas{{ $prestamo->id }}"
                                                                        class="text-lg font-bold text-emerald-800 mt-1">
                                                                            S/ 0.00
                                                                        </p>
                                                                    </div>
                                                                </div>
                                                                <div class="px-4 pb-4">
                                                                    <div class="border border-slate-200 rounded-lg overflow-hidden">
                                                                        <div class="overflow-x-auto overflow-y-auto max-h-[200px]">
                                                                            <table class="w-full min-w-[1100px] text-sm text-left whitespace-nowrap">
                                                                                <thead class="sticky top-0 z-10 bg-slate-100 text-slate-600 uppercase text-xs shadow-sm">
                                                                                    <tr>
                                                                                        <th class="px-4 py-3 text-center">N°</th>
                                                                                        <th class="px-4 py-3">Vencimiento</th>
                                                                                        <th class="px-4 py-3 text-right">Capital</th>
                                                                                        <th class="px-4 py-3 text-right">Interés</th>
                                                                                        <th class="px-4 py-3 text-right">Cuota total</th>
                                                                                        <th class="px-4 py-3 text-right">Pagado</th>
                                                                                        <th class="px-4 py-3 text-right">Saldo pendiente</th>
                                                                                        <th class="px-4 py-3 text-center">Estado</th>
                                                                                    </tr>
                                                                                </thead>
                                                                                <tbody id="tbodyCuotas{{ $prestamo->id }}" class="divide-y divide-slate-100">
                                                                                    @forelse($prestamo->cuotas as $cuota)
                                                                                        <tr class="hover:bg-slate-50">
                                                                                            <td class="px-4 py-3 text-center font-semibold">{{ $cuota->numero_cuota }}</td>
                                                                                            <td class="px-4 py-3">{{ \Carbon\Carbon::parse($cuota->fecha_vencimiento)->format('d/m/Y') }}</td>
                                                                                            <td class="px-4 py-3 text-right">S/ {{ number_format($cuota->monto_capital, 2) }}</td>
                                                                                            <td class="px-4 py-3 text-right">S/ {{ number_format($cuota->monto_interes, 2) }}</td>
                                                                                            <td class="px-4 py-3 text-right font-semibold">S/ {{ number_format($cuota->monto_cuota, 2) }}</td>
                                                                                            <td class="px-4 py-3 text-right text-emerald-700">S/ {{ number_format($cuota->monto_pagado, 2) }}</td>
                                                                                            <td class="px-4 py-3 text-right font-semibold text-red-600">S/ {{ number_format($cuota->saldo_pendiente, 2) }}</td>
                                                                                            <td class="px-4 py-3 text-center">
                                                                                                @if($cuota->estado === 'pagado')
                                                                                                    <span class="px-2 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700">
                                                                                                        Pagado
                                                                                                    </span>
                                                                                                @elseif($cuota->estado === 'parcial')
                                                                                                    <span class="px-2 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-700">
                                                                                                        Parcial
                                                                                                    </span>
                                                                                                @else
                                                                                                    <span class="px-2 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                                                                                                        Pendiente
                                                                                                    </span>
                                                                                                @endif
                                                                                            </td>
                                                                                        </tr>
                                                                                    @empty
                                                                                        <tr>
                                                                                            <td colspan="8" class="px-4 py-10 text-center text-slate-400">
                                                                                                <i class="fas fa-calendar-times text-3xl mb-2"></i>
                                                                                                <p>No hay cuotas registradas para este préstamo.</p>
                                                                                            </td>
                                                                                        </tr>
                                                                                    @endforelse
                                                                                </tbody>
                                                                                <tfoot class="sticky bottom-0 bg-slate-100 font-bold text-slate-800 border-t border-slate-200">
                                                                                    <tr>
                                                                                        <td colspan="2" class="px-4 py-3">TOTALES</td>
                                                                                        <td id="footerCapital{{ $prestamo->id }}"
                                                                                            class="px-4 py-3 text-right">S/ 0.00</td>
                                                                                        <td id="footerInteres{{ $prestamo->id }}"
                                                                                            class="px-4 py-3 text-right">S/ 0.00</td>
                                                                                        <td id="footerCuotas{{ $prestamo->id }}"
                                                                                            class="px-4 py-3 text-right">S/ 0.00</td>
                                                                                        <td colspan="3"></td>
                                                                                    </tr>
                                                                                </tfoot>
                                                                            </table>
                                                                        </div>
                                                                    </div>
                                                                    <p class="text-xs text-slate-400 mt-2">
                                                                        <i class="fas fa-info-circle mr-1"></i>
                                                                        Desliza la tabla horizontal o verticalmente para visualizar todas las cuotas.
                                                                    </p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        {{-- TAB 5: OTROS --}}
                                                        <div class="hidden peer-checked/ptab5:block space-y-5">
                                                            <div>
                                                                <label for="nota_prestamo" class="block text-sm font-medium text-slate-700 mb-1">Nota / Observaciones</label>
                                                                <textarea id="nota_prestamo" name="nota" rows="3" class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">{{ old('nota', $prestamo->nota) }}</textarea>
                                                            </div>

                                                            <div>
                                                                <label class="block text-sm font-medium text-slate-700 mb-2">Estado</label>
                                                                <label class="inline-flex items-center cursor-pointer gap-3">
                                                                    <input type="hidden" name="estado" value="0">
                                                                    <input type="checkbox" name="estado" value="1" class="sr-only peer" {{ $prestamo->estado ? 'checked' : '' }}>
                                                                    <span class="text-sm font-medium text-slate-600">Inactivo</span>
                                                                    <div class="relative w-11 h-6 bg-slate-300 rounded-full peer peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px]
                                                                        after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#269ad5]">
                                                                    </div>
                                                                    <span class="text-sm font-medium text-slate-800">Activo</span>
                                                                </label>
                                                            </div>
                                                        </div>

                                                        <div class="flex justify-end gap-3 mt-8 pt-4 border-t border-slate-100">
                                                            <button type="button" onclick="document.getElementById('modalEditarPrestamo{{ $prestamo->id }}').classList.add('hidden')"
                                                                class="px-5 py-2 rounded-md border border-slate-300 text-slate-700 text-sm font-medium hover:bg-slate-50">
                                                                Cancelar
                                                            </button>
                                                            <button type="submit" class="px-5 py-2 rounded-md text-white text-sm font-medium bg-indigo-600 hover:bg-indigo-700"
                                                                style="background-color: var(--active-pink);">
                                                                Guardar cambios
                                                            </button>
                                                        </div>
                                                    </form>
                                                </div>

                                            </div>
                                           
                                            <button type="button" popovertarget="popPr{{ $prestamo->id }}" popovertargetaction="hide"
                                                onclick="confirmarEliminar('{{ route('admin.prestamo.destroy', $prestamo->id) }}')"
                                                class="w-full flex items-center gap-3 px-4 py-2 text-sm text-black hover:bg-slate-100 rounded-md text-left">
                                                <i class="fa-solid fa-trash w-4 text-black"></i>
                                                Eliminar
                                            </button>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty

                            <tr>
                                <td colspan="10" class="py-12 text-center">
                                    <div class="flex flex-col items-center justify-center">
                                        <i class="fa-solid fa-hand-holding-dollar text-3xl mb-3"
                                        style="color: #269ad5;"></i>
                                        <p class="text-sm font-semibold text-slate-600"> No hay préstamos registrados</p>
                                        <p class="text-xs text-slate-400 mt-1">Los préstamos registrados aparecerán aquí.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
        
    </div>

    <div id="modalNuevoPrestamo" class="hidden fixed inset-0 z-[99999] flex items-start justify-center pt-6 sm:pt-12 overflow-y-auto">
        <div class="absolute inset-0 bg-black/10" onclick="document.getElementById('modalNuevoPrestamo').classList.add('hidden')">
        </div>
        <div class="relative bg-white rounded-2xl shadow-xl w-full max-w-5xl mx-3 sm:mx-4 p-4 sm:p-6 my-4 sm:my-0">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-semibold text-slate-800">
                    Nuevo Préstamo
                </h2>
                <button type="button" onclick="document.getElementById('modalNuevoPrestamo').classList.add('hidden')"
                    class="text-slate-400 hover:text-slate-600 text-lg">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <form action="{{ route('admin.prestamo.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <input type="hidden" name="cuotas" id="cuotas_json" value="">

                <input type="radio" name="tab_prestamo" id="ptab1" class="peer/ptab1 hidden" checked>
                <input type="radio" name="tab_prestamo" id="ptab2" class="peer/ptab2 hidden">
                <input type="radio" name="tab_prestamo" id="ptab3" class="peer/ptab3 hidden">
                <input type="radio" name="tab_prestamo" id="ptab4" class="peer/ptab4 hidden">
                <input type="radio" name="tab_prestamo" id="ptab5" class="peer/ptab5 hidden">
                <input type="radio" name="tab_prestamo" id="ptab6" class="peer/ptab6 hidden">

                <div class="flex flex-row flex-nowrap border-b border-slate-200 mb-6 gap-6 overflow-x-auto scrollbar-thin">
                    <label for="ptab1" class="pb-3 text-sm font-semibold cursor-pointer transition-all whitespace-nowrap shrink-0
                        peer-checked/ptab1:text-indigo-600 peer-checked/ptab1:border-b-2 peer-checked/ptab1:border-indigo-600
                        text-slate-500 hover:text-slate-800 border-b-2 border-transparent">
                        <i class="fa-solid fa-user-check mr-1.5"></i>
                        Cliente y Perfil
                    </label>
                    <label for="ptab2" class="pb-3 text-sm font-semibold cursor-pointer transition-all whitespace-nowrap shrink-0
                        peer-checked/ptab2:text-indigo-600 peer-checked/ptab2:border-b-2 peer-checked/ptab2:border-indigo-600
                        text-slate-500 hover:text-slate-800 border-b-2 border-transparent">
                        <i class="fa-solid fa-hand-holding-dollar mr-1.5"></i>
                        Préstamo y Plazos
                    </label>
                    <label for="ptab3" class="pb-3 text-sm font-semibold cursor-pointer transition-all whitespace-nowrap shrink-0
                        peer-checked/ptab3:text-indigo-600 peer-checked/ptab3:border-b-2 peer-checked/ptab3:border-indigo-600
                        text-slate-500 hover:text-slate-800 border-b-2 border-transparent">
                        <i class="fa-solid fa-shield-halved mr-1.5"></i>
                        Garantía
                    </label>
                    <label for="ptab4" class="pb-3 text-sm font-semibold cursor-pointer transition-all whitespace-nowrap shrink-0
                        peer-checked/ptab4:text-indigo-600 peer-checked/ptab4:border-b-2 peer-checked/ptab4:border-indigo-600
                        text-slate-500 hover:text-slate-800 border-b-2 border-transparent">
                        <i class="fa-solid fa-folder-open mr-1.5"></i>
                        Archivos / Fotos
                    </label>
                    <label for="ptab6" class="pb-3 text-sm font-semibold cursor-pointer transition-all whitespace-nowrap shrink-0
                        peer-checked/ptab5:text-indigo-600 peer-checked/ptab5:border-b-2 peer-checked/ptab5:border-indigo-600
                        text-slate-500 hover:text-slate-800 border-b-2 border-transparent">
                        <i class="fa-solid fa-circle-info mr-1.5"></i>
                        Cotas de Préstamo
                    </label>

                    <label for="ptab5" class="pb-3 text-sm font-semibold cursor-pointer transition-all whitespace-nowrap shrink-0
                        peer-checked/ptab5:text-indigo-600 peer-checked/ptab5:border-b-2 peer-checked/ptab5:border-indigo-600
                        text-slate-500 hover:text-slate-800 border-b-2 border-transparent">
                        <i class="fa-solid fa-circle-info mr-1.5"></i>
                        Otros
                    </label>

                </div>

                {{-- TAB 1: CLIENTE Y PERFIL --}}
                <div class="hidden peer-checked/ptab1:block space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="cliente_id" class="block text-sm font-medium text-slate-700 mb-1">
                                Cliente <span class="text-red-500">*</span>
                            </label>
                            <select id="cliente_id" name="cliente_id" required
                                class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                <option value="">Seleccione un cliente...</option>
                                @foreach($clientes ?? [] as $cli)
                                    <option value="{{ $cli->id }}">{{ $cli->nombre }} {{ $cli->apellidos }} ({{ $cli->numero_documento }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="estado_civil_id" class="block text-sm font-medium text-slate-700 mb-1">
                                Estado Civil <span class="text-red-500">*</span>
                            </label>
                            <select id="estado_civil_id" name="estado_civil_id" required
                                class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                <option value="">Seleccione estado civil...</option>
                                @foreach($estadosCiviles ?? [] as $ec)
                                    <option value="{{ $ec->id }}">{{ $ec->nombre }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="ocupacion" class="block text-sm font-medium text-slate-700 mb-1">Ocupación</label>
                            <input type="text" id="ocupacion" name="ocupacion" maxlength="100"
                                class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                        </div>

                        <div>
                            <label for="ingreso_mensual" class="block text-sm font-medium text-slate-700 mb-1">Ingreso Mensual</label>
                            <input type="number" step="0.01" min="0" id="ingreso_mensual" name="ingreso_mensual" placeholder="0.00"
                                class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                        </div>

                        <div>
                            <label for="lugar_trabajo" class="block text-sm font-medium text-slate-700 mb-1">Lugar de Trabajo</label>
                            <input type="text" id="lugar_trabajo" name="lugar_trabajo" maxlength="150"
                                class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                        </div>

                        <div>
                            <label for="telefono" class="block text-sm font-medium text-slate-700 mb-1">Teléfono</label>
                            <input type="text" id="telefono" name="telefono" maxlength="20"
                                class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                        </div>

                        <div class="md:col-span-2">
                            <label for="nombre_aval" class="block text-sm font-medium text-slate-700 mb-1">Nombre del Aval</label>
                            <input type="text" id="nombre_aval" name="nombre_aval" maxlength="150"
                                class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                        </div>
                    </div>
                </div>

                {{-- TAB 2: PRÉSTAMO Y PLAZOS --}}
                <div class="hidden peer-checked/ptab2:block space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="monto" class="block text-sm font-medium text-slate-700 mb-1">
                                Monto del Préstamo <span class="text-red-500">*</span>
                            </label>
                            <input type="number" step="0.01" min="0" id="monto" name="monto" placeholder="0.00" required
                                class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                        </div>

                        <div>
                            <label for="formato_pago" class="block text-sm font-medium text-slate-700 mb-1">Formato de Pago</label>
                            <input type="text" id="formato_pago" name="formato_pago" maxlength="50" placeholder="Ej. Diario, Semanal, Mensual"
                                class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                        </div>

                        <div>
                            <label for="tipo_interes_id" class="block text-sm font-medium text-slate-700 mb-1">
                                Tipo de Interés <span class="text-red-500">*</span>
                            </label>
                            <select id="tipo_interes_id" name="tipo_interes_id" required
                                class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                <option value="">Seleccione tipo de interés...</option>
                                @foreach($tiposInteres ?? [] as $ti)
                                    <option value="{{ $ti->id }}"
                                    data-tipo="{{ strtolower($ti->nombre) }}">{{ $ti->nombre }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="tasa_interes" class="block text-sm font-medium text-slate-700 mb-1">Tasa de Interés (%)</label>
                            <input type="number" step="0.01" min="0" id="tasa_interes" name="tasa_interes" placeholder="0.00"
                                class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                        </div>

                        <div>
                            <label for="plazo_prestamo_id" class="block text-sm font-medium text-slate-700 mb-1">
                                Plazo de Préstamo <span class="text-red-500">*</span>
                            </label>
                            <select id="plazo_prestamo_id" name="plazo_prestamo_id" required
                                class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                <option value="">Seleccione plazo...</option>
                                @foreach($plazosPrestamo ?? [] as $pp)
                                    <option value="{{ $pp->id }}"
                                    data-cantidad="{{ $pp->cantidad }}" >{{ $pp->nombre }} ({{ $pp->cantidad }} {{ $pp->unidad_id }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="proposito_prestamo" class="block text-sm font-medium text-slate-700 mb-1">Propósito del Préstamo</label>
                            <input type="text" id="proposito_prestamo" name="proposito_prestamo" maxlength="255"
                                class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                        </div>

                        <div>
                            <label for="fecha_inicio" class="block text-sm font-medium text-slate-700 mb-1">Fecha de Inicio</label>
                            <input type="date" id="fecha_inicio" name="fecha_inicio"
                                class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                        </div>

                        <div>
                            <label for="fecha_primer_pago" class="block text-sm font-medium text-slate-700 mb-1">Fecha Primer Pago</label>
                            <input type="date" id="fecha_primer_pago" name="fecha_primer_pago"
                                class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                        </div>

                        <div>
                            <label for="fecha_vencimiento" class="block text-sm font-medium text-slate-700 mb-1">Fecha de Vencimiento</label>
                            <input type="date" id="fecha_vencimiento" name="fecha_vencimiento"
                                class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                        </div>
                    </div>
                </div>

                {{-- TAB 3: GARANTÍA --}}
                <div class="hidden peer-checked/ptab3:block space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="tipo_garantia_id" class="block text-sm font-medium text-slate-700 mb-1">
                                Tipo de Garantía <span class="text-red-500">*</span>
                            </label>
                            <select id="tipo_garantia_id" name="tipo_garantia_id" required
                                class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                <option value="">Seleccione tipo de garantía...</option>
                                @foreach($tiposGarantia ?? [] as $tg)
                                    <option value="{{ $tg->id }}">{{ $tg->nombre }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="valor_estimado" class="block text-sm font-medium text-slate-700 mb-1">Valor Estimado</label>
                            <input type="number" step="0.01" min="0" id="valor_estimado" name="valor_estimado" placeholder="0.00"
                                class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                        </div>
                    </div>
                </div>

                {{-- TAB 4: ARCHIVOS / FOTOS --}}
                <div class="hidden peer-checked/ptab4:block space-y-5">
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                        {{-- Foto Garantía --}}
                        <div>
                            <label for="foto_garantia" class="block text-sm font-medium text-slate-700 mb-2">Foto de Garantía</label>
                            <div class="relative w-36 h-40">
                                <label for="foto_garantia" class="group relative flex flex-col items-center justify-center w-full h-full rounded-2xl border-2 border-dashed border-slate-300 bg-white hover:border-indigo-400 hover:bg-slate-50/60 transition cursor-pointer overflow-hidden">
                                    <img id="preview-foto-garantia" class="hidden w-full h-full object-cover absolute inset-0" alt="Vista previa garantía">
                                    <div id="placeholder-foto-garantia" class="flex flex-col items-center justify-center">
                                        <i class="fa-solid fa-plus text-xl text-slate-400 group-hover:text-indigo-500 mb-1.5 transition"></i>
                                        <span class="text-xs font-medium text-slate-400 group-hover:text-slate-600 transition">Subir imagen</span>
                                    </div>
                                    <input type="file" id="foto_garantia" name="foto_garantia" accept="image/png,image/jpeg,image/webp" class="sr-only">
                                </label>
                                <button type="button" id="eliminar-foto-garantia"
                                    class="hidden absolute -top-2 -right-2 z-10 w-7 h-7 rounded-full bg-red-500 text-white shadow-md hover:bg-red-600 transition items-center justify-center">
                                    <i class="fa-solid fa-xmark text-sm"></i>
                                </button>
                            </div>
                            <p class="text-xs text-slate-400 mt-2">PNG, JPG o WEBP.</p>
                        </div>
 
                        {{-- DNI Foto --}}
                        <div>
                            <label for="dni_foto" class="block text-sm font-medium text-slate-700 mb-2">Foto DNI</label>
                            <div class="relative w-36 h-40">
                                <label for="dni_foto" class="group relative flex flex-col items-center justify-center w-full h-full rounded-2xl border-2 border-dashed border-slate-300 bg-white hover:border-indigo-400 hover:bg-slate-50/60 transition cursor-pointer overflow-hidden">
                                    <img id="preview-dni-foto" class="hidden w-full h-full object-cover absolute inset-0" alt="Vista previa DNI">
                                    <div id="placeholder-dni-foto" class="flex flex-col items-center justify-center">
                                        <i class="fa-solid fa-plus text-xl text-slate-400 group-hover:text-indigo-500 mb-1.5 transition"></i>
                                        <span class="text-xs font-medium text-slate-400 group-hover:text-slate-600 transition">Subir imagen</span>
                                    </div>
                                    <input type="file" id="dni_foto" name="dni_foto" accept="image/png,image/jpeg,image/webp" class="sr-only">
                                </label>
                                <button type="button" id="eliminar-dni-foto"
                                    class="hidden absolute -top-2 -right-2 z-10 w-7 h-7 rounded-full bg-red-500 text-white shadow-md hover:bg-red-600 transition items-center justify-center">
                                    <i class="fa-solid fa-xmark text-sm"></i>
                                </button>
                            </div>
                            <p class="text-xs text-slate-400 mt-2">PNG, JPG o WEBP.</p>
                        </div>

                        {{-- Foto Vivienda --}}
                        <div>
                            <label for="foto_vivienda" class="block text-sm font-medium text-slate-700 mb-2">Foto de Vivienda</label>
                            <div class="relative w-36 h-40">
                                <label for="foto_vivienda" class="group relative flex flex-col items-center justify-center w-full h-full rounded-2xl border-2 border-dashed border-slate-300 bg-white hover:border-indigo-400 hover:bg-slate-50/60 transition cursor-pointer overflow-hidden">
                                    <img id="preview-foto-vivienda" class="hidden w-full h-full object-cover absolute inset-0" alt="Vista previa vivienda">
                                    <div id="placeholder-foto-vivienda" class="flex flex-col items-center justify-center">
                                        <i class="fa-solid fa-plus text-xl text-slate-400 group-hover:text-indigo-500 mb-1.5 transition"></i>
                                        <span class="text-xs font-medium text-slate-400 group-hover:text-slate-600 transition">Subir imagen</span>
                                    </div>
                                    <input type="file" id="foto_vivienda" name="foto_vivienda" accept="image/png,image/jpeg,image/webp" class="sr-only">
                                </label>
                                <button type="button" id="eliminar-foto-vivienda"
                                    class="hidden absolute -top-2 -right-2 z-10 w-7 h-7 rounded-full bg-red-500 text-white shadow-md hover:bg-red-600 transition items-center justify-center">
                                    <i class="fa-solid fa-xmark text-sm"></i>
                                </button>
                            </div>
                            <p class="text-xs text-slate-400 mt-2">PNG, JPG o WEBP.</p>
                        </div>

                        {{-- Recibo de Luz --}}
                        <div>
                            <label for="recibo_luz" class="block text-sm font-medium text-slate-700 mb-2">Recibo de Luz</label>
                            <div class="relative w-36 h-40">
                                <label for="recibo_luz" class="group relative flex flex-col items-center justify-center w-full h-full rounded-2xl border-2 border-dashed border-slate-300 bg-white hover:border-indigo-400 hover:bg-slate-50/60 transition cursor-pointer overflow-hidden">
                                    <img id="preview-recibo-luz" class="hidden w-full h-full object-cover absolute inset-0" alt="Vista previa recibo de luz">
                                    <div id="placeholder-recibo-luz" class="flex flex-col items-center justify-center">
                                        <i class="fa-solid fa-plus text-xl text-slate-400 group-hover:text-indigo-500 mb-1.5 transition"></i>
                                        <span class="text-xs font-medium text-slate-400 group-hover:text-slate-600 transition">Subir imagen</span>
                                    </div>
                                    <input type="file" id="recibo_luz" name="recibo_luz" accept="image/png,image/jpeg,image/webp" class="sr-only">
                                </label>
                                <button type="button" id="eliminar-recibo-luz"
                                    class="hidden absolute -top-2 -right-2 z-10 w-7 h-7 rounded-full bg-red-500 text-white shadow-md hover:bg-red-600 transition items-center justify-center">
                                    <i class="fa-solid fa-xmark text-sm"></i>
                                </button>
                            </div>
                            <p class="text-xs text-slate-400 mt-2">PNG, JPG o WEBP.</p>
                        </div>

                        {{-- Foto Adicional --}}
                        <div>
                            <label for="foto_adicional" class="block text-sm font-medium text-slate-700 mb-2">Foto Adicional</label>
                            <div class="relative w-36 h-40">
                                <label for="foto_adicional" class="group relative flex flex-col items-center justify-center w-full h-full rounded-2xl border-2 border-dashed border-slate-300 bg-white hover:border-indigo-400 hover:bg-slate-50/60 transition cursor-pointer overflow-hidden">
                                    <img id="preview-foto-adicional" class="hidden w-full h-full object-cover absolute inset-0" alt="Vista previa adicional">
                                    <div id="placeholder-foto-adicional" class="flex flex-col items-center justify-center">
                                        <i class="fa-solid fa-plus text-xl text-slate-400 group-hover:text-indigo-500 mb-1.5 transition"></i>
                                        <span class="text-xs font-medium text-slate-400 group-hover:text-slate-600 transition">Subir imagen</span>
                                    </div>
                                    <input type="file" id="foto_adicional" name="foto_adicional" accept="image/png,image/jpeg,image/webp" class="sr-only">
                                </label>
                                <button type="button" id="eliminar-foto-adicional"
                                    class="hidden absolute -top-2 -right-2 z-10 w-7 h-7 rounded-full bg-red-500 text-white shadow-md hover:bg-red-600 transition items-center justify-center">
                                    <i class="fa-solid fa-xmark text-sm"></i>
                                </button>
                            </div>
                            <p class="text-xs text-slate-400 mt-2">PNG, JPG o WEBP.</p>
                        </div>
                    </div>
                </div>

                {{-- TAB 6: COTAS DE PRÉSTAMO --}}
                <div class="hidden peer-checked/ptab6:block space-y-6">
                    <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 p-4 border-b border-slate-200">
                            <div>
                                <h3 class="text-base font-semibold text-slate-800">
                                    <i class="fas fa-calendar-alt text-indigo-600 mr-2"></i>
                                    Cronograma de Cuotas
                                </h3>
                                <p class="text-xs text-slate-500 mt-1">Detalle completo de las cuotas del préstamo generado.</p>
                            </div>
                            <div class="flex flex-wrap items-center gap-2">
                                <span id="cantidadCuotas" class="inline-flex items-center px-3 py-2 rounded-lg bg-indigo-50 text-indigo-700 text-sm font-semibold">
                                    <i class="fas fa-list-ol mr-2"></i>
                                    0 cuotas
                                </span>
                                <button type="button" id="btnGenerarCuotas" class="inline-flex items-center justify-center px-4 py-2 bg-indigo-600 text-white rounded-lg text-sm font-medium hover:bg-indigo-700 transition shadow-sm"
                                style="background-color: var(--active-pink);">
                                    <i class="fas fa-calculator mr-2"></i>
                                    Generar cuotas
                                </button>
                            </div>
                        </div>
                        <div id="mensajeSinCuotas"
                            class="flex flex-col items-center justify-center py-14 px-4 text-center">
                            <div class="w-16 h-16 rounded-full bg-indigo-50 flex items-center justify-center mb-3">
                                <i class="fas fa-calendar-times text-2xl text-indigo-400"></i>
                            </div>
                            <h4 class="text-sm font-semibold text-slate-700">No hay cuotas generadas</h4>
                            <p class="text-xs text-slate-500 mt-1 max-w-sm">
                                Completa los datos del préstamo y presiona el botón Generar cuotas para visualizar el cronograma de pagos.
                            </p>
                        </div>
                        <div id="contenedorCuotas" class="hidden">
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 p-4">
                                <div class="bg-blue-50 border border-blue-100 rounded-lg p-3">
                                    <div class="flex items-center justify-between">
                                        <p class="text-xs text-blue-600 font-medium">Total capital</p>
                                        <i class="fas fa-money-bill-wave text-blue-400"></i>
                                    </div>
                                    <p id="totalCapital" class="text-lg font-bold text-blue-800 mt-1">
                                        S/ 0.00
                                    </p>
                                </div>
                                <div class="bg-amber-50 border border-amber-100 rounded-lg p-3">
                                    <div class="flex items-center justify-between">
                                        <p class="text-xs text-amber-600 font-medium">Total intereses</p>
                                        <i class="fas fa-percent text-amber-400"></i>
                                    </div>
                                    <p id="totalInteres" class="text-lg font-bold text-amber-800 mt-1">
                                        S/ 0.00
                                    </p>
                                </div>
                                <div class="bg-emerald-50 border border-emerald-100 rounded-lg p-3">
                                    <div class="flex items-center justify-between">
                                        <p class="text-xs text-emerald-600 font-medium">Total a pagar</p>
                                        <i class="fas fa-wallet text-emerald-400"></i>
                                    </div>
                                    <p id="totalCuotas" class="text-lg font-bold text-emerald-800 mt-1">
                                        S/ 0.00
                                    </p>
                                </div>
                            </div>
                            <div class="px-4 pb-4">
                                <div class="border border-slate-200 rounded-lg overflow-hidden">
                                    <div class="overflow-x-auto overflow-y-auto max-h-[190px]">
                                        <table id="tablaCuotas" class="w-full min-w-[1050px] text-sm text-left whitespace-nowrap">
                                            <thead class="sticky top-0 z-10 bg-slate-100 text-slate-600 uppercase text-xs shadow-sm">
                                                <tr>
                                                    <th class="px-4 py-3 text-center">N°</th>
                                                    <th class="px-4 py-3">Vencimiento</th>
                                                    <th class="px-4 py-3 text-right">Capital</th>
                                                    <th class="px-4 py-3 text-right">Interés</th>
                                                    <th class="px-4 py-3 text-right">Cuota total</th>
                                                    <th class="px-4 py-3 text-right">Pagado</th>
                                                    <th class="px-4 py-3 text-right">Saldo pendiente</th>
                                                    <th class="px-4 py-3 text-center">Estado</th>
                                                </tr>
                                            </thead>
                                            <tbody id="tbodyCuotas" class="divide-y divide-slate-100">
                                            </tbody>
                                            <tfoot class="sticky bottom-0 bg-slate-100 font-bold text-slate-800 border-t border-slate-200">
                                                <tr>
                                                    <td colspan="2" class="px-4 py-3">TOTALES</td>
                                                    <td id="footerCapital"class="px-4 py-3 text-right">S/ 0.00</td>
                                                    <td id="footerInteres"class="px-4 py-3 text-right">S/ 0.00</td>
                                                    <td id="footerCuotas"class="px-4 py-3 text-right">S/ 0.00</td>
                                                    <td colspan="3"></td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                                <p class="text-xs text-slate-400 mt-2">
                                    <i class="fas fa-info-circle mr-1"></i>
                                    Desliza la tabla vertical u horizontalmente para visualizar todas las cuotas.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- TAB 5: OTROS --}}
                <div class="hidden peer-checked/ptab5:block space-y-5">
                    <div>
                        <label for="nota_prestamo" class="block text-sm font-medium text-slate-700 mb-1">
                            Nota / Observaciones
                        </label>
                        <textarea id="nota_prestamo" name="nota" rows="3"
                            class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400"></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">
                            Estado
                        </label>
                        <label class="inline-flex items-center cursor-pointer gap-3">
                            <input type="hidden" name="estado" value="0">
                            <input type="checkbox" name="estado" value="1" class="sr-only peer" checked>
                            <span class="text-sm font-medium text-slate-600">Inactivo</span>
                            <div class="relative w-11 h-6 bg-slate-300 rounded-full peer peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px]
                                after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#269ad5]">
                            </div>
                            <span class="text-sm font-medium text-slate-800">Activo</span>
                        </label>
                    </div>
                </div>

                <div class="flex justify-end gap-3 mt-8 pt-4 border-t border-slate-100">
                    <button type="button" onclick="document.getElementById('modalNuevoPrestamo').classList.add('hidden')"
                        class="px-5 py-2 rounded-md border border-slate-300 text-slate-700 text-sm font-medium hover:bg-slate-50">
                        Cancelar
                    </button>
                    <button type="submit" class="px-5 py-2 rounded-md text-white text-sm font-medium bg-indigo-600 hover:bg-indigo-700"
                        style="background-color: var(--active-pink);">
                        Guardar
                    </button>
                </div>
            </form>
        </div>
    </div>



@endsection