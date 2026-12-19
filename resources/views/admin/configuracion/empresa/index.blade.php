@extends('layouts.admin.app')
@section('title', 'Compañía o Empresa')
@section('js')
@endsection
@section('content')
    <div class="flex items-center gap-2 text-sm mb-4">
        <a href="{{ route('configuracion.menu') }}" class="text-slate-400 hover:text-slate-700 flex items-center gap-1">
            <i class="fa-solid fa-house"></i>Dashboard
        </a>
        <span class="text-slate-400">/</span>
        <span class="text-slate-700 font-semibold flex items-center gap-1">
            <i class="fa-solid fa-gear"></i>Configuración
        </span>
    </div>
    <form action="{{ route('configuracion.empresa.update', $empresa->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start mb-8">
            <div class="bg-white rounded-lg shadow-sm border border-slate-100 overflow-hidden flex flex-col justify-between">
                <div>
                    <div class="px-6 py-4 flex justify-between items-center" style="background-color: var(--active-pink);">
                        <h1 class="flex items-center gap-2 text-base font-semibold text-white">
                            <i class="fa-solid fa-building"></i>
                            Datos de la Empresa
                        </h1>
                        <div class="flex items-center gap-2">
                            <span class="text-white text-sm font-medium">RUC:</span>
                            <input type="text" name="ruc" maxlength="11" value="{{ old('ruc', $empresa->ruc ?? '') }}" placeholder="Ingrese RUC" inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                class="w-36 text-sm text-slate-700 bg-white border-0 rounded-md px-3 py-1.5 focus:outline-none focus:ring-2 focus:ring-white" required>
                        </div>
                    </div>
                    <div class="p-6 space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Razón social <span class="text-red-500">*</span></label>
                                <input type="text" name="razon_social" maxlength="255" value="{{ old('razon_social', $empresa->razon_social ?? '') }}"
                                    class="w-full text-sm border border-slate-300 rounded-md px-3 py-2 focus:outline-none focus:ring-1 focus:ring-[#0407e2] focus:border-[#0407e2]"required>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Nombre comercial</label>
                                <input type="text" name="nombre_comercial" maxlength="255" value="{{ old('nombre_comercial', $empresa->nombre_comercial ?? '') }}"
                                    class="w-full text-sm border border-slate-300 rounded-md px-3 py-2 focus:outline-none focus:ring-1 focus:ring-[#0407e2] focus:border-[#0407e2]">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Logo</label>
                                <div class="flex gap-2">
                                    <div class="flex flex-grow">
                                        <input type="text" readonly value="{{ $empresa->logo ?? 'Ningún archivo cargado' }}"
                                            class="w-full text-sm border border-slate-300 rounded-l-md px-3 py-2 bg-slate-50 text-slate-500">
                                        <label class="cursor-pointer text-white px-4 py-2 rounded-r-md flex items-center justify-center transition hover:opacity-90"
                                            style="background-color: var(--active-pink);">
                                            <i class="fa-solid fa-cloud-arrow-up"></i>
                                            <input type="file" name="logo" accept="image/*" class="hidden"
                                                onchange="this.parentElement.previousElementSibling.value = this.files[0]?.name || 'Ningún archivo cargado'">
                                        </label>
                                    </div>
                                    <button type="button" onclick="confirmarEliminar('{{ isset($empresa) && $empresa->id ? route('configuracion.compania.eliminar-logo', $empresa->id) : '' }}')"
                                        class="border border-red-200 bg-red-50 text-red-500 hover:bg-red-100 px-3 py-2 rounded-md flex items-center justify-center transition">
                                        <i class="fa-solid fa-trash-can text-xs"></i>
                                    </button>
                                </div>
                                <p class="text-[11px] text-slate-400 mt-1">Se recomienda resoluciones 700x300</p>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Rúbrica (Firma digital)</label>
                                <div class="flex">
                                    <input type="text" readonly value="{{ $empresa->rubrica ?? 'Ningún archivo cargado' }}"
                                        class="w-full text-sm border border-slate-300 rounded-l-md px-3 py-2 bg-slate-50 text-slate-500">
                                    <label class="cursor-pointer text-white px-4 py-2 rounded-r-md flex items-center justify-center transition hover:opacity-90"
                                        style="background-color: var(--active-pink);">
                                        <i class="fa-solid fa-cloud-arrow-up"></i>
                                        <input type="file" name="rubrica" accept="image/*" class="hidden"
                                            onchange="this.parentElement.previousElementSibling.value = this.files[0]?.name || 'Ningún archivo cargado'">
                                    </label>
                                </div>
                                <p class="text-[11px] text-slate-400 mt-1">Se recomienda resoluciones 700x300</p>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Título web</label>
                                <input type="text" name="titulo_web" maxlength="255" value="{{ old('titulo_web', $empresa->titulo_web ?? '') }}"
                                    class="w-full text-sm border border-slate-300 rounded-md px-3 py-2 focus:outline-none focus:ring-1 focus:ring-[#0407e2] focus:border-[#0407e2]">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Sitio web</label>
                                <input type="url" name="sitio_web" maxlength="255" value="{{ old('sitio_web', $empresa->sitio_web ?? '') }}" placeholder="https://www.empresa.com"
                                    class="w-full text-sm border border-slate-300 rounded-md px-3 py-2 focus:outline-none focus:ring-1 focus:ring-[#0407e2] focus:border-[#0407e2]">
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-xs font-semibold text-slate-600 uppercase mb-2">Estado</label>
                                <label class="inline-flex items-center cursor-pointer gap-3">
                                    <input type="hidden" name="estado" value="inactivo">
                                    <input type="checkbox" name="estado" value="activo" class="sr-only peer"
                                        @checked(old('estado', $empresa->estado ?? 'activo') === 'activo')>
                                    <span class="text-sm font-medium text-slate-700">Inactivo</span>
                                    <div class="relative w-11 h-6 bg-slate-300 rounded-full peer
                                        peer-checked:after:translate-x-full after:content-['']
                                        after:absolute after:top-[2px] after:left-[2px] after:bg-white
                                        after:border-slate-300 after:border after:rounded-full after:h-5
                                        after:w-5 after:transition-all peer-checked:bg-[#269ad5]">
                                    </div>
                                    <span class="text-sm font-medium text-slate-800">Activo</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-lg shadow-sm border border-slate-100 overflow-hidden flex flex-col justify-between">
                <div>
                    <div class="px-6 py-4 flex justify-between items-center" style="background-color: var(--active-pink);">
                        <h2 class="flex items-center gap-2 text-base font-semibold text-white">
                            <i class="fa-solid fa-location-dot"></i>
                            Ubicación y Contacto
                        </h2>
                    </div>

                    <div class="p-6 space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="md:col-span-2">
                                <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Dirección</label>
                                <input type="text" name="direccion" maxlength="255" value="{{ old('direccion', $empresa->direccion ?? '') }}" placeholder="Ej. Av. Grau 1234"
                                    class="w-full text-sm border border-slate-300 rounded-md px-3 py-2 focus:outline-none focus:ring-1 focus:ring-[#0407e2] focus:border-[#0407e2]">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Departamento</label>
                                <input type="text" name="departamento" maxlength="100" value="{{ old('departamento', $empresa->departamento ?? '') }}" placeholder="Ej. Piura"
                                    class="w-full text-sm border border-slate-300 rounded-md px-3 py-2 focus:outline-none focus:ring-1 focus:ring-[#0407e2] focus:border-[#0407e2]">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Provincia</label>
                                <input type="text" name="provincia" maxlength="100" value="{{ old('provincia', $empresa->provincia ?? '') }}"  placeholder="Ej. Piura"
                                    class="w-full text-sm border border-slate-300 rounded-md px-3 py-2 focus:outline-none focus:ring-1 focus:ring-[#0407e2] focus:border-[#0407e2]">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Distrito</label>
                                <input type="text" name="distrito" maxlength="100" value="{{ old('distrito', $empresa->distrito ?? '') }}" placeholder="Ej. Castilla"
                                    class="w-full text-sm border border-slate-300 rounded-md px-3 py-2 focus:outline-none focus:ring-1 focus:ring-[#0407e2] focus:border-[#0407e2]">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Teléfono</label>
                                <input type="text" name="telefono" maxlength="20" value="{{ old('telefono', $empresa->telefono ?? '') }}" placeholder="Ej. 073-301234"
                                    class="w-full text-sm border border-slate-300 rounded-md px-3 py-2 focus:outline-none focus:ring-1 focus:ring-[#0407e2] focus:border-[#0407e2]">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Celular</label>
                                <input type="text" name="celular" maxlength="20" value="{{ old('celular', $empresa->celular ?? '') }}" placeholder="Ej. 987654321"
                                    class="w-full text-sm border border-slate-300 rounded-md px-3 py-2 focus:outline-none focus:ring-1 focus:ring-[#0407e2] focus:border-[#0407e2]">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Correo</label>
                                <input type="email" name="correo" maxlength="150" value="{{ old('correo', $empresa->correo ?? '') }}" placeholder="contacto@empresa.com"
                                    class="w-full text-sm border border-slate-300 rounded-md px-3 py-2 focus:outline-none focus:ring-1 focus:ring-[#0407e2] focus:border-[#0407e2]">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-lg shadow-sm border border-slate-100 overflow-hidden flex flex-col justify-between">
                <div>
                    <div class="px-6 py-4 flex justify-between items-center" style="background-color: var(--active-pink);">
                        <h2 class="flex items-center gap-2 text-base font-semibold text-white">
                            <i class="fa-solid fa-landmark"></i>
                            Cuentas Bancarias y Detracción
                        </h2>
                    </div>
                    <div class="p-6 space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Banco</label>
                                <input type="text" name="banco" maxlength="100"  value="{{ old('banco', $empresa->banco ?? '') }}" placeholder="Ej. BCP, BBVA, Interbank"
                                    class="w-full text-sm border border-slate-300 rounded-md px-3 py-2 focus:outline-none focus:ring-1 focus:ring-[#0407e2] focus:border-[#0407e2]">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Cuenta bancaria</label>
                                <input type="text" name="cuenta_bancaria" maxlength="50" value="{{ old('cuenta_bancaria', $empresa->cuenta_bancaria ?? '') }}"
                                    class="w-full text-sm border border-slate-300 rounded-md px-3 py-2 focus:outline-none focus:ring-1 focus:ring-[#0407e2] focus:border-[#0407e2]">
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Cuenta interbancaria (CCI)</label>
                                <input type="text" name="cuenta_interbancaria" maxlength="30" value="{{ old('cuenta_interbancaria', $empresa->cuenta_interbancaria ?? '') }}"
                                    class="w-full text-sm border border-slate-300 rounded-md px-3 py-2 focus:outline-none focus:ring-1 focus:ring-[#0407e2] focus:border-[#0407e2]">
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Nº Cuenta de detracción</label>
                                <input type="text" name="cuenta_detraccion" maxlength="30" value="{{ old('cuenta_detraccion', $empresa->cuenta_detraccion ?? '') }}"
                                    class="w-full text-sm border border-slate-300 rounded-md px-3 py-2 focus:outline-none focus:ring-1 focus:ring-[#0407e2] focus:border-[#0407e2]">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-lg shadow-sm border border-slate-100 overflow-hidden flex flex-col justify-between">
                <div>
                    <div class="px-6 py-4 flex justify-between items-center" style="background-color: var(--active-pink);">
                        <h2 class="flex items-center gap-2 text-base font-semibold text-white">
                            <i class="fa-solid fa-qrcode"></i>Yape
                        </h2>
                    </div>

                    <div class="p-6 space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Número Yape</label>
                                <input type="text" name="yape_numero" maxlength="20" value="{{ old('yape_numero', $empresa->yape_numero ?? '') }}" placeholder="Ej. 987654321"
                                    class="w-full text-sm border border-slate-300 rounded-md px-3 py-2 focus:outline-none focus:ring-1 focus:ring-[#0407e2] focus:border-[#0407e2]">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Titular Yape</label>
                                <input type="text" name="yape_titular" maxlength="150" value="{{ old('yape_titular', $empresa->yape_titular ?? '') }}"
                                    class="w-full text-sm border border-slate-300 rounded-md px-3 py-2 focus:outline-none focus:ring-1 focus:ring-[#0407e2] focus:border-[#0407e2]">
                            </div>
                            @php
                                $qrYapeActual = $empresa->yape_qr ?? ($compania->yape_qr ?? null);
                            @endphp
                            <div class="md:col-span-2">
                                <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">QR Yape</label>
                                <label for="yape_qr" class="flex flex-col items-center justify-center w-36 h-44 border-2 border-dashed border-slate-300 rounded-lg cursor-pointer bg-slate-50 hover:bg-slate-100 transition-all overflow-hidden relative">
                                    <div id="preview-yape-qr"
                                        class="flex flex-col items-center justify-center w-full h-full text-slate-400">
                                        @if($qrYapeActual)
                                            <img src="{{ asset('storage/' . $qrYapeActual) }}" alt="QR Yape" class="w-full h-full object-cover">
                                        @else
                                            <span class="text-4xl font-light text-slate-300">+</span>
                                        @endif
                                    </div>

                                    <button type="button" id="quitar-yape-qr" onclick="quitarYapeQr(event)"
                                        class="{{ $qrYapeActual ? 'flex' : 'hidden' }} absolute top-1 right-1 w-6 h-6 bg-red-500 text-white rounded-full items-center justify-center text-sm font-bold hover:bg-red-600 z-10">
                                        x
                                    </button>

                                    <input type="hidden" name="eliminar_yape_qr" id="eliminar_yape_qr" value="0">
                                    <input type="file" id="yape_qr" name="yape_qr" accept="image/png,image/jpeg,image/webp,image/*" class="hidden"
                                        onchange="mostrarYapeQr(this)">
                                </label>
                                <p class="text-[11px] text-slate-400 mt-1">Imagen QR en PNG o JPG</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="flex justify-end">
            <button type="submit" class="px-6 py-2.5 rounded-md text-white text-sm font-semibold shadow-sm hover:opacity-95 transition"
                style="background-color: var(--active-pink);">
                Guardar cambios
            </button>
        </div>
    </form>
@endsection



