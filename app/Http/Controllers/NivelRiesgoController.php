<?php

namespace App\Http\Controllers;

use App\Models\NivelRiesgo;
use Illuminate\Http\Request;

class NivelRiesgoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $nivelesRiesgo = NivelRiesgo::all();
        return view('admin.configuracion.nivelriesgo.index', compact('nivelesRiesgo'));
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
            'nombre' => 'required|string|max:100|unique:nivel_riesgos,nombre',
            'descripcion' => 'nullable|string|max:255',
            'estado' => 'required|boolean',
        ], [
            'nombre.required' => 'El nombre del nivel de riesgo es obligatorio.',
            'nombre.max' => 'El nombre no debe superar los 100 caracteres.',
            'nombre.unique' => 'Este nivel de riesgo ya se encuentra registrado.',
            'descripcion.max' => 'La descripción no debe superar los 255 caracteres.',
            'estado.required' => 'Debe seleccionar un estado.',
            'estado.boolean' => 'El estado seleccionado no es válido.',
        ]);

        $nivelRiesgo = new NivelRiesgo();
        $nivelRiesgo->nombre = $request->nombre;
        $nivelRiesgo->descripcion = $request->descripcion;
        $nivelRiesgo->estado = $request->estado;
        $nivelRiesgo->save();

        return redirect()->route('configuracion.nivelriesgo')
            ->with('success', 'Nivel de riesgo registrado correctamente.');
    }


    /**
     * Display the specified resource.
     */
    public function show(NivelRiesgo $nivelRiesgo)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(NivelRiesgo $nivelRiesgo)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $nivelRiesgo = NivelRiesgo::findOrFail($id);

        $request->validate([
            'nombre' => 'required|string|max:100|unique:nivel_riesgos,nombre,' . $id . ',id',
            'descripcion' => 'nullable|string|max:255',
            'estado' => 'required|boolean',
        ], [
            'nombre.required' => 'El nombre del nivel de riesgo es obligatorio.',
            'nombre.max' => 'El nombre no debe superar los 100 caracteres.',
            'nombre.unique' => 'Este nivel de riesgo ya se encuentra registrado.',
            'descripcion.max' => 'La descripción no debe superar los 255 caracteres.',
            'estado.required' => 'Debe seleccionar un estado.',
            'estado.boolean' => 'El estado seleccionado no es válido.',
        ]);

        $nivelRiesgo->nombre = $request->nombre;
        $nivelRiesgo->descripcion = $request->descripcion;
        $nivelRiesgo->estado = $request->estado;
        $nivelRiesgo->save();

        return redirect()->route('configuracion.nivelriesgo')
            ->with('success', 'Nivel de riesgo actualizado correctamente.');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $nivelRiesgo = NivelRiesgo::findOrFail($id);
        $nivelRiesgo->delete();
        return redirect()->route('configuracion.nivelriesgo')
            ->with('success', 'Nivel de riesgo eliminado correctamente.');
    }

}
