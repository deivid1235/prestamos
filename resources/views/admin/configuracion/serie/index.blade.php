@extends('layouts.admin.app')
@section('title', 'Configuración - Serie')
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
        <i class="fa-solid fa-list-ol text-slate-600"></i>
        Listado de series
    </h1>

    <div class="bg-white rounded-3xl shadow-md p-6">
        <div class="flex justify-end">
            <button type="button"
                onclick="document.getElementById('modalNuevoSerie').classList.remove('hidden')"
                class="inline-flex items-center gap-2 px-4 py-2 rounded-md bg-[#0407e2] hover:bg-[#0305b8] text-white text-sm font-semibold"
                style="background-color: var(--active-pink);" >
                <i class="fa-solid fa-circle-plus"></i>
                Nuevo
            </button>
        </div>

        <div class="overflow-x-auto mt-4 bg-white rounded-xl border border-slate-200 shadow-sm">
            <table class="w-full min-w-[700px] text-left text-sm border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-200 text-xs uppercase tracking-wider text-slate-600">
                        <th class="py-3.5 px-4 font-bold w-16">#</th>
                        <th class="py-3.5 px-4 font-bold">Sucursal</th>
                        <th class="py-3.5 px-4 font-bold">Tipo de Comprobante</th>
                        <th class="py-3.5 px-4 font-bold">Serie</th>
                        <th class="py-3.5 px-4 font-bold">Correlativo Actual</th>
                        <th class="py-3.5 px-4 font-bold">Estado</th>
                        <th class="py-3.5 px-4 font-bold text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($series as $index => $serie)
                        <tr class="hover:bg-slate-50/70 transition-colors duration-150">
                            <td class="py-3.5 px-4 text-slate-500 font-medium">{{ $index + 1 }}</td>
                            <td class="py-3.5 px-4 text-slate-700"> {{ $serie->sucursal->descripcion }}</td>
                            <td class="py-3.5 px-4 text-slate-700">{{ $serie->tipoComprobante->nombre }}</td>
                            <td class="py-3.5 px-4">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-blue-50 border border-blue-200/80">
                                    <i class="fa-solid fa-hashtag text-blue-500 text-xs"></i>
                                    <span class="text-xs font-semibold text-blue-900">
                                        {{ $serie->serie }}
                                    </span>
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-slate-700">{{ $serie->correlativo_actual }}</td>
                            <td class="py-3.5 px-4">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold
                                    {{ $serie->estado == 'activo' ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                                    {{ $serie->estado == 'activo' ? 'Activo' : 'Inactivo' }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="flex justify-end items-center gap-2">
                                    <button type="button" onclick="document.getElementById('modalEditarSerie{{ $serie->id }}').classList.remove('hidden')"
                                        class="px-3.5 py-1.5 rounded-lg text-white text-xs font-semibold"
                                        style="background-color: #64DD17;">
                                        Editar
                                    </button>
                                    <div id="modalEditarSerie{{ $serie->id }}" class="hidden fixed inset-0 z-[99999] flex items-start justify-center pt-6 sm:pt-24 overflow-y-auto">
                                        <div class="absolute inset-0 bg-black/10"
                                            onclick="document.getElementById('modalEditarSerie{{ $serie->id }}').classList.add('hidden')">
                                        </div>
                                        <div class="relative bg-white rounded-2xl shadow-xl w-full max-w-5xl mx-3 sm:mx-4 p-4 sm:p-6 my-4">
                                            <div class="flex items-center justify-between mb-6">
                                                <h2 class="text-lg font-semibold text-slate-800">
                                                    <i class="fa-solid fa-hashtag text-slate-600 mr-2"></i>
                                                    Editar Serie
                                                </h2>
                                                <button type="button" onclick="document.getElementById('modalEditarSerie{{ $serie->id }}').classList.add('hidden')"
                                                    class="text-slate-400 hover:text-slate-600">
                                                    <i class="fa-solid fa-xmark"></i>
                                                </button>
                                            </div>
                                            <form action="{{ route('configuracion.serie.update', $serie->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                    <div>
                                                        <label class="block text-sm font-medium text-black mb-1">Sucursal <span class="text-red-500">*</span></label>
                                                        <select name="sucursal_id" required
                                                            class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700">
                                                            <option value="">Seleccione...</option>
                                                            @foreach($sucursales as $sucursal)
                                                                <option value="{{ $sucursal->id }}"
                                                                    {{ $serie->sucursal_id == $sucursal->id ? 'selected' : '' }}>
                                                                    {{ $sucursal->descripcion }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div>
                                                        <label class="block text-sm font-medium text-black mb-1">Tipo de Comprobante <span class="text-red-500">*</span></label>
                                                        <select name="tipo_comprobante_id" required
                                                            class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700">
                                                            <option value="">Seleccione...</option>
                                                            @foreach($tipoComprobantes as $tipoComprobante)
                                                                <option value="{{ $tipoComprobante->id }}"
                                                                    {{ $serie->tipo_comprobante_id == $tipoComprobante->id ? 'selected' : '' }}>
                                                                    {{ $tipoComprobante->nombre }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div>
                                                        <label class="block text-sm font-medium text-black mb-1">Serie <span class="text-red-500">*</span></label>
                                                        <input type="text" name="serie" value="{{ $serie->serie }}" maxlength="10" required
                                                            class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 uppercase"
                                                            placeholder="Ej. F001, B001">
                                                    </div>
                                                    <div>
                                                        <label class="block text-sm font-medium text-black mb-1">Correlativo Actual <span class="text-red-500">*</span></label>
                                                        <input type="number" name="correlativo_actual" value="{{ $serie->correlativo_actual }}" min="0" step="1" required
                                                            class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700">
                                                    </div>
                                                </div>
                                                <div class="mt-4">
                                                    <label class="block text-sm font-medium text-black mb-2">Estado</label>
                                                    <label class="inline-flex items-center cursor-pointer gap-3">
                                                        <input type="hidden" name="estado" value="inactivo">
                                                        <input type="checkbox" name="estado" value="activo" class="sr-only peer"
                                                            {{ $serie->estado == 'activo' ? 'checked' : '' }}>
                                                        <span class="text-sm font-medium text-slate-700">Inactivo</span>
                                                        <div class="relative w-11 h-6 bg-slate-300 rounded-full peer
                                                            peer-checked:after:translate-x-full after:content-['']
                                                            after:absolute after:top-[2px] after:left-[2px] after:bg-white
                                                            after:border-slate-300 after:border after:rounded-full after:h-5
                                                            after:w-5 after:transition-all peer-checked:bg-[#269ad5]">
                                                        </div>
                                                        <span class="text-sm font-medium text-black">Activo</span>
                                                    </label>
                                                </div>
                                                <div class="flex justify-end gap-3 mt-8">
                                                    <button type="button" onclick="document.getElementById('modalEditarSerie{{ $serie->id }}').classList.add('hidden')"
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
                                    <button type="button" onclick="confirmarEliminar('{{ route('configuracion.serie.destroy', $serie->id) }}')"
                                        class="px-3.5 py-1.5 rounded-lg text-white text-xs font-semibold"
                                        style="background-color: #D50000;">
                                        Eliminar
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-10 px-4 text-center text-slate-500">
                                <i class="fa-regular fa-folder-open text-2xl text-slate-300"></i>
                                <p class="text-sm font-medium mt-2">No hay series registradas.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div id="modalNuevoSerie" class="hidden fixed inset-0 z-[99999] flex items-start justify-center pt-6 sm:pt-24 overflow-y-auto">
        <div class="absolute inset-0 bg-black/10"
            onclick="document.getElementById('modalNuevoSerie').classList.add('hidden')">
        </div>
        <div class="relative bg-white rounded-2xl shadow-xl w-full max-w-5xl mx-3 sm:mx-4 p-4 sm:p-6 my-4 sm:my-0">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-lg font-semibold text-slate-800">
                    <i class="fa-solid fa-hashtag text-slate-600 mr-2"></i>
                    Nueva Serie
                </h2>
                <button type="button" onclick="document.getElementById('modalNuevoSerie').classList.add('hidden')"
                    class="text-slate-400 hover:text-slate-600">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <form action="{{ route('configuracion.serie.store') }}" method="POST">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="sucursal_id" class="block text-sm font-medium text-black mb-1">Sucursal <span class="text-red-500">*</span></label>
                        <select id="sucursal_id" name="sucursal_id" required
                            class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                            <option value="">Seleccione...</option>
                            @foreach($sucursales as $sucursal)
                                <option value="{{ $sucursal->id }}">{{ $sucursal->descripcion }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="tipo_comprobante_id" class="block text-sm font-medium text-black mb-1">Tipo de Comprobante <span class="text-red-500">*</span></label>
                        <select id="tipo_comprobante_id" name="tipo_comprobante_id" required
                            class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                            <option value="">Seleccione...</option>
                            @foreach($tipoComprobantes as $tipoComprobante)
                                <option value="{{ $tipoComprobante->id }}">{{ $tipoComprobante->nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="serie" class="block text-sm font-medium text-black mb-1">Serie <span class="text-red-500">*</span></label>
                        <input type="text" id="serie" name="serie" maxlength="10" required
                            class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 uppercase focus:outline-none focus:ring-2 focus:ring-indigo-400"
                            placeholder="Ej. F001, B001">
                    </div>

                    <div>
                        <label for="correlativo_actual" class="block text-sm font-medium text-black mb-1">
                            Correlativo Actual <span class="text-red-500">*</span>
                        </label>
                        <input type="number" id="correlativo_actual" name="correlativo_actual" min="0" step="1" value="0" required
                            class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                    </div>
                </div>
                <div class="mt-4">
                    <label class="block text-sm font-medium text-black mb-2">Estado</label>
                    <label class="inline-flex items-center cursor-pointer gap-3">
                        <input type="hidden" name="estado" value="inactivo">
                        <input type="checkbox" name="estado" value="activo" class="sr-only peer" checked>
                        <span class="text-sm font-medium text-slate-700">Inactivo</span>
                        <div class="relative w-11 h-6 bg-slate-300 rounded-full peer
                            peer-checked:after:translate-x-full after:content-['']
                            after:absolute after:top-[2px] after:left-[2px] after:bg-white
                            after:border-slate-300 after:border after:rounded-full after:h-5
                            after:w-5 after:transition-all peer-checked:bg-[#269ad5]">
                        </div>
                        <span class="text-sm font-medium text-[#000000]">Activo</span>
                    </label>
                </div>
                <div class="flex justify-end gap-3 mt-8">
                    <button type="button" onclick="document.getElementById('modalNuevoSerie').classList.add('hidden')"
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


