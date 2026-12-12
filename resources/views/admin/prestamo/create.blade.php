@extends('layouts.admin.app')
@section('title', 'Nuevo Prestamo')
@section('js')
@endsection
@section('content')
    @php
        $inp = 'w-full rounded-md border border-slate-300 bg-white pl-10 pr-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400';
        $lbl = 'block text-sm font-medium text-slate-700 mb-1';
        $ico = 'absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm pointer-events-none';
    @endphp
    <h1 class="flex items-center gap-2 text-sm font-semibold text-slate-700 mb-6">
        <i class="fa-solid fa-hand-holding-dollar text-slate-600"></i>
        Crear nuevo Préstamos
    </h1>
    <form action="{{ route('admin.prestamo.store') }}" method="POST" enctype="multipart/form-data" class="pb-24">
        @csrf
        <input type="hidden" name="cuotas" id="cuotas_json" value="">
        <div class="grid grid-cols-1 xl:grid-cols-3 gap-x-10 gap-y-10">
            <div class="xl:col-span-2 space-y-10">
                <section>
                    <h2 class="flex items-center gap-2 text-sm font-semibold text-slate-800 pb-2 mb-4 border-b border-slate-200" >
                        <span class="w-7 h-7 rounded-full flex items-center justify-center text-xs" style="background-color: #e5f3fb; color: #269ad5;">1</span>
                        <i class="fa-solid fa-user-check" style="color: #269ad5;"></i>
                        Cliente y Perfil
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        
                        <div class="md:col-span-2">
                            <label for="cliente_id" class="{{ $lbl }}">
                                Cliente <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <i class="fa-solid fa-user {{ $ico }}"></i>

                                <select id="cliente_id" name="cliente_id" required>
                                    <option value="">Buscar cliente por nombre o DNI...</option>

                                    @foreach($clientes ?? [] as $cli)
                                        <option value="{{ $cli->id }}">
                                            {{ $cli->nombre }} {{ $cli->apellidos }} ({{ $cli->numero_documento }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div>
                            <label for="estado_civil_id" class="{{ $lbl }}">Estado Civil <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <i class="fa-solid fa-ring {{ $ico }}"></i>
                                <select id="estado_civil_id" name="estado_civil_id" required class="{{ $inp }}">
                                    <option value="">Seleccione estado civil...</option>
                                    @foreach($estadosCiviles ?? [] as $ec)
                                        <option value="{{ $ec->id }}">{{ $ec->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div>
                            <label for="telefono" class="{{ $lbl }}">Teléfono</label>
                            <div class="relative">
                                <i class="fa-solid fa-phone {{ $ico }}"></i>
                                <input type="text" id="telefono" name="telefono" maxlength="20" class="{{ $inp }}">
                            </div>
                        </div>
                        <div>
                            <label for="ocupacion" class="{{ $lbl }}">Ocupación</label>
                            <div class="relative">
                                <i class="fa-solid fa-briefcase {{ $ico }}"></i>
                                <input type="text" id="ocupacion" name="ocupacion" maxlength="100" class="{{ $inp }}">
                            </div>
                        </div>
                        <div>
                            <label for="ingreso_mensual" class="{{ $lbl }}">Ingreso Mensual</label>
                            <div class="relative">
                                <i class="fa-solid fa-money-bill-wave {{ $ico }}"></i>
                                <input type="number" step="0.01" min="0" id="ingreso_mensual" name="ingreso_mensual" placeholder="0.00" class="{{ $inp }}">
                            </div>
                        </div>
                        <div>
                            <label for="lugar_trabajo" class="{{ $lbl }}">Lugar de Trabajo</label>
                            <div class="relative">
                                <i class="fa-solid fa-building {{ $ico }}"></i>
                                <input type="text" id="lugar_trabajo" name="lugar_trabajo" maxlength="150" class="{{ $inp }}">
                            </div>
                        </div>
                        <div>
                            <label for="nombre_aval" class="{{ $lbl }}">Nombre del Aval</label>
                            <div class="relative">
                                <i class="fa-solid fa-user-shield {{ $ico }}"></i>
                                <input type="text" id="nombre_aval" name="nombre_aval" maxlength="150" class="{{ $inp }}">
                            </div>
                        </div>
                    </div>
                </section>

                {{-- PRÉSTAMO Y PLAZOS --}}
                <section>
                    <h2 class="flex items-center gap-2 text-sm font-semibold text-slate-800 pb-2 mb-4 border-b border-slate-200">
                        <span class="w-7 h-7 rounded-full flex items-center justify-center text-xs" style="background-color: #e5f3fb; color: #269ad5;">2</span>
                        <i class="fa-solid fa-hand-holding-dollar" style="color: #269ad5;"></i>
                        Préstamo y Plazos
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label for="monto" class="{{ $lbl }}">Monto del Préstamo <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <i class="fa-solid fa-coins {{ $ico }}"></i>
                                <input type="number" step="0.01" min="0" id="monto" name="monto" placeholder="0.00" required class="{{ $inp }}">
                            </div>
                        </div>
                        <div>
                            <label for="tipo_interes_id" class="{{ $lbl }}">Tipo de Interés <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <i class="fa-solid fa-percent {{ $ico }}"></i>
                                <select id="tipo_interes_id" name="tipo_interes_id" required class="{{ $inp }}">
                                    <option value="">Seleccione tipo de interés...</option>
                                    @foreach($tiposInteres ?? [] as $ti)
                                        <option value="{{ $ti->id }}" data-tipo="{{ strtolower($ti->nombre) }}">{{ $ti->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div>
                            <label for="tasa_interes" class="{{ $lbl }}">Tasa de Interés (%)</label>
                            <div class="relative">
                                <i class="fa-solid fa-chart-line {{ $ico }}"></i>
                                <input type="number" step="0.01" min="0" id="tasa_interes" name="tasa_interes" placeholder="0.00" class="{{ $inp }}">
                            </div>
                        </div>
                        <div>
                            <label for="plazo_prestamo_id" class="{{ $lbl }}">Plazo de Préstamo <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <i class="fa-solid fa-hourglass-half {{ $ico }}"></i>
                                <select id="plazo_prestamo_id" name="plazo_prestamo_id" required class="{{ $inp }}">
                                    <option value="">Seleccione plazo...</option>
                                    @foreach($plazosPrestamo ?? [] as $pp)
                                        <option value="{{ $pp->id }}" data-cantidad="{{ $pp->cantidad }}">{{ $pp->nombre }} ({{ $pp->cantidad }} {{ $pp->unidad_id }})</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div>
                            <label for="formato_pago" class="{{ $lbl }}">Formato de Pago</label>
                            <div class="relative">
                                <i class="fa-solid fa-credit-card {{ $ico }}"></i>
                                <input type="text" id="formato_pago" name="formato_pago" maxlength="50" placeholder="Ej. Diario, Semanal, Mensual" class="{{ $inp }}">
                            </div>
                        </div>
                        <div>
                            <label for="proposito_prestamo" class="{{ $lbl }}">Propósito del Préstamo</label>
                            <div class="relative">
                                <i class="fa-solid fa-bullseye {{ $ico }}"></i>
                                <input type="text" id="proposito_prestamo" name="proposito_prestamo" maxlength="255" class="{{ $inp }}">
                            </div>
                        </div>
                        <div>
                            <label for="fecha_inicio" class="{{ $lbl }}">Fecha de Inicio</label>
                            <div class="relative">
                                <i class="fa-solid fa-calendar-day {{ $ico }}"></i>
                                <input type="date" id="fecha_inicio" name="fecha_inicio" class="{{ $inp }}">
                            </div>
                        </div>
                        <div>
                            <label for="fecha_primer_pago" class="{{ $lbl }}">Fecha Primer Pago</label>
                            <div class="relative">
                                <i class="fa-solid fa-calendar-check {{ $ico }}"></i>
                                <input type="date" id="fecha_primer_pago" name="fecha_primer_pago" class="{{ $inp }}">
                            </div>
                        </div>
                        <div>
                            <label for="fecha_vencimiento" class="{{ $lbl }}">Fecha de Vencimiento</label>
                            <div class="relative">
                                <i class="fa-solid fa-calendar-xmark {{ $ico }}"></i>
                                <input type="date" id="fecha_vencimiento" name="fecha_vencimiento" class="{{ $inp }}">
                            </div>
                        </div>
                    </div>
                </section>
            </div>

            {{-- COLUMNA DERECHA --}}
            <div class="space-y-10">
                {{-- GARANTÍA --}}
                <section>
                    <h2 class="flex items-center gap-2 text-sm font-semibold text-slate-800 pb-2 mb-4 border-b border-slate-200">
                        <span class="w-7 h-7 rounded-full flex items-center justify-center text-xs" style="background-color: #e5f3fb; color: #269ad5;">3</span>
                        <i class="fa-solid fa-shield-halved" style="color: #269ad5;"></i>
                        Garantía
                    </h2>
                    <div class="space-y-4">
                        <div>
                            <label for="tipo_garantia_id" class="{{ $lbl }}">Tipo de Garantía <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <i class="fa-solid fa-lock {{ $ico }}"></i>
                                <select id="tipo_garantia_id" name="tipo_garantia_id" required class="{{ $inp }}">
                                    <option value="">Seleccione tipo de garantía...</option>
                                    @foreach($tiposGarantia ?? [] as $tg)
                                        <option value="{{ $tg->id }}">{{ $tg->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div>
                            <label for="valor_estimado" class="{{ $lbl }}">Valor Estimado</label>
                            <div class="relative">
                                <i class="fa-solid fa-sack-dollar {{ $ico }}"></i>
                                <input type="number" step="0.01" min="0" id="valor_estimado" name="valor_estimado" placeholder="0.00" class="{{ $inp }}">
                            </div>
                        </div>
                    </div>
                </section>

                {{-- OTROS --}}
                <section>
                    <h2 class="flex items-center gap-2 text-sm font-semibold text-slate-800 pb-2 mb-4 border-b border-slate-200">
                        <span class="w-7 h-7 rounded-full flex items-center justify-center text-xs" style="background-color: #e5f3fb; color: #269ad5;">4</span>
                        <i class="fa-solid fa-circle-info" style="color: #269ad5;"></i>
                        Otros
                    </h2>
                    <div class="space-y-4">
                        <div>
                            <label for="nota_prestamo" class="{{ $lbl }}">Nota / Observaciones</label>
                            <div class="relative">
                                <i class="fa-solid fa-note-sticky absolute left-3 top-3 text-slate-400 text-sm pointer-events-none"></i>
                                <textarea id="nota_prestamo" name="nota" rows="4" class="{{ $inp }}"></textarea>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">
                                <i class="fa-solid fa-toggle-on text-slate-400 mr-1"></i>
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
                </section>
            </div>

            {{-- ARCHIVOS / FOTOS --}}
            <section class="xl:col-span-3">
                <h2 class="flex items-center gap-2 text-sm font-semibold text-slate-800 pb-2 mb-4 border-b border-slate-200">
                    <span class="w-7 h-7 rounded-full flex items-center justify-center text-xs" style="background-color: #e5f3fb; color: #269ad5;">5</span>
                    <i class="fa-solid fa-folder-open" style="color: #269ad5;"></i>
                    Archivos / Fotos
                </h2>
                @php
                    $archivos = [
                        'foto_garantia'  => ['Foto de Garantía', 'Vista previa garantía', 'fa-camera'],
                        'dni_foto'       => ['Foto DNI', 'Vista previa DNI', 'fa-id-card'],
                        'foto_vivienda'  => ['Foto de Vivienda', 'Vista previa vivienda', 'fa-house'],
                        'recibo_luz'     => ['Recibo de Luz', 'Vista previa recibo de luz', 'fa-lightbulb'],
                        'foto_adicional' => ['Foto Adicional', 'Vista previa adicional', 'fa-image'],
                    ];
                @endphp
                <div class="flex flex-wrap gap-6">
                    @foreach($archivos as $campo => [$titulo, $alt, $icono])
                        @php $slug = str_replace('_', '-', $campo); @endphp
                        <div>
                            <label for="{{ $campo }}" class="block text-sm font-medium text-slate-700 mb-2">
                                <i class="fa-solid {{ $icono }} text-slate-400 mr-1"></i>
                                {{ $titulo }}
                            </label>
                            <div class="relative w-36 h-40">
                                <label for="{{ $campo }}" class="group relative flex flex-col items-center justify-center w-full h-full rounded-2xl border-2 border-dashed border-slate-300 bg-white hover:border-indigo-400 hover:bg-slate-50/60 transition cursor-pointer overflow-hidden">
                                    <img id="preview-{{ $slug }}" class="hidden w-full h-full object-cover absolute inset-0" alt="{{ $alt }}">
                                    <div id="placeholder-{{ $slug }}" class="flex flex-col items-center justify-center">
                                        <i class="fa-solid fa-plus text-xl text-slate-400 group-hover:text-indigo-500 mb-1.5 transition"></i>
                                        <span class="text-xs font-medium text-slate-400 group-hover:text-slate-600 transition">Subir imagen</span>
                                    </div>
                                    <input type="file" id="{{ $campo }}" name="{{ $campo }}" accept="image/png,image/jpeg,image/webp" class="sr-only">
                                </label>
                                <button type="button" id="eliminar-{{ $slug }}"
                                    class="hidden absolute -top-2 -right-2 z-10 w-7 h-7 rounded-full bg-red-500 text-white shadow-md hover:bg-red-600 transition items-center justify-center">
                                    <i class="fa-solid fa-xmark text-sm"></i>
                                </button>
                            </div>
                            <p class="text-xs text-slate-400 mt-2">PNG, JPG o WEBP.</p>
                        </div>
                    @endforeach
                </div>
            </section>

            {{-- CUOTAS DE PRÉSTAMO --}}
            <section class="xl:col-span-3">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-2 mb-4 border-b border-slate-200">
                    <div>
                        <h2 class="flex items-center gap-2 text-sm font-semibold text-slate-800">
                            <span class="w-7 h-7 rounded-full flex items-center justify-center text-xs"
                                style="background-color: #e5f3fb; color: #269ad5;">6</span>
                            <i class="fas fa-calendar-alt" style="color: #269ad5;"></i>
                            Cronograma de Cuotas
                        </h2>
                        <p class="text-xs text-slate-500 mt-1">Detalle completo de las cuotas del préstamo generado.</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span id="cantidadCuotas" class="inline-flex items-center px-3 py-2 rounded-lg text-sm font-semibold"
                            style="background-color: #e5f3fb; color: #269ad5;">
                            <i class="fas fa-list-ol mr-2"></i>
                            0 cuotas
                        </span>
                        <button type="button" id="btnGenerarCuotas" class="inline-flex items-center justify-center px-4 py-2 text-white rounded-lg text-sm font-medium transition shadow-sm"
                            style="background-color: #269ad5;"  onmouseover="this.style.backgroundColor='#2088bd'" onmouseout="this.style.backgroundColor='#269ad5'">
                            <i class="fas fa-calculator mr-2"></i>
                            Generar cuotas
                        </button>
                    </div>
                </div>

                <div id="mensajeSinCuotas" class="flex flex-col items-center justify-center py-10 px-4 text-center">
                    <div class="w-16 h-16 rounded-full flex items-center justify-center mb-3"
                        style="background-color: #e5f3fb;">
                        <i class="fas fa-calendar-times text-2xl" style="color: #269ad5;"></i>
                    </div>
                    <h4 class="text-sm font-semibold text-slate-700">No hay cuotas generadas</h4>
                    <p class="text-xs text-slate-500 mt-1 max-w-sm">
                        Completa los datos del préstamo y presiona el botón Generar cuotas para visualizar el cronograma de pagos.
                    </p>
                </div>

                <div id="contenedorCuotas" class="hidden">
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mb-4">
                        <div class="bg-blue-50 border border-blue-100 rounded-lg p-3">
                            <div class="flex items-center justify-between">
                                <p class="text-xs text-blue-600 font-medium">Total capital</p>
                                <i class="fas fa-money-bill-wave text-blue-400"></i>
                            </div>
                            <p id="totalCapital" class="text-lg font-bold text-blue-800 mt-1">S/ 0.00</p>
                        </div>
                        <div class="bg-amber-50 border border-amber-100 rounded-lg p-3">
                            <div class="flex items-center justify-between">
                                <p class="text-xs text-amber-600 font-medium">Total intereses</p>
                                <i class="fas fa-percent text-amber-400"></i>
                            </div>
                            <p id="totalInteres" class="text-lg font-bold text-amber-800 mt-1">S/ 0.00</p>
                        </div>
                        <div class="bg-emerald-50 border border-emerald-100 rounded-lg p-3">
                            <div class="flex items-center justify-between">
                                <p class="text-xs text-emerald-600 font-medium">Total a pagar</p>
                                <i class="fas fa-wallet text-emerald-400"></i>
                            </div>
                            <p id="totalCuotas" class="text-lg font-bold text-emerald-800 mt-1">S/ 0.00</p>
                        </div>
                    </div>

                    <div class="border border-slate-200 rounded-lg overflow-hidden bg-white">
                        <div class="overflow-x-auto overflow-y-auto max-h-[320px]">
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
                                <tbody id="tbodyCuotas" class="divide-y divide-slate-100"></tbody>
                                <tfoot class="sticky bottom-0 bg-slate-100 font-bold text-slate-800 border-t border-slate-200">
                                    <tr>
                                        <td colspan="2" class="px-4 py-3">TOTALES</td>
                                        <td id="footerCapital" class="px-4 py-3 text-right">S/ 0.00</td>
                                        <td id="footerInteres" class="px-4 py-3 text-right">S/ 0.00</td>
                                        <td id="footerCuotas" class="px-4 py-3 text-right">S/ 0.00</td>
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
            </section>
        </div>

        {{-- BARRA DE ACCIONES FIJA --}}
        <div class="fixed bottom-0 inset-x-0 z-40 backdrop-blur border-t border-slate-200">
            <div class="flex justify-end gap-3 px-6 py-3">
                <a href="{{ route('admin.prestamo') }}"
                    class="px-5 py-2 rounded-md border border-slate-300 text-slate-700 text-sm font-medium hover:bg-slate-50">
                    Cancelar
                </a>
                <button type="submit" class="px-5 py-2 rounded-md text-white text-sm font-medium bg-indigo-600 hover:bg-indigo-700"
                    style="background-color: var(--active-pink);">
                    Guardar
                </button>
            </div>
        </div>
    </form>
@endsection