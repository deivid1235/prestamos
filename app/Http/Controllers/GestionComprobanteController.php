<?php

namespace App\Http\Controllers;

use App\Models\GestionComprobante;
use Illuminate\Http\Request;

class GestionComprobanteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $comprobantes = GestionComprobante::all();
        return view('admin.configuracion.comprobante.index', compact('comprobantes'));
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
            'codigo' => 'required|string|max:10|unique:gestion_comprobantes,codigo',
            'nombre' => 'required|string|max:100',
            'descripcion' => 'nullable|string|max:255',
            'estado' => 'required|in:activo,inactivo',
        ]);

        $comprobante = new GestionComprobante();
        $comprobante->codigo = $request->codigo;
        $comprobante->nombre = $request->nombre;
        $comprobante->descripcion = $request->descripcion;
        $comprobante->estado = $request->estado;
        $comprobante->save();

        return redirect()->route('configuracion.comprobante')
            ->with('success', 'Comprobante creado correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(GestionComprobante $gestionComprobante)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(GestionComprobante $gestionComprobante)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'codigo' => 'required|string|max:10|unique:gestion_comprobantes,codigo,' . $id,
            'nombre' => 'required|string|max:100',
            'descripcion' => 'nullable|string|max:255',
            'estado' => 'required|in:activo,inactivo',
        ]);

        $comprobante = GestionComprobante::findOrFail($id);
        $comprobante->codigo = $request->codigo;
        $comprobante->nombre = $request->nombre;
        $comprobante->descripcion = $request->descripcion;
        $comprobante->estado = $request->estado;
        $comprobante->save();

        return redirect()->route('configuracion.comprobante')
            ->with('success', 'Comprobante actualizado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $comprobante = GestionComprobante::findOrFail($id);
        $comprobante->delete();

        return redirect()->route('configuracion.comprobante')
            ->with('success', 'Comprobante eliminado correctamente.');
    }

}
