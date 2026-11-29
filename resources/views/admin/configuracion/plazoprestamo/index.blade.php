@extends('layouts.admin.app')
@section('title', 'Configuración - Plazos de Préstamo')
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
        <i class="fa-solid fa-clock text-slate-600"></i>
        Listado de Plazos de Préstamo
    </h1>

    <div class="bg-white rounded-3xl shadow-md p-6">
        <div class="flex justify-end">
            <button type="button"
                onclick="document.getElementById('modalNuevoPlazoPrestamo').classList.remove('hidden')"
                class="inline-flex items-center gap-2 px-4 py-2 rounded-md bg-[#0407e2] hover:bg-[#0305b8] text-white text-sm font-semibold"
                style="background-color: var(--active-pink);">
                <i class="fa-solid fa-circle-plus"></i>
                Nuevo
            </button>
        </div>

        <div class="overflow-x-auto mt-4 bg-white rounded-xl border border-slate-200 shadow-sm">
            <table class="w-full min-w-[750px] text-left text-sm border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-200 text-xs uppercase tracking-wider text-slate-600">
                        <th class="py-3.5 px-4 font-bold w-16">#</th>
                        <th class="py-3.5 px-4 font-bold">Nombre</th>
                        <th class="py-3.5 px-4 font-bold">Cantidad</th>
                        <th class="py-3.5 px-4 font-bold">Unidad</th>
                        <th class="py-3.5 px-4 font-bold">Estado</th>
                        <th class="py-3.5 px-4 font-bold text-right">Acciones</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse($plazosPrestamo as $index => $plazo)
                        <tr class="hover:bg-slate-50/70 transition-colors duration-150">
                            <td class="py-3.5 px-4 text-slate-500 font-medium">{{ $index + 1 }}</td>
                            <td class="py-3.5 px-4">
                                <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-amber-50 border border-amber-200/80 shadow-2xs">
                                    <span class="text-amber-500 text-xs">
                                        <i class="fa-solid fa-calendar-days"></i>
                                    </span>
                                    <span class="text-xs font-semibold text-amber-900">{{ $plazo->nombre }}</span>
                                </div>
                            </td>
                            <td class="py-3.5 px-4 text-slate-700 font-medium">{{ $plazo->cantidad }}</td>
                            <td class="py-3.5 px-4 text-slate-700 capitalize">{{ $plazo->unidad->nombre ?? 'Sin unidad' }} ({{ $plazo->unidad->abreviatura ?? '' }})</td>
                            <td class="py-3.5 px-4">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold
                                    {{ $plazo->estado ? 'bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-600/20' : 'bg-rose-50 text-rose-700 ring-1 ring-inset ring-rose-600/20' }}">
                                    <span class="w-1.5 h-1.5 rounded-full
                                        {{ $plazo->estado ? 'bg-emerald-500' : 'bg-rose-500' }}">
                                    </span>{{ $plazo->estado ? 'Activo' : 'Inactivo' }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="flex justify-end items-center gap-2">
                                    <button type="button" onclick="document.getElementById('modalEditarPlazoPrestamo{{ $plazo->id }}').classList.remove('hidden')"
                                        class="px-3.5 py-1.5 rounded-lg text-white text-xs font-semibold shadow-xs hover:opacity-90 active:scale-[0.98] transition cursor-pointer" style="background-color: #64DD17;">
                                        Editar
                                    </button>
                                    <div id="modalEditarPlazoPrestamo{{ $plazo->id }}" class="hidden fixed inset-0 z-[99999] flex items-start justify-center pt-6 sm:pt-24 overflow-y-auto">
                                        <div class="absolute inset-0 bg-black/10"
                                            onclick="document.getElementById('modalEditarPlazoPrestamo{{ $plazo->id }}').classList.add('hidden')">
                                        </div>
                                        <div class="relative bg-white rounded-2xl shadow-xl w-full max-w-5xl mx-3 sm:mx-4 p-4 sm:p-6 my-4 sm:my-0 text-left">
                                            <div class="flex items-center justify-between mb-6">
                                                <h2 class="text-lg font-semibold text-slate-800">
                                                    <i class="fa-solid fa-clock text-slate-600"></i> Editar Plazo de Préstamo
                                                </h2>
                                                <button type="button" onclick="document.getElementById('modalEditarPlazoPrestamo{{ $plazo->id }}').classList.add('hidden')"
                                                    class="text-slate-400 hover:text-slate-600"><i class="fa-solid fa-xmark"></i>
                                                </button>
                                            </div>
                                            <form action="{{ route('configuracion.plazoprestamo.update', $plazo->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <div class="flex flex-col md:flex-row gap-4">
                                                    <div class="w-full md:w-2/5">
                                                        <label for="nombre_plazo{{ $plazo->id }}" class="block text-sm font-medium text-black mb-1">Nombre</label>
                                                        <input type="text" id="nombre_plazo{{ $plazo->id }}" name="nombre" value="{{ old('nombre', $plazo->nombre) }}" maxlength="100" required
                                                            class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400"
                                                            placeholder="Ej. Mensual a 6 meses">
                                                    </div>
                                                    <div class="w-full md:w-1/5">
                                                        <label for="cantidad_plazo{{ $plazo->id }}" class="block text-sm font-medium text-black mb-1">Cantidad</label>
                                                        <input type="number" id="cantidad_plazo{{ $plazo->id }}" name="cantidad" value="{{ old('cantidad', $plazo->cantidad) }}" min="1" required
                                                            class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400"
                                                            placeholder="Ej. 6">
                                                    </div>
                                                    <div class="flex-1">
                                                        <label for="unidad_plazo{{ $plazo->id }}" class="block text-sm font-medium text-black mb-1">Unidad</label>
                                                        <select id="unidad_plazo{{ $plazo->id }}" name="unidad_id" required
                                                            class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                                            @php
                                                                $unidadActual = old('unidad_id', $plazo->unidad_id);
                                                            @endphp
                                                            @foreach($unidades as $unidad)
                                                                <option value="{{ $unidad->id }}"{{ $unidadActual == $unidad->id ? 'selected' : '' }}>{{ $unidad->nombre }} ({{ $unidad->abreviatura }})</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="mt-4">
                                                    <label class="block text-sm font-medium text-black mb-2">Estado</label>
                                                    <label class="inline-flex items-center cursor-pointer gap-3">
                                                        <input type="hidden" name="estado" value="0">
                                                        <input type="checkbox" name="estado" value="1" class="sr-only peer" {{ $plazo->estado ? 'checked' : '' }}>
                                                        <span class="text-sm font-medium text-slate-700">Inactivo</span>
                                                        <div class="relative w-11 h-6 bg-slate-300 rounded-full peer
                                                        peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white
                                                        after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#269ad5]">
                                                        </div>
                                                        <span class="text-sm font-medium text-[#000000]"> Activo</span>
                                                    </label>
                                                </div>
                                                <div class="flex justify-end gap-3 mt-8">
                                                    <button type="button" onclick="document.getElementById('modalEditarPlazoPrestamo{{ $plazo->id }}').classList.add('hidden')"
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
                                    <button type="button" onclick="confirmarEliminar('{{ route('configuracion.plazoprestamo.destroy', $plazo->id) }}')"
                                        class="px-3.5 py-1.5 rounded-lg text-white text-xs font-semibold shadow-xs hover:opacity-90 active:scale-[0.98] transition cursor-pointer"
                                        style="background-color: #D50000;">
                                        Eliminar
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 px-4 text-center text-slate-500">
                                <div class="flex flex-col items-center justify-center gap-1.5">
                                    <i class="fa-regular fa-folder-open text-2xl text-slate-300"></i>
                                    <span class="text-sm font-medium">No hay plazos de préstamo registrados.</span>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

    <div id="modalNuevoPlazoPrestamo" class="hidden fixed inset-0 z-[99999] flex items-start justify-center pt-6 sm:pt-24 overflow-y-auto">
        <div class="absolute inset-0 bg-black/10"
            onclick="document.getElementById('modalNuevoPlazoPrestamo').classList.add('hidden')">
        </div>
        <div class="relative bg-white rounded-2xl shadow-xl w-full max-w-5xl mx-3 sm:mx-4 p-4 sm:p-6 my-4 sm:my-0">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-lg font-semibold text-slate-800">
                    <i class="fa-solid fa-clock text-slate-600"></i>
                    Nuevo Plazo de Préstamo
                </h2>
                <button type="button"
                    onclick="document.getElementById('modalNuevoPlazoPrestamo').classList.add('hidden')"
                    class="text-slate-400 hover:text-slate-600">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <form action="{{ route('configuracion.plazoprestamo.store') }}" method="POST">
                @csrf
                <div class="flex flex-col md:flex-row gap-4">
                    <div class="w-full md:w-2/5">
                        <label for="nombre_plazo" class="block text-sm font-medium text-black mb-1"> Nombre</label>
                        <input type="text" id="nombre_plazo" name="nombre" maxlength="100" required
                        class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400"
                        placeholder="Ej. Mensual a 6 meses">
                    </div>
                    <div class="w-full md:w-1/5">
                        <label for="cantidad_plazo" class="block text-sm font-medium text-black mb-1">Cantidad</label>
                        <input type="number" id="cantidad_plazo" name="cantidad" min="1" required
                        class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400"
                        placeholder="Ej. 6">
                    </div>
                    <div class="flex-1">
                        <label for="unidad_plazo" class="block text-sm font-medium text-black mb-1">Unidad</label>
                        <select id="unidad_plazo" name="unidad_id" required
                            class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                            <option value="">Seleccione una unidad</option>
                            @foreach($unidades as $unidad)
                                <option value="{{ $unidad->id }}"
                                    {{ old('unidad_id') == $unidad->id ? 'selected' : '' }}>
                                    {{ $unidad->nombre }} ({{ $unidad->abreviatura }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="mt-4">
                    <label class="block text-sm font-medium text-black mb-2">Estado</label>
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
                        <span class="text-sm font-medium text-[#000000]">Activo</span>
                    </label>
                </div>

                <div class="flex justify-end gap-3 mt-8">
                    <button type="button" onclick="document.getElementById('modalNuevoPlazoPrestamo').classList.add('hidden')"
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