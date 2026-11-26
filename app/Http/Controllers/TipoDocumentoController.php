<?php

namespace App\Http\Controllers;

use App\Models\TipoDocumento;
use Illuminate\Http\Request;

class TipoDocumentoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tipoDocumentos = TipoDocumento::all();
        return view('admin.configuracion.tipodocumento.index', compact('tipoDocumentos'));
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
            'nombre' => 'required|string|max:100|unique:tipo_documentos,nombre',
            'descripcion' => 'nullable|string|max:255',
            'estado' => 'required|boolean',
        ], [
            'nombre.required' => 'El nombre del tipo de documento es obligatorio.',
            'nombre.max' => 'El nombre no debe superar los 100 caracteres.',
            'nombre.unique' => 'Este tipo de documento ya se encuentra registrado.',
            'descripcion.max' => 'La descripción no debe superar los 255 caracteres.',
            'estado.required' => 'Debe seleccionar un estado.',
            'estado.boolean' => 'El estado seleccionado no es válido.',
        ]);

        $tipoDocumento = new TipoDocumento();
        $tipoDocumento->nombre = $request->nombre;
        $tipoDocumento->descripcion = $request->descripcion;
        $tipoDocumento->estado = $request->estado;
        $tipoDocumento->save();

        return redirect()->route('configuracion.tipodocumento')
            ->with('success', 'Tipo de documento creado correctamente.');
    }
    /**
     * Display the specified resource.
     */
    public function show(TipoDocumento $tipoDocumento)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(TipoDocumento $tipoDocumento)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $tipoDocumento = TipoDocumento::findOrFail($id);
        $request->validate([
            'nombre' => 'required|string|max:100|unique:tipo_documentos,nombre,' . $id,
            'descripcion' => 'nullable|string|max:255',
            'estado' => 'required|boolean',
        ], [
            'nombre.required' => 'El nombre del tipo de documento es obligatorio.',
            'nombre.max' => 'El nombre no debe superar los 100 caracteres.',
            'nombre.unique' => 'Este tipo de documento ya se encuentra registrado.',
            'descripcion.max' => 'La descripción no debe superar los 255 caracteres.',
            'estado.required' => 'Debe seleccionar un estado.',
            'estado.boolean' => 'El estado seleccionado no es válido.',
        ]);
        $tipoDocumento->nombre = $request->nombre;
        $tipoDocumento->descripcion = $request->descripcion;
        $tipoDocumento->estado = $request->estado;
        $tipoDocumento->save();

        return redirect()->route('configuracion.tipodocumento')
            ->with('success', 'Tipo de documento actualizado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $tipoDocumento = TipoDocumento::findOrFail($id);
        $tipoDocumento->delete();
        return redirect()
            ->route('configuracion.tipodocumento')
            ->with('success', 'Tipo de documento eliminado correctamente.');
    }
}
