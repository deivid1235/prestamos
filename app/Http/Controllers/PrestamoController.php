<?php

namespace App\Http\Controllers;
use App\Models\Cliente;
use App\Models\EstadoCivil;
use App\Models\PlazoPrestamo;
use App\Models\Prestamo;
use App\Models\TipoGarantia;
use App\Models\CuotaPrestamo;
use App\Models\TipoInteres;
use Carbon\Carbon;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PrestamoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $prestamos = Prestamo::with([
        'cliente',
        'plazoPrestamo',
        'cuotas'
    ])->latest()->paginate(10);
        $clientes = Cliente::where('estado', 1)->orderBy('nombre')->get();
        $estadosCiviles = EstadoCivil::orderBy('nombre')->get();
        $tiposInteres = TipoInteres::where('estado', 1)->orderBy('nombre')->get();
        $plazosPrestamo = PlazoPrestamo::where('estado', 1)->orderBy('cantidad')->get();
        $tiposGarantia = TipoGarantia::where('estado', 1)->orderBy('nombre')->get();
        return view('admin.prestamo.index', compact('prestamos','clientes','estadosCiviles','tiposInteres','plazosPrestamo','tiposGarantia'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $clientes = Cliente::where('estado', 1)->orderBy('nombre')->get();
        $estadosCiviles = EstadoCivil::orderBy('nombre')->get();
        $tiposInteres = TipoInteres::where('estado', 1)->orderBy('nombre')->get();
        $plazosPrestamo = PlazoPrestamo::where('estado', 1)->orderBy('cantidad')->get();
        $tiposGarantia = TipoGarantia::where('estado', 1)->orderBy('nombre')->get();
        return view('admin.prestamo.create', compact('clientes','estadosCiviles','tiposInteres','plazosPrestamo','tiposGarantia'));
    }

    /**
     * Store a newly created resource in storage.
     */
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'cliente_id' => 'required|exists:clientes,id',
            'estado_civil_id' => 'required|exists:estado_civils,id',
            'ocupacion' => 'nullable|string|max:100',
            'ingreso_mensual' => 'nullable|numeric|min:0',
            'lugar_trabajo' => 'nullable|string|max:150',
            'telefono' => 'nullable|string|max:20',
            'nombre_aval' => 'nullable|string|max:150',
            'monto' => 'required|numeric|min:0.01',
            'formato_pago' => 'required|string|max:50',
            'tipo_interes_id' => 'required|exists:tipo_interes,id',
            'tasa_interes' => 'required|numeric|min:0',
            'plazo_prestamo_id' => 'required|exists:plazo_prestamos,id',
            'proposito_prestamo' => 'nullable|string|max:255',
            'fecha_inicio' => 'nullable|date',
            'fecha_primer_pago' => 'required|date',
            'tipo_garantia_id' => 'required|exists:tipo_garantias,id',
            'valor_estimado' => 'nullable|numeric|min:0',
            'nota' => 'nullable|string',
            'foto_garantia' => 'nullable|image|max:5120',
            'dni_foto' => 'nullable|image|max:5120',
            'foto_vivienda' => 'nullable|image|max:5120',
            'recibo_luz' => 'nullable|image|max:5120',
            'foto_adicional' => 'nullable|image|max:5120',
            'cuotas' => 'required|json',
        ], [
            'cliente_id.required' => 'Debe seleccionar un cliente.',
            'cliente_id.exists' => 'El cliente seleccionado no existe.',
            'estado_civil_id.required' => 'Debe seleccionar un estado civil.',
            'estado_civil_id.exists' => 'El estado civil seleccionado no existe.',
            'monto.required' => 'El monto del préstamo es obligatorio.',
            'monto.numeric' => 'El monto debe ser numérico.',
            'monto.min' => 'El monto debe ser mayor que cero.',
            'formato_pago.required' => 'Debe seleccionar un formato de pago.',
            'tipo_interes_id.required' => 'Debe seleccionar un tipo de interés.',
            'tipo_interes_id.exists' => 'El tipo de interés seleccionado no existe.',
            'tasa_interes.required' => 'La tasa de interés es obligatoria.',
            'plazo_prestamo_id.required' => 'Debe seleccionar un plazo de préstamo.',
            'plazo_prestamo_id.exists' => 'El plazo seleccionado no existe.',
            'fecha_primer_pago.required' => 'La fecha del primer pago es obligatoria.',
            'tipo_garantia_id.required' => 'Debe seleccionar un tipo de garantía.',
            'tipo_garantia_id.exists' => 'El tipo de garantía seleccionado no existe.',
            'cuotas.required' => 'Debe generar las cuotas del préstamo.',
            'cuotas.json' => 'El cronograma de cuotas no tiene un formato válido.',
            'foto_garantia.image' => 'La foto de garantía debe ser una imagen.',
            'foto_garantia.max' => 'La foto de garantía no debe superar los 5 MB.',
            'dni_foto.image' => 'La foto del DNI debe ser una imagen.',
            'dni_foto.max' => 'La foto del DNI no debe superar los 5 MB.',
            'foto_vivienda.image' => 'La foto de vivienda debe ser una imagen.',
            'foto_vivienda.max' => 'La foto de vivienda no debe superar los 5 MB.',
            'recibo_luz.image' => 'El recibo de luz debe ser una imagen.',
            'recibo_luz.max' => 'El recibo de luz no debe superar los 5 MB.',
            'foto_adicional.image' => 'La foto adicional debe ser una imagen.',
            'foto_adicional.max' => 'La foto adicional no debe superar los 5 MB.',
        ]);
        $cuotas = json_decode($validated['cuotas'], true);
        if ( !is_array($cuotas) || empty($cuotas) ||!array_is_list($cuotas)
        ) {
            return back()
                ->withErrors(['cuotas' => 'No existen cuotas válidas para guardar.'])
                ->withInput();
        }
        $capitalAcumulado = 0;
        foreach ($cuotas as $index => $cuota) {
            if (!is_array($cuota)) {
                return back()
                    ->withErrors(['cuotas' => 'La cuota número ' . ($index + 1) .' tiene un formato incorrecto.'])
                    ->withInput();
            }
            $validator = Validator::make($cuota, [
                'numero_cuota' => 'required|integer|min:1',
                'fecha_vencimiento' => 'required|date',
                'monto_capital' => 'required|numeric|min:0',
                'monto_interes' => 'required|numeric|min:0',
                'monto_cuota' => 'required|numeric|min:0',
                'monto_pagado' => 'required|numeric|min:0',
                'saldo_pendiente' => 'required|numeric|min:0',
                'fecha_pago' => 'nullable|date',
                'estado' => 'required|in:pendiente,parcial,pagada,vencida',
                'observacion' => 'nullable|string',
            ]);
            if ($validator->fails()) {
                return back()
                    ->withErrors(['cuotas' => 'La cuota número ' . ($index + 1) .' contiene datos inválidos.'])
                    ->withInput();
            }
            if ((int) $cuota['numero_cuota'] !== ($index + 1)) {
                return back()
                    ->withErrors(['cuotas' => 'La numeración de las cuotas debe ser consecutiva.'])
                    ->withInput();
            }
            $totalCuota = round(
                (float) $cuota['monto_capital'] +
                (float) $cuota['monto_interes'],
                2
            );
            if (
                abs($totalCuota - (float) $cuota['monto_cuota']) > 0.01
            ) {
                return back()
                    ->withErrors(['cuotas' => 'El importe de la cuota número ' .
                            ($index + 1) .' no coincide con su capital más interés.'])
                    ->withInput();
            }
            if (
                abs((float) $cuota['monto_pagado']) > 0.001 ||
                !empty($cuota['fecha_pago']) ||
                $cuota['estado'] !== 'pendiente'
            ) {
                return back()
                    ->withErrors(['cuotas' => 'Las cuotas de un préstamo nuevo no deben tener pagos registrados.'])
                    ->withInput();
            }
            $capitalAcumulado = round(
                $capitalAcumulado + (float) $cuota['monto_capital'],
                2
            );
            $saldoEsperado = round(
                (float) $validated['monto'] - $capitalAcumulado,
                2
            );
            if ($saldoEsperado < 0 && abs($saldoEsperado) <= 0.01) {
                $saldoEsperado = 0;
            }
            if (
                abs( (float) $cuota['saldo_pendiente'] -
                    $saldoEsperado) > 0.01
            ) {
                return back()
                    ->withErrors([
                        'cuotas' => 'El saldo pendiente de la cuota número ' .($index + 1) .' es incorrecto. Saldo esperado: S/ ' .number_format($saldoEsperado, 2, '.', '')
                    ])->withInput();
            }
        }
        $plazo = DB::table('plazo_prestamos')->where('id', $validated['plazo_prestamo_id'])->first();
        if ( !$plazo || count($cuotas) != (int) $plazo->cantidad
        ) {
            return back()
                ->withErrors(['cuotas' => 'La cantidad de cuotas generadas no coincide con el plazo seleccionado.'])
                ->withInput();
        }
        $totalCapital = round(
            array_sum(array_column($cuotas, 'monto_capital')),
            2
        );
        if (
            abs($totalCapital - (float) $validated['monto']) > 0.01
        ) {
            return back()
                ->withErrors(['cuotas' => 'El total del capital de las cuotas no coincide con el monto del préstamo.'])
                ->withInput();
        }
        $ultimaCuota = end($cuotas);
        if (
            abs((float) $ultimaCuota['saldo_pendiente']) > 0.01
        ) {
            return back()
                ->withErrors(['cuotas' => 'El saldo pendiente de la última cuota debe ser S/ 0.00.'])
                ->withInput();
        }

        $documentos = ['foto_garantia','dni_foto','foto_vivienda','recibo_luz','foto_adicional'];
        $rutasDocumentos = [];
        $carpetaDocumentos = 'prestamos';
        try {
            if (!Storage::disk('public')->exists($carpetaDocumentos)) {
                Storage::disk('public')->makeDirectory($carpetaDocumentos);
            }
            $fechaVencimiento = max(
                array_column($cuotas, 'fecha_vencimiento')
            );
            DB::beginTransaction();
            foreach ($documentos as $documento) {
                if ($request->hasFile($documento)) {
                    $archivo = $request->file($documento);
                    $nombreArchivo = $documento . '_' .
                        uniqid() . '.' .
                        $archivo->getClientOriginalExtension();
                    $ruta = $archivo->storeAs(
                        $carpetaDocumentos,
                        $nombreArchivo,'public');
                    if (!$ruta) {
                        throw new \RuntimeException('No se pudo guardar el documento: ' . $documento );
                    }
                    $rutasDocumentos[$documento] = $ruta;
                } else {
                    $rutasDocumentos[$documento] = null;
                }
            }
            $prestamoId = DB::table('prestamos')->insertGetId([
                'cliente_id' => $validated['cliente_id'],
                'estado_civil_id' => $validated['estado_civil_id'],
                'ocupacion' => $validated['ocupacion'] ?? null,
                'ingreso_mensual' => $validated['ingreso_mensual'] ?? null,
                'lugar_trabajo' => $validated['lugar_trabajo'] ?? null,
                'telefono' => $validated['telefono'] ?? null,
                'nombre_aval' => $validated['nombre_aval'] ?? null,
                'monto' => $validated['monto'],
                'formato_pago' => $validated['formato_pago'],
                'tipo_interes_id' => $validated['tipo_interes_id'],
                'tasa_interes' => $validated['tasa_interes'],
                'plazo_prestamo_id' => $validated['plazo_prestamo_id'],
                'proposito_prestamo' => $validated['proposito_prestamo'] ?? null,
                'fecha_inicio' => $validated['fecha_inicio'] ?? null,
                'fecha_primer_pago' => $validated['fecha_primer_pago'],
                'fecha_vencimiento' => $fechaVencimiento,
                'tipo_garantia_id' => $validated['tipo_garantia_id'],
                'valor_estimado' => $validated['valor_estimado'] ?? null,
                'nota' => $validated['nota'] ?? null,
                'foto_garantia' => $rutasDocumentos['foto_garantia'],
                'dni_foto' => $rutasDocumentos['dni_foto'],
                'foto_vivienda' => $rutasDocumentos['foto_vivienda'],
                'recibo_luz' => $rutasDocumentos['recibo_luz'],
                'foto_adicional' => $rutasDocumentos['foto_adicional'],
                'estado' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $datosCuotas = [];
            foreach ($cuotas as $cuota) {
                $datosCuotas[] = [
                    'prestamo_id' => $prestamoId,
                    'numero_cuota' => $cuota['numero_cuota'],
                    'fecha_vencimiento' => $cuota['fecha_vencimiento'],
                    'monto_capital' => $cuota['monto_capital'],
                    'monto_interes' => $cuota['monto_interes'],
                    'monto_cuota' => $cuota['monto_cuota'],
                    'monto_pagado' => 0,
                    'saldo_pendiente' => $cuota['saldo_pendiente'],
                    'fecha_pago' => null,
                    'estado' => 'pendiente',
                    'observacion' => $cuota['observacion'] ?? null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
            DB::table('cuota_prestamos')->insert($datosCuotas);
            DB::commit();
            return redirect()
                ->back()
                ->with( 'success', '¡Préstamo, documentos y cronograma de cuotas registrados correctamente!');
        } catch (\Throwable $e) {
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }
            foreach ($rutasDocumentos as $ruta) {
                if ($ruta) {
                    Storage::disk('public')->delete($ruta);
                }
            }
            report($e);
            return back()
                ->withErrors(['error' => 'Ocurrió un error al registrar el préstamo. Verifica los datos e inténtalo nuevamente.'
                ])->withInput();
        }
    }


    /**
     * Display the specified resource.
     */
    public function show(Prestamo $prestamo)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Prestamo $prestamo)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */




public function update(Request $request, string $id)
{
    $prestamo = Prestamo::findOrFail($id);

    // ==========================================
    // 1. UNIFICAR EL NOMBRE DEL JSON DE CUOTAS
    // ==========================================

    // Tu JavaScript puede trabajar con cuotas_json,
    // pero el controlador utilizará siempre cuotas.
    if (!$request->filled('cuotas') && $request->filled('cuotas_json')) {
        $request->merge([
            'cuotas' => $request->input('cuotas_json')
        ]);
    }

    // ==========================================
    // 2. VALIDAR DATOS DEL PRÉSTAMO
    // ==========================================

    $validated = $request->validate([
        'cliente_id' => 'required|exists:clientes,id',
        'estado_civil_id' => 'required|exists:estado_civils,id',
        'ocupacion' => 'nullable|string|max:100',
        'ingreso_mensual' => 'nullable|numeric|min:0',
        'lugar_trabajo' => 'nullable|string|max:150',
        'telefono' => 'nullable|string|max:20',
        'nombre_aval' => 'nullable|string|max:150',

        'monto' => 'required|numeric|min:0.01',
        'formato_pago' => 'required|string|max:50',
        'tipo_interes_id' => 'required|exists:tipo_interes,id',
        'tasa_interes' => 'required|numeric|min:0',
        'plazo_prestamo_id' => 'required|exists:plazo_prestamos,id',

        'proposito_prestamo' => 'nullable|string|max:255',
        'fecha_inicio' => 'required|date',
        'fecha_primer_pago' => 'required|date|after_or_equal:fecha_inicio',

        'tipo_garantia_id' => 'nullable|exists:tipo_garantias,id',
        'valor_estimado' => 'nullable|numeric|min:0',
        'nota' => 'nullable|string',
        'estado' => 'required|string|max:50',

        'cuotas' => 'nullable|json',

        'foto_garantia' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        'dni_foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        'foto_vivienda' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        'recibo_luz' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        'foto_adicional' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
    ]);

    // ==========================================
    // 3. DETECTAR CAMBIOS EN LAS CONDICIONES
    // FINANCIERAS DEL PRÉSTAMO
    // ==========================================

    $fechaInicioAnterior = $prestamo->fecha_inicio
        ? \Carbon\Carbon::parse($prestamo->fecha_inicio)->format('Y-m-d')
        : null;

    $fechaPrimerPagoAnterior = $prestamo->fecha_primer_pago
        ? \Carbon\Carbon::parse($prestamo->fecha_primer_pago)->format('Y-m-d')
        : null;

    $modificaCondicionesFinancieras =
        round((float) $validated['monto'], 2) !==
        round((float) $prestamo->monto, 2)

        || $validated['formato_pago'] !== $prestamo->formato_pago

        || (int) $validated['tipo_interes_id'] !==
        (int) $prestamo->tipo_interes_id

        || round((float) $validated['tasa_interes'], 6) !==
        round((float) $prestamo->tasa_interes, 6)

        || (int) $validated['plazo_prestamo_id'] !==
        (int) $prestamo->plazo_prestamo_id

        || $validated['fecha_inicio'] !== $fechaInicioAnterior

        || $validated['fecha_primer_pago'] !== $fechaPrimerPagoAnterior;

    // ==========================================
    // 4. PREPARAR Y VALIDAR EL NUEVO CRONOGRAMA
    // ==========================================

    $cuotasValidadas = [];

    if ($modificaCondicionesFinancieras) {

        $cuotas = json_decode($validated['cuotas'] ?? '', true);

        if (!is_array($cuotas) || empty($cuotas) || !array_is_list($cuotas)) {
            return back()->withErrors([
                'cuotas' => 'Has modificado las condiciones del préstamo. Debes generar nuevamente las cuotas.'
            ])->withInput();
        }

        $plazo = \App\Models\PlazoPrestamo::findOrFail(
            $validated['plazo_prestamo_id']
        );

        if (count($cuotas) !== (int) $plazo->cantidad) {
            return back()->withErrors([
                'cuotas' => 'La cantidad de cuotas no coincide con el plazo seleccionado.'
            ])->withInput();
        }

        $capitalAcumulado = 0;

        foreach ($cuotas as $index => $cuota) {

            $cuotaValidada = Validator::make($cuota, [
                'numero_cuota' => 'required|integer|min:1',
                'fecha_vencimiento' => 'required|date',
                'monto_capital' => 'required|numeric|min:0',
                'monto_interes' => 'required|numeric|min:0',
                'monto_cuota' => 'required|numeric|min:0',
                'monto_pagado' => 'required|numeric|min:0',
                'saldo_pendiente' => 'required|numeric|min:0',
                'fecha_pago' => 'nullable|date',
                'estado' => 'required|in:pendiente,parcial,pagado,vencido',
                'observacion' => 'nullable|string|max:1000',
            ])->validate();

            if ((int) $cuotaValidada['numero_cuota'] !== $index + 1) {
                return back()->withErrors([
                    'cuotas' => 'La numeración de las cuotas no es válida.'
                ])->withInput();
            }

            $capital = round((float) $cuotaValidada['monto_capital'], 2);
            $interes = round((float) $cuotaValidada['monto_interes'], 2);
            $total = round((float) $cuotaValidada['monto_cuota'], 2);
            $pagado = round((float) $cuotaValidada['monto_pagado'], 2);

            if (abs($total - ($capital + $interes)) > 0.01) {
                return back()->withErrors([
                    'cuotas' => 'El total de una cuota no coincide con su capital e interés.'
                ])->withInput();
            }

            if ($pagado > $total + 0.01) {
                return back()->withErrors([
                    'cuotas' => 'El monto pagado no puede superar el total de la cuota.'
                ])->withInput();
            }

            // El nuevo cronograma debe empezar sin pagos.
            if ($pagado > 0 || !empty($cuotaValidada['fecha_pago'])) {
                return back()->withErrors([
                    'cuotas' => 'El nuevo cronograma debe generarse sin pagos anteriores.'
                ])->withInput();
            }

            $cuotaValidada['monto_capital'] = $capital;
            $cuotaValidada['monto_interes'] = $interes;
            $cuotaValidada['monto_cuota'] = $total;
            $cuotaValidada['monto_pagado'] = 0;
            $cuotaValidada['fecha_pago'] = null;
            $cuotaValidada['estado'] = 'pendiente';

            $capitalAcumulado += (int) round($capital * 100);

            $cuotasValidadas[] = $cuotaValidada;
        }

        // ==========================================
        // 5. VALIDAR EL CAPITAL TOTAL
        // ==========================================

        $montoPrestamoCentimos = (int) round(
            (float) $validated['monto'] * 100
        );

        if ($capitalAcumulado !== $montoPrestamoCentimos) {
            return back()->withErrors([
                'cuotas' =>
                    'El capital de las cuotas (S/ ' .
                    number_format($capitalAcumulado / 100, 2) .
                    ') no coincide con el préstamo (S/ ' .
                    number_format($montoPrestamoCentimos / 100, 2) .
                    '). Genera nuevamente las cuotas.'
            ])->withInput();
        }

        // ==========================================
        // 6. PROTEGER CUOTAS CON PAGOS REGISTRADOS
        // ==========================================

        $tienePagos = $prestamo->cuotas()
            ->where(function ($query) {
                $query->where('monto_pagado', '>', 0)
                    ->orWhereIn('estado', ['parcial', 'pagado']);
            })
            ->exists();

        if ($tienePagos) {
            return back()->withErrors([
                'cuotas' => 'No puedes reemplazar el cronograma porque existen cuotas con pagos registrados. Debes realizar una reestructuración del préstamo.'
            ])->withInput();
        }
    }

    // ==========================================
    // 7. CONFIGURAR DOCUMENTOS
    // ==========================================

    $documentos = [
        'foto_garantia',
        'dni_foto',
        'foto_vivienda',
        'recibo_luz',
        'foto_adicional',
    ];

    $archivosNuevos = [];
    $archivosAnteriores = [];

    DB::beginTransaction();

    try {

        // ==========================================
        // 8. GUARDAR DOCUMENTOS
        // ==========================================

        foreach ($documentos as $documento) {

            if ($request->hasFile($documento)) {

                $archivo = $request->file($documento);

                $nombreArchivo = $documento . '_' .
                    uniqid() . '.' .
                    $archivo->getClientOriginalExtension();

                $ruta = $archivo->storeAs(
                    'prestamos',
                    $nombreArchivo,
                    'public'
                );

                if (!$ruta) {
                    throw new \RuntimeException(
                        'No se pudo guardar el archivo: ' . $documento
                    );
                }

                $archivosNuevos[] = $ruta;

                if ($prestamo->{$documento}) {
                    $archivosAnteriores[] = $prestamo->{$documento};
                }

                $validated[$documento] = $ruta;
            }
        }

        // ==========================================
        // 9. ACTUALIZAR FECHA DE VENCIMIENTO
        // ==========================================

        unset($validated['cuotas']);

        if ($modificaCondicionesFinancieras) {
            $validated['fecha_vencimiento'] = max(
                array_column($cuotasValidadas, 'fecha_vencimiento')
            );
        }

        // ==========================================
        // 10. ACTUALIZAR DATOS DEL PRÉSTAMO
        // ==========================================

        foreach ($validated as $campo => $valor) {
            $prestamo->{$campo} = $valor;
        }

        $prestamo->save();

        // ==========================================
        // 11. ACTUALIZAR EL CRONOGRAMA
        // SOLAMENTE SI CAMBIARON LAS CONDICIONES
        // ==========================================

        if ($modificaCondicionesFinancieras) {

            $cuotasExistentes = $prestamo->cuotas()
                ->lockForUpdate()
                ->get()
                ->keyBy('numero_cuota');

            foreach ($cuotasValidadas as $cuota) {

                $numeroCuota = $cuota['numero_cuota'];

                $datosCuota = [
                    'numero_cuota' => $numeroCuota,
                    'fecha_vencimiento' => $cuota['fecha_vencimiento'],
                    'monto_capital' => $cuota['monto_capital'],
                    'monto_interes' => $cuota['monto_interes'],
                    'monto_cuota' => $cuota['monto_cuota'],
                    'monto_pagado' => 0,
                    'saldo_pendiente' => $cuota['saldo_pendiente'],
                    'fecha_pago' => null,
                    'estado' => 'pendiente',
                    'observacion' => $cuota['observacion'] ?? null,
                ];

                $cuotaExistente = $cuotasExistentes->get($numeroCuota);

                if ($cuotaExistente) {

                    foreach ($datosCuota as $campo => $valor) {
                        $cuotaExistente->{$campo} = $valor;
                    }

                    $cuotaExistente->save();

                    $cuotasExistentes->forget($numeroCuota);

                } else {

                    $nuevaCuota = $prestamo->cuotas()->make();

                    foreach ($datosCuota as $campo => $valor) {
                        $nuevaCuota->{$campo} = $valor;
                    }

                    $nuevaCuota->save();
                }
            }

            // Eliminar las cuotas sobrantes.
            // Solo se llega aquí si no hay pagos registrados.

            foreach ($cuotasExistentes as $cuotaExistente) {
                $cuotaExistente->delete();
            }
        }

        // ==========================================
        // 12. CONFIRMAR
        // ==========================================

        DB::commit();

        foreach ($archivosAnteriores as $archivoAnterior) {
            Storage::disk('public')->delete($archivoAnterior);
        }

        return redirect()
            ->route('admin.prestamo')
            ->with(
                'success',
                $modificaCondicionesFinancieras
                    ? 'Préstamo y nuevo cronograma de cuotas actualizados correctamente.'
                    : 'Préstamo actualizado correctamente. Las cuotas existentes se conservaron.'
            );

    } catch (\Throwable $e) {

        DB::rollBack();

        foreach ($archivosNuevos as $archivoNuevo) {
            Storage::disk('public')->delete($archivoNuevo);
        }

        report($e);

        return back()
            ->with('error', 'Error al actualizar el préstamo: ' . $e->getMessage())
            ->withInput();
    }
}




    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Prestamo $prestamo)
    {
        //
    }


 



}
