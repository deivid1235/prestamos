@extends('layouts.admin.app')
@section('title', 'Cliente')
@section('js')
@endsection
@section('content')
   
    <h1 class="flex items-center gap-2 text-sm font-semibold text-slate-700 mb-4">
        <i class="fa-solid fa-user-group text-slate-600"></i>
        Clientes
    </h1>
    <div class="bg-white rounded-3xl shadow-md p-6">
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3 mb-4">
            <button type="button" onclick="document.getElementById('panelFiltros').classList.toggle('hidden')" 
                class="inline-flex items-center gap-2 px-4 py-2 rounded-md border border-slate-200 text-slate-600 text-sm font-semibold hover:bg-slate-50" >
                <i class="fa-solid fa-filter"></i> Mostrar filtros 
            </button>
            <button type="button" onclick="document.getElementById('modalNuevoCliente').classList.remove('hidden')"
                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2.5 sm:py-2 rounded-md text-white text-sm font-semibold shrink-0 hover:opacity-90 transition-opacity"
                style="background-color: var(--active-pink);"><i class="fa-solid fa-circle-plus"></i>Nuevo
            </button>

        </div>

        <div class="overflow-x-auto mt-4">
            <div id="panelFiltros" class="{{ request()->filled('buscar') ? '' : 'hidden' }} mt-4 p-4 rounded-xl bg-slate-50 border border-slate-100">
                    <form action="{{ url('/admin/cliente') }}" method="GET">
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
                                <a href="{{ url('/admin/cliente') }}"class="px-4 py-2 rounded-md border border-slate-200 text-slate-600 text-sm font-semibold hover:bg-white">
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
                            <th class="py-3.5 px-4 font-bold">Documento</th>
                            <th class="py-3.5 px-4 font-bold">Teléfono</th>
                            <th class="py-3.5 px-4 font-bold">Correo electrónico</th>
                            <th class="py-3.5 px-4 font-bold">Tipo de cliente</th>
                            <th class="py-3.5 px-4 font-bold">Estado</th>
                            <th class="py-3.5 px-4 font-bold text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($clientes as $index => $cliente)
                            <tr class="border-b border-slate-100 hover:bg-slate-50/50 transition">
                                <td class="py-4 px-4 text-slate-600">{{ $index + 1 }}</td>
                                <td class="py-4 px-4">
                                    <div class="flex items-center gap-3">
                                        @if($cliente->foto)
                                            <img src="{{ asset('storage/' . $cliente->foto) }}" class="w-10 h-10 rounded-full object-cover border border-slate-200" alt="Foto del cliente">
                                        @else
                                            <div class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center">
                                                <i class="fa-solid fa-user text-indigo-600"></i>
                                            </div>
                                        @endif
                                        <div>
                                            <p class="font-semibold text-slate-800">{{ $cliente->nombre }} {{ $cliente->apellidos }}</p>
                                            <p class="text-xs text-slate-400">ID: {{ $cliente->id }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4 px-4 text-slate-600">{{ $cliente->numero_documento }}</td>
                                <td class="py-4 px-4 text-slate-600">{{ $cliente->telefono_personal }}</td>
                                <td class="py-4 px-4 text-slate-600">{{ $cliente->correo_electronico ?? 'Sin correo' }}</td>
                                <td class="py-4 px-4 text-slate-600">{{ $cliente->tipoCliente->nombre ?? 'Sin categoría' }}</td>
                                <td class="py-4 px-4">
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
                                <td class="py-4 px-4">
                                    <div class="flex justify-end">
                                        <button type="button" popovertarget="popCliente{{ $cliente->id }}" style="anchor-name: --btn-cliente-{{ $cliente->id }};"
                                            class="flex items-center justify-center w-9 h-9 rounded-lg cursor-pointer text-slate-600 hover:bg-slate-100 hover:text-slate-900 transition-colors border border-slate-300 shrink-0">
                                            <i class="fa-solid fa-ellipsis-vertical text-lg"></i>
                                        </button>
                                        <div id="popCliente{{ $cliente->id }}" popover
                                            style="position-anchor: --btn-cliente-{{ $cliente->id }}; bottom: calc(anchor(top) + 8px); right: anchor(right); left: auto; top: auto;"
                                            class="m-0 p-1 w-48 bg-white rounded-lg shadow-xl border border-slate-200">
                                            <button type="button"  onclick="document.getElementById('modalVerCliente{{ $cliente->id }}').classList.remove('hidden')"
                                                class="w-full flex items-center gap-3 px-4 py-2 text-sm text-slate-700 hover:bg-slate-100 rounded-md text-left">
                                                <i class="fa-solid fa-eye w-4 text-black"></i>
                                                Ver
                                            </button>

                                            <div id="modalVerCliente{{ $cliente->id }}" class="hidden fixed inset-0 z-[99999] flex items-start justify-center pt-6 sm:pt-12 overflow-y-auto">
                                                <div class="absolute inset-0 bg-black/10" onclick="document.getElementById('modalVerCliente{{ $cliente->id }}').classList.add('hidden')"></div>
                                                <div class="relative bg-white rounded-2xl shadow-xl w-full max-w-4xl mx-3 sm:mx-4 p-4 sm:p-6 my-4 sm:my-0">
                                                    <div class="flex items-center justify-between mb-4">
                                                        <h2 class="text-xl font-semibold text-slate-800">
                                                            Detalle del Cliente
                                                        </h2>
                                                        <button type="button" onclick="document.getElementById('modalVerCliente{{ $cliente->id }}').classList.add('hidden')"
                                                            class="text-slate-400 hover:text-slate-600 text-lg">
                                                            <i class="fa-solid fa-xmark"></i>
                                                        </button>
                                                    </div>

                                                    <div>
                                                        <input type="radio" name="ver_tab_group_{{ $cliente->id }}" id="ver_tab1_{{ $cliente->id }}" class="peer/tab1 hidden" checked>
                                                        <input type="radio" name="ver_tab_group_{{ $cliente->id }}" id="ver_tab2_{{ $cliente->id }}" class="peer/tab2 hidden">
                                                        <input type="radio" name="ver_tab_group_{{ $cliente->id }}" id="ver_tab3_{{ $cliente->id }}" class="peer/tab3 hidden">
                                                        <input type="radio" name="ver_tab_group_{{ $cliente->id }}" id="ver_tab4_{{ $cliente->id }}" class="peer/tab4 hidden">
                                                        <input type="radio" name="ver_tab_group_{{ $cliente->id }}" id="ver_tab5_{{ $cliente->id }}" class="peer/tab5 hidden">

                                                        <div class="flex flex-row flex-nowrap border-b border-slate-200 mb-6 gap-6 overflow-x-auto scrollbar-thin">
                                                            <label for="ver_tab1_{{ $cliente->id }}" class="pb-3 text-sm font-semibold cursor-pointer transition-all whitespace-nowrap shrink-0
                                                                peer-checked/tab1:text-indigo-600 peer-checked/tab1:border-b-2 peer-checked/tab1:border-indigo-600
                                                                text-slate-500 hover:text-slate-800 border-b-2 border-transparent">
                                                                <i class="fa-solid fa-user mr-1.5"></i>
                                                                Datos Personales
                                                            </label>
                                                            <label for="ver_tab2_{{ $cliente->id }}" class="pb-3 text-sm font-semibold cursor-pointer transition-all whitespace-nowrap shrink-0
                                                                peer-checked/tab2:text-indigo-600 peer-checked/tab2:border-b-2 peer-checked/tab2:border-indigo-600
                                                                text-slate-500 hover:text-slate-800 border-b-2 border-transparent">
                                                                <i class="fa-solid fa-briefcase mr-1.5"></i>
                                                                Laboral y Financiero
                                                            </label>
                                                            <label for="ver_tab3_{{ $cliente->id }}" class="pb-3 text-sm font-semibold cursor-pointer transition-all whitespace-nowrap shrink-0
                                                                peer-checked/tab3:text-indigo-600 peer-checked/tab3:border-b-2 peer-checked/tab3:border-indigo-600
                                                                text-slate-500 hover:text-slate-800 border-b-2 border-transparent">
                                                                <i class="fa-solid fa-location-dot mr-1.5"></i>
                                                                Ubicación y Contacto
                                                            </label>
                                                            <label for="ver_tab4_{{ $cliente->id }}" class="pb-3 text-sm font-semibold cursor-pointer transition-all whitespace-nowrap shrink-0
                                                                peer-checked/tab4:text-indigo-600 peer-checked/tab4:border-b-2 peer-checked/tab4:border-indigo-600
                                                                text-slate-500 hover:text-slate-800 border-b-2 border-transparent">
                                                                <i class="fa-solid fa-folder-open mr-1.5"></i>
                                                                Archivos/ fotos
                                                            </label>
                                                            <label for="ver_tab5_{{ $cliente->id }}" class="pb-3 text-sm font-semibold cursor-pointer transition-all whitespace-nowrap shrink-0
                                                                peer-checked/tab5:text-indigo-600 peer-checked/tab5:border-b-2 peer-checked/tab5:border-indigo-600
                                                                text-slate-500 hover:text-slate-800 border-b-2 border-transparent">
                                                                <i class="fa-solid fa-folder-open mr-1.5"></i>
                                                                Otros
                                                            </label>
                                                        </div>
                                                        <div class="hidden peer-checked/tab1:block space-y-4">
                                                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                                <div>
                                                                    <span class="block text-sm font-medium text-slate-700 mb-1">Tipo Doc. Identidad</span>
                                                                    <div class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700">
                                                                        {{ optional($cliente->tipoDocumentos)->nombre ?? 'No registrado' }}
                                                                    </div>
                                                                </div>
                                                                <div>
                                                                    <span class="block text-sm font-medium text-slate-700 mb-1">Número de Documento</span>
                                                                    <div class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700">
                                                                        {{ $cliente->numero_documento }}
                                                                    </div>
                                                                </div>
                                                                <div>
                                                                    <span class="block text-sm font-medium text-slate-700 mb-1">Nombres</span>
                                                                    <div class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700">
                                                                        {{ $cliente->nombre }}
                                                                    </div>
                                                                </div>
                                                                <div>
                                                                    <span class="block text-sm font-medium text-slate-700 mb-1">Apellidos</span>
                                                                    <div class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700">
                                                                        {{ $cliente->apellidos }}
                                                                    </div>
                                                                </div>
                                                                <div>
                                                                    <span class="block text-sm font-medium text-slate-700 mb-1">Nacionalidad</span>
                                                                    <div class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700">
                                                                        {{ $cliente->nacionalidad ?? 'PERÚ' }}
                                                                    </div>
                                                                </div>
                                                                <div>
                                                                    <span class="block text-sm font-medium text-slate-700 mb-1">Fecha de Nacimiento</span>
                                                                    <div class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700">
                                                                        {{ $cliente->fecha_nacimiento ?? 'No registrada' }}
                                                                    </div>
                                                                </div>
                                                                <div>
                                                                    <span class="block text-sm font-medium text-slate-700 mb-1">Género</span>
                                                                    <div class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700">
                                                                        {{ $cliente->genero->nombre ?? 'No registrado' }}
                                                                    </div>
                                                                </div>
                                                                <div>
                                                                    <span class="block text-sm font-medium text-slate-700 mb-1">Estado Civil</span>
                                                                    <div class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700">
                                                                        {{ $cliente->estadoCivil->nombre ?? 'No registrado' }}
                                                                    </div>
                                                                </div>
                                                                <div class="md:col-span-2">
                                                                    <span class="block text-sm font-medium text-slate-700 mb-1">Tipo de Cliente</span>
                                                                    <div class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700">
                                                                        {{ $cliente->tipoCliente->nombre ?? 'Sin categoría' }}
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="hidden peer-checked/tab2:block space-y-4">
                                                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                                <div>
                                                                    <span class="block text-sm font-medium text-slate-700 mb-1">Ocupación</span>
                                                                    <div class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700">
                                                                        {{ $cliente->ocupacion ?? 'No registrado' }}
                                                                    </div>
                                                                </div>
                                                                <div>
                                                                    <span class="block text-sm font-medium text-slate-700 mb-1">Empresa</span>
                                                                    <div class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700">
                                                                        {{ $cliente->empresa ?? 'No registrado' }}
                                                                    </div>
                                                                </div>
                                                                <div>
                                                                    <span class="block text-sm font-medium text-slate-700 mb-1">Cargo</span>
                                                                    <div class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700">
                                                                        {{ $cliente->cargo ?? 'No registrado' }}
                                                                    </div>
                                                                </div>
                                                                <div>
                                                                    <span class="block text-sm font-medium text-slate-700 mb-1">Teléfono de Trabajo</span>
                                                                    <div class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700">
                                                                        {{ $cliente->telefono_trabajo ?? 'No registrado' }}
                                                                    </div>
                                                                </div>
                                                                <div>
                                                                    <span class="block text-sm font-medium text-slate-700 mb-1">Ingreso Mensual</span>
                                                                    <div class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700">
                                                                        {{ $cliente->ingreso_mensual !== null ? number_format($cliente->ingreso_mensual, 2) : '0.00' }}
                                                                    </div>
                                                                </div>
                                                                <div>
                                                                    <span class="block text-sm font-medium text-slate-700 mb-1">Gastos Mensuales</span>
                                                                    <div class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700">
                                                                        {{ $cliente->gastos_mensuales !== null ? number_format($cliente->gastos_mensuales, 2) : '0.00' }}
                                                                    </div>
                                                                </div>
                                                                <div>
                                                                    <span class="block text-sm font-medium text-slate-700 mb-1">Capacidad de Pago</span>
                                                                    <div class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700">
                                                                        {{ $cliente->capacidad_pago !== null ? number_format($cliente->capacidad_pago, 2) : '0.00' }}
                                                                    </div>
                                                                </div>
                                                                <div>
                                                                    <span class="block text-sm font-medium text-slate-700 mb-1">Deudas</span>
                                                                    <div class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700">
                                                                        {{ $cliente->deudas !== null ? number_format($cliente->deudas, 2) : '0.00' }}
                                                                    </div>
                                                                </div>
                                                                <div>
                                                                    <span class="block text-sm font-medium text-slate-700 mb-1">Banco Principal</span>
                                                                    <div class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700">
                                                                        {{ $cliente->banco_principal ?? 'No registrado' }}
                                                                    </div>
                                                                </div>
                                                                <div>
                                                                    <span class="block text-sm font-medium text-slate-700 mb-1">Número de Cuenta</span>
                                                                    <div class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700">
                                                                        {{ $cliente->numero_cuenta ?? 'No registrado' }}
                                                                    </div>
                                                                </div>
                                                                <div>
                                                                    <span class="block text-sm font-medium text-slate-700 mb-1">Nivel de Riesgo</span>
                                                                    <div class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700">
                                                                        {{ $cliente->nivelRiesgo->nombre ?? 'No registrado' }}
                                                                    </div>
                                                                </div>
                                                                <div>
                                                                    <span class="block text-sm font-medium text-slate-700 mb-1">Score Financiero</span>
                                                                    <div class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700">
                                                                        {{ $cliente->score_financiero ?? 'No registrado' }}
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="hidden peer-checked/tab3:block space-y-4">
                                                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                                <div class="md:col-span-2">
                                                                    <span class="block text-sm font-medium text-slate-700 mb-1">Dirección Completa</span>
                                                                    <div class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700">
                                                                        {{ $cliente->direccion_completa ?? 'No registrada' }}
                                                                    </div>
                                                                </div>
                                                                <div>
                                                                    <span class="block text-sm font-medium text-slate-700 mb-1">Distrito</span>
                                                                    <div class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700">
                                                                        {{ $cliente->distrito ?? 'No registrado' }}
                                                                    </div>
                                                                </div>
                                                                <div>
                                                                    <span class="block text-sm font-medium text-slate-700 mb-1">Ciudad</span>
                                                                    <div class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700">
                                                                        {{ $cliente->ciudad ?? 'No registrado' }}
                                                                    </div>
                                                                </div>
                                                                <div>
                                                                    <span class="block text-sm font-medium text-slate-700 mb-1">Código Postal</span>
                                                                    <div class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700">
                                                                        {{ $cliente->codigo_postal ?? 'No registrado' }}
                                                                    </div>
                                                                </div>
                                                                <div>
                                                                    <span class="block text-sm font-medium text-slate-700 mb-1">Teléfono Personal</span>
                                                                    <div class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700">
                                                                        {{ $cliente->telefono_personal }}
                                                                    </div>
                                                                </div>
                                                                <div class="md:col-span-2">
                                                                    <span class="block text-sm font-medium text-slate-700 mb-1">Correo Electrónico</span>
                                                                    <div class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700">
                                                                        {{ $cliente->correo_electronico ?? 'Sin correo' }}
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                       
                                                        <div class="hidden peer-checked/tab4:block space-y-5">
                                                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 items-start">
                                                                <div class="flex flex-col items-center">
                                                                    <label for="edit_foto_{{ $cliente->id }}" class="block text-sm font-medium text-slate-700 mb-2">
                                                                        Foto del Cliente
                                                                    </label>
                                                                    <div class="relative w-36 h-40">
                                                                        <label for="edit_foto_{{ $cliente->id }}"
                                                                            class="group relative flex flex-col items-center justify-center w-full h-full rounded-2xl border-2 border-dashed border-slate-300 bg-white hover:border-indigo-400 hover:bg-slate-50/60 transition cursor-pointer overflow-hidden">
                                                                            @if($cliente->foto)
                                                                                <img src="{{ asset('storage/' . $cliente->foto) }}" class="w-full h-full object-cover absolute inset-0"  alt="Foto del cliente">
                                                                            @else
                                                                                <div class="flex flex-col items-center justify-center">
                                                                                    <i class="fa-solid fa-plus text-xl text-slate-400 group-hover:text-indigo-500 mb-1.5 transition"></i>
                                                                                    <span class="text-xs font-medium text-slate-400 group-hover:text-slate-600 transition">
                                                                                        Subir imagen
                                                                                    </span>
                                                                                </div>
                                                                            @endif
                                                                            <input type="file" id="edit_foto_{{ $cliente->id }}" name="foto" accept="image/png,image/jpeg,image/webp" class="sr-only">
                                                                        </label>
                                                                    </div>
                                                                    <p class="text-xs text-slate-400 mt-2 text-center">
                                                                        PNG, JPG o WEBP.
                                                                    </p>
                                                                </div>
                                                                <div class="flex flex-col items-center">
                                                                    <label for="edit_foto_dni_{{ $cliente->id }}" class="block text-sm font-medium text-slate-700 mb-2">
                                                                        Foto DNI / Documento
                                                                    </label>
                                                                    <div class="relative w-36 h-40">
                                                                        <label for="edit_foto_dni_{{ $cliente->id }}"
                                                                            class="group relative flex flex-col items-center justify-center w-full h-full rounded-2xl border-2 border-dashed border-slate-300 bg-white hover:border-indigo-400 hover:bg-slate-50/60 transition cursor-pointer overflow-hidden">
                                                                            @if($cliente->foto_dni)
                                                                                <img src="{{ asset('storage/' . $cliente->foto_dni) }}" class="w-full h-full object-cover absolute inset-0"  alt="Foto DNI">
                                                                            @else
                                                                                <div class="flex flex-col items-center justify-center">
                                                                                    <i class="fa-solid fa-plus text-xl text-slate-400 group-hover:text-indigo-500 mb-1.5 transition"></i>
                                                                                    <span class="text-xs font-medium text-slate-400 group-hover:text-slate-600 transition">
                                                                                        Subir imagen
                                                                                    </span>
                                                                                </div>
                                                                            @endif
                                                                            <input type="file" id="edit_foto_dni_{{ $cliente->id }}" name="foto_dni" accept="image/png,image/jpeg,image/webp" class="sr-only">
                                                                        </label>
                                                                    </div>
                                                                    <p class="text-xs text-slate-400 mt-2 text-center">
                                                                        PNG, JPG o WEBP.
                                                                    </p>
                                                                </div>

                                                                <div class="flex flex-col items-center sm:col-span-2 lg:col-span-1">
                                                                    <label for="edit_codigo_qr_{{ $cliente->id }}" class="block text-sm font-medium text-slate-700 mb-2">
                                                                        Código QR del Cliente
                                                                    </label>
                                                                    <div class="relative w-36 h-40">
                                                                        <label for="edit_codigo_qr_{{ $cliente->id }}"
                                                                            class="group relative flex flex-col items-center justify-center w-full h-full rounded-2xl border-2 border-dashed border-slate-300 bg-white hover:border-indigo-400 hover:bg-slate-50/60 transition cursor-pointer overflow-hidden p-2">
                                                                            @if($cliente->codigo_qr)
                                                                                <img src="{{ asset('storage/' . $cliente->codigo_qr) }}"
                                                                                    class="w-full h-full object-contain"
                                                                                    alt="Código QR del cliente">
                                                                            @else
                                                                                <div class="flex flex-col items-center justify-center">
                                                                                    <i class="fa-solid fa-plus text-xl text-slate-400 group-hover:text-indigo-500 mb-1.5 transition"></i>
                                                                                    <span class="text-xs font-medium text-slate-400 group-hover:text-slate-600 transition">
                                                                                        Subir imagen
                                                                                    </span>
                                                                                </div>
                                                                            @endif
                                                                            <input type="file" id="edit_codigo_qr_{{ $cliente->id }}" name="codigo_qr" accept="image/png,image/jpeg,image/webp" class="sr-only">
                                                                        </label>
                                                                    </div>
                                                                    <p class="text-xs text-slate-400 mt-2 text-center">
                                                                        PNG, JPG o WEBP.
                                                                    </p>
                                                                </div>

                                                            </div>
                                                        </div>

                                                        <div class="hidden peer-checked/tab5:block space-y-5">
                                                            <div>
                                                                <span class="block text-sm font-medium text-slate-700 mb-1">Nota / Observaciones</span>
                                                                <div class="w-full min-h-[84px] rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700">
                                                                    {{ $cliente->nota ?? 'Sin observaciones' }}
                                                                </div>
                                                            </div>
                                                            <div>
                                                                <span class="block text-sm font-medium text-slate-700 mb-2">Estado</span>
                                                                <div>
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
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="flex justify-end gap-3 mt-8 pt-4 border-t border-slate-100">
                                                            <button type="button" onclick="document.getElementById('modalVerCliente{{ $cliente->id }}').classList.add('hidden')"
                                                                class="px-5 py-2 rounded-md border border-slate-300 text-slate-700 text-sm font-medium hover:bg-slate-50">
                                                                Cerrar
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <button type="button"  onclick="document.getElementById('modalEditarCliente{{ $cliente->id }}').classList.remove('hidden')"
                                                class="w-full flex items-center gap-3 px-4 py-2 text-sm text-slate-700 hover:bg-slate-100 rounded-md text-left">
                                                <i class="fa-solid fa-pen-to-square w-4 text-black"></i>
                                                Editar
                                            </button>

                                            <div id="modalEditarCliente{{ $cliente->id }}" class="hidden fixed inset-0 z-[99999] flex items-start justify-center pt-6 sm:pt-12 overflow-y-auto">
                                                <div class="absolute inset-0 bg-black/10" onclick="document.getElementById('modalEditarCliente{{ $cliente->id }}').classList.add('hidden')">
                                                </div>
                                                <div class="relative bg-white rounded-2xl shadow-xl w-full max-w-4xl mx-3 sm:mx-4 p-4 sm:p-6 my-4 sm:my-0">
                                                    <div class="flex items-center justify-between mb-4">
                                                        <h2 class="text-xl font-semibold text-slate-800">
                                                            Editar Cliente
                                                        </h2>
                                                        <button type="button" onclick="document.getElementById('modalEditarCliente{{ $cliente->id }}').classList.add('hidden')"
                                                            class="text-slate-400 hover:text-slate-600 text-lg">
                                                            <i class="fa-solid fa-xmark"></i>
                                                        </button>
                                                    </div>
                                                    <form action="{{ route('admin.cliente.update', $cliente->id) }}" method="POST" enctype="multipart/form-data">
                                                        @csrf
                                                        @method('PUT')
                                                        <input type="radio" name="edit_tab_group_{{ $cliente->id }}" id="edit_tab1_{{ $cliente->id }}" class="peer/tab1 hidden" checked>
                                                        <input type="radio" name="edit_tab_group_{{ $cliente->id }}" id="edit_tab2_{{ $cliente->id }}" class="peer/tab2 hidden">
                                                        <input type="radio" name="edit_tab_group_{{ $cliente->id }}" id="edit_tab3_{{ $cliente->id }}" class="peer/tab3 hidden">
                                                        <input type="radio" name="edit_tab_group_{{ $cliente->id }}" id="edit_tab4_{{ $cliente->id }}" class="peer/tab4 hidden">
                                                        <input type="radio" name="edit_tab_group_{{ $cliente->id }}" id="edit_tab5_{{ $cliente->id }}" class="peer/tab5 hidden">

                                                        <div class="flex flex-row flex-nowrap border-b border-slate-200 mb-6 gap-6 overflow-x-auto scrollbar-thin">
                                                            <label for="edit_tab1_{{ $cliente->id }}" class="pb-3 text-sm font-semibold cursor-pointer transition-all whitespace-nowrap shrink-0
                                                                peer-checked/tab1:text-indigo-600 peer-checked/tab1:border-b-2 peer-checked/tab1:border-indigo-600
                                                                text-slate-500 hover:text-slate-800 border-b-2 border-transparent">
                                                                <i class="fa-solid fa-user mr-1.5"></i>
                                                                Datos Personales
                                                            </label>
                                                            <label for="edit_tab2_{{ $cliente->id }}" class="pb-3 text-sm font-semibold cursor-pointer transition-all whitespace-nowrap shrink-0
                                                                peer-checked/tab2:text-indigo-600 peer-checked/tab2:border-b-2 peer-checked/tab2:border-indigo-600
                                                                text-slate-500 hover:text-slate-800 border-b-2 border-transparent">
                                                                <i class="fa-solid fa-briefcase mr-1.5"></i>
                                                                Laboral y Financiero
                                                            </label>
                                                            <label for="edit_tab3_{{ $cliente->id }}" class="pb-3 text-sm font-semibold cursor-pointer transition-all whitespace-nowrap shrink-0
                                                                peer-checked/tab3:text-indigo-600 peer-checked/tab3:border-b-2 peer-checked/tab3:border-indigo-600
                                                                text-slate-500 hover:text-slate-800 border-b-2 border-transparent">
                                                                <i class="fa-solid fa-location-dot mr-1.5"></i>
                                                                Ubicación y Contacto
                                                            </label>
                                                            <label for="edit_tab4_{{ $cliente->id }}" class="pb-3 text-sm font-semibold cursor-pointer transition-all whitespace-nowrap shrink-0
                                                                peer-checked/tab4:text-indigo-600 peer-checked/tab4:border-b-2 peer-checked/tab4:border-indigo-600
                                                                text-slate-500 hover:text-slate-800 border-b-2 border-transparent">
                                                                <i class="fa-solid fa-folder-open mr-1.5"></i>
                                                                Archivos/ fotos
                                                            </label>
                                                            <label for="edit_tab5_{{ $cliente->id }}" class="pb-3 text-sm font-semibold cursor-pointer transition-all whitespace-nowrap shrink-0
                                                                peer-checked/tab5:text-indigo-600 peer-checked/tab5:border-b-2 peer-checked/tab5:border-indigo-600
                                                                text-slate-500 hover:text-slate-800 border-b-2 border-transparent">
                                                                <i class="fa-solid fa-folder-open mr-1.5"></i>
                                                                Otros
                                                            </label>
                                                        </div>

                                                        <div class="hidden peer-checked/tab1:block space-y-4">
                                                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                                <div>
                                                                    <label for="edit_tipodocumento_id_{{ $cliente->id }}" class="block text-sm font-medium text-slate-700 mb-1">Tipo Doc. Identidad <span class="text-red-500">*</span></label>
                                                                    <select id="edit_tipodocumento_id_{{ $cliente->id }}" name="tipodocumento_id" required
                                                                        class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                                                        <option value="">Seleccione...</option>
                                                                        @foreach($tipoDocumentos as $tipoDoc)
                                                                            <option value="{{ $tipoDoc->id }}" @selected(old('tipodocumento_id', $cliente->tipodocumento_id) == $tipoDoc->id)>{{ $tipoDoc->nombre }}</option>
                                                                        @endforeach
                                                                    </select>
                                                                </div>
                                                                <div>
                                                                    <label for="edit_numero_documento_{{ $cliente->id }}" class="block text-sm font-medium text-slate-700 mb-1">Número de Documento <span class="text-red-500">*</span></label>
                                                                    <input type="text" id="edit_numero_documento_{{ $cliente->id }}" name="numero_documento" value="{{ old('numero_documento', $cliente->numero_documento) }}" maxlength="20" required
                                                                        class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                                                </div>
                                                                <div>
                                                                    <label for="edit_nombre_{{ $cliente->id }}" class="block text-sm font-medium text-slate-700 mb-1">Nombres <span class="text-red-500">*</span></label>
                                                                    <input type="text" id="edit_nombre_{{ $cliente->id }}" name="nombre" value="{{ old('nombre', $cliente->nombre) }}" maxlength="100" required
                                                                        class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                                                </div>
                                                                <div>
                                                                    <label for="edit_apellidos_{{ $cliente->id }}" class="block text-sm font-medium text-slate-700 mb-1">Apellidos <span class="text-red-500">*</span></label>
                                                                    <input type="text" id="edit_apellidos_{{ $cliente->id }}" name="apellidos" value="{{ old('apellidos', $cliente->apellidos) }}" maxlength="100" required
                                                                        class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                                                </div>
                                                                <div>
                                                                    <label for="edit_nacionalidad_{{ $cliente->id }}" class="block text-sm font-medium text-slate-700 mb-1">Nacionalidad <span class="text-red-500">*</span></label>
                                                                    <input type="text" id="edit_nacionalidad_{{ $cliente->id }}" name="nacionalidad" value="{{ old('nacionalidad', $cliente->nacionalidad ?? 'PERÚ') }}" maxlength="100" required
                                                                        class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                                                </div>
                                                                <div>
                                                                    <label for="edit_fecha_nacimiento_{{ $cliente->id }}" class="block text-sm font-medium text-slate-700 mb-1">Fecha de Nacimiento <span class="text-red-500">*</span></label>
                                                                    <input type="date" id="edit_fecha_nacimiento_{{ $cliente->id }}" name="fecha_nacimiento" value="{{ old('fecha_nacimiento', $cliente->fecha_nacimiento) }}" required
                                                                        class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                                                </div>
                                                                <div>
                                                                    <label for="edit_genero_id_{{ $cliente->id }}" class="block text-sm font-medium text-slate-700 mb-1">Género <span class="text-red-500">*</span></label>
                                                                    <select id="edit_genero_id_{{ $cliente->id }}" name="genero_id" required
                                                                        class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                                                        <option value="">Seleccione...</option>
                                                                        @foreach($generos as $genero)
                                                                            <option value="{{ $genero->id }}" @selected(old('genero_id', $cliente->genero_id) == $genero->id)>{{ $genero->nombre }}</option>
                                                                        @endforeach
                                                                    </select>
                                                                </div>
                                                                <div>
                                                                    <label for="edit_estado_civil_id_{{ $cliente->id }}" class="block text-sm font-medium text-slate-700 mb-1">Estado Civil <span class="text-red-500">*</span></label>
                                                                    <select id="edit_estado_civil_id_{{ $cliente->id }}" name="estado_civil_id" required
                                                                        class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                                                        <option value="">Seleccione...</option>
                                                                        @foreach($estadosCiviles as $estadoCivil)
                                                                            <option value="{{ $estadoCivil->id }}" @selected(old('estado_civil_id', $cliente->estado_civil_id) == $estadoCivil->id)>{{ $estadoCivil->nombre }}</option>
                                                                        @endforeach
                                                                    </select>
                                                                </div>
                                                                <div class="md:col-span-2">
                                                                    <label for="edit_tipo_cliente_id_{{ $cliente->id }}" class="block text-sm font-medium text-slate-700 mb-1">Tipo de Cliente <span class="text-red-500">*</span></label>
                                                                    <select id="edit_tipo_cliente_id_{{ $cliente->id }}" name="tipo_cliente_id" required
                                                                        class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                                                        <option value="">Seleccione...</option>
                                                                        @foreach($tiposCliente as $tipoCliente)
                                                                            <option value="{{ $tipoCliente->id }}" @selected(old('tipo_cliente_id', $cliente->tipo_cliente_id) == $tipoCliente->id)>{{ $tipoCliente->nombre }}</option>
                                                                        @endforeach
                                                                    </select>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="hidden peer-checked/tab2:block space-y-4">
                                                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                                <div>
                                                                    <label for="edit_ocupacion_{{ $cliente->id }}" class="block text-sm font-medium text-slate-700 mb-1">Ocupación</label>
                                                                    <input type="text" id="edit_ocupacion_{{ $cliente->id }}" name="ocupacion" value="{{ old('ocupacion', $cliente->ocupacion) }}" maxlength="100"
                                                                        class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                                                </div>
                                                                <div>
                                                                    <label for="edit_empresa_{{ $cliente->id }}" class="block text-sm font-medium text-slate-700 mb-1">Empresa</label>
                                                                    <input type="text" id="edit_empresa_{{ $cliente->id }}" name="empresa" value="{{ old('empresa', $cliente->empresa) }}" maxlength="150"
                                                                        class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                                                </div>
                                                                <div>
                                                                    <label for="edit_cargo_{{ $cliente->id }}" class="block text-sm font-medium text-slate-700 mb-1">Cargo</label>
                                                                    <input type="text" id="edit_cargo_{{ $cliente->id }}" name="cargo" value="{{ old('cargo', $cliente->cargo) }}" maxlength="100"
                                                                        class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                                                </div>
                                                                <div>
                                                                    <label for="edit_telefono_trabajo_{{ $cliente->id }}" class="block text-sm font-medium text-slate-700 mb-1">Teléfono de Trabajo</label>
                                                                    <input type="text" id="edit_telefono_trabajo_{{ $cliente->id }}" name="telefono_trabajo" value="{{ old('telefono_trabajo', $cliente->telefono_trabajo) }}" maxlength="20"
                                                                        class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                                                </div>
                                                                <div>
                                                                    <label for="edit_ingreso_mensual_{{ $cliente->id }}" class="block text-sm font-medium text-slate-700 mb-1">Ingreso Mensual</label>
                                                                    <input type="number" step="0.01" min="0" id="edit_ingreso_mensual_{{ $cliente->id }}" name="ingreso_mensual" value="{{ old('ingreso_mensual', $cliente->ingreso_mensual) }}" placeholder="0.00"
                                                                        class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                                                </div>
                                                                <div>
                                                                    <label for="edit_gastos_mensuales_{{ $cliente->id }}" class="block text-sm font-medium text-slate-700 mb-1">Gastos Mensuales</label>
                                                                    <input type="number" step="0.01" min="0" id="edit_gastos_mensuales_{{ $cliente->id }}" name="gastos_mensuales" value="{{ old('gastos_mensuales', $cliente->gastos_mensuales) }}" placeholder="0.00"
                                                                        class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                                                </div>
                                                                <div>
                                                                    <label for="edit_capacidad_pago_{{ $cliente->id }}" class="block text-sm font-medium text-slate-700 mb-1">Capacidad de Pago</label>
                                                                    <input type="number" step="0.01" min="0" id="edit_capacidad_pago_{{ $cliente->id }}" name="capacidad_pago" value="{{ old('capacidad_pago', $cliente->capacidad_pago) }}" placeholder="0.00"
                                                                        class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                                                </div>
                                                                <div>
                                                                    <label for="edit_deudas_{{ $cliente->id }}" class="block text-sm font-medium text-slate-700 mb-1">Deudas</label>
                                                                    <input type="number" step="0.01" min="0" id="edit_deudas_{{ $cliente->id }}" name="deudas" value="{{ old('deudas', $cliente->deudas) }}" placeholder="0.00"
                                                                        class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                                                </div>
                                                                <div>
                                                                    <label for="edit_banco_principal_{{ $cliente->id }}" class="block text-sm font-medium text-slate-700 mb-1">Banco Principal</label>
                                                                    <input type="text" id="edit_banco_principal_{{ $cliente->id }}" name="banco_principal" value="{{ old('banco_principal', $cliente->banco_principal) }}" maxlength="100"
                                                                        class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                                                </div>
                                                                <div>
                                                                    <label for="edit_numero_cuenta_{{ $cliente->id }}" class="block text-sm font-medium text-slate-700 mb-1">Número de Cuenta</label>
                                                                    <input type="text" id="edit_numero_cuenta_{{ $cliente->id }}" name="numero_cuenta" value="{{ old('numero_cuenta', $cliente->numero_cuenta) }}" maxlength="30"
                                                                        class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                                                </div>
                                                                <div>
                                                                    <label for="edit_nivel_riesgo_id_{{ $cliente->id }}" class="block text-sm font-medium text-slate-700 mb-1">Nivel de Riesgo</label>
                                                                    <select id="edit_nivel_riesgo_id_{{ $cliente->id }}" name="nivel_riesgo_id"
                                                                        class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                                                        <option value="">Seleccione...</option>
                                                                        @foreach($nivelesRiesgo as $nivelRiesgo)
                                                                            <option value="{{ $nivelRiesgo->id }}" @selected(old('nivel_riesgo_id', $cliente->nivel_riesgo_id) == $nivelRiesgo->id)>{{ $nivelRiesgo->nombre }}</option>
                                                                        @endforeach
                                                                    </select>
                                                                </div>
                                                                <div>
                                                                    <label for="edit_score_financiero_{{ $cliente->id }}" class="block text-sm font-medium text-slate-700 mb-1">Score Financiero</label>
                                                                    <input type="number" id="edit_score_financiero_{{ $cliente->id }}" name="score_financiero" value="{{ old('score_financiero', $cliente->score_financiero) }}"
                                                                        class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="hidden peer-checked/tab3:block space-y-4">
                                                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                                <div class="md:col-span-2">
                                                                    <label for="edit_direccion_completa_{{ $cliente->id }}" class="block text-sm font-medium text-slate-700 mb-1">Dirección Completa</label>
                                                                    <input type="text" id="edit_direccion_completa_{{ $cliente->id }}" name="direccion_completa" value="{{ old('direccion_completa', $cliente->direccion_completa) }}" maxlength="255" placeholder="Ej. Av. Principal 123"
                                                                        class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                                                </div>
                                                                <div>
                                                                    <label for="edit_distrito_{{ $cliente->id }}" class="block text-sm font-medium text-slate-700 mb-1">Distrito</label>
                                                                    <input type="text" id="edit_distrito_{{ $cliente->id }}" name="distrito" value="{{ old('distrito', $cliente->distrito) }}" maxlength="100"
                                                                        class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                                                </div>
                                                                <div>
                                                                    <label for="edit_ciudad_{{ $cliente->id }}" class="block text-sm font-medium text-slate-700 mb-1">Ciudad</label>
                                                                    <input type="text" id="edit_ciudad_{{ $cliente->id }}" name="ciudad" value="{{ old('ciudad', $cliente->ciudad) }}" maxlength="100"
                                                                        class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                                                </div>
                                                                <div>
                                                                    <label for="edit_codigo_postal_{{ $cliente->id }}" class="block text-sm font-medium text-slate-700 mb-1">Código Postal</label>
                                                                    <input type="text" id="edit_codigo_postal_{{ $cliente->id }}" name="codigo_postal" value="{{ old('codigo_postal', $cliente->codigo_postal) }}" maxlength="15"
                                                                        class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                                                </div>
                                                                <div>
                                                                    <label for="edit_telefono_personal_{{ $cliente->id }}" class="block text-sm font-medium text-slate-700 mb-1">Teléfono Personal <span class="text-red-500">*</span></label>
                                                                    <input type="text" id="edit_telefono_personal_{{ $cliente->id }}" name="telefono_personal" value="{{ old('telefono_personal', $cliente->telefono_personal) }}" maxlength="20" required
                                                                        class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                                                </div>
                                                                <div class="md:col-span-2">
                                                                    <label for="edit_correo_electronico_{{ $cliente->id }}" class="block text-sm font-medium text-slate-700 mb-1">Correo Electrónico</label>
                                                                    <input type="email" id="edit_correo_electronico_{{ $cliente->id }}" name="correo_electronico" value="{{ old('correo_electronico', $cliente->correo_electronico) }}" maxlength="150"
                                                                        class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="hidden peer-checked/tab4:block space-y-5">
                                                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                                                <div>
                                                                    <label for="edit_foto_{{ $cliente->id }}"class="block text-sm font-medium text-slate-700 mb-2">Foto del Cliente</label>
                                                                    <div class="relative w-36 h-40">
                                                                        <label for="edit_foto_{{ $cliente->id }}"
                                                                            class="group relative flex flex-col items-center justify-center w-full h-full rounded-2xl border-2 border-dashed border-slate-300 bg-white hover:border-indigo-400 hover:bg-slate-50/60 transition cursor-pointer overflow-hidden">
                                                                            <img id="preview_foto_{{ $cliente->id }}" src="{{ $cliente->foto ? asset('storage/' . $cliente->foto) : '' }}"
                                                                                class="w-full h-full object-cover absolute inset-0 {{ $cliente->foto ? '' : 'hidden' }}"alt="Foto del cliente">
                                                                            <div id="placeholder_foto_{{ $cliente->id }}"  class="flex flex-col items-center justify-center {{ $cliente->foto ? 'hidden' : '' }}">
                                                                                <i class="fa-solid fa-plus text-xl text-slate-400 group-hover:text-indigo-500 mb-1.5 transition"></i>
                                                                                <span class="text-xs font-medium text-slate-400 group-hover:text-slate-600 transition">
                                                                                    Subir imagen
                                                                                </span>
                                                                            </div>
                                                                            <input type="file"  id="edit_foto_{{ $cliente->id }}" name="foto" accept="image/png,image/jpeg,image/webp" class="sr-only">
                                                                        </label>
                                                                        <button type="button" id="quitar_foto_{{ $cliente->id }}" class="absolute -top-2 -right-2 z-20 w-7 h-7 bg-red-500 hover:bg-red-600 text-white rounded-full flex items-center justify-center shadow-md transition {{ $cliente->foto ? '' : 'hidden' }}"
                                                                            title="Quitar imagen">
                                                                            <i class="fa-solid fa-xmark text-sm"></i>
                                                                        </button>
                                                                    </div>
                                                                    <p class="text-xs text-slate-400 mt-2">
                                                                        Selecciona una imagen PNG, JPG o WEBP.
                                                                    </p>
                                                                </div>
                                                                <div>
                                                                    <label for="edit_foto_dni_{{ $cliente->id }}" class="block text-sm font-medium text-slate-700 mb-2">Foto DNI / Documento</label>
                                                                    <div class="relative w-36 h-40">
                                                                        <label for="edit_foto_dni_{{ $cliente->id }}" class="group relative flex flex-col items-center justify-center w-full h-full rounded-2xl border-2 border-dashed border-slate-300 bg-white hover:border-indigo-400 hover:bg-slate-50/60 transition cursor-pointer overflow-hidden">
                                                                            <img id="preview_foto_dni_{{ $cliente->id }}" src="{{ $cliente->foto_dni ? asset('storage/' . $cliente->foto_dni) : '' }}"
                                                                                class="w-full h-full object-cover absolute inset-0 {{ $cliente->foto_dni ? '' : 'hidden' }}" alt="Foto DNI">
                                                                            <div id="placeholder_foto_dni_{{ $cliente->id }}" class="flex flex-col items-center justify-center {{ $cliente->foto_dni ? 'hidden' : '' }}">
                                                                                <i class="fa-solid fa-plus text-xl text-slate-400 group-hover:text-indigo-500 mb-1.5 transition"></i>
                                                                                <span class="text-xs font-medium text-slate-400 group-hover:text-slate-600 transition">
                                                                                    Subir imagen
                                                                                </span>
                                                                            </div>
                                                                            <input type="file" id="edit_foto_dni_{{ $cliente->id }}" name="foto_dni" accept="image/png,image/jpeg,image/webp" class="sr-only">
                                                                        </label>
                                                                        <button type="button" id="quitar_foto_dni_{{ $cliente->id }}" class="absolute -top-2 -right-2 z-20 w-7 h-7 bg-red-500 hover:bg-red-600 text-white rounded-full flex items-center justify-center shadow-md transition {{ $cliente->foto_dni ? '' : 'hidden' }}" title="Quitar imagen">
                                                                            <i class="fa-solid fa-xmark text-sm"></i>
                                                                        </button>
                                                                    </div>
                                                                    <p class="text-xs text-slate-400 mt-2">
                                                                        Selecciona una imagen PNG, JPG o WEBP.
                                                                    </p>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="hidden peer-checked/tab5:block space-y-5">
                                                            <div>
                                                                <label for="edit_nota_{{ $cliente->id }}" class="block text-sm font-medium text-slate-700 mb-1"> Nota / Observaciones</label>
                                                                <textarea id="edit_nota_{{ $cliente->id }}" name="nota" rows="3"
                                                                class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">{{ old('nota', $cliente->nota) }}</textarea>
                                                            </div>
                                                            <div>
                                                                <label class="block text-sm font-medium text-slate-700 mb-2">
                                                                    Estado
                                                                </label>
                                                                <label class="inline-flex items-center cursor-pointer gap-3">
                                                                    <input type="hidden" name="estado" value="0">
                                                                    <input type="checkbox" name="estado" value="1" class="sr-only peer" @checked(old('estado', $cliente->estado))>
                                                                    <span class="text-sm font-medium text-slate-600">Inactivo</span>
                                                                    <div class="relative w-11 h-6 bg-slate-300 rounded-full peer peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px]
                                                                        after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#269ad5]">
                                                                    </div>
                                                                    <span class="text-sm font-medium text-slate-800">Activo</span>
                                                                </label>
                                                            </div>
                                                        </div>

                                                        <div class="flex justify-end gap-3 mt-8 pt-4 border-t border-slate-100">
                                                            <button type="button" onclick="document.getElementById('modalEditarCliente{{ $cliente->id }}').classList.add('hidden')"
                                                                class="px-5 py-2 rounded-md border border-slate-300 text-slate-700 text-sm font-medium hover:bg-slate-50">
                                                                Cancelar
                                                            </button>
                                                            <button type="submit" class="px-5 py-2 rounded-md text-white text-sm font-medium bg-indigo-600 hover:bg-indigo-700"
                                                                style="background-color: var(--active-pink);">
                                                                Actualizar
                                                            </button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>

                                            <button type="button" popovertarget="popCliente{{ $cliente->id }}" popovertargetaction="hide"
                                                onclick="confirmarEliminar('{{ route('admin.cliente.destroy', $cliente->id) }}')"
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
                                <td colspan="8" class="py-8 text-center text-slate-500">
                                    <i class="fa-solid fa-users text-3xl mb-2 block text-slate-300"></i>
                                    No hay clientes registrados.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="mt-4 flex justify-end items-center gap-3">
                    <span class="text-xs text-slate-500">
                        Página {{ $clientes->currentPage() }} de {{ $clientes->lastPage() }}
                    </span>
                    <div class="text-xs">{{ $clientes->onEachSide(1)->links() }}</div>
                </div>
            </div>

        </div>
        
    </div>

    <div id="modalNuevoCliente" class="hidden fixed inset-0 z-[99999] flex items-start justify-center pt-6 sm:pt-12 overflow-y-auto">
        <div class="absolute inset-0 bg-black/10" onclick="document.getElementById('modalNuevoCliente').classList.add('hidden')">
        </div>
        <div class="relative bg-white rounded-2xl shadow-xl w-full max-w-4xl mx-3 sm:mx-4 p-4 sm:p-6 my-4 sm:my-0">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-semibold text-slate-800">
                    Nuevo Cliente
                </h2>
                <button type="button" onclick="document.getElementById('modalNuevoCliente').classList.add('hidden')"
                    class="text-slate-400 hover:text-slate-600 text-lg">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <form action="{{ route('admin.cliente.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="radio" name="tab_group" id="tab1" class="peer/tab1 hidden" checked>
                <input type="radio" name="tab_group" id="tab2" class="peer/tab2 hidden">
                <input type="radio" name="tab_group" id="tab3" class="peer/tab3 hidden">
                <input type="radio" name="tab_group" id="tab4" class="peer/tab4 hidden">
                <input type="radio" name="tab_group" id="tab5" class="peer/tab5 hidden">
                <div class="flex flex-row flex-nowrap border-b border-slate-200 mb-6 gap-6 overflow-x-auto scrollbar-thin">
                    <label for="tab1" class="pb-3 text-sm font-semibold cursor-pointer transition-all whitespace-nowrap shrink-0
                        peer-checked/tab1:text-indigo-600 peer-checked/tab1:border-b-2 peer-checked/tab1:border-indigo-600
                        text-slate-500 hover:text-slate-800 border-b-2 border-transparent">
                        <i class="fa-solid fa-user mr-1.5"></i>
                        Datos Personales
                    </label>
                    <label for="tab2" class="pb-3 text-sm font-semibold cursor-pointer transition-all whitespace-nowrap shrink-0
                        peer-checked/tab2:text-indigo-600 peer-checked/tab2:border-b-2 peer-checked/tab2:border-indigo-600
                        text-slate-500 hover:text-slate-800 border-b-2 border-transparent">
                        <i class="fa-solid fa-briefcase mr-1.5"></i>
                        Laboral y Financiero
                    </label>
                    <label for="tab3" class="pb-3 text-sm font-semibold cursor-pointer transition-all whitespace-nowrap shrink-0
                        peer-checked/tab3:text-indigo-600 peer-checked/tab3:border-b-2 peer-checked/tab3:border-indigo-600
                        text-slate-500 hover:text-slate-800 border-b-2 border-transparent">
                        <i class="fa-solid fa-location-dot mr-1.5"></i>
                        Ubicación y Contacto
                    </label>
                    <label for="tab4" class="pb-3 text-sm font-semibold cursor-pointer transition-all whitespace-nowrap shrink-0
                        peer-checked/tab4:text-indigo-600 peer-checked/tab4:border-b-2 peer-checked/tab4:border-indigo-600
                        text-slate-500 hover:text-slate-800 border-b-2 border-transparent">
                        <i class="fa-solid fa-folder-open mr-1.5"></i>
                        Archivos/ fotos
                    </label>
                    <label for="tab5" class="pb-3 text-sm font-semibold cursor-pointer transition-all whitespace-nowrap shrink-0
                        peer-checked/tab4:text-indigo-600 peer-checked/tab4:border-b-2 peer-checked/tab4:border-indigo-600
                        text-slate-500 hover:text-slate-800 border-b-2 border-transparent">
                        <i class="fa-solid fa-folder-open mr-1.5"></i>
                       Otros
                    </label>
                </div>
                <div class="hidden peer-checked/tab1:block space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="tipodocumento_id" class="block text-sm font-medium text-slate-700 mb-1">Tipo Doc. Identidad <span class="text-red-500">*</span> </label>
                            <select id="tipodocumento_id" name="tipodocumento_id" required
                                class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                <option value="">Seleccione...</option>
                                @foreach($tipoDocumentos as $tipoDoc)
                                    <option value="{{ $tipoDoc->id }}">{{ $tipoDoc->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="numero_documento" class="block text-sm font-medium text-slate-700 mb-1">Número de Documento <span class="text-red-500">*</span></label>
                            <div class="flex gap-2">
                                <input type="text" id="numero_documento" name="numero_documento" maxlength="20" required
                                    class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                <button type="button" id="btnConsultarDocumento"
                                    data-url="" onclick="consultarDocumento()"
                                    class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-md text-sm font-medium flex items-center gap-1.5 shrink-0"
                                    style="background-color: var(--active-pink);">
                                    <i class="fa-solid fa-magnifying-glass"></i> RENIEC/SUNAT
                                </button>
                            </div>
                        </div>

                        <div>
                            <label for="nombre" class="block text-sm font-medium text-slate-700 mb-1">Nombres <span class="text-red-500">*</span></label>
                            <input type="text" id="nombre" name="nombre" maxlength="100" required
                                class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                        </div>
                        <div>
                            <label for="apellidos" class="block text-sm font-medium text-slate-700 mb-1">Apellidos <span class="text-red-500">*</span></label>
                            <input type="text" id="apellidos" name="apellidos" maxlength="100" required
                                class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                        </div>
                        <div>
                            <label for="nacionalidad" class="block text-sm font-medium text-slate-700 mb-1">Nacionalidad <span class="text-red-500">*</span></label>
                            <input type="text" id="nacionalidad" name="nacionalidad" value="PERÚ" maxlength="100" required
                                class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                        </div>
                        <div>
                            <label for="fecha_nacimiento" class="block text-sm font-medium text-slate-700 mb-1">Fecha de Nacimiento <span class="text-red-500">*</span></label>
                            <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" required
                                class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                        </div>
                        <div>
                            <label for="genero_id" class="block text-sm font-medium text-slate-700 mb-1">Género <span class="text-red-500">*</span></label>
                            <select id="genero_id" name="genero_id" required
                                class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                <option value="">Seleccione...</option>
                                @foreach($generos as $genero)
                                    <option value="{{ $genero->id }}">{{ $genero->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="estado_civil_id" class="block text-sm font-medium text-slate-700 mb-1">Estado Civil <span class="text-red-500">*</span></label>
                            <select id="estado_civil_id" name="estado_civil_id" required
                                class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                <option value="">Seleccione...</option>
                                @foreach($estadosCiviles as $estadoCivil)
                                    <option value="{{ $estadoCivil->id }}">{{ $estadoCivil->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="md:col-span-2">
                            <label for="tipo_cliente_id" class="block text-sm font-medium text-slate-700 mb-1">Tipo de Cliente <span class="text-red-500">*</span></label>
                            <select id="tipo_cliente_id" name="tipo_cliente_id" required
                                class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                <option value="">Seleccione...</option>
                                @foreach($tiposCliente as $tipoCliente)
                                    <option value="{{ $tipoCliente->id }}">{{ $tipoCliente->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <div class="hidden peer-checked/tab2:block space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="ocupacion" class="block text-sm font-medium text-slate-700 mb-1">Ocupación</label>
                            <input type="text" id="ocupacion" name="ocupacion" maxlength="100"
                            class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                        </div>
                        <div>
                            <label for="empresa" class="block text-sm font-medium text-slate-700 mb-1">Empresa</label>
                            <input type="text" id="empresa" name="empresa" maxlength="150"
                            class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                        </div>

                        <div>
                            <label for="cargo" class="block text-sm font-medium text-slate-700 mb-1">Cargo</label>
                            <input type="text" id="cargo" name="cargo" maxlength="100"
                                class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                        </div>

                        <div>
                            <label for="telefono_trabajo" class="block text-sm font-medium text-slate-700 mb-1">Teléfono de Trabajo</label>
                            <input type="text" id="telefono_trabajo" name="telefono_trabajo" maxlength="20"
                            class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                        </div>
                        <div>
                            <label for="ingreso_mensual" class="block text-sm font-medium text-slate-700 mb-1">Ingreso Mensual</label>
                            <input type="number" step="0.01" min="0" id="ingreso_mensual" name="ingreso_mensual" placeholder="0.00"
                            class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                        </div>
                        <div>
                            <label for="gastos_mensuales" class="block text-sm font-medium text-slate-700 mb-1">Gastos Mensuales </label>
                            <input type="number" step="0.01" min="0" id="gastos_mensuales" name="gastos_mensuales" placeholder="0.00"
                            class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                        </div>
                        <div>
                            <label for="capacidad_pago" class="block text-sm font-medium text-slate-700 mb-1">Capacidad de Pago</label>
                            <input type="number" step="0.01" min="0" id="capacidad_pago" name="capacidad_pago" placeholder="0.00"
                            class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                        </div>
                        <div>
                            <label for="deudas" class="block text-sm font-medium text-slate-700 mb-1">Deudas</label>
                            <input type="number" step="0.01" min="0" id="deudas" name="deudas" placeholder="0.00"
                            class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                        </div>
                        <div>
                            <label for="banco_principal" class="block text-sm font-medium text-slate-700 mb-1">Banco Principal</label>
                            <input type="text" id="banco_principal" name="banco_principal" maxlength="100"
                            class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                        </div>
                        <div>
                            <label for="numero_cuenta" class="block text-sm font-medium text-slate-700 mb-1">Número de Cuenta</label>
                            <input type="text" id="numero_cuenta" name="numero_cuenta" maxlength="30"
                            class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                        </div>

                        <div>
                            <label for="nivel_riesgo_id" class="block text-sm font-medium text-slate-700 mb-1">Nivel de Riesgo</label>
                            <select id="nivel_riesgo_id" name="nivel_riesgo_id"
                                class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                <option value="">Seleccione...</option>
                                @foreach($nivelesRiesgo as $nivelRiesgo)
                                    <option value="{{ $nivelRiesgo->id }}">{{ $nivelRiesgo->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="score_financiero" class="block text-sm font-medium text-slate-700 mb-1">Score Financiero</label>
                            <input type="number" id="score_financiero" name="score_financiero"
                            class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                        </div>
                    </div>
                </div>
                <div class="hidden peer-checked/tab3:block space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="md:col-span-2">
                            <label for="direccion_completa" class="block text-sm font-medium text-slate-700 mb-1">Dirección Completa</label>
                            <input type="text" id="direccion_completa" name="direccion_completa" maxlength="255" placeholder="Ej. Av. Principal 123"
                                class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                        </div>
                        <div>
                            <label for="distrito" class="block text-sm font-medium text-slate-700 mb-1"> Distrito</label>
                            <input type="text" id="distrito" name="distrito" maxlength="100"
                            class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                        </div>

                        <div>
                            <label for="ciudad" class="block text-sm font-medium text-slate-700 mb-1"> Ciudad</label>
                            <input type="text" id="ciudad" name="ciudad" maxlength="100"
                             class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                        </div>
                        <div>
                            <label for="codigo_postal" class="block text-sm font-medium text-slate-700 mb-1">Código Postal</label>
                            <input type="text" id="codigo_postal" name="codigo_postal" maxlength="15"
                            class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                        </div>
                        <div>
                            <label for="telefono_personal" class="block text-sm font-medium text-slate-700 mb-1">Teléfono Personal <span class="text-red-500">*</span></label>
                            <input type="text" id="telefono_personal" name="telefono_personal" maxlength="20" required
                            class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                        </div>
                        <div class="md:col-span-2">
                            <label for="correo_electronico" class="block text-sm font-medium text-slate-700 mb-1">Correo Electrónico</label>
                            <input type="email" id="correo_electronico" name="correo_electronico" maxlength="150"
                            class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                        </div>
                    </div>
                </div>
                <div class="hidden peer-checked/tab4:block space-y-5">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <label for="foto" class="block text-sm font-medium text-slate-700 mb-2">Foto del Cliente</label>
                            <div class="relative w-36 h-40">
                                <label for="foto" class="group relative flex flex-col items-center justify-center w-full h-full rounded-2xl border-2 border-dashed border-slate-300 bg-white hover:border-indigo-400 hover:bg-slate-50/60 transition cursor-pointer overflow-hidden">
                                    <img id="preview-foto" class="hidden w-full h-full object-cover absolute inset-0" alt="Vista previa">
                                    <div id="placeholder-foto" class="flex flex-col items-center justify-center">
                                        <i class="fa-solid fa-plus text-xl text-slate-400 group-hover:text-indigo-500 mb-1.5 transition"></i>
                                        <span class="text-xs font-medium text-slate-400 group-hover:text-slate-600 transition">
                                            Subir imagen
                                        </span>
                                    </div>
                                    <input type="file" id="foto" name="foto" accept="image/png,image/jpeg,image/webp" class="sr-only">
                                </label>
                                <button type="button" id="eliminar-foto"
                                    class="hidden absolute -top-2 -right-2 z-10 w-7 h-7 rounded-full bg-red-500 text-white shadow-md hover:bg-red-600 transition items-center justify-center">
                                    <i class="fa-solid fa-xmark text-sm"></i>
                                </button>
                            </div>
                            <p class="text-xs text-slate-400 mt-2">
                                Selecciona una imagen en formato PNG, JPG o WEBP.
                            </p>
                        </div>
                        
                        <div>
                            <label for="foto_dni" class="block text-sm font-medium text-slate-700 mb-2">Foto DNI / Documento</label>
                            <div class="relative w-36 h-40">
                                <label for="foto_dni"
                                    class="group relative flex flex-col items-center justify-center w-full h-full rounded-2xl border-2 border-dashed border-slate-300 bg-white hover:border-indigo-400 hover:bg-slate-50/60 transition cursor-pointer overflow-hidden">
                                    <img id="preview-foto-dni" class="hidden w-full h-full object-cover absolute inset-0" alt="Vista previa DNI">
                                    <div id="placeholder-foto-dni" class="flex flex-col items-center justify-center">
                                        <i class="fa-solid fa-plus text-xl text-slate-400 group-hover:text-indigo-500 mb-1.5 transition"></i>
                                        <span class="text-xs font-medium text-slate-400 group-hover:text-slate-600 transition">
                                            Subir imagen
                                        </span>
                                    </div>
                                    <input type="file" id="foto_dni" name="foto_dni" accept="image/png,image/jpeg,image/webp" class="sr-only">
                                </label>
                                <button type="button" id="eliminar-foto-dni"
                                    class="hidden absolute -top-2 -right-2 z-10 w-7 h-7 rounded-full bg-red-500 text-white shadow-md hover:bg-red-600 transition items-center justify-center">
                                    <i class="fa-solid fa-xmark text-sm"></i>
                                </button>
                            </div>
                            <p class="text-xs text-slate-400 mt-2">
                                Selecciona una imagen en formato PNG, JPG o WEBP.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="hidden peer-checked/tab5:block space-y-5">
                    <div>
                        <label for="nota" class="block text-sm font-medium text-slate-700 mb-1">
                            Nota / Observaciones
                        </label>
                        <textarea id="nota" name="nota" rows="3"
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
                    <button type="button" onclick="document.getElementById('modalNuevoCliente').classList.add('hidden')"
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