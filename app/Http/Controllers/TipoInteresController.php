<?php

namespace App\Http\Controllers;

use App\Models\TipoInteres;
use Illuminate\Http\Request;

class TipoInteresController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tiposInteres  = TipoInteres::all();
        return view('admin.configuracion.tipointeres.index', compact('tiposInteres'));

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
            'nombre' => 'required|string|max:100|unique:tipo_interes,nombre',
            'descripcion' => 'nullable|string|max:255',
            'estado' => 'required|boolean',
        ]);

        $tipoInteres = new TipoInteres();
        $tipoInteres->nombre = $request->nombre;
        $tipoInteres->descripcion = $request->descripcion;
        $tipoInteres->estado = $request->estado;
        $tipoInteres->save();

        return redirect()->route('configuracion.tipointeres')
            ->with('success', 'Tipo de interés creado correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(TipoInteres $tipoInteres)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(TipoInteres $tipoInteres)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $tipoInteres = TipoInteres::findOrFail($id);
        $request->validate([
            'nombre' => 'required|string|max:100|unique:tipo_interes,nombre,' . $tipoInteres->id,
            'descripcion' => 'nullable|string|max:255',
            'estado' => 'required|boolean',
        ]);

        $tipoInteres->nombre = $request->nombre;
        $tipoInteres->descripcion = $request->descripcion;
        $tipoInteres->estado = $request->estado;
        $tipoInteres->save();

        return redirect()->route('configuracion.tipointeres')
            ->with('success', 'Tipo de interés actualizado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $tipoInteres = TipoInteres::findOrFail($id);
        $tipoInteres->delete();
        return redirect()->route('configuracion.tipointeres')
            ->with('success', 'Tipo de interés eliminado correctamente.');
    }


}
