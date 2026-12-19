<?php

namespace App\Http\Controllers;

use App\Models\GestionComprobante;
use App\Models\Serie;
use App\Models\Sucursal;
use Illuminate\Http\Request;

class SerieController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $series = Serie::with('sucursal')->get();
        $sucursales = Sucursal::all();
        $tipoComprobantes = GestionComprobante::all();
        return view('admin.configuracion.serie.index', compact('series','sucursales','tipoComprobantes'));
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
            'sucursal_id' => 'required|exists:sucursals,id',
            'tipo_comprobante_id' => 'required|exists:gestion_comprobantes,id',
            'serie' => 'required|string|max:10|unique:series,serie',
            'correlativo_actual' => 'required|integer|min:0',
            'estado' => 'required|in:activo,inactivo',
        ]);

        $serie = new Serie();
        $serie->sucursal_id = $request->sucursal_id;
        $serie->tipo_comprobante_id = $request->tipo_comprobante_id;
        $serie->serie = $request->serie;
        $serie->correlativo_actual = $request->correlativo_actual;
        $serie->estado = $request->estado;
        $serie->save();

        return redirect()->route('configuracion.serie')
            ->with('success', 'Serie creada correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Serie $serie)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Serie $serie)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'sucursal_id' => 'required|exists:sucursals,id',
            'tipo_comprobante_id' => 'required|exists:gestion_comprobantes,id',
            'serie' => 'required|string|max:10|unique:series,serie,' . $id,
            'correlativo_actual' => 'required|integer|min:0',
            'estado' => 'required|in:activo,inactivo',
        ]);

        $serie = Serie::findOrFail($id);
        $serie->sucursal_id = $request->sucursal_id;
        $serie->tipo_comprobante_id = $request->tipo_comprobante_id;
        $serie->serie = strtoupper($request->serie);
        $serie->correlativo_actual = $request->correlativo_actual;
        $serie->estado = $request->estado;
        $serie->save();

        return redirect()->route('configuracion.serie')
            ->with('success', 'Serie actualizada correctamente.');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $serie = Serie::findOrFail($id);
        $serie->delete();

        return redirect()->route('configuracion.serie')
            ->with('success', 'Serie eliminada correctamente.');
    }

}
