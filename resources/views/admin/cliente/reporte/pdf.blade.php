<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ficha del Cliente</title>
    <style>
        @page {
            margin: 25px 30px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 8.5px;
            color: #000000;
            line-height: 1.4;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        /* ENCABEZADO TIPO FORMATO OFICIAL */
        .top-header {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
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
            font-size: 11px;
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
            font-size: 13px;
            font-weight: bold;
            color: #000000;
            margin-bottom: 6px;
        }

        .doc-badge {
            display: inline-block;
            background-color: #e5e7eb;
            border: 1px solid #9ca3af;
            padding: 3px 14px;
            font-size: 9px;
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
            padding: 4px 7px;
            font-size: 8px;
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

        /* BARRAS DE SECCIÓN GRISES */
        .section-bar {
            background-color: #d9d9d9;
            border: 1px solid #000000;
            border-bottom: none;
            padding: 4px 8px;
            font-size: 8.5px;
            font-weight: bold;
            text-align: center;
            text-transform: uppercase;
            margin-top: 8px;
        }

        .section-bar-left {
            background-color: #e5e7eb;
            border: 1px solid #000000;
            border-bottom: none;
            padding: 4px 8px;
            font-size: 8.5px;
            font-weight: bold;
            text-align: left;
            margin-top: 8px;
        }

        /* TABLAS DE DATOS */
        .data-table {
            width: 100%;
            border-collapse: collapse;
        }

        .data-table td {
            border: 1px solid #000000;
            padding: 5px 7px;
            vertical-align: middle;
            word-wrap: break-word;
        }

        .label {
            width: 22%;
            background-color: #f3f4f6;
            font-weight: bold;
            color: #000000;
        }

        .value {
            width: 28%;
            color: #000000;
        }

        /* PERFIL */
        .profile-photo-box {
            width: 110px;
            text-align: center;
            vertical-align: middle;
            background-color: #ffffff;
        }

        .profile-photo-box img {
            width: 78px;
            height: 88px;
            object-fit: cover;
            border: 1px solid #000000;
            padding: 2px;
        }

        .no-photo {
            border: 1px solid #6b7280;
            padding: 24px 6px;
            font-size: 8px;
            font-weight: bold;
            color: #4b5563;
        }

        .profile-name {
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
            color: #000000;
            margin-bottom: 3px;
        }

        .status-active {
            font-weight: bold;
            color: #15803d;
        }

        .status-inactive {
            font-weight: bold;
            color: #b91c1c;
        }

        /* OBSERVACIÓN */
        .note-box {
            border: 1px solid #000000;
            padding: 7px 8px;
            min-height: 36px;
            background-color: #ffffff;
            font-size: 8.5px;
        }

        /* NOTA LEGAL / INFORMATIVA */
        .legal-note {
            margin-top: 8px;
            font-size: 7.5px;
            color: #111827;
            line-height: 1.35;
        }

        /* FIRMAS */
        .signature-table {
            width: 100%;
            margin-top: 32px;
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
            font-size: 7.5px;
            color: #374151;
            margin-top: 1px;
        }

        /* PIE DE PÁGINA */
        .footer {
            margin-top: 16px;
            border-top: 1px solid #000000;
            padding-top: 6px;
            font-size: 7.5px;
            color: #374151;
            text-align: center;
        }
    </style>
</head>
<body>
@php
    $texto = function ($valor) {return filled($valor) ? $valor : 'No registrado';};
    $fecha = function ($valor) {
        return $valor? \Carbon\Carbon::parse($valor)->format('d/m/Y') : 'No registrado';};
    $moneda = function ($valor) {return $valor !== null? 'S/ ' . number_format((float) $valor, 2): 'No registrado';};
@endphp
<!-- ENCABEZADO -->
<table class="top-header">
    <tr>
        <td class="header-left">
            <div class="company-title">SISTEMA DE GESTIÓN</div>
            <div class="company-sub">Administración y gestión de clientes</div>
        </td>
        <td class="header-center">
            <div class="doc-main-title">FICHA DE CLIENTE</div>
            <div class="doc-badge">REGISTRO GENERAL</div>
        </td>
        <td class="header-right">
            <table class="meta-table">
                <tr>
                    <td><span class="meta-label">Código:</span> <span class="meta-code">CLI-{{ $cliente->id }}</span></td>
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
<!-- PERFIL DEL CLIENTE -->
<div class="section-bar">RESUMEN DEL CLIENTE</div>
<table class="data-table">
    <tr>
        <td class="profile-photo-box" rowspan="3">
            @if($cliente->foto && file_exists(public_path('storage/' . $cliente->foto)))
                <img src="{{ public_path('storage/' . $cliente->foto) }}" alt="Foto del cliente">
            @else
                <div class="no-photo">SIN FOTO</div>
            @endif
        </td>

        <td class="label">Cliente:</td>
        <td class="value" colspan="3">
            <span class="profile-name">{{ $cliente->nombre }} {{ $cliente->apellidos }}</span>
        </td>
    </tr>
    <tr>
        <td class="label">N° Documento:</td>
        <td class="value">{{ $cliente->numero_documento }}</td>

        <td class="label">Tipo de Cliente:</td>
        <td class="value">{{ $cliente->tipoCliente->nombre ?? 'No registrado' }}</td>
    </tr>
    <tr>
        <td class="label">Estado Actual:</td>
        <td class="value">
            @if($cliente->estado == 1)
                <span class="status-active">ACTIVO</span>
            @else
                <span class="status-inactive">INACTIVO</span>
            @endif
        </td>

        <td class="label">Teléfono Personal:</td>
        <td class="value">{{ $cliente->telefono_personal }}</td>
    </tr>
</table>

<!-- 1. DATOS PERSONALES -->
<div class="section-bar">1. DATOS PERSONALES</div>
<table class="data-table">
    <tr>
        <td class="label">Nombres:</td>
        <td class="value">{{ $cliente->nombre }}</td>
        <td class="label">Apellidos:</td>
        <td class="value">{{ $cliente->apellidos }}</td>
    </tr>
    <tr>
        <td class="label">Tipo de Documento:</td>
        <td class="value">{{ $cliente->tipoDocumento->nombre ?? 'No registrado' }}</td>
        <td class="label">N° Documento:</td>
        <td class="value">{{ $cliente->numero_documento }}</td>
    </tr>
    <tr>
        <td class="label">Nacionalidad:</td>
        <td class="value">{{ $texto($cliente->nacionalidad) }}</td>
        <td class="label">Fecha de Nacimiento:</td>
        <td class="value">{{ $fecha($cliente->fecha_nacimiento) }}</td>
    </tr>
    <tr>
        <td class="label">Género:</td>
        <td class="value">{{ $cliente->genero->nombre ?? 'No registrado' }}</td>
        <td class="label">Estado Civil:</td>
        <td class="value">{{ $cliente->estadoCivil->nombre ?? 'No registrado' }}</td>
    </tr>
    <tr>
        <td class="label">Tipo de Cliente:</td>
        <td class="value" colspan="3">{{ $cliente->tipoCliente->nombre ?? 'No registrado' }}</td>
    </tr>
</table>

<!-- 2. INFORMACIÓN LABORAL -->
<div class="section-bar">2. INFORMACIÓN LABORAL</div>
<table class="data-table">
    <tr>
        <td class="label">Ocupación:</td>
        <td class="value">{{ $texto($cliente->ocupacion) }}</td>
        <td class="label">Empresa:</td>
        <td class="value">{{ $texto($cliente->empresa) }}</td>
    </tr>
    <tr>
        <td class="label">Cargo:</td>
        <td class="value">{{ $texto($cliente->cargo) }}</td>
        <td class="label">Teléfono Laboral:</td>
        <td class="value">{{ $texto($cliente->telefono_trabajo) }}</td>
    </tr>
</table>

<!-- 3. INFORMACIÓN FINANCIERA -->
<div class="section-bar">3. INFORMACIÓN FINANCIERA</div>
<table class="data-table">
    <tr>
        <td class="label">Ingreso Mensual:</td>
        <td class="value">{{ $moneda($cliente->ingreso_mensual) }}</td>
        <td class="label">Gastos Mensuales:</td>
        <td class="value">{{ $moneda($cliente->gastos_mensuales) }}</td>
    </tr>
    <tr>
        <td class="label">Capacidad de Pago:</td>
        <td class="value">{{ $moneda($cliente->capacidad_pago) }}</td>
        <td class="label">Deudas:</td>
        <td class="value">{{ $moneda($cliente->deudas) }}</td>
    </tr>
    <tr>
        <td class="label">Nivel de Riesgo:</td>
        <td class="value">{{ $cliente->nivelRiesgo->nombre ?? 'No registrado' }}</td>
        <td class="label">Score Financiero:</td>
        <td class="value">{{ $texto($cliente->score_financiero) }}</td>
    </tr>
</table>

<!-- 4. INFORMACIÓN BANCARIA -->
<div class="section-bar">4. INFORMACIÓN BANCARIA</div>
<table class="data-table">
    <tr>
        <td class="label">Banco Principal:</td>
        <td class="value">{{ $texto($cliente->banco_principal) }}</td>
        <td class="label">Número de Cuenta:</td>
        <td class="value">{{ $texto($cliente->numero_cuenta) }}</td>
    </tr>
</table>

<!-- 5. INFORMACIÓN DE UBICACIÓN -->
<div class="section-bar">5. INFORMACIÓN DE UBICACIÓN</div>
<table class="data-table">
    <tr>
        <td class="label">Dirección Completa:</td>
        <td class="value" colspan="3">{{ $texto($cliente->direccion_completa) }}</td>
    </tr>
    <tr>
        <td class="label">Distrito:</td>
        <td class="value">{{ $texto($cliente->distrito) }}</td>
        <td class="label">Ciudad:</td>
        <td class="value">{{ $texto($cliente->ciudad) }}</td>
    </tr>
    <tr>
        <td class="label">Código Postal:</td>
        <td class="value" colspan="3">{{ $texto($cliente->codigo_postal) }}</td>
    </tr>
</table>

<!-- 6. INFORMACIÓN DE CONTACTO -->
<div class="section-bar">6. INFORMACIÓN DE CONTACTO</div>
<table class="data-table">
    <tr>
        <td class="label">Teléfono Personal:</td>
        <td class="value">{{ $cliente->telefono_personal }}</td>
        <td class="label">Correo Electrónico:</td>
        <td class="value">{{ $texto($cliente->correo_electronico) }}</td>
    </tr>
</table>

<!-- 7. DOCUMENTACIÓN DEL CLIENTE -->
<div class="section-bar">7. DOCUMENTACIÓN DEL CLIENTE</div>
<table class="data-table">
    <tr>
        <td class="label">Fotografía del DNI:</td>
        <td class="value" style="text-align: center;">
            @if($cliente->foto_dni && file_exists(public_path('storage/' . $cliente->foto_dni)))
                <img src="{{ public_path('storage/' . $cliente->foto_dni) }}"
                     style="width:135px;height:80px;object-fit:contain;border:1px solid #d1d5db;padding:2px;">
            @else
                No disponible
            @endif
        </td>
        <td class="label">Código QR:</td>
        <td class="value" style="text-align: center;">
            @if($cliente->codigo_qr && file_exists(public_path('storage/' . $cliente->codigo_qr)))
                <img src="{{ public_path('storage/' . $cliente->codigo_qr) }}"
                     style="width:80px;height:80px;object-fit:contain;border:1px solid #d1d5db;padding:2px;">
            @else
                No disponible
            @endif
        </td>
    </tr>
</table>
<!-- 8. OBSERVACIONES -->
<div class="section-bar-left">Observaciones:</div>
<div class="note-box">
    {{ $texto($cliente->nota) }}
</div>
<!-- 9. ESTADO Y REGISTRO -->
<div class="section-bar">9. ESTADO Y REGISTRO</div>
<table class="data-table">
    <tr>
        <td class="label">Estado:</td>
        <td class="value">
            @if($cliente->estado == 1)
                <span class="status-active">ACTIVO</span>
            @else
                <span class="status-inactive">INACTIVO</span>
            @endif
        </td>
        <td class="label">Fecha de Registro:</td>
        <td class="value">{{ $fecha($cliente->created_at) }}</td>
    </tr>
    <tr>
        <td class="label">Última Actualización:</td>
        <td class="value" colspan="3">{{ $fecha($cliente->updated_at) }}</td>
    </tr>
</table>

<!-- NOTA INFORMATIVA -->
<div class="legal-note">
    <strong>CONSTANCIA:</strong> La información consignada en la presente ficha corresponde al registro interno del cliente en el sistema. Cualquier modificación o actualización posterior quedará asentada en el historial correspondiente.
</div>
<!-- FIRMAS -->
<table class="signature-table">
    <tr>
        <td>
            <div class="signature-line">Responsable del Registro</div>
            <div class="signature-sub">Firma y Sello</div>
        </td>
        <td>
            <div class="signature-line">Verificación de Información</div>
            <div class="signature-sub">Firma y Sello</div>
        </td>
    </tr>
</table>
<!-- PIE -->
<div class="footer">
    Ficha individual del cliente - Sistema de Gestión de Clientes. Documento generado el {{ now()->format('d/m/Y H:i') }}.
</div>

</body>
</html>