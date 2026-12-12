<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ficha del Préstamo</title>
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

        .section-bar-left {
            background-color: #e5e7eb;
            border: 1px solid #000000;
            border-bottom: none;
            padding: 4px 8px;
            font-size: 8.2px;
            font-weight: bold;
            text-align: left;
            margin-top: 7px;
        }

        /* TABLAS DE DATOS */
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
            font-size: 10.5px;
            font-weight: bold;
            color: #000000;
        }

        .status-active {
            font-weight: bold;
            color: #15803d;
        }

        .status-inactive {
            font-weight: bold;
            color: #b91c1c;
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
            font-size: 7.5px;
            font-weight: bold;
            text-align: center;
        }

        .cuotas-table td {
            border: 1px solid #000000;
            padding: 4px 5px;
            font-size: 7.5px;
            vertical-align: middle;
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

        /* DOCUMENTOS / FOTOS */
        .doc-box {
            text-align: center;
            padding: 4px;
        }

        .doc-box img {
            width: 115px;
            height: 75px;
            object-fit: contain;
            border: 1px solid #9ca3af;
            padding: 2px;
        }

        /* OBSERVACIÓN */
        .note-box {
            border: 1px solid #000000;
            padding: 6px 8px;
            min-height: 30px;
            background-color: #ffffff;
            font-size: 8px;
        }

        /* NOTA LEGAL */
        .legal-note {
            margin-top: 7px;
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
    $texto = function ($valor) {
        return filled($valor) ? $valor : 'No registrado';
    };
    $fecha = function ($valor) {
        return $valor ? \Carbon\Carbon::parse($valor)->format('d/m/Y') : 'No registrado';
    };
    $moneda = function ($valor) {
        return $valor !== null ? 'S/ ' . number_format((float) $valor, 2) : 'No registrado';
    };
@endphp

<!-- ENCABEZADO -->
<table class="top-header">
    <tr>
        <td class="header-left">
            <div class="company-title">SISTEMA DE GESTIÓN</div>
            <div class="company-sub">Administración de préstamos y cuotas</div>
        </td>
        <td class="header-center">
            <div class="doc-main-title">FICHA DE PRÉSTAMO</div>
            <div class="doc-badge">CRÉDITO Y CRONOGRAMA</div>
        </td>
        <td class="header-right">
            <table class="meta-table">
                <tr>
                    <td><span class="meta-label">Código:</span> <span class="meta-code">PRE-{{ $prestamo->id }}</span></td>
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

<!-- RESUMEN DEL PRÉSTAMO -->
<div class="section-bar">RESUMEN DEL PRÉSTAMO</div>
<table class="data-table">
    <tr>
        <td class="label">Cliente:</td>
        <td class="value">
            <strong>
                {{ $prestamo->cliente->nombre ?? '' }} {{ $prestamo->cliente->apellidos ?? '' }}
            </strong>
        </td>
        <td class="label">Monto Prestado:</td>
        <td class="value">
            <span class="highlight-amount">{{ $moneda($prestamo->monto) }}</span>
        </td>
    </tr>
    <tr>
        <td class="label">Estado del Préstamo:</td>
        <td class="value">
            @if($prestamo->estado == 1 || $prestamo->estado === 'activo')
                <span class="status-active">ACTIVO</span>
            @else
                <span class="status-inactive">INACTIVO</span>
            @endif
        </td>
        <td class="label">Teléfono:</td>
        <td class="value">{{ $texto($prestamo->telefono) }}</td>
    </tr>
    <tr>
        <td class="label">Fecha de Inicio:</td>
        <td class="value">{{ $fecha($prestamo->fecha_inicio) }}</td>
        <td class="label">Fecha de Vencimiento:</td>
        <td class="value">{{ $fecha($prestamo->fecha_vencimiento) }}</td>
    </tr>
</table>

<!-- 1. DATOS DEL PRÉSTAMO Y EVALUACIÓN -->
<div class="section-bar">1. DATOS DEL PRÉSTAMO Y EVALUACIÓN</div>
<table class="data-table">
    <tr>
        <td class="label">Estado Civil:</td>
        <td class="value">{{ $prestamo->estadoCivil->nombre ?? $texto($prestamo->estado_civil_id) }}</td>
        <td class="label">Ocupación:</td>
        <td class="value">{{ $texto($prestamo->ocupacion) }}</td>
    </tr>
    <tr>
        <td class="label">Ingreso Mensual:</td>
        <td class="value">{{ $moneda($prestamo->ingreso_mensual) }}</td>
        <td class="label">Lugar de Trabajo:</td>
        <td class="value">{{ $texto($prestamo->lugar_trabajo) }}</td>
    </tr>
    <tr>
        <td class="label">Teléfono:</td>
        <td class="value">{{ $texto($prestamo->telefono) }}</td>
        <td class="label">Nombre del Aval:</td>
        <td class="value">{{ $texto($prestamo->nombre_aval) }}</td>
    </tr>
    <tr>
        <td class="label">Formato de Pago:</td>
        <td class="value">{{ $texto($prestamo->formato_pago) }}</td>
        <td class="label">Tipo de Interés:</td>
        <td class="value">{{ $prestamo->tipoInteres->nombre ?? $texto($prestamo->tipo_interes_id) }}</td>
    </tr>
    <tr>
        <td class="label">Tasa de Interés:</td>
        <td class="value">{{ $prestamo->tasa_interes !== null ? number_format((float) $prestamo->tasa_interes, 2) . '%' : 'No registrado' }}</td>
        <td class="label">Plazo del Préstamo:</td>
        <td class="value">{{ $prestamo->plazoPrestamo->nombre ?? $texto($prestamo->plazo_prestamo_id) }}</td>
    </tr>
    <tr>
        <td class="label">Propósito del Préstamo:</td>
        <td class="value" colspan="3">{{ $texto($prestamo->proposito_prestamo) }}</td>
    </tr>
    <tr>
        <td class="label">Fecha de Inicio:</td>
        <td class="value">{{ $fecha($prestamo->fecha_inicio) }}</td>
        <td class="label">Fecha Primer Pago:</td>
        <td class="value">{{ $fecha($prestamo->fecha_primer_pago) }}</td>
    </tr>
    <tr>
        <td class="label">Fecha de Vencimiento:</td>
        <td class="value" colspan="3">{{ $fecha($prestamo->fecha_vencimiento) }}</td>
    </tr>
</table>

<!-- 2. GARANTÍA -->
<div class="section-bar">2. INFORMACIÓN DE GARANTÍA</div>
<table class="data-table">
    <tr>
        <td class="label">Tipo de Garantía:</td>
        <td class="value">{{ $prestamo->tipoGarantia->nombre ?? $texto($prestamo->tipo_garantia_id) }}</td>
        <td class="label">Valor Estimado:</td>
        <td class="value">{{ $moneda($prestamo->valor_estimado) }}</td>
    </tr>
</table>

<!-- 3. DOCUMENTACIÓN Y FOTOGRAFÍAS -->
<div class="section-bar">3. DOCUMENTACIÓN Y FOTOGRAFÍAS</div>
<table class="data-table">
    <tr>
        <td class="label">Foto Garantía:</td>
        <td class="value doc-box">
            @if($prestamo->foto_garantia && file_exists(public_path('storage/' . $prestamo->foto_garantia)))
                <img src="{{ public_path('storage/' . $prestamo->foto_garantia) }}" alt="Foto garantía">
            @else
                No disponible
            @endif
        </td>
        <td class="label">Foto DNI:</td>
        <td class="value doc-box">
            @if($prestamo->dni_foto && file_exists(public_path('storage/' . $prestamo->dni_foto)))
                <img src="{{ public_path('storage/' . $prestamo->dni_foto) }}" alt="Foto DNI">
            @else
                No disponible
            @endif
        </td>
    </tr>
    <tr>
        <td class="label">Foto Vivienda:</td>
        <td class="value doc-box">
            @if($prestamo->foto_vivienda && file_exists(public_path('storage/' . $prestamo->foto_vivienda)))
                <img src="{{ public_path('storage/' . $prestamo->foto_vivienda) }}" alt="Foto vivienda">
            @else
                No disponible
            @endif
        </td>
        <td class="label">Recibo de Luz:</td>
        <td class="value doc-box">
            @if($prestamo->recibo_luz && file_exists(public_path('storage/' . $prestamo->recibo_luz)))
                <img src="{{ public_path('storage/' . $prestamo->recibo_luz) }}" alt="Recibo de luz">
            @else
                No disponible
            @endif
        </td>
    </tr>
    <tr>
        <td class="label">Foto Adicional:</td>
        <td class="value doc-box" colspan="3">
            @if($prestamo->foto_adicional && file_exists(public_path('storage/' . $prestamo->foto_adicional)))
                <img src="{{ public_path('storage/' . $prestamo->foto_adicional) }}" alt="Foto adicional">
            @else
                No disponible
            @endif
        </td>
    </tr>
</table>

<!-- 4. CRONOGRAMA DE CUOTAS -->
<div class="section-bar">4. CRONOGRAMA DE CUOTAS</div>
<table class="cuotas-table">
    <thead>
        <tr>
            <th>N°</th>
            <th>Vencimiento</th>
            <th>Capital</th>
            <th>Interés</th>
            <th>Cuota</th>
            <th>Pagado</th>
            <th>Saldo</th>
            <th>F. Pago</th>
            <th>Estado</th>
            <th>Observación</th>
        </tr>
    </thead>
    <tbody>
        @forelse($prestamo->cuotas ?? [] as $cuota)
            @php
                $estadoCuota = strtolower((string) $cuota->estado);
                $claseEstado = match ($estadoCuota) {
                    'pagada', 'pagado' => 'badge-pagada',
                    'parcial', 'parcialmente pagada' => 'badge-parcial',
                    'vencida', 'vencido' => 'badge-vencida',
                    default => 'badge-pendiente',
                };
            @endphp
            <tr>
                <td class="text-center"><strong>{{ $cuota->numero_cuota }}</strong></td>
                <td class="text-center">{{ $fecha($cuota->fecha_vencimiento) }}</td>
                <td class="text-right">{{ $moneda($cuota->monto_capital) }}</td>
                <td class="text-right">{{ $moneda($cuota->monto_interes) }}</td>
                <td class="text-right"><strong>{{ $moneda($cuota->monto_cuota) }}</strong></td>
                <td class="text-right">{{ $moneda($cuota->monto_pagado) }}</td>
                <td class="text-right"><strong>{{ $moneda($cuota->saldo_pendiente) }}</strong></td>
                <td class="text-center">{{ $cuota->fecha_pago ? $fecha($cuota->fecha_pago) : '-' }}</td>
                <td class="text-center {{ $claseEstado }}">{{ strtoupper($cuota->estado) }}</td>
                <td>{{ $texto($cuota->observacion) }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="10" class="text-center">No hay cuotas registradas para este préstamo.</td>
            </tr>
        @endforelse
    </tbody>
</table>

<!-- 5. OBSERVACIONES -->
<div class="section-bar-left">Observaciones:</div>
<div class="note-box">
    {{ $texto($prestamo->nota) }}
</div>

<!-- 6. ESTADO Y REGISTRO -->
<div class="section-bar">6. ESTADO Y REGISTRO</div>
<table class="data-table">
    <tr>
        <td class="label">Estado:</td>
        <td class="value">
            @if($prestamo->estado == 1 || $prestamo->estado === 'activo')
                <span class="status-active">ACTIVO</span>
            @else
                <span class="status-inactive">INACTIVO</span>
            @endif
        </td>
        <td class="label">Fecha de Registro:</td>
        <td class="value">{{ $fecha($prestamo->created_at) }}</td>
    </tr>
    <tr>
        <td class="label">Última Actualización:</td>
        <td class="value" colspan="3">{{ $fecha($prestamo->updated_at) }}</td>
    </tr>
</table>

<!-- NOTA INFORMATIVA -->
<div class="legal-note">
    <strong>CONSTANCIA:</strong> La información consignada en la presente ficha corresponde al registro interno del préstamo y su cronograma de cuotas en el sistema. Cualquier pago, modificación o actualización posterior quedará asentada en el historial correspondiente.
</div>

<!-- FIRMAS -->
<table class="signature-table">
    <tr>
        <td>
            <div class="signature-line">Responsable del Crédito</div>
            <div class="signature-sub">Firma y Sello</div>
        </td>
        <td>
            <div class="signature-line">Conformidad del Cliente / Aval</div>
            <div class="signature-sub">Firma y Sello</div>
        </td>
    </tr>
</table>

<!-- PIE -->
<div class="footer">
    Ficha individual del préstamo - Sistema de Gestión. Documento generado el {{ now()->format('d/m/Y H:i') }}.
</div>

</body>
</html>