@extends('layouts.admin.app')
@section('title', 'Sucursal')
@section('js')
@endsection
@section('content')
   
    <h1 class="flex items-center gap-2 text-sm font-semibold text-slate-700 mb-4">
        <i class="fa-solid fa-building text-slate-600"></i>
        Sucursal
    </h1>
    <div class="bg-white rounded-3xl shadow-md p-6">
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3 mb-4">
            <button type="button" onclick="document.getElementById('panelFiltros').classList.toggle('hidden')" 
                class="inline-flex items-center gap-2 px-4 py-2 rounded-md border border-slate-200 text-slate-600 text-sm font-semibold hover:bg-slate-50" >
                <i class="fa-solid fa-filter"></i> Mostrar filtros 
            </button>
            <button type="button" onclick="document.getElementById('modalNuevaSucursal').classList.remove('hidden')"
                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2.5 sm:py-2 rounded-md text-white text-sm font-semibold shrink-0 hover:opacity-90 transition-opacity"
                style="background-color: var(--active-pink);"><i class="fa-solid fa-circle-plus"></i>Nuevo
            </button>

        </div>

        <div class="overflow-x-auto mt-4">
            <div id="panelFiltros" class="{{ request()->filled('buscar') ? '' : 'hidden' }} mt-4 p-4 rounded-xl bg-slate-50 border border-slate-100">
                    <form action="{{ url('/admin/sucursal') }}" method="GET">
                        <div class="flex flex-col sm:flex-row gap-3 items-center">
                            <div class="relative w-full sm:flex-1 sm:max-w-xl">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                    </svg>
                                </div>
                                <input type="text" id="buscador" name="buscar" value="{{ request('buscar') }}" placeholder="Buscar sucursal..."
                                class="w-full pl-9 pr-4 py-2.5 sm:py-2 rounded-md border border-slate-200 bg-white text-sm text-slate-700 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                            </div>
                            <div class="flex gap-2 w-full sm:w-auto">
                                <button type="submit" class="px-4 py-2 rounded-md text-white text-sm font-semibold" style="background-color: var(--active-pink);">
                                    Buscar
                                </button>
                                <a href="{{ url('/admin/sucursal') }}"class="px-4 py-2 rounded-md border border-slate-200 text-slate-600 text-sm font-semibold hover:bg-white">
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
                            <th class="py-3.5 px-4 font-bold">Código</th>
                            <th class="py-3.5 px-4 font-bold">Sucursal</th>
                            <th class="py-3.5 px-4 font-bold">Departamento</th>
                            <th class="py-3.5 px-4 font-bold">Provincia</th>
                            <th class="py-3.5 px-4 font-bold">Distrito</th>
                            <th class="py-3.5 px-4 font-bold">Teléfono</th>
                            <th class="py-3.5 px-4 font-bold">Cliente asociado</th>
                            <th class="py-3.5 px-4 font-bold">Estado</th>
                            <th class="py-3.5 px-4 font-bold text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sucursales as $index => $sucursal)
                            <tr class="border-b border-slate-100 hover:bg-slate-50/50 transition">
                                <td class="py-4 px-4 text-slate-600">{{ $index + 1 }}</td>
                                <td class="py-4 px-4 text-slate-600 font-medium">
                                    {{ $sucursal->codigo_sucursal }}
                                </td>
                                <td class="py-4 px-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center">
                                            <i class="fa-solid fa-building text-indigo-600"></i>
                                        </div>
                                        <div>
                                            <p class="font-semibold text-slate-800">{{ $sucursal->descripcion }}</p>
                                            <p class="text-xs text-slate-400">ID: {{ $sucursal->id }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4 px-4 text-slate-600">{{ $sucursal->departamento }}</td>
                                <td class="py-4 px-4 text-slate-600">{{ $sucursal->provincia }}</td>
                                <td class="py-4 px-4 text-slate-600">{{ $sucursal->distrito }}</td>
                                <td class="py-4 px-4 text-slate-600">{{ $sucursal->telefono ?? 'Sin teléfono' }}</td>
                                <td class="py-4 px-4 text-slate-600">{{ $sucursal->cliente?->razon_social ?? $sucursal->cliente?->nombre ?? 'Sin cliente' }}</td>
                                <td class="py-4 px-4">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold
                                        {{ $sucursal->estado === 'ACTIVO' ? 'bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-600/20' : 'bg-rose-50 text-rose-700 ring-1 ring-inset ring-rose-600/20' }}">
                                        <span class="relative flex h-2 w-2">
                                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full opacity-75
                                                {{ $sucursal->estado === 'ACTIVO' ? 'bg-emerald-400' : 'bg-rose-400' }}"></span>
                                            <span class="relative inline-flex rounded-full h-2 w-2
                                                {{ $sucursal->estado === 'ACTIVO' ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                                        </span>
                                        {{ $sucursal->estado === 'ACTIVO' ? 'Activo' : 'Inactivo' }}
                                    </span>
                                </td>
                                <td class="py-4 px-4">
                                    <div class="flex justify-end">
                                        <button type="button" popovertarget="popCliente{{ $sucursal->id }}" style="anchor-name: --btn-cliente-{{ $sucursal->id }};"
                                            class="flex items-center justify-center w-9 h-9 rounded-lg cursor-pointer text-slate-600 hover:bg-slate-100 hover:text-slate-900 transition-colors border border-slate-300 shrink-0">
                                            <i class="fa-solid fa-ellipsis-vertical text-lg"></i>
                                        </button>
                                        <div id="popCliente{{ $sucursal->id }}" popover
                                            style="position-anchor: --btn-cliente-{{ $sucursal->id }}; bottom: calc(anchor(top) + 8px); right: anchor(right); left: auto; top: auto;"
                                            class="m-0 p-1 w-48 bg-white rounded-lg shadow-xl border border-slate-200">
                                            <button type="button"  onclick="document.getElementById('modalVerSucursal{{ $sucursal->id }}').classList.remove('hidden')"
                                                class="w-full flex items-center gap-3 px-4 py-2 text-sm text-slate-700 hover:bg-slate-100 rounded-md text-left">
                                                <i class="fa-solid fa-eye w-4 text-black"></i>
                                                Ver
                                            </button>

                                            <div id="modalVerSucursal{{ $sucursal->id }}" class="hidden fixed inset-0 z-[99999] flex items-start justify-center pt-6 sm:pt-24 overflow-y-auto">
                                                <div class="absolute inset-0 bg-black/10"
                                                    onclick="document.getElementById('modalVerSucursal{{ $sucursal->id }}').classList.add('hidden')">
                                                </div>
                                                <div class="relative bg-white rounded-2xl shadow-xl w-full max-w-4xl mx-3 sm:mx-4 p-4 sm:p-6 my-4 sm:my-0">
                                                    <div class="flex items-center justify-between mb-4">
                                                        <h2 class="text-xl font-semibold text-slate-800">
                                                            Detalle de Sucursal: {{ $sucursal->descripcion }}
                                                        </h2>
                                                        <button type="button" onclick="document.getElementById('modalVerSucursal{{ $sucursal->id }}').classList.add('hidden')"
                                                            class="text-slate-400 hover:text-slate-600 text-lg">
                                                            <i class="fa-solid fa-xmark"></i>
                                                        </button>
                                                    </div>

                                                    <input type="radio" name="tab_ver_sucursal_{{ $sucursal->id }}" id="tab_ver_sucursal1_{{ $sucursal->id }}" class="peer/tab1 hidden" checked>
                                                    <input type="radio" name="tab_ver_sucursal_{{ $sucursal->id }}" id="tab_ver_sucursal2_{{ $sucursal->id }}" class="peer/tab2 hidden">
                                                    <input type="radio" name="tab_ver_sucursal_{{ $sucursal->id }}" id="tab_ver_sucursal3_{{ $sucursal->id }}" class="peer/tab3 hidden">
                                                    <div class="flex border-b border-slate-200 mb-6 gap-6 overflow-x-auto">
                                                        <label for="tab_ver_sucursal1_{{ $sucursal->id }}" class="pb-3 text-sm font-semibold cursor-pointer transition-all whitespace-nowrap
                                                            peer-checked/tab1:text-indigo-600 peer-checked/tab1:border-b-2 peer-checked/tab1:border-indigo-600
                                                            text-slate-500 hover:text-slate-800 border-b-2 border-transparent">
                                                            <i class="fa-solid fa-building mr-2"></i>
                                                            Datos Generales
                                                        </label>
                                                        <label for="tab_ver_sucursal2_{{ $sucursal->id }}" class="pb-3 text-sm font-semibold cursor-pointer transition-all whitespace-nowrap
                                                            peer-checked/tab2:text-indigo-600 peer-checked/tab2:border-b-2 peer-checked/tab2:border-indigo-600
                                                            text-slate-500 hover:text-slate-800 border-b-2 border-transparent">
                                                            <i class="fa-solid fa-location-dot mr-2"></i>
                                                            Ubicación y Direcciones
                                                        </label>
                                                        <label for="tab_ver_sucursal3_{{ $sucursal->id }}" class="pb-3 text-sm font-semibold cursor-pointer transition-all whitespace-nowrap
                                                            peer-checked/tab3:text-indigo-600 peer-checked/tab3:border-b-2 peer-checked/tab3:border-indigo-600
                                                            text-slate-500 hover:text-slate-800 border-b-2 border-transparent">
                                                            <i class="fa-solid fa-address-book mr-2"></i>
                                                            Contacto y Estado
                                                        </label>
                                                    </div>

                                                    <div class="hidden peer-checked/tab1:block space-y-4">
                                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                            <div>
                                                                <span class="block text-xs font-medium text-slate-400 mb-1">Código de Sucursal</span>
                                                                <div class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700">
                                                                    {{ $sucursal->codigo_sucursal ?: '-' }}
                                                                </div>
                                                            </div>
                                                            <div>
                                                                <span class="block text-xs font-medium text-slate-400 mb-1">Cliente / Empresa</span>
                                                                <div class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700">
                                                                    @php
                                                                        $clienteMatch = $sucursal->cliente ?? ($clientes->firstWhere('id', $sucursal->cliente_id) ?? null);
                                                                    @endphp
                                                                    {{ $clienteMatch ? ($clienteMatch->razon_social ?? $clienteMatch->nombre) : '-' }}
                                                                </div>
                                                            </div>
                                                            <div class="md:col-span-2">
                                                                <span class="block text-xs font-medium text-slate-400 mb-1">Descripción / Nombre de Sucursal</span>
                                                                <div class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700">
                                                                    {{ $sucursal->descripcion ?: '-' }}
                                                                </div>
                                                            </div>
                                                            <div class="md:col-span-2">
                                                                <span class="block text-xs font-medium text-slate-400 mb-1">Información Adicional</span>
                                                                <div class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 min-h-[76px] whitespace-pre-line">
                                                                    {{ $sucursal->informacion_adicional ?: '-' }}
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="hidden peer-checked/tab2:block space-y-4">
                                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                            <div>
                                                                <span class="block text-xs font-medium text-slate-400 mb-1">País</span>
                                                                <div class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700">
                                                                    {{ $sucursal->pais ?: '-' }}
                                                                </div>
                                                            </div>

                                                            <div>
                                                                <span class="block text-xs font-medium text-slate-400 mb-1">Departamento</span>
                                                                <div class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700">
                                                                    {{ $sucursal->departamento ?: '-' }}
                                                                </div>
                                                            </div>

                                                            <div>
                                                                <span class="block text-xs font-medium text-slate-400 mb-1">Provincia</span>
                                                                <div class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700">
                                                                    {{ $sucursal->provincia ?: '-' }}
                                                                </div>
                                                            </div>

                                                            <div>
                                                                <span class="block text-xs font-medium text-slate-400 mb-1">Distrito</span>
                                                                <div class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700">
                                                                    {{ $sucursal->distrito ?: '-' }}
                                                                </div>
                                                            </div>

                                                            <div class="md:col-span-2">
                                                                <span class="block text-xs font-medium text-slate-400 mb-1">Dirección Fiscal</span>
                                                                <div class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700">
                                                                    {{ $sucursal->direccion_fiscal ?: '-' }}
                                                                </div>
                                                            </div>

                                                            <div class="md:col-span-2">
                                                                <span class="block text-xs font-medium text-slate-400 mb-1">Dirección Comercial</span>
                                                                <div class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700">
                                                                    {{ $sucursal->direccion_comercial ?: '-' }}
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- 3. PESTAÑA: CONTACTO Y ESTADO -->
                                                    <div class="hidden peer-checked/tab3:block space-y-4">
                                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                            <div>
                                                                <span class="block text-xs font-medium text-slate-400 mb-1">Teléfono</span>
                                                                <div class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700">
                                                                    {{ $sucursal->telefono ?: '-' }}
                                                                </div>
                                                            </div>
                                                            <div>
                                                                <span class="block text-xs font-medium text-slate-400 mb-1">Correo de Contacto</span>
                                                                <div class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700">
                                                                    {{ $sucursal->correo_contacto ?: '-' }}
                                                                </div>
                                                            </div>
                                                            <div class="md:col-span-2">
                                                                <span class="block text-xs font-medium text-slate-400 mb-1">Dirección Web</span>
                                                                <div class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700">
                                                                    @if($sucursal->direccion_web)
                                                                        <a href="{{ $sucursal->direccion_web }}" target="_blank" rel="noopener noreferrer"
                                                                            class="text-indigo-600 hover:underline">
                                                                            {{ $sucursal->direccion_web }}
                                                                        </a>
                                                                    @else
                                                                        -
                                                                    @endif
                                                                </div>
                                                            </div>
                                                            <div class="md:col-span-2 pt-2">
                                                                <span class="block text-xs font-medium text-slate-400 mb-2">Estado</span>
                                                                @if($sucursal->estado === 'ACTIVO')
                                                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700">
                                                                        ACTIVO
                                                                    </span>
                                                                @else
                                                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-rose-100 text-rose-700">
                                                                        INACTIVO
                                                                    </span>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="flex justify-end gap-3 mt-8 pt-4 border-t border-slate-100">
                                                        <button type="button"
                                                            onclick="document.getElementById('modalVerSucursal{{ $sucursal->id }}').classList.add('hidden')"
                                                            class="px-5 py-2 rounded-md border border-slate-300 text-slate-700 text-sm font-medium hover:bg-slate-50">
                                                            Cerrar
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <button type="button"  onclick="document.getElementById('modalEditarSucursal{{ $sucursal->id }}').classList.remove('hidden')"
                                                class="w-full flex items-center gap-3 px-4 py-2 text-sm text-slate-700 hover:bg-slate-100 rounded-md text-left">
                                                <i class="fa-solid fa-pen-to-square w-4 text-black"></i>
                                                Editar
                                            </button>
                                            <div id="modalEditarSucursal{{ $sucursal->id }}" class="hidden fixed inset-0 z-[99999] flex items-start justify-center pt-6 sm:pt-24 overflow-y-auto">
                                                <div class="absolute inset-0 bg-black/10"
                                                    onclick="document.getElementById('modalEditarSucursal{{ $sucursal->id }}').classList.add('hidden')">
                                                </div>
                                                <div class="relative bg-white rounded-2xl shadow-xl w-full max-w-4xl mx-3 sm:mx-4 p-4 sm:p-6 my-4 sm:my-0">
                                                    <div class="flex items-center justify-between mb-4">
                                                        <h2 class="text-xl font-semibold text-slate-800">
                                                            Editar Sucursal: {{ $sucursal->descripcion }}
                                                        </h2>
                                                        <button type="button" onclick="document.getElementById('modalEditarSucursal{{ $sucursal->id }}').classList.add('hidden')"
                                                            class="text-slate-400 hover:text-slate-600 text-lg">
                                                            <i class="fa-solid fa-xmark"></i>
                                                        </button>
                                                    </div>

                                                    <form action="{{ route('admin.sucursal.update', $sucursal->id) }}" method="POST">
                                                        @csrf
                                                        @method('PUT')
                                                        <input type="radio" name="tab_edit_sucursal_{{ $sucursal->id }}" id="tab_edit_sucursal1_{{ $sucursal->id }}" class="peer/tab1 hidden" checked>
                                                        <input type="radio" name="tab_edit_sucursal_{{ $sucursal->id }}" id="tab_edit_sucursal2_{{ $sucursal->id }}" class="peer/tab2 hidden">
                                                        <input type="radio" name="tab_edit_sucursal_{{ $sucursal->id }}" id="tab_edit_sucursal3_{{ $sucursal->id }}" class="peer/tab3 hidden">
                                                        <div class="flex border-b border-slate-200 mb-6 gap-6 overflow-x-auto">
                                                            <label for="tab_edit_sucursal1_{{ $sucursal->id }}" class="pb-3 text-sm font-semibold cursor-pointer transition-all whitespace-nowrap
                                                                peer-checked/tab1:text-indigo-600 peer-checked/tab1:border-b-2 peer-checked/tab1:border-indigo-600
                                                                text-slate-500 hover:text-slate-800 border-b-2 border-transparent">
                                                                <i class="fa-solid fa-building mr-2"></i>
                                                                Datos Generales
                                                            </label>
                                                            <label for="tab_edit_sucursal2_{{ $sucursal->id }}" class="pb-3 text-sm font-semibold cursor-pointer transition-all whitespace-nowrap
                                                                peer-checked/tab2:text-indigo-600 peer-checked/tab2:border-b-2 peer-checked/tab2:border-indigo-600
                                                                text-slate-500 hover:text-slate-800 border-b-2 border-transparent">
                                                                <i class="fa-solid fa-location-dot mr-2"></i>
                                                                Ubicación y Direcciones
                                                            </label>
                                                            <label for="tab_edit_sucursal3_{{ $sucursal->id }}" class="pb-3 text-sm font-semibold cursor-pointer transition-all whitespace-nowrap
                                                                peer-checked/tab3:text-indigo-600 peer-checked/tab3:border-b-2 peer-checked/tab3:border-indigo-600
                                                                text-slate-500 hover:text-slate-800 border-b-2 border-transparent">
                                                                <i class="fa-solid fa-address-book mr-2"></i>
                                                                Contacto y Estado
                                                            </label>
                                                        </div>
                                                        <div class="hidden peer-checked/tab1:block space-y-4">
                                                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                                <div>
                                                                    <label for="codigo_sucursal_{{ $sucursal->id }}" class="block text-sm font-medium text-slate-700 mb-1">
                                                                        Código de Sucursal <span class="text-red-500">*</span>
                                                                    </label>
                                                                    <input type="text" id="codigo_sucursal_{{ $sucursal->id }}" name="codigo_sucursal" maxlength="20" required
                                                                        value="{{ old('codigo_sucursal', $sucursal->codigo_sucursal) }}"
                                                                        class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                                                </div>

                                                                <div>
                                                                    <label for="cliente_id_{{ $sucursal->id }}" class="block text-sm font-medium text-slate-700 mb-1">
                                                                        Cliente / Empresa
                                                                    </label>
                                                                    <select id="cliente_id_{{ $sucursal->id }}" name="cliente_id"
                                                                        class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                                                        <option value="">Seleccione...</option>
                                                                        @foreach($clientes as $cliente)
                                                                            <option value="{{ $cliente->id }}" @selected(old('cliente_id', $sucursal->cliente_id) == $cliente->id)>
                                                                                {{ $cliente->razon_social ?? $cliente->nombre }}
                                                                            </option>
                                                                        @endforeach
                                                                    </select>
                                                                </div>

                                                                <div class="md:col-span-2">
                                                                    <label for="descripcion_{{ $sucursal->id }}" class="block text-sm font-medium text-slate-700 mb-1">
                                                                        Descripción / Nombre de Sucursal <span class="text-red-500">*</span>
                                                                    </label>
                                                                    <input type="text" id="descripcion_{{ $sucursal->id }}" name="descripcion" maxlength="150" required
                                                                        value="{{ old('descripcion', $sucursal->descripcion) }}"
                                                                        class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                                                </div>

                                                                <div class="md:col-span-2">
                                                                    <label for="informacion_adicional_{{ $sucursal->id }}" class="block text-sm font-medium text-slate-700 mb-1">
                                                                        Información Adicional
                                                                    </label>
                                                                    <textarea id="informacion_adicional_{{ $sucursal->id }}" name="informacion_adicional" rows="3"
                                                                        class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">{{ old('informacion_adicional', $sucursal->informacion_adicional) }}</textarea>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="hidden peer-checked/tab2:block space-y-4">
                                                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                                <div>
                                                                    <label for="pais_{{ $sucursal->id }}" class="block text-sm font-medium text-slate-700 mb-1">
                                                                        País <span class="text-red-500">*</span>
                                                                    </label>
                                                                    <input type="text" id="pais_{{ $sucursal->id }}" name="pais" maxlength="100" required
                                                                        value="{{ old('pais', $sucursal->pais) }}"
                                                                        class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                                                </div>

                                                                <div>
                                                                    <label for="departamento_{{ $sucursal->id }}" class="block text-sm font-medium text-slate-700 mb-1">
                                                                        Departamento <span class="text-red-500">*</span>
                                                                    </label>
                                                                    <input type="text" id="departamento_{{ $sucursal->id }}" name="departamento" maxlength="100" required
                                                                        value="{{ old('departamento', $sucursal->departamento) }}"
                                                                        class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                                                </div>

                                                                <div>
                                                                    <label for="provincia_{{ $sucursal->id }}" class="block text-sm font-medium text-slate-700 mb-1">
                                                                        Provincia <span class="text-red-500">*</span>
                                                                    </label>
                                                                    <input type="text" id="provincia_{{ $sucursal->id }}" name="provincia" maxlength="100" required
                                                                        value="{{ old('provincia', $sucursal->provincia) }}"
                                                                        class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                                                </div>

                                                                <div>
                                                                    <label for="distrito_{{ $sucursal->id }}" class="block text-sm font-medium text-slate-700 mb-1">
                                                                        Distrito <span class="text-red-500">*</span>
                                                                    </label>
                                                                    <input type="text" id="distrito_{{ $sucursal->id }}" name="distrito" maxlength="100" required
                                                                        value="{{ old('distrito', $sucursal->distrito) }}"
                                                                        class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                                                </div>

                                                                <div class="md:col-span-2">
                                                                    <label for="direccion_fiscal_{{ $sucursal->id }}" class="block text-sm font-medium text-slate-700 mb-1">
                                                                        Dirección Fiscal <span class="text-red-500">*</span>
                                                                    </label>
                                                                    <input type="text" id="direccion_fiscal_{{ $sucursal->id }}" name="direccion_fiscal" maxlength="255" required
                                                                        value="{{ old('direccion_fiscal', $sucursal->direccion_fiscal) }}"
                                                                        class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                                                </div>

                                                                <div class="md:col-span-2">
                                                                    <label for="direccion_comercial_{{ $sucursal->id }}" class="block text-sm font-medium text-slate-700 mb-1">
                                                                        Dirección Comercial
                                                                    </label>
                                                                    <input type="text" id="direccion_comercial_{{ $sucursal->id }}" name="direccion_comercial" maxlength="255"
                                                                        value="{{ old('direccion_comercial', $sucursal->direccion_comercial) }}"
                                                                        class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="hidden peer-checked/tab3:block space-y-4">
                                                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                                <div>
                                                                    <label for="telefono_{{ $sucursal->id }}" class="block text-sm font-medium text-slate-700 mb-1">
                                                                        Teléfono
                                                                    </label>
                                                                    <input type="text" id="telefono_{{ $sucursal->id }}" name="telefono" maxlength="30" inputmode="tel"
                                                                        value="{{ old('telefono', $sucursal->telefono) }}"
                                                                        oninput="this.value = this.value.replace(/[^0-9+\-\s()]/g, '')"
                                                                        class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                                                </div>

                                                                <div>
                                                                    <label for="correo_contacto_{{ $sucursal->id }}" class="block text-sm font-medium text-slate-700 mb-1">
                                                                        Correo de Contacto
                                                                    </label>
                                                                    <input type="email" id="correo_contacto_{{ $sucursal->id }}" name="correo_contacto" maxlength="150"
                                                                        pattern="^[^@\s]+@[^@\s]+\.[^@\s]+$" title="Ingrese un correo válido, por ejemplo: sucursal@empresa.com"
                                                                        value="{{ old('correo_contacto', $sucursal->correo_contacto) }}"
                                                                        class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                                                </div>

                                                                <div class="md:col-span-2">
                                                                    <label for="direccion_web_{{ $sucursal->id }}" class="block text-sm font-medium text-slate-700 mb-1">
                                                                        Dirección Web
                                                                    </label>
                                                                    <input type="url" id="direccion_web_{{ $sucursal->id }}" name="direccion_web" maxlength="255"
                                                                        value="{{ old('direccion_web', $sucursal->direccion_web) }}"
                                                                        class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                                                </div>

                                                                <div class="md:col-span-2 pt-2">
                                                                    <label class="block text-sm font-medium text-slate-700 mb-2">Estado</label>
                                                                    <label class="inline-flex items-center cursor-pointer gap-3 mt-1">
                                                                        <input type="hidden" name="estado" value="INACTIVO">
                                                                        <input type="checkbox" name="estado" value="ACTIVO" class="sr-only peer"
                                                                            @checked(old('estado', $sucursal->estado) === 'ACTIVO')>
                                                                        <span class="text-sm font-medium text-slate-600">Inactivo</span>
                                                                        <div class="relative w-11 h-6 bg-slate-300 rounded-full peer peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px]
                                                                            after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600"
                                                                            style="background-color: var(--active-pink);">
                                                                        </div>
                                                                        <span class="text-sm font-medium text-slate-800">Activo</span>
                                                                    </label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="flex justify-end gap-3 mt-8 pt-4 border-t border-slate-100">
                                                            <button type="button"
                                                                onclick="document.getElementById('modalEditarSucursal{{ $sucursal->id }}').classList.add('hidden')"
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

                                            <button type="button" popovertarget="popSucursal{{ $sucursal->id }}" popovertargetaction="hide"
                                                onclick="confirmarEliminar('{{ route('admin.sucursal.destroy', $sucursal->id) }}')"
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
                                <td colspan="10" class="py-8 text-center text-slate-500">
                                    <i class="fa-solid fa-building text-3xl text-slate-300 mb-2"></i>
                                    <p>No hay sucursales registradas.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    
                </table>
               
            </div>
        </div>
    </div>


    <div id="modalNuevaSucursal" class="hidden fixed inset-0 z-[99999] flex items-start justify-center pt-6 sm:pt-24 overflow-y-auto">
        <div class="absolute inset-0 bg-black/10"
            onclick="document.getElementById('modalNuevaSucursal').classList.add('hidden')">
        </div>
        <div class="relative bg-white rounded-2xl shadow-xl w-full max-w-4xl mx-3 sm:mx-4 p-4 sm:p-6 my-4 sm:my-0">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-semibold text-slate-800">
                    Nueva Sucursal
                </h2>
                <button type="button" onclick="document.getElementById('modalNuevaSucursal').classList.add('hidden')"
                    class="text-slate-400 hover:text-slate-600 text-lg">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <form action="{{ route('admin.sucursal.store')}}" method="POST">
                @csrf
                <input type="radio" name="tab_sucursal_group" id="tab_sucursal1" class="peer/tab1 hidden" checked>
                <input type="radio" name="tab_sucursal_group" id="tab_sucursal2" class="peer/tab2 hidden">
                <input type="radio" name="tab_sucursal_group" id="tab_sucursal3" class="peer/tab3 hidden">
                <div class="flex border-b border-slate-200 mb-6 gap-6 overflow-x-auto">
                    <label for="tab_sucursal1" class="pb-3 text-sm font-semibold cursor-pointer transition-all whitespace-nowrap
                        peer-checked/tab1:text-indigo-600 peer-checked/tab1:border-b-2 peer-checked/tab1:border-indigo-600
                        text-slate-500 hover:text-slate-800 border-b-2 border-transparent">
                        <i class="fa-solid fa-building mr-2"></i>
                        Datos Generales
                    </label>
                    <label for="tab_sucursal2" class="pb-3 text-sm font-semibold cursor-pointer transition-all whitespace-nowrap
                        peer-checked/tab2:text-indigo-600 peer-checked/tab2:border-b-2 peer-checked/tab2:border-indigo-600
                        text-slate-500 hover:text-slate-800 border-b-2 border-transparent">
                        <i class="fa-solid fa-location-dot mr-2"></i>
                        Ubicación y Direcciones
                    </label>
                    <label for="tab_sucursal3" class="pb-3 text-sm font-semibold cursor-pointer transition-all whitespace-nowrap
                        peer-checked/tab3:text-indigo-600 peer-checked/tab3:border-b-2 peer-checked/tab3:border-indigo-600
                        text-slate-500 hover:text-slate-800 border-b-2 border-transparent">
                        <i class="fa-solid fa-address-book mr-2"></i>
                        Contacto y Estado
                    </label>
                </div>
                <div class="hidden peer-checked/tab1:block space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="codigo_sucursal" class="block text-sm font-medium text-slate-700 mb-1">
                                Código de Sucursal <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="codigo_sucursal" name="codigo_sucursal" maxlength="20" required
                                placeholder="Ej. SUC-001"
                                class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                        </div>

                        <div>
                            <label for="cliente_id" class="block text-sm font-medium text-slate-700 mb-1">
                                Cliente / Empresa
                            </label>
                            <select id="cliente_id" name="cliente_id"
                                class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                <option value="">Seleccione...</option>
                                @foreach($clientes as $cliente)
                                    <option value="{{ $cliente->id }}">{{ $cliente->razon_social ?? $cliente->nombre }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="md:col-span-2">
                            <label for="descripcion" class="block text-sm font-medium text-slate-700 mb-1">
                                Descripción / Nombre de Sucursal <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="descripcion" name="descripcion" maxlength="150" required
                                placeholder="Ej. Sede Principal - Piura"
                                class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                        </div>

                        <div class="md:col-span-2">
                            <label for="informacion_adicional" class="block text-sm font-medium text-slate-700 mb-1">
                                Información Adicional
                            </label>
                            <textarea id="informacion_adicional" name="informacion_adicional" rows="3"
                                placeholder="Notas, horarios de atención o referencias..."
                                class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400"></textarea>
                        </div>
                    </div>
                </div>
                <div class="hidden peer-checked/tab2:block space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="pais" class="block text-sm font-medium text-slate-700 mb-1">
                                País <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="pais" name="pais" maxlength="100" value="Perú" required
                                class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                        </div>

                        <div>
                            <label for="departamento" class="block text-sm font-medium text-slate-700 mb-1">
                                Departamento <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="departamento" name="departamento" maxlength="100" required
                                placeholder="Ej. Piura"
                                class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                        </div>

                        <div>
                            <label for="provincia" class="block text-sm font-medium text-slate-700 mb-1">
                                Provincia <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="provincia" name="provincia" maxlength="100" required
                                placeholder="Ej. Piura"
                                class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                        </div>

                        <div>
                            <label for="distrito" class="block text-sm font-medium text-slate-700 mb-1">
                                Distrito <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="distrito" name="distrito" maxlength="100" required
                                placeholder="Ej. Castilla"
                                class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                        </div>

                        <div class="md:col-span-2">
                            <label for="direccion_fiscal" class="block text-sm font-medium text-slate-700 mb-1">
                                Dirección Fiscal <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="direccion_fiscal" name="direccion_fiscal" maxlength="255" required
                                placeholder="Ej. Av. Grau 1234"
                                class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                        </div>

                        <div class="md:col-span-2">
                            <label for="direccion_comercial" class="block text-sm font-medium text-slate-700 mb-1">
                                Dirección Comercial
                            </label>
                            <input type="text" id="direccion_comercial" name="direccion_comercial" maxlength="255"
                                placeholder="Opcional si es distinta a la fiscal"
                                class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                        </div>
                    </div>
                </div>
                <div class="hidden peer-checked/tab3:block space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="telefono" class="block text-sm font-medium text-slate-700 mb-1">
                                Teléfono
                            </label>
                            <input type="text" id="telefono" name="telefono" maxlength="30" inputmode="tel"
                                placeholder="Ej. 073-301234 / 987654321"
                                oninput="this.value = this.value.replace(/[^0-9+\-\s()]/g, '')"
                                class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                        </div>

                        <div>
                            <label for="correo_contacto" class="block text-sm font-medium text-slate-700 mb-1">
                                Correo de Contacto
                            </label>
                            <input type="email" id="correo_contacto" name="correo_contacto" maxlength="150"
                                pattern="^[^@\s]+@[^@\s]+\.[^@\s]+$" title="Ingrese un correo válido, por ejemplo: sucursal@empresa.com"
                                placeholder="sucursal@empresa.com"
                                class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                        </div>

                        <div class="md:col-span-2">
                            <label for="direccion_web" class="block text-sm font-medium text-slate-700 mb-1">
                                Dirección Web
                            </label>
                            <input type="url" id="direccion_web" name="direccion_web" maxlength="255"
                                placeholder="https://www.empresa.com"
                                class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                        </div>

                        <div class="md:col-span-2 pt-2">
                            <label class="block text-sm font-medium text-slate-700 mb-2">Estado</label>
                            <label class="inline-flex items-center cursor-pointer gap-3 mt-1">
                                <input type="hidden" name="estado" value="INACTIVO">
                                <input type="checkbox" name="estado" value="ACTIVO" class="sr-only peer" checked>
                                <span class="text-sm font-medium text-slate-600">Inactivo</span>
                                <div class="relative w-11 h-6 bg-slate-300 rounded-full peer peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px]
                                    after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600"
                                    style="background-color: var(--active-pink);">
                                </div>
                                <span class="text-sm font-medium text-slate-800">Activo</span>
                            </label>
                        </div>
                    </div>
                </div>
                <div class="flex justify-end gap-3 mt-8 pt-4 border-t border-slate-100">
                    <button type="button"
                        onclick="document.getElementById('modalNuevaSucursal').classList.add('hidden')"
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