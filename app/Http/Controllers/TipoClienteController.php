<?php

namespace App\Http\Controllers;

use App\Models\TipoCliente;
use App\Models\TipoDocumento;
use Illuminate\Http\Request;

class TipoClienteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tiposCliente = TipoCliente::all();
        return view('admin.configuracion.tipocliente.index', compact('tiposCliente'));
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
            'nombre' => 'required|string|max:100|unique:tipo_clientes,nombre',
            'descripcion' => 'nullable|string|max:255',
            'estado' => 'required|boolean',
        ]);

        $tipoCliente = new TipoCliente();
        $tipoCliente->nombre = $request->nombre;
        $tipoCliente->descripcion = $request->descripcion;
        $tipoCliente->estado = $request->estado;
        $tipoCliente->save();

        return redirect()->route('configuracion.tipocliente')
            ->with('success', 'Tipo de cliente creado correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(TipoCliente $tipoCliente)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(TipoCliente $tipoCliente)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nombre' => 'required|string|max:100|unique:tipo_clientes,nombre,' . $id,
            'descripcion' => 'nullable|string|max:255',
            'estado' => 'required|boolean',
        ]);

        $tipoCliente = TipoCliente::findOrFail($id);
        $tipoCliente->nombre = $request->nombre;
        $tipoCliente->descripcion = $request->descripcion;
        $tipoCliente->estado = $request->estado;
        $tipoCliente->save();

        return redirect()->route('configuracion.tipocliente')
            ->with('success', 'Tipo de cliente actualizado correctamente.');
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $tipoCliente = TipoCliente::findOrFail($id);
        $tipoCliente->delete();

        return redirect()->route('configuracion.tipocliente')
            ->with('success', 'Tipo de cliente eliminado correctamente.');
    }
}
