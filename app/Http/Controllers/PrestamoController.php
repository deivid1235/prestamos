<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\EstadoCivil;
use App\Models\PlazoPrestamo;
use App\Models\Prestamo;
use App\Models\TipoGarantia;
use App\Models\TipoInteres;
use Illuminate\Http\Request;

class PrestamoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
{
    $clientes = Cliente::where('estado', 1)->orderBy('nombre')->get();
    $estadosCiviles = EstadoCivil::orderBy('nombre')->get();
    $tiposInteres = TipoInteres::where('estado', 1)->orderBy('nombre')->get();
    $plazosPrestamo = PlazoPrestamo::where('estado', 1)->orderBy('cantidad')->get();
    $tiposGarantia = TipoGarantia::where('estado', 1)->orderBy('nombre')->get();

    return view('admin.prestamo.index', compact(
        'clientes',
        'estadosCiviles',
        'tiposInteres',
        'plazosPrestamo',
        'tiposGarantia'
    ));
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
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Prestamo $prestamo)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Prestamo $prestamo)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Prestamo $prestamo)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Prestamo $prestamo)
    {
        //
    }
}
