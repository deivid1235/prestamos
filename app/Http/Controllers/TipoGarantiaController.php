<?php

namespace App\Http\Controllers;

use App\Models\TipoGarantia;
use Illuminate\Http\Request;

class TipoGarantiaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tiposGarantia = TipoGarantia::all();
        return view('admin.configuracion.tipogarantia.index', compact('tiposGarantia'));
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
            'nombre' => 'required|string|max:100|unique:tipo_garantias,nombre',
            'descripcion' => 'nullable|string|max:255',
            'estado' => 'required|boolean',
        ]);

        $tipoGarantia = new TipoGarantia();
        $tipoGarantia->nombre = $request->nombre;
        $tipoGarantia->descripcion = $request->descripcion;
        $tipoGarantia->estado = $request->estado;
        $tipoGarantia->save();

        return redirect()->route('configuracion.tipogarantia')
            ->with('success', 'Tipo de garantía creado correctamente.');
    }


    /**
     * Display the specified resource.
     */
    public function show(TipoGarantia $tipoGarantia)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(TipoGarantia $tipoGarantia)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $tipoGarantia = TipoGarantia::findOrFail($id);
        $request->validate([
            'nombre' => 'required|string|max:100|unique:tipo_garantias,nombre,' . $id . ',id',
            'descripcion' => 'nullable|string|max:255',
            'estado' => 'required|boolean',
        ]);
        $tipoGarantia->nombre = $request->nombre;
        $tipoGarantia->descripcion = $request->descripcion;
        $tipoGarantia->estado = $request->estado;
        $tipoGarantia->save();
        return redirect()->route('configuracion.tipogarantia')
            ->with('success', 'Tipo de garantía actualizado correctamente.');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $tipoGarantia = TipoGarantia::findOrFail($id);
        $tipoGarantia->delete();
        return redirect()->route('configuracion.tipogarantia')
            ->with('success', 'Tipo de garantía eliminado correctamente.');
    }

}
