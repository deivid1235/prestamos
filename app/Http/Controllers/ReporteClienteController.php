<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\TipoCliente;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;


class ReporteClienteController extends Controller
{
    public function index()
    {
        $clientes = Cliente::all();
        $totalClientes = Cliente::count();
        $clientesActivos = Cliente::where('estado', 1)->count();
        $clientesInactivos = Cliente::where('estado', 0)->count();
        $totalTiposClientes = TipoCliente::count();
        return view('admin.cliente.reporte.index', compact('totalClientes','clientesActivos','clientesInactivos','totalTiposClientes','clientes'));
    }


    public function pdf(Cliente $cliente, Request $request)
    {
        $cliente->load(['tipoDocumento','genero','estadoCivil','tipoCliente','nivelRiesgo']);
        $pdf = Pdf::loadView('admin.cliente.reporte.pdf',compact('cliente'));
        $nombre = 'ficha-cliente-' . $cliente->id . '.pdf';
        if ($request->accion === 'descargar') {
            return $pdf->download($nombre);
        }
        return $pdf->stream($nombre);
    }

}
