<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\EstadoCivil;
use App\Models\Genero;
use App\Models\NivelRiesgo;
use App\Models\TipoCliente;
use App\Models\TipoDocumento;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ClienteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $clientes = Cliente::with(['tipoDocumentos','genero','estadoCivil','tipoCliente','nivelRiesgo'])->paginate(6)->withQueryString();
        $tipoDocumentos = TipoDocumento::where('estado', true)->get();
        $generos = Genero::where('estado', true)->get();
        $estadosCiviles = EstadoCivil::where('estado', true)->get();
        $tiposCliente = TipoCliente::where('estado', true)->get();
        $nivelesRiesgo = NivelRiesgo::where('estado', true)->get();
        return view('admin.cliente.index', compact( 'clientes','tipoDocumentos','generos','estadosCiviles','tiposCliente', 'nivelesRiesgo'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'apellidos' => 'required|string|max:100',
            'tipodocumento_id' => 'required|exists:tipo_documentos,id',
            'numero_documento' => 'required|string|max:20|unique:clientes,numero_documento',
            'nacionalidad' => 'required|string|max:100',
            'fecha_nacimiento' => 'required|date|before:today',
            'genero_id' => 'required|exists:generos,id',
            'estado_civil_id' => 'required|exists:estado_civils,id',
            'tipo_cliente_id' => 'required|exists:tipo_clientes,id',
            'ocupacion' => 'nullable|string|max:100',
            'empresa' => 'nullable|string|max:150',
            'cargo' => 'nullable|string|max:100',
            'telefono_trabajo' => 'nullable|string|max:20',
            'ingreso_mensual' => 'nullable|numeric|min:0',
            'gastos_mensuales' => 'nullable|numeric|min:0',
            'capacidad_pago' => 'nullable|numeric|min:0',
            'deudas' => 'nullable|numeric|min:0',
            'banco_principal' => 'nullable|string|max:100',
            'numero_cuenta' => 'nullable|string|max:30',
            'nivel_riesgo_id' => 'nullable|exists:nivel_riesgos,id',
            'score_financiero' => 'nullable|integer|min:0',
            'direccion_completa' => 'nullable|string|max:255',
            'distrito' => 'nullable|string|max:100',
            'ciudad' => 'nullable|string|max:100',
            'codigo_postal' => 'nullable|string|max:15',
            'telefono_personal' => 'required|string|max:20',
            'correo_electronico' => 'nullable|email|max:150',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'foto_dni' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'nota' => 'nullable|string',
            'estado' => 'sometimes|boolean',
        ]);
        DB::transaction(function () use ($request) {
            $cliente = new Cliente();
            $cliente->nombre = $request->nombre;
            $cliente->apellidos = $request->apellidos;
            $cliente->tipodocumento_id = $request->tipodocumento_id;
            $cliente->numero_documento = $request->numero_documento;
            $cliente->nacionalidad = $request->nacionalidad;
            $cliente->fecha_nacimiento = $request->fecha_nacimiento;
            $cliente->genero_id = $request->genero_id;
            $cliente->estado_civil_id = $request->estado_civil_id;
            $cliente->tipo_cliente_id = $request->tipo_cliente_id;
            $cliente->ocupacion = $request->ocupacion;
            $cliente->empresa = $request->empresa;
            $cliente->cargo = $request->cargo;
            $cliente->telefono_trabajo = $request->telefono_trabajo;
            $cliente->ingreso_mensual = $request->ingreso_mensual;
            $cliente->gastos_mensuales = $request->gastos_mensuales;
            $cliente->capacidad_pago = $request->capacidad_pago;
            $cliente->deudas = $request->deudas;
            $cliente->banco_principal = $request->banco_principal;
            $cliente->numero_cuenta = $request->numero_cuenta;
            $cliente->nivel_riesgo_id = $request->nivel_riesgo_id;
            $cliente->score_financiero = $request->score_financiero;
            $cliente->direccion_completa = $request->direccion_completa;
            $cliente->distrito = $request->distrito;
            $cliente->ciudad = $request->ciudad;
            $cliente->codigo_postal = $request->codigo_postal;
            $cliente->telefono_personal = $request->telefono_personal;
            $cliente->correo_electronico = $request->correo_electronico;
            $cliente->nota = $request->nota;
            $cliente->estado = $request->boolean('estado', true);
            $cliente->save();
            if ($request->hasFile('foto')) {
                $cliente->foto = $request->file('foto')
                    ->store("clientes/{$cliente->id}", 'public');
            }
            if ($request->hasFile('foto_dni')) {
                $cliente->foto_dni = $request->file('foto_dni')
                    ->store("clientes/{$cliente->id}", 'public');
            }
            $contenidoQR = route('admin.cliente') . '?id=' . $cliente->id;
            $codigoQR = QrCode::format('svg')->size(300)->margin(2)->generate($contenidoQR);
            $rutaQR = "clientes/{$cliente->id}/codigo_qr.svg";
            Storage::disk('public')->put($rutaQR, $codigoQR);
            $cliente->codigo_qr = $rutaQR;
            $cliente->save();
        });
        return redirect()->route('admin.cliente')
            ->with('success', 'Cliente registrado correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Cliente $cliente)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Cliente $cliente)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $cliente = Cliente::findOrFail($id);
        $datos = $request->validate(['nombre' => 'required|string|max:100','apellidos' => 'required|string|max:100','tipodocumento_id' => 'required|exists:tipo_documentos,id',
            'numero_documento' => ['required','string','max:20',Rule::unique('clientes', 'numero_documento')->ignore($id),],
            'nacionalidad' => 'required|string|max:100',
            'fecha_nacimiento' => 'required|date|before:today',
            'genero_id' => 'required|exists:generos,id',
            'estado_civil_id' => 'required|exists:estado_civils,id',
            'tipo_cliente_id' => 'required|exists:tipo_clientes,id',
            'ocupacion' => 'nullable|string|max:100',
            'empresa' => 'nullable|string|max:150',
            'cargo' => 'nullable|string|max:100',
            'telefono_trabajo' => 'nullable|string|max:20',
            'ingreso_mensual' => 'nullable|numeric|min:0',
            'gastos_mensuales' => 'nullable|numeric|min:0',
            'capacidad_pago' => 'nullable|numeric|min:0',
            'deudas' => 'nullable|numeric|min:0',
            'banco_principal' => 'nullable|string|max:100',
            'numero_cuenta' => 'nullable|string|max:30',
            'nivel_riesgo_id' => 'nullable|exists:nivel_riesgos,id',
            'score_financiero' => 'nullable|integer|min:0',
            'direccion_completa' => 'nullable|string|max:255',
            'distrito' => 'nullable|string|max:100',
            'ciudad' => 'nullable|string|max:100',
            'codigo_postal' => 'nullable|string|max:15',
            'telefono_personal' => 'required|string|max:20',
            'correo_electronico' => 'nullable|email|max:150',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'foto_dni' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'nota' => 'nullable|string',
            'estado' => 'sometimes|boolean',
        ]);

        $fotoAnterior = $cliente->foto;
        $fotoDniAnterior = $cliente->foto_dni;
        DB::transaction(function () use ($request, $cliente, $datos) {
            foreach ($datos as $campo => $valor) {
                if (!in_array($campo, ['foto', 'foto_dni'])) {
                    $cliente->$campo = $valor;
                }
            }
            if ($request->hasFile('foto')) {
                $cliente->foto = $request->file('foto')
                    ->store("clientes/{$cliente->id}", 'public');
            }
            if ($request->hasFile('foto_dni')) {
                $cliente->foto_dni = $request->file('foto_dni')
                    ->store("clientes/{$cliente->id}", 'public');
            }
            $cliente->save();
        });
        if ($request->hasFile('foto') && $fotoAnterior) {
            Storage::disk('public')->delete($fotoAnterior);
        }
        if ($request->hasFile('foto_dni') && $fotoDniAnterior) {
            Storage::disk('public')->delete($fotoDniAnterior);
        }
        return redirect()->route('admin.cliente')
            ->with('success', 'Cliente actualizado correctamente.');
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $cliente = Cliente::findOrFail($id);
        if ($cliente->foto) {
            Storage::disk('public')->delete($cliente->foto);
        }
        if ($cliente->foto_dni) {
            Storage::disk('public')->delete($cliente->foto_dni);
        }
        if ($cliente->codigo_qr) {
            Storage::disk('public')->delete($cliente->codigo_qr);
        }
        $cliente->delete();
        return redirect()
            ->route('admin.cliente')
            ->with('success', 'Cliente y sus archivos eliminados correctamente.');
    }


}
