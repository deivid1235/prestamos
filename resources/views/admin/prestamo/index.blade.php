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
                            <th class="py-3.5 px-4 font-bold">Documento</th>
                            <th class="py-3.5 px-4 font-bold">Teléfono</th>
                            <th class="py-3.5 px-4 font-bold">Correo electrónico</th>
                            <th class="py-3.5 px-4 font-bold">Tipo de cliente</th>
                            <th class="py-3.5 px-4 font-bold">Estado</th>
                            <th class="py-3.5 px-4 font-bold text-right">Acciones</th>
                        </tr>
                    </thead>
                    
                </table>
            </div>

        </div>
        
    </div>

    <div id="modalNuevoPrestamo" class="hidden fixed inset-0 z-[99999] flex items-start justify-center pt-6 sm:pt-12 overflow-y-auto">
        <div class="absolute inset-0 bg-black/10" onclick="document.getElementById('modalNuevoPrestamo').classList.add('hidden')">
        </div>
        <div class="relative bg-white rounded-2xl shadow-xl w-full max-w-4xl mx-3 sm:mx-4 p-4 sm:p-6 my-4 sm:my-0">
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

                <input type="radio" name="tab_prestamo" id="ptab1" class="peer/ptab1 hidden" checked>
                <input type="radio" name="tab_prestamo" id="ptab2" class="peer/ptab2 hidden">
                <input type="radio" name="tab_prestamo" id="ptab3" class="peer/ptab3 hidden">
                <input type="radio" name="tab_prestamo" id="ptab4" class="peer/ptab4 hidden">
                <input type="radio" name="tab_prestamo" id="ptab5" class="peer/ptab5 hidden">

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
                                    data-dias="{{ $pp->cantidad }}">{{ $pp->nombre }} ({{ $pp->cantidad }} {{ $pp->unidad_id }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                        <label for="monto_a_pagar" class="block text-sm font-medium text-slate-700 mb-1">
                            Monto Total a Pagar</label>
                        <input type="text"id="monto_a_pagar"  placeholder="Se calculará automáticamente"readonly
                            class="w-full rounded-md border border-indigo-200 bg-indigo-50 px-3 py-2 text-sm font-semibold text-indigo-700 focus:outline-none">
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