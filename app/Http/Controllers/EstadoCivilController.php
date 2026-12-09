<?php

namespace App\Http\Controllers;

use App\Models\EstadoCivil;
use Illuminate\Http\Request;

class EstadoCivilController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $estadosCiviles = EstadoCivil::all();
        return view('admin.configuracion.estadocivil.index', compact('estadosCiviles'));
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
            'nombre' => 'required|string|max:100|unique:estado_civils,nombre',
            'descripcion' => 'nullable|string|max:255',
            'estado' => 'required|boolean',
        ], [
            'nombre.required' => 'El nombre del estado civil es obligatorio.',
            'nombre.max' => 'El nombre no debe superar los 100 caracteres.',
            'nombre.unique' => 'Este estado civil ya se encuentra registrado.',
            'descripcion.max' => 'La descripción no debe superar los 255 caracteres.',
            'estado.required' => 'Debe seleccionar un estado.',
            'estado.boolean' => 'El estado seleccionado no es válido.',
        ]);

        $estadoCivil = new EstadoCivil();
        $estadoCivil->nombre = $request->nombre;
        $estadoCivil->descripcion = $request->descripcion;
        $estadoCivil->estado = $request->estado;
        $estadoCivil->save();

        return redirect()->route('configuracion.estadocivil')
            ->with('success', 'Estado civil registrado correctamente.');
    }


    /**
     * Display the specified resource.
     */
    public function show(EstadoCivil $estadoCivil)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(EstadoCivil $estadoCivil)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $estadoCivil = EstadoCivil::findOrFail($id);
        $request->validate([
            'nombre' => 'required|string|max:100|unique:estado_civils,nombre,' . $id . ',id',
            'descripcion' => 'nullable|string|max:255',
            'estado' => 'required|boolean',
        ], [
            'nombre.required' => 'El nombre del estado civil es obligatorio.',
            'nombre.max' => 'El nombre no debe superar los 100 caracteres.',
            'nombre.unique' => 'Este estado civil ya se encuentra registrado.',
            'descripcion.max' => 'La descripción no debe superar los 255 caracteres.',
            'estado.required' => 'Debe seleccionar un estado.',
            'estado.boolean' => 'El estado seleccionado no es válido.',
        ]);
        $estadoCivil->nombre = $request->nombre;
        $estadoCivil->descripcion = $request->descripcion;
        $estadoCivil->estado = $request->estado;
        $estadoCivil->save();
        return redirect()->route('configuracion.estadocivil')
            ->with('success', 'Estado civil actualizado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $estadoCivil = EstadoCivil::findOrFail($id);
        $estadoCivil->delete();
        return redirect()->route('configuracion.estadocivil')
            ->with('success', 'Estado civil eliminado correctamente.');
    }

}
