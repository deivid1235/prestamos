@extends('layouts.admin.app')
@section('title', 'Configuración - Metodo-pago')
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
        <i class="fa-solid fa-money-bill-transfer text-slate-600"></i>
        Listado de Métodos de Pago
    </h1>
    <div class="bg-white rounded-3xl shadow-md p-6">
        <div class="flex justify-end">
            <button type="button"
                onclick="document.getElementById('modalNuevoMetodoPago').classList.remove('hidden')"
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
                        <th class="py-3.5 px-4 font-bold">Imagen</th>
                        <th class="py-3.5 px-4 font-bold">Nombre</th>
                        <th class="py-3.5 px-4 font-bold">Descripción</th>
                        <th class="py-3.5 px-4 font-bold">Estado</th>
                        <th class="py-3.5 px-4 font-bold text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($metodosPago as $index => $metodoPago)
                        <tr class="hover:bg-slate-50/70 transition-colors duration-150">
                            <td class="py-3.5 px-4 text-slate-500 font-medium">{{ $index + 1 }}</td>
                            <td class="py-3.5 px-4">
                                @if($metodoPago->imagen)
                                    <img src="{{ asset('storage/' . $metodoPago->imagen) }}"
                                        alt="{{ $metodoPago->nombre }}"
                                        class="w-12 h-12 rounded-lg object-contain border border-slate-200 bg-white p-1">
                                @else
                                    <div class="w-12 h-12 rounded-lg bg-slate-100 flex items-center justify-center border border-slate-200">
                                        <i class="fa-solid fa-credit-card text-slate-400 text-lg"></i>
                                    </div>
                                @endif
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-blue-50 border border-blue-200/80 shadow-2xs">
                                    <span class="text-blue-500 text-xs">
                                        <i class="fa-solid fa-money-bill-transfer"></i>
                                    </span>
                                    <span class="text-xs font-semibold text-blue-900">
                                        {{ $metodoPago->nombre }}
                                    </span>
                                </div>
                            </td>
                            <td class="py-3.5 px-4 text-slate-700">{{ $metodoPago->descripcion ?? 'Sin descripción' }}</td>
                            <td class="py-3.5 px-4">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold
                                    {{ $metodoPago->estado === 'activo'
                                        ? 'bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-600/20'
                                        : 'bg-rose-50 text-rose-700 ring-1 ring-inset ring-rose-600/20' }}">

                                    <span class="w-1.5 h-1.5 rounded-full
                                        {{ $metodoPago->estado === 'activo' ? 'bg-emerald-500' : 'bg-rose-500' }}">
                                    </span>
                                    {{ ucfirst($metodoPago->estado) }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="flex justify-end items-center gap-2">
                                    <button type="button" onclick="document.getElementById('modalVerMetodoPago{{ $metodoPago->id }}').classList.remove('hidden')"
                                        class="px-3.5 py-1.5 rounded-lg text-white text-xs font-semibold shadow-xs hover:opacity-90 active:scale-[0.98] transition cursor-pointer"
                                        style="background-color: #0c0c0c;">
                                        Ver
                                    </button>
                                    <div id="modalVerMetodoPago{{ $metodoPago->id }}" class="hidden fixed inset-0 z-[99999] flex items-start justify-center pt-6 sm:pt-24 overflow-y-auto">
                                        <div class="absolute inset-0 bg-black/10"
                                            onclick="document.getElementById('modalVerMetodoPago{{ $metodoPago->id }}').classList.add('hidden')">
                                        </div>
                                        <div class="relative bg-white rounded-2xl shadow-xl w-full max-w-5xl mx-3 sm:mx-4 p-4 sm:p-6 my-4 sm:my-0 text-left">
                                            <div class="flex items-center justify-between mb-6">
                                                <h2 class="text-lg font-semibold text-slate-800">
                                                    <i class="fa-solid fa-credit-card text-slate-600"></i>
                                                    Detalles del Método de Pago
                                                </h2>
                                                <button type="button" onclick="document.getElementById('modalVerMetodoPago{{ $metodoPago->id }}').classList.add('hidden')"
                                                    class="text-slate-400 hover:text-slate-600">
                                                    <i class="fa-solid fa-xmark"></i>
                                                </button>
                                            </div>
                                            <div class="flex flex-col md:flex-row gap-4">
                                                <div class="w-full md:w-1/3">
                                                    <label class="block text-sm font-medium text-black mb-1">Nombre</label>
                                                    <div class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700">{{ $metodoPago->nombre }}</div>
                                                </div>
                                                <div class="flex-1">
                                                    <label class="block text-sm font-medium text-black mb-1">Descripción</label>
                                                    <div class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 min-h-[38px]">
                                                        {{ $metodoPago->descripcion ?: 'Sin descripción' }}
                                                    </div>
                                                </div>

                                            </div>
                                            <div class="mt-5">
                                                <label class="block text-sm font-medium text-black mb-2">Imagen del método de pago</label>
                                                <div class="flex flex-col sm:flex-row gap-5 items-start">
                                                    <div class="flex flex-col items-center justify-center w-36 h-44 border-2 border-dashed border-slate-300 rounded-lg bg-slate-50 overflow-hidden">
                                                        @if($metodoPago->imagen)
                                                            <img src="{{ asset('storage/' . $metodoPago->imagen) }}"
                                                                class="w-full h-full object-contain p-2"
                                                                alt="Imagen {{ $metodoPago->nombre }}">
                                                        @else
                                                            <div class="flex flex-col items-center justify-center text-slate-400">
                                                                <i class="fa-regular fa-image text-4xl text-slate-300"></i>
                                                                <span class="text-xs mt-2">Sin imagen</span>
                                                            </div>
                                                        @endif
                                                    </div>
                                                    <div class="flex flex-col gap-2">
                                                        <p class="text-xs text-slate-500">Imagen registrada del método de pago.</p>
                                                        <p class="text-xs text-slate-400">Formatos permitidos: JPG, PNG y WEBP.</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="mt-5">
                                                <label class="block text-sm font-medium text-black mb-2">Estado</label>
                                                @if($metodoPago->estado === 'activo')
                                                    <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-green-100 text-green-700 text-xs font-semibold">
                                                        <span class="w-2 h-2 rounded-full bg-green-500"></span>
                                                        Activo
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-red-100 text-red-700 text-xs font-semibold">
                                                        <span class="w-2 h-2 rounded-full bg-red-500"></span>
                                                        Inactivo
                                                    </span>
                                                @endif
                                            </div>
                                            <div class="flex justify-end gap-3 mt-8">
                                                <button type="button" onclick="document.getElementById('modalVerMetodoPago{{ $metodoPago->id }}').classList.add('hidden')"
                                                    class="px-4 py-2 rounded-md border border-slate-200 text-slate-600 text-sm font-semibold hover:bg-slate-50">
                                                    Cerrar
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <button type="button" onclick="document.getElementById('modalEditarMetodoPago{{ $metodoPago->id }}').classList.remove('hidden')"
                                        class="px-3.5 py-1.5 rounded-lg text-white text-xs font-semibold shadow-xs hover:opacity-90 active:scale-[0.98] transition cursor-pointer"
                                        style="background-color: #64DD17;">
                                        Editar
                                    </button>
                                    <div id="modalEditarMetodoPago{{ $metodoPago->id }}"
                                        class="hidden fixed inset-0 z-[99999] flex items-start justify-center pt-6 sm:pt-24 overflow-y-auto">
                                        <div class="absolute inset-0 bg-black/10"
                                            onclick="document.getElementById('modalEditarMetodoPago{{ $metodoPago->id }}').classList.add('hidden')">
                                        </div>
                                        <div class="relative bg-white rounded-2xl shadow-xl w-full max-w-5xl mx-3 sm:mx-4 p-4 sm:p-6 my-4 sm:my-0 text-left">
                                            <div class="flex items-center justify-between mb-6">
                                                <h2 class="text-lg font-semibold text-slate-800">
                                                    <i class="fa-solid fa-credit-card text-slate-600"></i>
                                                    Editar Método de Pago
                                                </h2>
                                                <button type="button" onclick="document.getElementById('modalEditarMetodoPago{{ $metodoPago->id }}').classList.add('hidden')"
                                                    class="text-slate-400 hover:text-slate-600">
                                                    <i class="fa-solid fa-xmark"></i>
                                                </button>
                                            </div>
                                            <form action="{{ route('configuracion.metodopago.update', $metodoPago->id) }}"
                                                method="POST" enctype="multipart/form-data">
                                                @csrf
                                                @method('PUT')
                                                <div class="flex flex-col md:flex-row gap-4">
                                                    <div class="w-full md:w-1/3">
                                                        <label for="nombre_metodo_pago{{ $metodoPago->id }}" class="block text-sm font-medium text-black mb-1">Nombre</label>
                                                        <input type="text" id="nombre_metodo_pago{{ $metodoPago->id }}" name="nombre" value="{{ old('nombre', $metodoPago->nombre) }}" maxlength="100" required
                                                            class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400"
                                                            placeholder="Ej. Efectivo, Yape, Tarjeta">
                                                        @error('nombre')
                                                            <small class="text-red-500">{{ $message }}</small>
                                                        @enderror
                                                    </div>
                                                    <div class="flex-1">
                                                        <label for="descripcion_metodo_pago{{ $metodoPago->id }}" class="block text-sm font-medium text-black mb-1">Descripción</label>
                                                        <input type="text" id="descripcion_metodo_pago{{ $metodoPago->id }}" name="descripcion" value="{{ old('descripcion', $metodoPago->descripcion) }}" maxlength="255"
                                                            class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400"
                                                            placeholder="Descripción del método de pago...">
                                                        @error('descripcion')
                                                            <small class="text-red-500">{{ $message }}</small>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="mt-5">
                                                    <label class="block text-sm font-medium text-black mb-2">Imagen del método de pago</label>
                                                    <div class="flex flex-col sm:flex-row gap-5 items-start">
                                                        <label for="imagen_metodo_pago{{ $metodoPago->id }}"
                                                            class="flex flex-col items-center justify-center w-36 h-44 border-2 border-dashed border-slate-300 rounded-lg cursor-pointer bg-slate-50 hover:bg-slate-100 transition-all overflow-hidden relative">
                                                            <div id="preview-metodo-pago{{ $metodoPago->id }}"
                                                                class="flex flex-col items-center justify-center w-full h-full text-slate-400">
                                                                @if($metodoPago->imagen)
                                                                    <img src="{{ asset('storage/' . $metodoPago->imagen) }}"
                                                                        class="w-full h-full object-contain p-2"
                                                                        alt="Imagen método de pago">
                                                                @else
                                                                    <span class="text-4xl font-light text-slate-300">+</span>
                                                                @endif
                                                            </div>
                                                            <button type="button" id="quitar-imagen-metodo-pago{{ $metodoPago->id }}" onclick="quitarImagenMetodoPagoEditar(event, {{ $metodoPago->id }})"
                                                                class="{{ $metodoPago->imagen ? 'flex' : 'hidden' }} absolute top-1 right-1 w-6 h-6 bg-red-500 text-white rounded-full items-center justify-center text-sm font-bold hover:bg-red-600 z-10">
                                                                x
                                                            </button>
                                                            <input type="file" id="imagen_metodo_pago{{ $metodoPago->id }}" name="imagen" accept="image/*"class="hidden"
                                                                onchange="mostrarImagenMetodoPagoEditar(this, {{ $metodoPago->id }})">
                                                        </label>
                                                        <div class="flex flex-col gap-2">
                                                            <p class="text-xs text-slate-500">Selecciona una imagen JPG, PNG o WEBP.</p>
                                                            <input type="hidden" name="eliminar_imagen" id="eliminar-imagen-metodo-pago{{ $metodoPago->id }}" value="0">
                                                            <p class="text-xs text-slate-400">Puedes conservar la imagen actual o reemplazarla.</p>
                                                        </div>
                                                    </div>
                                                    @error('imagen')
                                                        <small class="text-red-500">{{ $message }}</small>
                                                    @enderror
                                                </div>
                                                <div class="mt-5">
                                                    <label class="block text-sm font-medium text-black mb-2">Estado</label>
                                                    <label class="inline-flex items-center cursor-pointer gap-3">
                                                        <input type="hidden" name="estado" value="inactivo">
                                                        <input type="checkbox" name="estado" value="activo" class="sr-only peer"
                                                            {{ $metodoPago->estado === 'activo' ? 'checked' : '' }}>
                                                        <span class="text-sm font-medium text-slate-700">Inactivo</span>
                                                        <div class="relative w-11 h-6 bg-slate-300 rounded-full peer
                                                            peer-checked:after:translate-x-full after:content-['']
                                                            after:absolute after:top-[2px] after:left-[2px] after:bg-white
                                                            after:border-slate-300 after:border after:rounded-full after:h-5
                                                            after:w-5 after:transition-all peer-checked:bg-[#269ad5]">
                                                        </div>
                                                        <span class="text-sm font-medium text-black">Activo</span>
                                                    </label>
                                                    @error('estado')
                                                        <small class="text-red-500 block">{{ $message }}</small>
                                                    @enderror
                                                </div>
                                                <div class="flex justify-end gap-3 mt-8">
                                                    <button type="button" onclick="document.getElementById('modalEditarMetodoPago{{ $metodoPago->id }}').classList.add('hidden')"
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

                                    <button type="button" onclick="confirmarEliminar('{{ route('configuracion.metodopago.destroy', $metodoPago->id) }}')"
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
                                    <span class="text-sm font-medium">
                                        No hay métodos de pago registrados.
                                    </span>
                                </div>
                            </td>
                        </tr>

                    @endforelse
                </tbody>
                
            </table>
        </div>

    </div>


    <div id="modalNuevoMetodoPago" class="hidden fixed inset-0 z-[99999] flex items-start justify-center pt-6 sm:pt-24 overflow-y-auto">
        <div class="absolute inset-0 bg-black/10"
            onclick="document.getElementById('modalNuevoMetodoPago').classList.add('hidden')">
        </div>
        <div class="relative bg-white rounded-2xl shadow-xl w-full max-w-5xl mx-3 sm:mx-4 p-4 sm:p-6 my-4 sm:my-0">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-lg font-semibold text-slate-800">
                    <i class="fa-solid fa-credit-card text-slate-600 mr-2"></i>
                    Nuevo Método de Pago
                </h2>
                <button type="button"
                    onclick="document.getElementById('modalNuevoMetodoPago').classList.add('hidden')"
                    class="text-slate-400 hover:text-slate-600">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <form action="{{ route('configuracion.metodopago.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="flex flex-col md:flex-row gap-4">
                    <div class="w-full md:w-1/3">
                        <label for="nombre_metodo_pago" class="block text-sm font-medium text-black mb-1">
                            Nombre <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="nombre_metodo_pago" name="nombre" value="{{ old('nombre') }}" maxlength="100" required
                            class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400"
                            placeholder="Ej. Efectivo, Yape, Tarjeta">
                        @error('nombre')
                            <small class="text-red-500 block mt-1">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="flex-1">
                        <label for="descripcion_metodo_pago" class="block text-sm font-medium text-black mb-1">
                            Descripción
                        </label>
                        <input type="text" id="descripcion_metodo_pago" name="descripcion" value="{{ old('descripcion') }}" maxlength="255"
                            class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400"
                            placeholder="Descripción detallada del método de pago...">
                        @error('descripcion')
                            <small class="text-red-500 block mt-1">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-start mt-5">
                    <div>
                        <label class="block text-sm font-medium text-black mb-1">Imagen</label>
                        <label for="imagen_metodo_pago"
                            class="flex flex-col items-center justify-center w-36 h-44 border-2 border-dashed border-slate-300 rounded-lg cursor-pointer bg-slate-50 hover:bg-slate-100 transition-all overflow-hidden relative">
                            <div id="preview-metodo-pago"
                                class="flex flex-col items-center justify-center w-full h-full text-slate-400">
                                <span class="text-4xl font-light text-slate-300">+</span>
                            </div>

                            <button type="button" id="quitar-imagen-metodo-pago" onclick="quitarImagenMetodoPago(event)"
                                class="hidden absolute top-1 right-1 w-6 h-6 bg-red-500 text-white rounded-full items-center justify-center text-sm font-bold hover:bg-red-600 z-10">
                                x
                            </button>
                            <input type="file" id="imagen_metodo_pago" name="imagen" accept="image/*" class="hidden"
                                onchange="mostrarImagenMetodoPago(this)">
                        </label>
                        @error('imagen')
                            <small class="text-red-500 block mt-1">{{ $message }}</small>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-black mb-2">Estado</label>
                        <label class="inline-flex items-center cursor-pointer gap-3">
                            <input type="hidden" name="estado" value="inactivo">
                            <input type="checkbox" name="estado" value="activo" class="sr-only peer"
                                @checked(old('estado', 'activo') === 'activo')>
                            <span class="text-sm font-medium text-slate-700">Inactivo</span>
                            <div class="relative w-11 h-6 bg-slate-300 rounded-full peer
                                peer-checked:after:translate-x-full after:content-['']
                                after:absolute after:top-[2px] after:left-[2px] after:bg-white
                                after:border-slate-300 after:border after:rounded-full after:h-5
                                after:w-5 after:transition-all peer-checked:bg-[#269ad5]">
                            </div>
                            <span class="text-sm font-medium text-[#000000]">Activo</span>
                        </label>
                        @error('estado')
                            <small class="text-red-500 block mt-1">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <div class="flex justify-end gap-3 mt-8">
                    <button type="button" onclick="document.getElementById('modalNuevoMetodoPago').classList.add('hidden')"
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