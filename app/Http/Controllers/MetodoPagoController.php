<?php

namespace App\Http\Controllers;

use App\Models\MetodoPago;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

class MetodoPagoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $metodosPago = MetodoPago::orderBy('id', 'desc')->get();
        return view('admin.configuracion.metodopago.index', compact('metodosPago'));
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
            'nombre' => 'required|string|max:100|unique:metodo_pagos,nombre',
            'descripcion' => 'nullable|string|max:255',
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'estado' => 'required|in:activo,inactivo',
        ], [
            'nombre.required' => 'El nombre del método de pago es obligatorio.',
            'nombre.max' => 'El nombre no debe superar los 100 caracteres.',
            'nombre.unique' => 'Este método de pago ya se encuentra registrado.',
            'descripcion.max' => 'La descripción no debe superar los 255 caracteres.',
            'imagen.image' => 'El archivo debe ser una imagen.',
            'imagen.mimes' => 'La imagen debe ser JPG, JPEG, PNG o WEBP.',
            'imagen.max' => 'La imagen no debe superar los 2 MB.',
            'estado.required' => 'Debe seleccionar un estado.',
            'estado.in' => 'El estado seleccionado no es válido.',
        ]);

        $metodoPago = new MetodoPago();

        $metodoPago->nombre = $request->nombre;
        $metodoPago->descripcion = $request->descripcion;
        $metodoPago->estado = $request->estado;

        if ($request->hasFile('imagen')) {
            $metodoPago->imagen = $request->file('imagen')
                ->store('metodos_pago', 'public');
        }

        $metodoPago->save();

        return redirect()
            ->route('configuracion.metodopago')
            ->with('success', 'Método de pago creado correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(MetodoPago $metodoPago)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(MetodoPago $metodoPago)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $metodoPago = MetodoPago::findOrFail($id);

        $request->validate([
            'nombre' => ['required','string','max:100',Rule::unique('metodo_pagos', 'nombre')->ignore($id),],
            'descripcion' => 'nullable|string|max:255',
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'estado' => 'required|in:activo,inactivo',
            'eliminar_imagen' => 'nullable|in:0,1',
        ], [
            'nombre.required' => 'El nombre del método de pago es obligatorio.',
            'nombre.max' => 'El nombre no debe superar los 100 caracteres.',
            'nombre.unique' => 'Este método de pago ya se encuentra registrado.',
            'descripcion.max' => 'La descripción no debe superar los 255 caracteres.',
            'imagen.image' => 'El archivo debe ser una imagen.',
            'imagen.mimes' => 'La imagen debe ser JPG, JPEG, PNG o WEBP.',
            'imagen.max' => 'La imagen no debe superar los 2 MB.',
            'estado.required' => 'Debe seleccionar un estado.',
            'estado.in' => 'El estado seleccionado no es válido.',
        ]);

        $metodoPago->nombre = $request->nombre;
        $metodoPago->descripcion = $request->descripcion;
        $metodoPago->estado = $request->estado;
        if ($request->hasFile('imagen')) {
            if ($metodoPago->imagen) {
                Storage::disk('public')->delete($metodoPago->imagen);
            }
            $metodoPago->imagen = $request->file('imagen')
                ->store('metodos_pago', 'public');
        } elseif ($request->eliminar_imagen == '1') {
            if ($metodoPago->imagen) {
                Storage::disk('public')->delete($metodoPago->imagen);
            }
            $metodoPago->imagen = null;
        }
        $metodoPago->save();
        return redirect()
            ->route('configuracion.metodopago')
            ->with('success', 'Método de pago actualizado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $metodoPago = MetodoPago::findOrFail($id);
        if ($metodoPago->imagen) {
            Storage::disk('public')->delete($metodoPago->imagen);
        }
        $metodoPago->delete();
        return redirect()
            ->route('configuracion.metodopago')
            ->with('success', 'Método de pago eliminado correctamente.');
    }

}
