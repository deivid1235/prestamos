<?php

namespace App\Http\Controllers;

use App\Models\CuotaPrestamo;
use App\Models\Prestamo;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ReporteCuotaController extends Controller
{
    public function index()
    {
        $totalCuotas = CuotaPrestamo::count();
        $cuotasPagadas = CuotaPrestamo::where('estado', 'pagada')->count();
        $cuotasPendientes = CuotaPrestamo::where('estado', 'pendiente')->count();
        $cuotasParciales = CuotaPrestamo::where('estado', 'parcial')->count();
        $cuotasVencidas = CuotaPrestamo::where('estado', 'vencida')->count();
        $montoTotalCuotas = CuotaPrestamo::sum('monto_cuota');
        $totalCapital = CuotaPrestamo::sum('monto_capital');
        $totalInteres = CuotaPrestamo::sum('monto_interes');
        $totalPagado = CuotaPrestamo::sum('monto_pagado');
        $saldoPendiente = CuotaPrestamo::sum('saldo_pendiente');
        $montoVencido = CuotaPrestamo::where('estado', 'vencida')->sum('saldo_pendiente');
        $prestamos = Prestamo::with(['cliente', 'cuotas'])->latest()->get();
        return view('admin.prestamo.cuota.index', compact('totalCuotas', 'cuotasPagadas', 'cuotasPendientes', 'cuotasParciales', 'cuotasVencidas',
                'montoTotalCuotas', 'totalCapital', 'totalInteres', 'totalPagado', 'saldoPendiente', 'montoVencido','prestamos'));
        }

        public function pdf(Request $request)
        {
            $query = CuotaPrestamo::query()->orderBy('prestamo_id')->orderBy('numero_cuota');
            if ($request->filled('buscar')) {
                $buscar = $request->buscar;
                $query->where(function ($q) use ($buscar) {
                    $q->where('prestamo_id', 'like', "%{$buscar}%")
                    ->orWhere('numero_cuota', 'like', "%{$buscar}%")
                    ->orWhere('estado', 'like', "%{$buscar}%")
                    ->orWhere('observacion', 'like', "%{$buscar}%");
                });
            }
            if ($request->filled('estado')) {
                $query->where('estado', $request->estado);
            }
            $cuotas = $query->get();
            $pdf = Pdf::loadView('admin.prestamo.cuota.reporte.pdf', compact('cuotas'))
                    ->setPaper('a4', 'landscape'); // Recomendado porque la tabla tiene 12 columnas
            $nombre = 'reporte-cuotas-prestamos.pdf';
            if ($request->accion === 'descargar') {
                return $pdf->download($nombre);
            }
            return $pdf->stream($nombre);
        }
}
