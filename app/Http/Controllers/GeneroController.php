<?php

namespace App\Http\Controllers;

use App\Models\Genero;
use Illuminate\Http\Request;

class GeneroController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $generos = Genero::all();
        return view('admin.configuracion.genero.index', compact('generos'));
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
            'nombre' => 'required|string|max:100|unique:generos,nombre',
            'descripcion' => 'nullable|string|max:255',
            'estado' => 'required|boolean',
        ], [
            'nombre.required' => 'El nombre del género es obligatorio.',
            'nombre.max' => 'El nombre no debe superar los 100 caracteres.',
            'nombre.unique' => 'Este género ya se encuentra registrado.',
            'descripcion.max' => 'La descripción no debe superar los 255 caracteres.',
            'estado.required' => 'Debe seleccionar un estado.',
            'estado.boolean' => 'El estado seleccionado no es válido.',
        ]);
        $genero = new Genero();
        $genero->nombre = $request->nombre;
        $genero->descripcion = $request->descripcion;
        $genero->estado = $request->estado;
        $genero->save();
        return redirect()->route('configuracion.genero')->with('success', 'Género creado correctamente.');
    }
    /**
     * Display the specified resource.
     */
    public function show(Genero $genero)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Genero $genero)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $genero = Genero::findOrFail($id);
        $request->validate([
            'nombre' => 'required|string|max:100|unique:generos,nombre,' . $id,
            'descripcion' => 'nullable|string|max:255',
            'estado' => 'required|boolean',
        ], [
            'nombre.required' => 'El nombre del género es obligatorio.',
            'nombre.max' => 'El nombre no debe superar los 100 caracteres.',
            'nombre.unique' => 'Este género ya se encuentra registrado.',
            'descripcion.max' => 'La descripción no debe superar los 255 caracteres.',
            'estado.required' => 'Debe seleccionar un estado.',
            'estado.boolean' => 'El estado seleccionado no es válido.',
        ]);

        $genero->nombre = $request->nombre;
        $genero->descripcion = $request->descripcion;
        $genero->estado = $request->estado;
        $genero->save();

        return redirect()->route('configuracion.genero')
            ->with('success', 'Género actualizado correctamente.');
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy( string $id)
    {
        $genero = Genero::findOrFail($id);
        $genero->delete();
        return redirect()->route('configuracion.genero')
            ->with('success', 'Género eliminado correctamente.');
    }

}
