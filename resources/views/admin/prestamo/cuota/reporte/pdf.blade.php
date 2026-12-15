<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Cuotas de Préstamos</title>
    <style>
        @page {
            margin: 22px 28px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 8.2px;
            color: #000000;
            line-height: 1.35;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        /* ENCABEZADO TIPO FORMATO OFICIAL */
        .top-header {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 8px;
        }

        .top-header td {
            border: 1px solid #000000;
            padding: 6px 8px;
            vertical-align: middle;
        }

        .header-left {
            width: 24%;
            text-align: center;
        }

        .company-title {
            font-size: 10.5px;
            font-weight: bold;
            color: #000000;
            letter-spacing: 0.3px;
        }

        .company-sub {
            font-size: 7.5px;
            color: #333333;
            margin-top: 2px;
        }

        .header-center {
            width: 48%;
            text-align: center;
        }

        .doc-main-title {
            font-size: 12.5px;
            font-weight: bold;
            color: #000000;
            margin-bottom: 5px;
        }

        .doc-badge {
            display: inline-block;
            background-color: #e5e7eb;
            border: 1px solid #9ca3af;
            padding: 2px 12px;
            font-size: 8.5px;
            font-weight: bold;
            color: #000000;
        }

        .header-right {
            width: 28%;
            padding: 0 !important;
        }

        .meta-table {
            width: 100%;
            border-collapse: collapse;
        }

        .meta-table td {
            border: none;
            border-bottom: 1px solid #000000;
            padding: 3.5px 7px;
            font-size: 7.8px;
        }

        .meta-table tr:last-child td {
            border-bottom: none;
        }

        .meta-label {
            font-weight: bold;
        }

        .meta-code {
            font-weight: bold;
            color: #92400e;
        }

        /* BARRAS DE SECCIÓN */
        .section-bar {
            background-color: #d9d9d9;
            border: 1px solid #000000;
            border-bottom: none;
            padding: 4px 8px;
            font-size: 8.2px;
            font-weight: bold;
            text-align: center;
            text-transform: uppercase;
            margin-top: 7px;
        }

        /* TABLAS DE RESUMEN */
        .data-table {
            width: 100%;
            border-collapse: collapse;
        }

        .data-table td {
            border: 1px solid #000000;
            padding: 4.5px 6.5px;
            vertical-align: middle;
            word-wrap: break-word;
        }

        .label {
            width: 21%;
            background-color: #f3f4f6;
            font-weight: bold;
            color: #000000;
        }

        .value {
            width: 29%;
            color: #000000;
        }

        .highlight-amount {
            font-size: 9.5px;
            font-weight: bold;
            color: #000000;
        }

        /* TABLA DE CUOTAS */
        .cuotas-table {
            width: 100%;
            border-collapse: collapse;
        }

        .cuotas-table th {
            background-color: #e5e7eb;
            border: 1px solid #000000;
            padding: 4px 5px;
            font-size: 7.2px;
            font-weight: bold;
            text-align: center;
        }

        .cuotas-table td {
            border: 1px solid #000000;
            padding: 4px 5px;
            font-size: 7.2px;
            vertical-align: middle;
            word-wrap: break-word;
        }

        .total-row td {
            background-color: #f3f4f6;
            font-weight: bold;
            font-size: 7.4px;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .badge-pagada {
            font-weight: bold;
            color: #15803d;
        }

        .badge-pendiente {
            font-weight: bold;
            color: #1d4ed8;
        }

        .badge-parcial {
            font-weight: bold;
            color: #c2410c;
        }

        .badge-vencida {
            font-weight: bold;
            color: #b91c1c;
        }

        /* NOTA LEGAL */
        .legal-note {
            margin-top: 8px;
            font-size: 7.3px;
            color: #111827;
            line-height: 1.35;
        }

        /* FIRMAS */
        .signature-table {
            width: 100%;
            margin-top: 28px;
            border-collapse: collapse;
        }

        .signature-table td {
            width: 50%;
            text-align: center;
            padding: 0 28px;
            vertical-align: top;
        }

        .signature-line {
            border-top: 1px solid #000000;
            padding-top: 4px;
            font-size: 8px;
            font-weight: bold;
        }

        .signature-sub {
            font-size: 7.3px;
            color: #374151;
            margin-top: 1px;
        }

        /* PIE DE PÁGINA */
        .footer {
            margin-top: 14px;
            border-top: 1px solid #000000;
            padding-top: 5px;
            font-size: 7.3px;
            color: #374151;
            text-align: center;
        }
    </style>
</head>
<body>
@php
    $coleccionCuotas = collect($cuotas ?? []);

    $texto = function ($valor) {
        return filled($valor) ? $valor : '-';
    };
    $fecha = function ($valor) {
        return $valor ? \Carbon\Carbon::parse($valor)->format('d/m/Y') : '-';
    };
    $moneda = function ($valor) {
        return 'S/ ' . number_format((float) ($valor ?? 0), 2);
    };

    $totalRegistros   = $coleccionCuotas->count();
    $sumaCapital      = $coleccionCuotas->sum('monto_capital');
    $sumaInteres      = $coleccionCuotas->sum('monto_interes');
    $sumaCuota        = $coleccionCuotas->sum('monto_cuota');
    $sumaPagado       = $coleccionCuotas->sum('monto_pagado');
    $sumaSaldo        = $coleccionCuotas->sum('saldo_pendiente');
@endphp

<!-- ENCABEZADO -->
<table class="top-header">
    <tr>
        <td class="header-left">
            <div class="company-title">SISTEMA DE GESTIÓN</div>
            <div class="company-sub">Control de cuota_prestamos</div>
        </td>
        <td class="header-center">
            <div class="doc-main-title">REPORTE DE CUOTAS DE PRÉSTAMOS</div>
            <div class="doc-badge">REGISTRO DE CUOTAS</div>
        </td>
        <td class="header-right">
            <table class="meta-table">
                <tr>
                    <td><span class="meta-label">Código:</span> <span class="meta-code">REP-CUO</span></td>
                </tr>
                <tr>
                    <td><span class="meta-label">Fecha:</span> {{ now()->format('d/m/Y') }}</td>
                </tr>
                <tr>
                    <td><span class="meta-label">Hora:</span> {{ now()->format('H:i') }} hrs</td>
                </tr>
            </table>
        </td>
    </tr>
</table>

<!-- RESUMEN GENERAL -->
<div class="section-bar">RESUMEN DE CUOTAS</div>
<table class="data-table">
    <tr>
        <td class="label">Total de Cuotas:</td>
        <td class="value"><span class="highlight-amount">{{ $totalRegistros }}</span></td>
        <td class="label">Total Monto Cuota:</td>
        <td class="value"><span class="highlight-amount">{{ $moneda($sumaCuota) }}</span></td>
    </tr>
    <tr>
        <td class="label">Total Capital:</td>
        <td class="value">{{ $moneda($sumaCapital) }}</td>
        <td class="label">Total Interés:</td>
        <td class="value">{{ $moneda($sumaInteres) }}</td>
    </tr>
    <tr>
        <td class="label">Total Monto Pagado:</td>
        <td class="value">{{ $moneda($sumaPagado) }}</td>
        <td class="label">Total Saldo Pendiente:</td>
        <td class="value">{{ $moneda($sumaSaldo) }}</td>
    </tr>
</table>

<!-- DETALLE DE CUOTAS -->
<div class="section-bar">DETALLE DE CUOTAS</div>
<table class="cuotas-table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Préstamo</th>
            <th>Cliente</th>
            <th>N° Cuota</th>
            <th>Fecha Venc.</th>
            <th>Monto Capital</th>
            <th>Monto Interés</th>
            <th>Monto Cuota</th>
            <th>Monto Pagado</th>
            <th>Saldo Pendiente</th>
            <th>Fecha Pago</th>
            <th>Estado</th>
            <th>Observación</th>
        </tr>
    </thead>
    <tbody>
        @forelse($coleccionCuotas as $cuota)
            @php
                $cliente = $cuota->prestamo->cliente ?? null;
                $nombreCliente = trim(($cliente->nombre ?? '') . ' ' . ($cliente->apellidos ?? ''));
                $nombreCliente = $nombreCliente !== '' ? $nombreCliente : '-';

                $estadoCuota = strtolower((string) $cuota->estado);
                $claseEstado = match ($estadoCuota) {
                    'pagada', 'pagado' => 'badge-pagada',
                    'parcial', 'parcialmente pagada' => 'badge-parcial',
                    'vencida', 'vencido' => 'badge-vencida',
                    default => 'badge-pendiente',
                };
            @endphp
            <tr>
                <td class="text-center">{{ $cuota->id }}</td>
                <td class="text-center">#{{ $cuota->prestamo_id }}</td>
                <td>{{ $nombreCliente }}</td>
                <td class="text-center"><strong>{{ $cuota->numero_cuota }}</strong></td>
                <td class="text-center">{{ $fecha($cuota->fecha_vencimiento) }}</td>
                <td class="text-right">{{ $moneda($cuota->monto_capital) }}</td>
                <td class="text-right">{{ $moneda($cuota->monto_interes) }}</td>
                <td class="text-right"><strong>{{ $moneda($cuota->monto_cuota) }}</strong></td>
                <td class="text-right">{{ $moneda($cuota->monto_pagado) }}</td>
                <td class="text-right"><strong>{{ $moneda($cuota->saldo_pendiente) }}</strong></td>
                <td class="text-center">{{ $fecha($cuota->fecha_pago) }}</td>
                <td class="text-center {{ $claseEstado }}">{{ strtoupper($cuota->estado) }}</td>
                <td>{{ $texto($cuota->observacion) }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="13" class="text-center">No hay registros en cuota_prestamos.</td>
            </tr>
        @endforelse
    </tbody>
    @if($totalRegistros > 0)
        <tfoot>
            <tr class="total-row">
                <td colspan="5" class="text-right">TOTALES:</td>
                <td class="text-right">{{ $moneda($sumaCapital) }}</td>
                <td class="text-right">{{ $moneda($sumaInteres) }}</td>
                <td class="text-right">{{ $moneda($sumaCuota) }}</td>
                <td class="text-right">{{ $moneda($sumaPagado) }}</td>
                <td class="text-right">{{ $moneda($sumaSaldo) }}</td>
                <td colspan="3"></td>
            </tr>
        </tfoot>
    @endif
</table>

<!-- NOTA INFORMATIVA -->
<div class="legal-note">
    <strong>CONSTANCIA:</strong> Reporte generado con los registros de cuotas y datos del cliente asociado al préstamo en el sistema.
</div>

<!-- FIRMAS -->
<table class="signature-table">
    <tr>
        <td>
            <div class="signature-line">Responsable de Cobranzas</div>
            <div class="signature-sub">Firma y Sello</div>
        </td>
        <td>
            <div class="signature-line">Revisión y Control</div>
            <div class="signature-sub">Firma y Sello</div>
        </td>
    </tr>
</table>

<!-- PIE -->
<div class="footer">
    Reporte de cuotas de préstamos - Sistema de Gestión. Documento generado el {{ now()->format('d/m/Y H:i') }}.
</div>

</body>
</html>