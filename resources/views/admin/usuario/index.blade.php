@extends('layouts.admin.app')
@section('title', 'Usuarios')
@section('js')
@endsection
@section('content')
   
    <h1 class="flex items-center gap-2 text-sm font-semibold text-slate-700 mb-4">
        <i class="fa-solid fa-user-group text-slate-600"></i>
        Usuarios
    </h1>
    <div class="bg-white rounded-3xl shadow-md p-6">
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3 mb-4">
            <button type="button" onclick="document.getElementById('panelFiltros').classList.toggle('hidden')" 
                class="inline-flex items-center gap-2 px-4 py-2 rounded-md border border-slate-200 text-slate-600 text-sm font-semibold hover:bg-slate-50" >
                <i class="fa-solid fa-filter"></i> Mostrar filtros 
            </button>
            <button type="button" onclick="document.getElementById('modalNuevoUsuario').classList.remove('hidden')"
                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2.5 sm:py-2 rounded-md text-white text-sm font-semibold shrink-0 hover:opacity-90 transition-opacity"
                style="background-color: var(--active-pink);"><i class="fa-solid fa-circle-plus"></i>Nuevo
            </button>

        </div>

        <div class="overflow-x-auto mt-4">
            <div id="panelFiltros" class="{{ request()->filled('buscar') ? '' : 'hidden' }} mt-4 p-4 rounded-xl bg-slate-50 border border-slate-100">
                    <form action="{{ url('/admin/usuario') }}" method="GET">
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
                                <a href="{{ url('/admin/usuario') }}"class="px-4 py-2 rounded-md border border-slate-200 text-slate-600 text-sm font-semibold hover:bg-white">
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
                            <th class="py-3.5 px-4 font-bold">Foto</th>
                            <th class="py-3.5 px-4 font-bold">Usuario</th>
                            <th class="py-3.5 px-4 font-bold">Documento</th>
                            <th class="py-3.5 px-4 font-bold">Teléfono</th>
                            <th class="py-3.5 px-4 font-bold">Correo electrónico</th>
                            <th class="py-3.5 px-4 font-bold">Rol</th>
                            <th class="py-3.5 px-4 font-bold">Sucursal</th>
                            <th class="py-3.5 px-4 font-bold">Estado</th>
                            <th class="py-3.5 px-4 font-bold text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($usuarios as $index => $usuario)
                            <tr class="border-b border-slate-100 hover:bg-slate-50/50 transition">
                                <td class="py-4 px-4 text-slate-600">{{ $index + 1 }}</td>
                            <td class="py-4 px-4">
                                    @if($usuario->foto)
                                        <img src="{{ asset('storage/' . $usuario->foto) }}"
                                            class="w-10 h-10 rounded-full object-cover border border-slate-200"
                                            alt="Foto del usuario">
                                    @else
                                        <div class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center">
                                            <i class="fa-solid fa-user text-indigo-600"></i>
                                        </div>
                                    @endif
                                </td>
                                <td class="py-4 px-4">
                                    <div class="flex items-center gap-3">
                                        <div>
                                            <p class="font-semibold text-slate-800">{{ $usuario->apellidos ." ".$usuario->nombre }}</p>
                                            <p class="text-xs text-slate-400">
                                                ID: {{ $usuario->id }}
                                            </p>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4 px-4 text-slate-600">{{ $usuario->numero_documento }}</td>
                                <td class="py-4 px-4 text-slate-600">{{ $usuario->celular ?? 'Sin teléfono' }}</td>
                                <td class="py-4 px-4 text-slate-600">{{ $usuario->user->email  ?? 'Sin correo' }}</td>
                                <td class="py-4 px-4 text-slate-600">{{ $usuario->rol->name ?? 'Sin rol' }}</td>
                                <td class="py-4 px-4 text-slate-600">{{ $usuario->sucursal->descripcion ?? 'Sin sucursal' }}</td>
                                <td class="py-4 px-4">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold
                                        {{ $usuario->estado === 'activo'
                                            ? 'bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-600/20'
                                            : 'bg-rose-50 text-rose-700 ring-1 ring-inset ring-rose-600/20' }}">
                                        <span class="relative flex h-2 w-2">
                                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full opacity-75
                                                {{ $usuario->estado === 'activo' ? 'bg-emerald-400' : 'bg-rose-400' }}">
                                            </span>
                                            <span class="relative inline-flex rounded-full h-2 w-2
                                                {{ $usuario->estado === 'activo' ? 'bg-emerald-500' : 'bg-rose-500' }}">
                                            </span>
                                        </span>
                                        {{ $usuario->estado === 'activo' ? 'Activo' : 'Inactivo' }}
                                    </span>
                                </td>
                                <td class="py-4 px-4">
                                    <div class="flex justify-end">
                                        <button type="button" popovertarget="popCliente{{ $usuario->id }}" style="anchor-name: --btn-cliente-{{ $usuario->id }};"
                                            class="flex items-center justify-center w-9 h-9 rounded-lg cursor-pointer text-slate-600 hover:bg-slate-100 hover:text-slate-900 transition-colors border border-slate-300 shrink-0">
                                            <i class="fa-solid fa-ellipsis-vertical text-lg"></i>
                                        </button>
                                        <div id="popCliente{{ $usuario->id }}" popover
                                            style="position-anchor: --btn-cliente-{{ $usuario->id }}; bottom: calc(anchor(top) + 8px); right: anchor(right); left: auto; top: auto;"
                                            class="m-0 p-1 w-48 bg-white rounded-lg shadow-xl border border-slate-200">
                                            <button type="button"  onclick="document.getElementById('modalVerUsuario{{ $usuario->id }}').classList.remove('hidden')"
                                                class="w-full flex items-center gap-3 px-4 py-2 text-sm text-slate-700 hover:bg-slate-100 rounded-md text-left">
                                                <i class="fa-solid fa-eye w-4 text-black"></i>
                                                Ver
                                            </button>
                                            
                                            <div id="modalVerUsuario{{ $usuario->id }}" class="hidden fixed inset-0 z-[99999] flex items-start justify-center pt-6 sm:pt-24 overflow-y-auto">
                                                <div class="absolute inset-0 bg-black/10"
                                                    onclick="document.getElementById('modalVerUsuario{{ $usuario->id }}').classList.add('hidden')">
                                                </div>
                                                <div class="relative bg-white rounded-2xl shadow-xl w-full max-w-4xl mx-3 sm:mx-4 p-4 sm:p-6 my-4 sm:my-0">
                                                    <div class="flex items-center justify-between mb-4">
                                                        <h2 class="text-xl font-semibold text-slate-800">
                                                            Detalle de Usuario: {{ $usuario->nombre }} {{ $usuario->apellidos }}
                                                        </h2>
                                                        <button type="button" onclick="document.getElementById('modalVerUsuario{{ $usuario->id }}').classList.add('hidden')"
                                                            class="text-slate-400 hover:text-slate-600 text-lg">
                                                            <i class="fa-solid fa-xmark"></i>
                                                        </button>
                                                    </div>
                                                    <input type="radio" name="tab_ver_usuario_{{ $usuario->id }}" id="tab_ver_usuario1_{{ $usuario->id }}" class="peer/tab1 hidden" checked>
                                                    <input type="radio" name="tab_ver_usuario_{{ $usuario->id }}" id="tab_ver_usuario2_{{ $usuario->id }}" class="peer/tab2 hidden">
                                                    <input type="radio" name="tab_ver_usuario_{{ $usuario->id }}" id="tab_ver_usuario3_{{ $usuario->id }}" class="peer/tab3 hidden">
                                                    <input type="radio" name="tab_ver_usuario_{{ $usuario->id }}" id="tab_ver_usuario4_{{ $usuario->id }}" class="peer/tab4 hidden">

                                                    <div class="flex border-b border-slate-200 mb-6 gap-6 overflow-x-auto">
                                                        <label for="tab_ver_usuario1_{{ $usuario->id }}" class="pb-3 text-sm font-semibold cursor-pointer transition-all whitespace-nowrap
                                                            peer-checked/tab1:text-indigo-600 peer-checked/tab1:border-b-2 peer-checked/tab1:border-indigo-600
                                                            text-slate-500 hover:text-slate-800 border-b-2 border-transparent">
                                                            <i class="fa-solid fa-user mr-2"></i>
                                                            Datos Personales
                                                        </label>
                                                        <label for="tab_ver_usuario2_{{ $usuario->id }}" class="pb-3 text-sm font-semibold cursor-pointer transition-all whitespace-nowrap
                                                            peer-checked/tab2:text-indigo-600 peer-checked/tab2:border-b-2 peer-checked/tab2:border-indigo-600
                                                            text-slate-500 hover:text-slate-800 border-b-2 border-transparent">
                                                            <i class="fa-solid fa-briefcase mr-2"></i>
                                                            Laboral y Roles
                                                        </label>
                                                        <label for="tab_ver_usuario3_{{ $usuario->id }}" class="pb-3 text-sm font-semibold cursor-pointer transition-all whitespace-nowrap
                                                            peer-checked/tab3:text-indigo-600 peer-checked/tab3:border-b-2 peer-checked/tab3:border-indigo-600
                                                            text-slate-500 hover:text-slate-800 border-b-2 border-transparent">
                                                            <i class="fa-solid fa-image mr-2"></i>
                                                            Foto y Estado
                                                        </label>
                                                        <label for="tab_ver_usuario4_{{ $usuario->id }}" class="pb-3 text-sm font-semibold cursor-pointer transition-all whitespace-nowrap
                                                            peer-checked/tab4:text-indigo-600 peer-checked/tab4:border-b-2 peer-checked/tab4:border-indigo-600
                                                            text-slate-500 hover:text-slate-800 border-b-2 border-transparent">
                                                            <i class="fa-solid fa-key mr-2"></i>
                                                            Acceso y Permisos
                                                        </label>
                                                    </div>

                                                    <div class="hidden peer-checked/tab1:block space-y-4">
                                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                            <div>
                                                                <span class="block text-xs font-medium text-slate-400 mb-1">Tipo Doc. Identidad</span>
                                                                <div class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700">
                                                                    {{ $usuario->tipoDocumento->nombre ?? ($tipoDocumentos->firstWhere('id', $usuario->tipo_documento_id)->nombre ?? '-') }}
                                                                </div>
                                                            </div>
                                                            <div>
                                                                <span class="block text-xs font-medium text-slate-400 mb-1">Número de Documento</span>
                                                                <div class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700">
                                                                    {{ $usuario->numero_documento ?: '-' }}
                                                                </div>
                                                            </div>

                                                            <div>
                                                                <span class="block text-xs font-medium text-slate-400 mb-1">Nombres</span>
                                                                <div class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700">
                                                                    {{ $usuario->nombre ?: '-' }}
                                                                </div>
                                                            </div>

                                                            <div>
                                                                <span class="block text-xs font-medium text-slate-400 mb-1">Apellidos</span>
                                                                <div class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700">
                                                                    {{ $usuario->apellidos ?: '-' }}
                                                                </div>
                                                            </div>

                                                            <div>
                                                                <span class="block text-xs font-medium text-slate-400 mb-1">Fecha de Nacimiento</span>
                                                                <div class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700">
                                                                    {{ $usuario->fecha_nacimiento ? \Carbon\Carbon::parse($usuario->fecha_nacimiento)->format('d/m/Y') : '-' }}
                                                                </div>
                                                            </div>

                                                            <div>
                                                                <span class="block text-xs font-medium text-slate-400 mb-1">Celular</span>
                                                                <div class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700">
                                                                    {{ $usuario->celular ?: '-' }}
                                                                </div>
                                                            </div>

                                                            <div class="md:col-span-2">
                                                                <span class="block text-xs font-medium text-slate-400 mb-1">Correo Personal</span>
                                                                <div class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700">
                                                                    {{ $usuario->correo_personal ?: '-' }}
                                                                </div>
                                                            </div>

                                                            <div class="md:col-span-2">
                                                                <span class="block text-xs font-medium text-slate-400 mb-1">Dirección Completa</span>
                                                                <div class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700">
                                                                    {{ $usuario->direccion ?: '-' }}
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="hidden peer-checked/tab2:block space-y-4">
                                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                            <div>
                                                                <span class="block text-xs font-medium text-slate-400 mb-1">Sucursal</span>
                                                                <div class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700">
                                                                    {{ $usuario->sucursal->descripcion ?? ($sucursales->firstWhere('id', $usuario->sucursal_id)->descripcion ?? '-') }}
                                                                </div>
                                                            </div>

                                                            <div>
                                                                <span class="block text-xs font-medium text-slate-400 mb-1">Rol</span>
                                                                <div class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700">
                                                                    {{ $usuario->rol->name ?? ($roles->firstWhere('id', $usuario->rol_id)->name ?? '-') }}
                                                                </div>
                                                            </div>

                                                            <div>
                                                                <span class="block text-xs font-medium text-slate-400 mb-1">Fecha de Contratación</span>
                                                                <div class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700">
                                                                    {{ $usuario->fecha_contratacion ? \Carbon\Carbon::parse($usuario->fecha_contratacion)->format('d/m/Y') : '-' }}
                                                                </div>
                                                            </div>

                                                            <div>
                                                                <span class="block text-xs font-medium text-slate-400 mb-1">Fecha de Vencimiento de Contrato</span>
                                                                <div class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700">
                                                                    {{ $usuario->fecha_vencimiento_contrato ? \Carbon\Carbon::parse($usuario->fecha_vencimiento_contrato)->format('d/m/Y') : '-' }}
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="hidden peer-checked/tab3:block space-y-4">
                                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-start">
                                                            <div>
                                                                <span class="block text-sm font-medium text-slate-700 mb-1">Foto</span>
                                                                <div class="flex flex-col items-center justify-center w-36 h-44 border-2 border-dashed border-slate-300 rounded-lg bg-slate-50 overflow-hidden">
                                                                    @if($usuario->foto)
                                                                        <img src="{{ asset('storage/' . $usuario->foto) }}" alt="Foto de {{ $usuario->nombre }}" class="w-full h-full object-cover">
                                                                    @else
                                                                        <span class="text-xs text-slate-400">Sin foto</span>
                                                                    @endif
                                                                </div>
                                                            </div>

                                                            <div>
                                                                <span class="block text-sm font-medium text-slate-700 mb-2">Estado</span>
                                                                @if($usuario->estado === 'activo')
                                                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700">
                                                                        Activo
                                                                    </span>
                                                                @else
                                                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-rose-100 text-rose-700">
                                                                        Inactivo
                                                                    </span>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="hidden peer-checked/tab4:block space-y-4">
                                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                            <div>
                                                                <span class="block text-xs font-medium text-slate-400 mb-1">Usuario</span>
                                                                <div class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700">
                                                                    {{ $usuario->usuario ?: '-' }}
                                                                </div>
                                                            </div>

                                                            <div>
                                                                <span class="block text-xs font-medium text-slate-400 mb-1">Correo de acceso</span>
                                                                <div class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700">
                                                                    {{ $usuario->email ?? ($usuario->user->email ?? '-') }}
                                                                </div>
                                                            </div>
                                                        </div>

                                                        @php
                                                            $permisosUsuarioVer = $usuario?->user?->getAllPermissions()?->pluck('id')->toArray() ?? [];
                                                        @endphp

                                                        <div class="mt-6">
                                                            <h3 class="text-sm font-semibold text-slate-800 mb-3">Permisos Módulos</h3>
                                                            <div class="max-h-[300px] overflow-y-auto pr-2 border border-slate-200 rounded-lg bg-white p-3 space-y-3">
                                                                @foreach ($permisos as $modulo => $grupoPermisos)
                                                                    @php
                                                                        $idsModulo = $grupoPermisos->pluck('id')->toArray();
                                                                        $todosMarcados = !empty($idsModulo)
                                                                            && count(array_intersect($idsModulo, $permisosUsuarioVer)) === count($idsModulo);
                                                                    @endphp
                                                                    <div class="space-y-1 permission-group">
                                                                        <div class="flex items-center gap-2 py-1.5 px-2 rounded-md">
                                                                            <button type="button" onclick="toggleSubpermisos(this)" class="p-1 focus:outline-none cursor-pointer">
                                                                                <svg class="w-3.5 h-3.5 text-slate-500 transform transition-transform duration-200 rotate-90" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                                                                </svg>
                                                                            </button>
                                                                            <label class="flex items-center gap-2 select-none">
                                                                                <input type="checkbox" disabled
                                                                                    class="w-4 h-4 text-indigo-600 border-slate-300 rounded opacity-80"
                                                                                    @checked($todosMarcados)>
                                                                                <span class="text-xs font-bold text-slate-700">
                                                                                    {{ $modulo }}
                                                                                </span>
                                                                            </label>
                                                                        </div>
                                                                        <div class="pl-6 space-y-1 border-l border-slate-100 ml-3 subpermisos-container">
                                                                            @foreach ($grupoPermisos as $permiso)
                                                                                <label class="flex items-center gap-2.5 py-1 px-2 rounded-md select-none">
                                                                                    <input type="checkbox" disabled
                                                                                        class="w-4 h-4 text-indigo-600 border-slate-300 rounded opacity-80"
                                                                                        @checked(in_array($permiso->id, $permisosUsuarioVer))>
                                                                                    <span class="text-xs text-slate-600">{{ $permiso->name }}</span>
                                                                                </label>
                                                                            @endforeach
                                                                        </div>
                                                                    </div>
                                                                @endforeach
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="flex justify-end gap-3 mt-8 pt-4 border-t border-slate-100">
                                                        <button type="button" onclick="document.getElementById('modalVerUsuario{{ $usuario->id }}').classList.add('hidden')"
                                                            class="px-5 py-2 rounded-md border border-slate-300 text-slate-700 text-sm font-medium hover:bg-slate-50">
                                                            Cerrar
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>

                                            <button type="button"  onclick="document.getElementById('modalEditarUsuario{{ $usuario->id }}').classList.remove('hidden')"
                                                class="w-full flex items-center gap-3 px-4 py-2 text-sm text-slate-700 hover:bg-slate-100 rounded-md text-left">
                                                <i class="fa-solid fa-pen-to-square w-4 text-black"></i>
                                                Editar
                                            </button>

                                            <div id="modalEditarUsuario{{ $usuario->id }}" class="hidden fixed inset-0 z-[99999] flex items-start justify-center pt-6 sm:pt-24 overflow-y-auto">
                                                <div class="absolute inset-0 bg-black/10"
                                                    onclick="document.getElementById('modalEditarUsuario{{ $usuario->id }}').classList.add('hidden')">
                                                </div>
                                                <div class="relative bg-white rounded-2xl shadow-xl w-full max-w-4xl mx-3 sm:mx-4 p-4 sm:p-6 my-4 sm:my-0">
                                                    <div class="flex items-center justify-between mb-4">
                                                        <h2 class="text-xl font-semibold text-slate-800">
                                                            Editar Usuario: {{ $usuario->nombre }} {{ $usuario->apellidos }}
                                                        </h2>
                                                        <button type="button" onclick="document.getElementById('modalEditarUsuario{{ $usuario->id }}').classList.add('hidden')"
                                                            class="text-slate-400 hover:text-slate-600 text-lg">
                                                            <i class="fa-solid fa-xmark"></i>
                                                        </button>
                                                    </div>
                                                    <form action="{{ route('admin.usuario.update', $usuario->id) }}" method="POST" enctype="multipart/form-data">
                                                        @csrf
                                                        @method('PUT')
                                                        <!-- INPUTS OCULTOS (RADIOS) ÚNICOS POR USUARIO -->
                                                        <input type="radio" name="tab_edit_usuario_{{ $usuario->id }}" id="tab_edit_usuario1_{{ $usuario->id }}" class="peer/tab1 hidden" checked>
                                                        <input type="radio" name="tab_edit_usuario_{{ $usuario->id }}" id="tab_edit_usuario2_{{ $usuario->id }}" class="peer/tab2 hidden">
                                                        <input type="radio" name="tab_edit_usuario_{{ $usuario->id }}" id="tab_edit_usuario3_{{ $usuario->id }}" class="peer/tab3 hidden">
                                                        <input type="radio" name="tab_edit_usuario_{{ $usuario->id }}" id="tab_edit_usuario4_{{ $usuario->id }}" class="peer/tab4 hidden">

                                                        <!-- BOTONES / PESTAÑAS (TABS VISUALES) -->
                                                        <div class="flex border-b border-slate-200 mb-6 gap-6 overflow-x-auto">
                                                            <label for="tab_edit_usuario1_{{ $usuario->id }}" class="pb-3 text-sm font-semibold cursor-pointer transition-all whitespace-nowrap
                                                                peer-checked/tab1:text-indigo-600 peer-checked/tab1:border-b-2 peer-checked/tab1:border-indigo-600
                                                                text-slate-500 hover:text-slate-800 border-b-2 border-transparent">
                                                                <i class="fa-solid fa-user mr-2"></i>
                                                                Datos Personales
                                                            </label>
                                                            <label for="tab_edit_usuario2_{{ $usuario->id }}" class="pb-3 text-sm font-semibold cursor-pointer transition-all whitespace-nowrap
                                                                peer-checked/tab2:text-indigo-600 peer-checked/tab2:border-b-2 peer-checked/tab2:border-indigo-600
                                                                text-slate-500 hover:text-slate-800 border-b-2 border-transparent">
                                                                <i class="fa-solid fa-briefcase mr-2"></i>
                                                                Laboral y Roles
                                                            </label>
                                                            <label for="tab_edit_usuario3_{{ $usuario->id }}" class="pb-3 text-sm font-semibold cursor-pointer transition-all whitespace-nowrap
                                                                peer-checked/tab3:text-indigo-600 peer-checked/tab3:border-b-2 peer-checked/tab3:border-indigo-600
                                                                text-slate-500 hover:text-slate-800 border-b-2 border-transparent">
                                                                <i class="fa-solid fa-image mr-2"></i>
                                                                Foto y Estado
                                                            </label>
                                                            <label for="tab_edit_usuario4_{{ $usuario->id }}" class="pb-3 text-sm font-semibold cursor-pointer transition-all whitespace-nowrap
                                                                peer-checked/tab4:text-indigo-600 peer-checked/tab4:border-b-2 peer-checked/tab4:border-indigo-600
                                                                text-slate-500 hover:text-slate-800 border-b-2 border-transparent">
                                                                <i class="fa-solid fa-key mr-2"></i>
                                                                Acceso y Permisos
                                                            </label>
                                                        </div>

                                                        <!-- 1. PESTAÑA: DATOS PERSONALES -->
                                                        <div class="hidden peer-checked/tab1:block space-y-4">
                                                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                                <div>
                                                                    <label for="tipo_documento_id_{{ $usuario->id }}" class="block text-sm font-medium text-slate-700 mb-1">
                                                                        Tipo Doc. Identidad <span class="text-red-500">*</span>
                                                                    </label>
                                                                    <select id="tipo_documento_id_{{ $usuario->id }}" name="tipo_documento_id" required
                                                                        class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                                                        <option value="">Seleccione...</option>
                                                                        @foreach($tipoDocumentos as $td)
                                                                            <option value="{{ $td->id }}" @selected(old('tipo_documento_id', $usuario->tipo_documento_id) == $td->id)>
                                                                                {{ $td->nombre }}
                                                                            </option>
                                                                        @endforeach
                                                                    </select>
                                                                </div>

                                                                <div>
                                                                    <label for="numero_documento_{{ $usuario->id }}" class="block text-sm font-medium text-slate-700 mb-1">
                                                                        Número de Documento <span class="text-red-500">*</span>
                                                                    </label>
                                                                    <input type="text" id="numero_documento_{{ $usuario->id }}" name="numero_documento" maxlength="20" required
                                                                        value="{{ old('numero_documento', $usuario->numero_documento) }}"
                                                                        class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                                                </div>

                                                                <div>
                                                                    <label for="nombre_{{ $usuario->id }}" class="block text-sm font-medium text-slate-700 mb-1">
                                                                        Nombres <span class="text-red-500">*</span>
                                                                    </label>
                                                                    <input type="text" id="nombre_{{ $usuario->id }}" name="nombre" maxlength="100" required
                                                                        value="{{ old('nombre', $usuario->nombre) }}"
                                                                        class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                                                </div>

                                                                <div>
                                                                    <label for="apellidos_{{ $usuario->id }}" class="block text-sm font-medium text-slate-700 mb-1">
                                                                        Apellidos <span class="text-red-500">*</span>
                                                                    </label>
                                                                    <input type="text" id="apellidos_{{ $usuario->id }}" name="apellidos" maxlength="150" required
                                                                        value="{{ old('apellidos', $usuario->apellidos) }}"
                                                                        class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                                                </div>

                                                                <div>
                                                                    <label for="fecha_nacimiento_{{ $usuario->id }}" class="block text-sm font-medium text-slate-700 mb-1">
                                                                        Fecha de Nacimiento
                                                                    </label>
                                                                    <input type="date" id="fecha_nacimiento_{{ $usuario->id }}" name="fecha_nacimiento"
                                                                        value="{{ old('fecha_nacimiento', optional($usuario->fecha_nacimiento)->format('Y-m-d') ?? $usuario->fecha_nacimiento) }}"
                                                                        class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                                                </div>

                                                                <div>
                                                                    <label for="celular_{{ $usuario->id }}" class="block text-sm font-medium text-slate-700 mb-1">
                                                                        Celular
                                                                    </label>
                                                                    <input type="text" id="celular_{{ $usuario->id }}" name="celular" maxlength="20" inputmode="numeric"
                                                                        value="{{ old('celular', $usuario->celular) }}"
                                                                        class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400"
                                                                        placeholder="Ingrese número de celular" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                                                                </div>

                                                                <div class="md:col-span-2">
                                                                    <label for="correo_personal_{{ $usuario->id }}" class="block text-sm font-medium text-slate-700 mb-1">
                                                                        Correo Personal
                                                                    </label>
                                                                    <input type="email" id="correo_personal_{{ $usuario->id }}" name="correo_personal" maxlength="150"
                                                                        pattern="^[^@\s]+@[^@\s]+\.[^@\s]+$" title="Ingrese un correo válido, por ejemplo: ejemplo@correo.com"
                                                                        value="{{ old('correo_personal', $usuario->correo_personal) }}"
                                                                        class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                                                </div>

                                                                <div class="md:col-span-2">
                                                                    <label for="direccion_{{ $usuario->id }}" class="block text-sm font-medium text-slate-700 mb-1">
                                                                        Dirección Completa
                                                                    </label>
                                                                    <input type="text" id="direccion_{{ $usuario->id }}" name="direccion" maxlength="255" placeholder="Ej. Jr. Los Pinos 456"
                                                                        value="{{ old('direccion', $usuario->direccion) }}"
                                                                        class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <!-- 2. PESTAÑA: LABORAL Y ROLES -->
                                                        <div class="hidden peer-checked/tab2:block space-y-4">
                                                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                                <div>
                                                                    <label for="sucursal_id_{{ $usuario->id }}" class="block text-sm font-medium text-slate-700 mb-1">
                                                                        Sucursal <span class="text-red-500">*</span>
                                                                    </label>
                                                                    <select id="sucursal_id_{{ $usuario->id }}" name="sucursal_id" required
                                                                        class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                                                        <option value="">Seleccione...</option>
                                                                        @foreach($sucursales as $sucursal)
                                                                            <option value="{{ $sucursal->id }}" @selected(old('sucursal_id', $usuario->sucursal_id) == $sucursal->id)>
                                                                                {{ $sucursal->descripcion }}
                                                                            </option>
                                                                        @endforeach
                                                                    </select>
                                                                </div>

                                                                <div>
                                                                    <label for="rol_id_{{ $usuario->id }}" class="block text-sm font-medium text-slate-700 mb-1">
                                                                        Rol <span class="text-red-500">*</span>
                                                                    </label>
                                                                    <select id="rol_id_{{ $usuario->id }}" name="rol_id" required
                                                                        class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                                                        <option value="">Seleccione...</option>
                                                                        @foreach($roles as $rol)
                                                                            <option value="{{ $rol->id }}" @selected(old('rol_id', $usuario->rol_id) == $rol->id)>
                                                                                {{ $rol->name }}
                                                                            </option>
                                                                        @endforeach
                                                                    </select>
                                                                </div>

                                                                <div>
                                                                    <label for="fecha_contratacion_{{ $usuario->id }}" class="block text-sm font-medium text-slate-700 mb-1">
                                                                        Fecha de Contratación
                                                                    </label>
                                                                    <input type="date" id="fecha_contratacion_{{ $usuario->id }}" name="fecha_contratacion"
                                                                        value="{{ old('fecha_contratacion', optional($usuario->fecha_contratacion)->format('Y-m-d') ?? $usuario->fecha_contratacion) }}"
                                                                        class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                                                </div>

                                                                <div>
                                                                    <label for="fecha_vencimiento_contrato_{{ $usuario->id }}" class="block text-sm font-medium text-slate-700 mb-1">
                                                                        Fecha de Vencimiento de Contrato
                                                                    </label>
                                                                    <input type="date" id="fecha_vencimiento_contrato_{{ $usuario->id }}" name="fecha_vencimiento_contrato"
                                                                        value="{{ old('fecha_vencimiento_contrato', optional($usuario->fecha_vencimiento_contrato)->format('Y-m-d') ?? $usuario->fecha_vencimiento_contrato) }}"
                                                                        class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <!-- 3. PESTAÑA: FOTO Y ESTADO -->
                                                        <div class="hidden peer-checked/tab3:block space-y-4">
                                                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-start">
                                                                <div>
                                                                    <label class="block text-sm font-medium text-slate-700 mb-1">Foto</label>
                                                                    <label for="foto_edit_{{ $usuario->id }}" class="flex flex-col items-center justify-center w-36 h-44 border-2 border-dashed border-slate-300 rounded-lg cursor-pointer bg-slate-50 hover:bg-slate-100 transition-all overflow-hidden relative">
                                                                        <div id="preview-container-{{ $usuario->id }}"
                                                                            class="flex flex-col items-center justify-center w-full h-full text-slate-400">
                                                                            @if($usuario->foto)
                                                                                <img src="{{ asset('storage/' . $usuario->foto) }}" alt="Foto de {{ $usuario->nombre }}" class="w-full h-full object-cover">
                                                                            @else
                                                                                <span class="text-4xl font-light text-slate-300">+</span>
                                                                            @endif
                                                                        </div>

                                                                        <button type="button" id="quitar-foto-{{ $usuario->id }}" onclick="quitarFotoEdit(event, {{ $usuario->id }})"
                                                                            class="{{ $usuario->foto ? 'flex' : 'hidden' }} absolute top-1 right-1 w-6 h-6 bg-red-500 text-white rounded-full items-center justify-center text-sm font-bold hover:bg-red-600 z-10">
                                                                            x
                                                                        </button>
                                                                        <input type="hidden" name="eliminar_foto" id="eliminar_foto_{{ $usuario->id }}" value="0">
                                                                        <input type="file" id="foto_edit_{{ $usuario->id }}" name="foto" accept="image/*" class="hidden" onchange="mostrarFotoEdit(this, {{ $usuario->id }})">
                                                                    </label>
                                                                </div>
                                                                
                                                                <div>
                                                                    <label class="block text-sm font-medium text-slate-700 mb-2">Estado</label>
                                                                    <label class="inline-flex items-center cursor-pointer gap-3 mt-1">
                                                                        <input type="hidden" name="estado" value="inactivo">
                                                                        <input type="checkbox" name="estado" value="activo" class="sr-only peer"
                                                                            @checked(old('estado', $usuario->estado) === 'activo')>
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

                                                        <!-- 4. PESTAÑA: ACCESO Y PERMISOS -->
                                                        <div class="hidden peer-checked/tab4:block space-y-4">
                                                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                                <div>
                                                                    <label for="usuario_{{ $usuario->id }}" class="block text-sm font-medium text-slate-700 mb-1">
                                                                        Usuario <span class="text-red-500">*</span>
                                                                    </label>
                                                                    <input type="text" id="usuario_{{ $usuario->id }}" name="usuario" maxlength="50" required
                                                                        value="{{ old('usuario', $usuario->usuario) }}"
                                                                        class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                                                </div>
                                                            
                                                                <div>
                                                                    <label for="email_{{ $usuario->id }}" class="block text-sm font-medium text-slate-700 mb-1">
                                                                        Correo de acceso <span class="text-red-500">*</span>
                                                                    </label>
                                                                    <input type="email" id="email_{{ $usuario->id }}" name="email" maxlength="255" required
                                                                        value="{{ old('email', $usuario->user->email) }}"
                                                                        class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                                                </div>
                                                                
                                                                <div>
                                                                    <label for="password_{{ $usuario->id }}" class="block text-sm font-medium text-slate-700 mb-1">
                                                                        Nueva Contraseña <span class="text-xs text-slate-400">(Opcional)</span>
                                                                    </label>
                                                                    <input type="password" id="password_{{ $usuario->user->id }}" name="password" maxlength="100"
                                                                        placeholder="Dejar en blanco para mantener actual"
                                                                        class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                                                </div>
                                                                <div>
                                                                    <label for="password_confirmation_{{ $usuario->id }}" class="block text-sm font-medium text-slate-700 mb-1">
                                                                        Confirmar Nueva Contraseña
                                                                    </label>
                                                                    <input type="password" id="password_confirmation_{{ $usuario->id }}" name="password_confirmation"
                                                                        minlength="8" maxlength="100"
                                                                        class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                                                </div>
                                                            </div>

                                                            @php
                                                                $permisosUsuario = old(
                                                                    'permisos',
                                                                    $usuario?->user?->getAllPermissions()?->pluck('id')->toArray() ?? []
                                                                );
                                                            @endphp
                                                            @foreach ($permisos as $modulo => $grupoPermisos)
                                                                @php
                                                                    $idsModulo = $grupoPermisos->pluck('id')->toArray();
                                                                    $todosMarcados = !empty($idsModulo)
                                                                        && count(array_intersect($idsModulo, $permisosUsuario)) === count($idsModulo);
                                                                @endphp
                                                                <div class="mt-6">
                                                                    <h3 class="text-sm font-semibold text-slate-800 mb-3">Permisos Módulos</h3>
                                                                    <div class="max-h-[300px] overflow-y-auto pr-2 border border-slate-200 rounded-lg bg-white p-3 space-y-3">
                                                                        @foreach ($permisos as $modulo => $grupoPermisos)
                                                                            @php
                                                                                $todosMarcados = $grupoPermisos->pluck('id')->diff($permisosUsuario)->isEmpty();
                                                                            @endphp
                                                                            <div class="space-y-1 permission-group">
                                                                                <div class="flex items-center gap-2 py-1.5 px-2 hover:bg-slate-50 rounded-md transition-colors">
                                                                                    <button type="button" onclick="toggleSubpermisos(this)" class="p-1 focus:outline-none cursor-pointer">
                                                                                        <svg class="w-3.5 h-3.5 text-slate-500 transform transition-transform duration-200 rotate-90" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                                                                        </svg>
                                                                                    </button>
                                                                                    <label class="flex items-center gap-2 cursor-pointer select-none">
                                                                                        <input type="checkbox" class="modulo-checkbox w-4 h-4 text-indigo-600 border-slate-300 rounded focus:ring-indigo-500"
                                                                                            onchange="togglePermisosModulo(this)" @checked($todosMarcados)>
                                                                                        <span class="text-xs font-bold text-slate-700">
                                                                                            {{ $modulo }}
                                                                                        </span>
                                                                                    </label>
                                                                                </div>
                                                                                <div class="pl-6 space-y-1 border-l border-slate-100 ml-3 subpermisos-container">
                                                                                    @foreach ($grupoPermisos as $permiso)
                                                                                        <label class="flex items-center gap-2.5 py-1 px-2 hover:bg-slate-50 rounded-md cursor-pointer transition-colors">
                                                                                            <input type="checkbox" name="permisos[]" value="{{ $permiso->id }}"
                                                                                                class="permiso-checkbox w-4 h-4 text-indigo-600 border-slate-300 rounded focus:ring-indigo-500" 
                                                                                                onchange="actualizarModulo(this)"
                                                                                                @checked(in_array($permiso->id, $permisosUsuario))>
                                                                                            <span class="text-xs text-slate-600">{{ $permiso->name }}</span>
                                                                                        </label>
                                                                                    @endforeach
                                                                                </div>
                                                                            </div>
                                                                        @endforeach
                                                                    </div>
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                        <div class="flex justify-end gap-3 mt-8 pt-4 border-t border-slate-100">
                                                            <button type="button" onclick="document.getElementById('modalEditarUsuario{{ $usuario->id }}').classList.add('hidden')"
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

                                            <button type="button" popovertarget="popUsuario{{ $usuario->id }}" popovertargetaction="hide"
                                                onclick="confirmarEliminar('{{ route('admin.usuario.destroy', $usuario->id) }}')"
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
                                    No hay usuarios registrados.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>


    <div id="modalNuevoUsuario" class="hidden fixed inset-0 z-[99999] flex items-start justify-center pt-6 sm:pt-24 overflow-y-auto">
        <div class="absolute inset-0 bg-black/10"
            onclick="document.getElementById('modalNuevoUsuario').classList.add('hidden')">
        </div>
        <div class="relative bg-white rounded-2xl shadow-xl w-full max-w-4xl mx-3 sm:mx-4 p-4 sm:p-6 my-4 sm:my-0">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-semibold text-slate-800">
                    Nuevo Usuario
                </h2>
                <button type="button" onclick="document.getElementById('modalNuevoUsuario').classList.add('hidden')"
                    class="text-slate-400 hover:text-slate-600 text-lg">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <form action="{{ route('admin.usuario.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="radio" name="tab_group" id="tab_usuario1" class="peer/tab1 hidden" checked>
                <input type="radio" name="tab_group" id="tab_usuario2" class="peer/tab2 hidden">
                <input type="radio" name="tab_group" id="tab_usuario3" class="peer/tab3 hidden">
                <input type="radio" name="tab_group" id="tab_usuario4" class="peer/tab4 hidden">
                <div class="flex border-b border-slate-200 mb-6 gap-6 overflow-x-auto">
                    <label for="tab_usuario1" class="pb-3 text-sm font-semibold cursor-pointer transition-all whitespace-nowrap
                        peer-checked/tab1:text-indigo-600 peer-checked/tab1:border-b-2 peer-checked/tab1:border-indigo-600
                        text-slate-500 hover:text-slate-800 border-b-2 border-transparent">
                        <i class="fa-solid fa-user mr-2"></i>
                        Datos Personales
                    </label>
                    <label for="tab_usuario2" class="pb-3 text-sm font-semibold cursor-pointer transition-all whitespace-nowrap
                        peer-checked/tab2:text-indigo-600 peer-checked/tab2:border-b-2 peer-checked/tab2:border-indigo-600
                        text-slate-500 hover:text-slate-800 border-b-2 border-transparent">
                        <i class="fa-solid fa-briefcase mr-2"></i>
                        Laboral y Roles
                    </label>
                    <label for="tab_usuario3" class="pb-3 text-sm font-semibold cursor-pointer transition-all whitespace-nowrap
                        peer-checked/tab3:text-indigo-600 peer-checked/tab3:border-b-2 peer-checked/tab3:border-indigo-600
                        text-slate-500 hover:text-slate-800 border-b-2 border-transparent">
                        <i class="fa-solid fa-image mr-2"></i>
                        Foto y Estado
                    </label>
                    <label for="tab_usuario4" class="pb-3 text-sm font-semibold cursor-pointer transition-all whitespace-nowrap
                        peer-checked/tab4:text-indigo-600 peer-checked/tab4:border-b-2 peer-checked/tab4:border-indigo-600
                        text-slate-500 hover:text-slate-800 border-b-2 border-transparent">
                        <i class="fa-solid fa-key mr-2"></i>
                        Acceso y Permisos
                    </label>
                </div>
                <div class="hidden peer-checked/tab1:block space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="tipo_documento_id" class="block text-sm font-medium text-slate-700 mb-1">
                                Tipo Doc. Identidad <span class="text-red-500">*</span>
                            </label>
                            <select id="tipo_documento_id" name="tipo_documento_id" required
                                class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                <option value="">Seleccione...</option>
                                @foreach($tipoDocumentos as $td)
                                    <option value="{{ $td->id }}">{{ $td->nombre }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="numero_documento" class="block text-sm font-medium text-slate-700 mb-1">
                                Número de Documento <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="numero_documento" name="numero_documento" maxlength="20" required
                                class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                        </div>

                        <div>
                            <label for="nombre" class="block text-sm font-medium text-slate-700 mb-1">
                                Nombres <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="nombre" name="nombre" maxlength="100" required
                                class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                        </div>

                        <div>
                            <label for="apellidos" class="block text-sm font-medium text-slate-700 mb-1">
                                Apellidos <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="apellidos" name="apellidos" maxlength="150" required
                                class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                        </div>

                        <div>
                            <label for="fecha_nacimiento" class="block text-sm font-medium text-slate-700 mb-1">
                                Fecha de Nacimiento
                            </label>
                            <input type="date" id="fecha_nacimiento" name="fecha_nacimiento"
                                class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                        </div>

                        <div>
                            <label for="celular" class="block text-sm font-medium text-slate-700 mb-1">
                                Celular
                            </label>
                            <input type="text" id="celular" name="celular" maxlength="20" inputmode="numeric"
                                class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400"
                                placeholder="Ingrese número de celular" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                        </div>

                        <div  class="md:col-span-2">
                            <label for="correo_personal" class="block text-sm font-medium text-slate-700 mb-1">
                                Correo Personal
                            </label>
                            <input type="email" id="correo_personal" name="correo_personal" maxlength="150"
                                pattern="^[^@\s]+@[^@\s]+\.[^@\s]+$" title="Ingrese un correo válido, por ejemplo: ejemplo@correo.com"
                                class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                        </div>

                        
                        <div class="md:col-span-2">
                            <label for="direccion" class="block text-sm font-medium text-slate-700 mb-1">
                                Dirección Completa
                            </label>
                            <input type="text" id="direccion" name="direccion" maxlength="255" placeholder="Ej. Jr. Los Pinos 456"
                                class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                        </div>
                    </div>
                </div>
                <div class="hidden peer-checked/tab2:block space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="sucursal_id" class="block text-sm font-medium text-slate-700 mb-1">
                                Sucursal <span class="text-red-500">*</span>
                            </label>
                            <select id="sucursal_id" name="sucursal_id" required
                                class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                <option value="">Seleccione...</option>
                                @foreach($sucursales as $sucursal)
                                    <option value="{{ $sucursal->id }}">{{ $sucursal->descripcion }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="rol_id" class="block text-sm font-medium text-slate-700 mb-1">
                                Rol <span class="text-red-500">*</span>
                            </label>
                            <select id="rol_id" name="rol_id" required
                                class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                <option value="">Seleccione...</option>
                                @foreach($roles as $rol)
                                    <option value="{{ $rol->id }}">{{ $rol->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="fecha_contratacion" class="block text-sm font-medium text-slate-700 mb-1">
                                Fecha de Contratación
                            </label>
                            <input type="date" id="fecha_contratacion" name="fecha_contratacion"
                                class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                        </div>

                        <div>
                            <label for="fecha_vencimiento_contrato" class="block text-sm font-medium text-slate-700 mb-1">
                                Fecha de Vencimiento de Contrato
                            </label>
                            <input type="date" id="fecha_vencimiento_contrato" name="fecha_vencimiento_contrato"
                                class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                        </div>
                    </div>
                </div>
                <div class="hidden peer-checked/tab3:block space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-start">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Foto</label>
                            <label for="foto" class="flex flex-col items-center justify-center w-36 h-44 border-2 border-dashed border-slate-300 rounded-lg cursor-pointer bg-slate-50 hover:bg-slate-100 transition-all overflow-hidden relative">
                                <div id="preview-container"
                                    class="flex flex-col items-center justify-center w-full h-full text-slate-400">
                                    <span class="text-4xl font-light text-slate-300">+</span>
                                </div>

                                <button type="button" id="quitar-foto" onclick="quitarFoto(event)"
                                    class="hidden absolute top-1 right-1 w-6 h-6 bg-red-500 text-white rounded-full items-center justify-center text-sm font-bold hover:bg-red-600 z-10">
                                    x
                                </button>
                                <input type="file" id="foto" name="foto" accept="image/*" class="hidden" onchange="mostrarFoto(this)">
                            </label>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Estado</label>
                            <label class="inline-flex items-center cursor-pointer gap-3 mt-1">
                                <input type="hidden" name="estado" value="inactivo">
                                <input type="checkbox" name="estado" value="activo" class="sr-only peer" checked>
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
                <div class="hidden peer-checked/tab4:block space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="usuario" class="block text-sm font-medium text-slate-700 mb-1">
                                Usuario <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="usuario" name="usuario" maxlength="50" required
                                placeholder="Ej. jperez"
                                class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                        </div>
                       
                        <div>
                            <label for="email" class="block text-sm font-medium text-slate-700 mb-1">
                                Correo de acceso <span class="text-red-500">*</span>
                            </label>
                            <input type="email" id="email" name="email" maxlength="255" required
                                placeholder="ejemplo@correo.com"
                                class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                        </div>
                        
                        <div>
                            <label for="password" class="block text-sm font-medium text-slate-700 mb-1">
                                Contraseña <span class="text-red-500">*</span>
                            </label>
                            <input type="password" id="password" name="password" maxlength="100" required
                                class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                        </div>
                        <div>
                            <label for="password_confirmation" class="block text-sm font-medium text-slate-700 mb-1">
                                Confirmar Contraseña <span class="text-red-500">*</span>
                            </label>
                            <input type="password" id="password_confirmation" name="password_confirmation"
                                minlength="8" maxlength="100" required
                                class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700">
                        </div>
                    </div>

                    <div class="mt-6">
                        <h3 class="text-sm font-semibold text-slate-800 mb-3">Permisos Módulos</h3>
                        <div class="max-h-[300px] overflow-y-auto pr-2 border border-slate-200 rounded-lg bg-white p-3 space-y-3">
                            @foreach ($permisos as $modulo => $grupoPermisos)
                                <div class="space-y-1 permission-group">
                                    <div class="flex items-center gap-2 py-1.5 px-2 hover:bg-slate-50 rounded-md transition-colors">
                                        <button type="button" onclick="toggleSubpermisos(this)" class="p-1 focus:outline-none cursor-pointer">
                                            <svg class="w-3.5 h-3.5 text-slate-500 transform transition-transform duration-200 rotate-90" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                            </svg>
                                        </button>
                                        <label class="flex items-center gap-2 cursor-pointer select-none">
                                            <input type="checkbox" class="modulo-checkbox w-4 h-4 text-indigo-600 border-slate-300 rounded focus:ring-indigo-500"
                                                onchange="togglePermisosModulo(this)">
                                            <span class="text-xs font-bold text-slate-700">
                                                {{ $modulo }}
                                            </span>
                                        </label>
                                    </div>
                                    <div class="pl-6 space-y-1 border-l border-slate-100 ml-3 subpermisos-container">
                                        @foreach ($grupoPermisos as $permiso)
                                            <label class="flex items-center gap-2.5 py-1 px-2 hover:bg-slate-50 rounded-md cursor-pointer transition-colors">
                                                <input type="checkbox" name="permisos[]" value="{{ $permiso->id }}" class="permiso-checkbox w-4 h-4 text-indigo-600 border-slate-300 rounded focus:ring-indigo-500" 
                                                    onchange="actualizarModulo(this)">
                                                <span class="text-xs text-slate-600">{{ $permiso->name }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="flex justify-end gap-3 mt-8 pt-4 border-t border-slate-100">
                    <button type="button" onclick="document.getElementById('modalNuevoUsuario').classList.add('hidden')"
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