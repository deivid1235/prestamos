@extends('layouts.admin.app')
@section('title', 'Configuración - Tipos de Documento')
@section('js')
@endsection
@section('content')

    <div class="flex items-center gap-2 text-sm mb-4">
        <a href="{{ route('configuracion.menu') }}"
        class="text-slate-400 hover:text-slate-700 flex items-center gap-1">
            <i class="fa-solid fa-house"></i>Dashboard</a>
        <span class="text-slate-400">/</span>
        <span class="text-slate-700 font-semibold flex items-center gap-1">
            <i class="fa-solid fa-gear"></i>Configuración
        </span>
    </div>
   
    <h1 class="flex items-center gap-2 text-sm font-semibold text-slate-700 mb-4">
        <i class="fa-solid fa-id-card text-slate-600"></i>
        Listado de Tipos de Documento
    </h1>

    <div class="bg-white rounded-3xl shadow-md p-6">
        <div class="flex justify-end">
            <button type="button"
                onclick="document.getElementById('modalNuevoTipoDocumento').classList.remove('hidden')"
                class="inline-flex items-center gap-2 px-4 py-2 rounded-md bg-[#0407e2] hover:bg-[#0305b8] text-white text-sm font-semibold"
                style="background-color: var(--active-pink);">
                <i class="fa-solid fa-circle-plus"></i>
                Nuevo
            </button>
        </div>
        
        <div class="overflow-x-auto mt-4 bg-white rounded-xl border border-slate-200 shadow-sm">
            <table class="w-full min-w-[700px] text-left text-sm border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-200 text-xs uppercase tracking-wider text-slate-600">
                        <th class="py-3.5 px-4 font-bold w-16">#</th>
                        <th class="py-3.5 px-4 font-bold">Nombre</th>
                        <th class="py-3.5 px-4 font-bold">Descripción</th>
                        <th class="py-3.5 px-4 font-bold">Estado</th>
                        <th class="py-3.5 px-4 font-bold text-right">Acciones</th>
                    </tr>
                </thead>
            
                <tbody class="divide-y divide-slate-100">
                    @forelse($tipoDocumentos as $index => $tipoDocumento)
                        <tr class="hover:bg-slate-50/70 transition-colors duration-150">
                            <td class="py-3.5 px-4 text-slate-500 font-medium">{{ $index + 1 }}</td>
                            <td class="py-3.5 px-4">
                                <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-amber-50 border border-amber-200/80 shadow-2xs">
                                    <span class="text-amber-500 text-xs">
                                        <i class="fa-solid fa-file-lines"></i>
                                    </span>
                                    <span class="text-xs font-semibold text-amber-900">{{ $tipoDocumento->nombre }}</span>
                                </div>
                            </td>
                            <td class="py-3.5 px-4 text-slate-700">{{ $tipoDocumento->descripcion }}</td>
                            <td class="py-3.5 px-4">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold
                                    {{ $tipoDocumento->estado ? 'bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-600/20' : 'bg-rose-50 text-rose-700 ring-1 ring-inset ring-rose-600/20' }}">
                                    <span class="w-1.5 h-1.5 rounded-full
                                        {{ $tipoDocumento->estado ? 'bg-emerald-500' : 'bg-rose-500' }}">
                                    </span>{{ $tipoDocumento->estado ? 'Activo' : 'Inactivo' }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="flex justify-end items-center gap-2">
                                    <button type="button" onclick="document.getElementById('modalEditarTipoDocumento{{ $tipoDocumento->id }}').classList.remove('hidden')"
                                        class="px-3.5 py-1.5 rounded-lg text-white text-xs font-semibold shadow-xs hover:opacity-90 active:scale-[0.98] transition cursor-pointer" style="background-color: #64DD17;">
                                        Editar
                                    </button>
                                    <div id="modalEditarTipoDocumento{{ $tipoDocumento->id }}" class="hidden fixed inset-0 z-[99999] flex items-start justify-center pt-6 sm:pt-24 overflow-y-auto">
                                        <div class="absolute inset-0 bg-black/10"
                                            onclick="document.getElementById('modalEditarTipoDocumento{{ $tipoDocumento->id }}').classList.add('hidden')">
                                        </div>
                                        <div class="relative bg-white rounded-2xl shadow-xl w-full max-w-5xl mx-3 sm:mx-4 p-4 sm:p-6 my-4 sm:my-0 text-left">
                                            <div class="flex items-center justify-between mb-6">
                                                <h2 class="text-lg font-semibold text-slate-800">
                                                    <i class="fa-solid fa-id-card text-slate-600"></i> Editar Tipo de Documento
                                                </h2>
                                                <button type="button" onclick="document.getElementById('modalEditarTipoDocumento{{ $tipoDocumento->id }}').classList.add('hidden')"
                                                    class="text-slate-400 hover:text-slate-600"><i class="fa-solid fa-xmark"></i>
                                                </button>
                                            </div>
                                            <form action="{{ route('configuracion.tipodocumento.update', $tipoDocumento->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <div class="flex flex-col md:flex-row gap-4">
                                                    <div class="w-full md:w-1/3">
                                                        <label for="nombre_tipo_doc{{ $tipoDocumento->id }}" class="block text-sm font-medium text-black mb-1">
                                                            Nombre
                                                        </label>
                                                        <input type="text" id="nombre_tipo_doc{{ $tipoDocumento->id }}" name="nombre" value="{{ old('nombre', $tipoDocumento->nombre) }}" maxlength="100" required
                                                            class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400"
                                                            placeholder="Ej. DNI">
                                                        @error('nombre')
                                                            <small style="color: red">{{ $message }}</small>
                                                        @enderror
                                                    </div>
                                                    <div class="flex-1">
                                                        <label for="descripcion_tipo_doc{{ $tipoDocumento->id }}" class="block text-sm font-medium text-black mb-1">
                                                            Descripción
                                                        </label>
                                                        <input type="text" id="descripcion_tipo_doc{{ $tipoDocumento->id }}" name="descripcion" value="{{ old('descripcion', $tipoDocumento->descripcion) }}"
                                                            class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400"
                                                            placeholder="Documento Nacional de Identidad...">
                                                        @error('descripcion')
                                                            <small style="color: red">{{ $message }}</small>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="mt-4">
                                                    <label class="block text-sm font-medium text-black mb-2">
                                                        Estado
                                                    </label>
                                                    <label class="inline-flex items-center cursor-pointer gap-3">
                                                        <input type="hidden" name="estado" value="0">
                                                        <input type="checkbox" name="estado" value="1" class="sr-only peer" {{ $tipoDocumento->estado ? 'checked' : '' }}>
                                                        <span class="text-sm font-medium text-slate-700">
                                                            Inactivo
                                                        </span>
                                                        <div class="relative w-11 h-6 bg-slate-300 rounded-full peer 
                                                        peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white
                                                        after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#269ad5]">
                                                        </div>
                                                        <span class="text-sm font-medium text-[#000000]">
                                                            Activo
                                                        </span>
                                                    </label>
                                                    @error('estado')
                                                        <small style="color: red; display: block;">{{ $message }}</small>
                                                    @enderror
                                                </div>

                                                <div class="flex justify-end gap-3 mt-8">
                                                    <button type="button" onclick="document.getElementById('modalEditarTipoDocumento{{ $tipoDocumento->id }}').classList.add('hidden')"
                                                        class="px-4 py-2 rounded-md border border-slate-200 text-slate-600 text-sm font-semibold hover:bg-slate-50">
                                                        Cancelar
                                                    </button>
                                                    <button type="submit" class="px-4 py-2 rounded-md text-white text-sm font-semibold"
                                                        style="background-color: var(--active-pink);">
                                                        Actualizar
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                    <button type="button" onclick="confirmarEliminar('{{ route('configuracion.tipodocumento.destroy', $tipoDocumento->id) }}')"
                                        class="px-3.5 py-1.5 rounded-lg text-white text-xs font-semibold shadow-xs hover:opacity-90 active:scale-[0.98] transition cursor-pointer"
                                        style="background-color: #D50000;">
                                        Eliminar
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-10 px-4 text-center text-slate-500">
                                <div class="flex flex-col items-center justify-center gap-1.5">
                                    <i class="fa-regular fa-folder-open text-2xl text-slate-300"></i>
                                    <span class="text-sm font-medium">No hay tipos de documento registrados.</span>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div id="modalNuevoTipoDocumento" class="hidden fixed inset-0 z-[99999] flex items-start justify-center pt-6 sm:pt-24 overflow-y-auto">
        <div class="absolute inset-0 bg-black/10"
            onclick="document.getElementById('modalNuevoTipoDocumento').classList.add('hidden')">
        </div>
        <div class="relative bg-white rounded-2xl shadow-xl w-full max-w-5xl mx-3 sm:mx-4 p-4 sm:p-6 my-4 sm:my-0">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-lg font-semibold text-slate-800">
                    <i class="fa-solid fa-id-card text-slate-600"></i>
                    Nuevo Tipo de Documento
                </h2>
                <button type="button"
                    onclick="document.getElementById('modalNuevoTipoDocumento').classList.add('hidden')"
                    class="text-slate-400 hover:text-slate-600">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <form action="{{ route('configuracion.tipodocumento.store') }}" method="POST">
                @csrf
                <div class="flex flex-col md:flex-row gap-4">
                    <div class="w-full md:w-1/3">
                        <label for="nombre_tipo_doc" class="block text-sm font-medium text-black mb-1">
                            Nombre
                        </label>
                        <input type="text" id="nombre_tipo_doc" name="nombre" value="{{ old('nombre') }}" maxlength="100" required
                        class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400"
                        placeholder="Ej. DNI">
                        @error('nombre')
                            <small style="color: red">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="flex-1">
                        <label for="descripcion_tipo_doc" class="block text-sm font-medium text-black mb-1">
                            Descripción
                        </label>
                        <input type="text" id="descripcion_tipo_doc" name="descripcion" value="{{ old('descripcion') }}"
                        class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400"
                        placeholder="Documento Nacional de Identidad...">
                        @error('descripcion')
                            <small style="color: red">{{ $message }}</small>
                        @enderror
                    </div>
                </div>
                <div class="mt-4">
                    <label class="block text-sm font-medium text-black mb-2">
                        Estado
                    </label>
                    <label class="inline-flex items-center cursor-pointer gap-3">
                        <input type="hidden" name="estado" value="0">
                        <input type="checkbox" name="estado" value="1" class="sr-only peer" checked>
                        <span class="text-sm font-medium text-slate-700">Inactivo</span>
                        <div class="relative w-11 h-6 bg-slate-300 rounded-full peer
                            peer-checked:after:translate-x-full after:content-['']
                            after:absolute after:top-[2px] after:left-[2px] after:bg-white
                            after:border-slate-300 after:border after:rounded-full after:h-5
                            after:w-5 after:transition-all peer-checked:bg-[#269ad5]">
                        </div>
                        <span class="text-sm font-medium text-[#000000]">
                            Activo
                        </span>
                    </label>
                    @error('estado')
                        <small style="color: red; display: block;">{{ $message }}</small>
                    @enderror
                </div>

                <div class="flex justify-end gap-3 mt-8">
                    <button type="button"
                        onclick="document.getElementById('modalNuevoTipoDocumento').classList.add('hidden')"
                        class="px-4 py-2 rounded-md border border-slate-200 text-slate-600 text-sm font-semibold hover:bg-slate-50">
                        Cancelar
                    </button>
                    <button type="submit" class="px-4 py-2 rounded-md text-white text-sm font-semibold"
                    style="background-color: var(--active-pink);">
                        Guardar
                    </button>
                </div>
            </form>
        </div>
    </div>

@endsection