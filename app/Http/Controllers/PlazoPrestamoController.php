<?php

namespace App\Http\Controllers;

use App\Models\PlazoPrestamo;
use App\Models\Unidad;
use Illuminate\Http\Request;

class PlazoPrestamoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $plazosPrestamo  = PlazoPrestamo::all();
        $unidades = Unidad::where('estado', true)->get();
        return view('admin.configuracion.plazoprestamo.index',compact('plazosPrestamo','unidades'));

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
            'nombre' => 'required|string|max:100|unique:plazo_prestamos,nombre',
            'cantidad' => 'required|integer|min:1',
            'unidad_id' => 'required|exists:unidads,id',
            'estado' => 'required|boolean',
        ]);
        $plazo = new PlazoPrestamo();
        $plazo->nombre = $request->nombre;
        $plazo->cantidad = $request->cantidad;
        $plazo->unidad_id = $request->unidad_id;
        $plazo->estado = $request->estado;
        $plazo->save();

        return redirect()->route('configuracion.plazoprestamo')
            ->with('success', 'Plazo de préstamo creado correctamente.');
    }


    /**
     * Display the specified resource.
     */
    public function show(PlazoPrestamo $plazoPrestamo)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PlazoPrestamo $plazoPrestamo)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $plazo = PlazoPrestamo::findOrFail($id);
        $request->validate([
            'nombre' => 'required|string|max:100|unique:plazo_prestamos,nombre,' . $id . ',id',
            'cantidad' => 'required|integer|min:1',
            'unidad_id' => 'required|exists:unidads,id',
            'estado' => 'required|boolean',
        ]);
        $plazo->nombre = $request->nombre;
        $plazo->cantidad = $request->cantidad;
        $plazo->unidad_id = $request->unidad_id;
        $plazo->estado = $request->estado;
        $plazo->save();
        return redirect()->route('configuracion.plazoprestamo')
            ->with('success', 'Plazo de préstamo actualizado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $plazo = PlazoPrestamo::findOrFail($id);
        $plazo->delete();
        return redirect()->route('configuracion.plazoprestamo')
            ->with('success', 'Plazo de préstamo eliminado correctamente.');
    }


}
