<?php

namespace App\Http\Controllers;

use App\Models\Unidad;
use Illuminate\Http\Request;

class UnidadController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $unidades =  Unidad::all();
        return view('admin.configuracion.unidad.index', compact('unidades'));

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
            'nombre' => 'required|string|max:100|unique:unidads,nombre',
            'abreviatura' => 'required|string|max:20|unique:unidads,abreviatura',
            'descripcion' => 'nullable|string|max:255',
            'estado' => 'required|boolean',
        ]);

        $unidad = new Unidad();
        $unidad->nombre = $request->nombre;
        $unidad->abreviatura = $request->abreviatura;
        $unidad->descripcion = $request->descripcion;
        $unidad->estado = $request->estado;
        $unidad->save();

        return redirect()->route('configuracion.unidad')
            ->with('success', 'Unidad creada correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Unidad $unidad)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Unidad $unidad)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,  string $id)
    {
        $unidad = Unidad::findOrFail($id);
        $request->validate([
            'nombre' => 'required|string|max:100|unique:unidads,nombre,' . $id . ',id',
            'abreviatura' => 'required|string|max:20|unique:unidads,abreviatura,' . $id . ',id',
            'descripcion' => 'nullable|string|max:255',
            'estado' => 'required|boolean',
        ]);

        $unidad->nombre = $request->nombre;
        $unidad->abreviatura = $request->abreviatura;
        $unidad->descripcion = $request->descripcion;
        $unidad->estado = $request->estado;

        $unidad->save();

        return redirect()->route('configuracion.unidad')
            ->with('success', 'Unidad actualizada correctamente.');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $unidad = Unidad::findOrFail($id);
        $unidad->delete();
        return redirect()->route('configuracion.unidad')
            ->with('success', 'Unidad eliminada correctamente.');
    }

}
