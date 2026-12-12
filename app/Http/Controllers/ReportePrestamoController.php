<?php

namespace App\Http\Controllers;

use App\Models\Prestamo;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportePrestamoController extends Controller
{
    public function index()
    {
        $totalPrestamos = DB::table('prestamos')->count();
        $prestamosActivos = DB::table('prestamos')->where('estado', true) ->count();
        $prestamosInactivos = DB::table('prestamos') ->where('estado', false)->count();
        $montoTotalPrestado = DB::table('prestamos')->sum('monto');
        $totalCuotas = DB::table('cuota_prestamos')->count();
        $cuotasPagadas = DB::table('cuota_prestamos')->where('estado', 'pagado')->count();
        $cuotasPendientes = DB::table('cuota_prestamos')->where('estado', 'pendiente')->count();
        $cuotasParciales = DB::table('cuota_prestamos')->where('estado', 'parcial')->count();
        $cuotasVencidas = DB::table('cuota_prestamos')->where('estado', 'vencido')->count();
        $totalRecaudado = DB::table('cuota_prestamos')->sum('monto_pagado');
        $saldoPendiente = DB::table('cuota_prestamos')->sum('saldo_pendiente');
        $prestamos = \App\Models\Prestamo::with('cliente')->orderBy('id', 'desc')->get();
        return view('admin.prestamo.reporte.index', compact('totalPrestamos', 'prestamosActivos', 'prestamosInactivos', 'montoTotalPrestado', 
        'totalCuotas', 'cuotasPagadas', 'cuotasPendientes', 'cuotasParciales', 'cuotasVencidas', 'totalRecaudado', 'saldoPendiente', 'prestamos'));
    }


    public function pdf(Prestamo $prestamo, Request $request)
    {
        $prestamo->load(['cliente','estadoCivil','tipoInteres','plazoPrestamo','tipoGarantia','cuotas']);
        $pdf = Pdf::loadView('admin.prestamo.reporte.pdf',compact('prestamo'));
        $nombre = 'ficha-prestamo-' . $prestamo->id . '.pdf';
        if ($request->accion === 'descargar') {
            return $pdf->download($nombre);
        }
        return $pdf->stream($nombre);
    }
}
