@extends('layouts.admin.app')
@section('title', 'Configuración')
@section('js')
@endsection
@section('content')

@if(session('error'))
    <div class="flex justify-center mb-4">
        <div class="px-4 py-2 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm max-w-md text-center">
            {{ session('error') }}
        </div>
    </div>
@endif

<div class="grid grid-cols-12 gap-4 w-full">

    <div class="col-span-12 md:col-span-4 bg-white rounded-2xl shadow-md overflow-hidden">
        <div class="bg-blue-50 px-3 py-1">
            <h2 class="text-blue-900 font-bold text-base">General</h2>
        </div>
        <div class="px-6 py-6">
            <ul class="space-y-4 list-disc list-inside marker:text-slate-800">
                <li><a href="{{ route('configuracion.tipodocumento') }}" class="text-gray-800 text-sm hover:underline">Tipo de docuento</a></li>
                <li><a href="{{ route('configuracion.genero') }}" class="text-gray-800 text-sm hover:underline">Género</a></li>
                <li><a href="{{ route('configuracion.estadocivil') }}" class="text-gray-800 text-sm hover:underline">Estado Civil</a></li>
                <li><a href="{{ route('configuracion.nivelriesgo') }}" class="text-gray-800 text-sm hover:underline">Nivel de riesgo</a></li> 
            </ul>
        </div>
    </div>

    <div class="col-span-12 md:col-span-4 bg-white rounded-2xl shadow-md overflow-hidden">
        <div class="bg-blue-50 px-3 py-1">
            <h2 class="text-blue-900 font-bold text-base">Empresa</h2>
        </div>
        <div class="px-6 py-6">
            <ul class="space-y-4 list-disc list-inside marker:text-slate-800">
                <li><a href="{{ route('configuracion.empresa') }}" class="text-gray-800 text-sm hover:underline">Empresa</a></li>
                <li><a href="{{ route('configuracion.tipocliente') }}" class="text-gray-800 text-sm hover:underline">Tipo Cliente</a></li> 
            </ul>
        </div>
    </div>

    <div class="col-span-12 md:col-span-4 bg-white rounded-2xl shadow-md overflow-hidden">
        <div class="bg-blue-50 px-3 py-1">
            <h2 class="text-blue-900 font-bold text-base">
                Comprobantes y Series
            </h2>
        </div>
        <div class="px-6 py-6">
            <ul class="space-y-4 list-disc list-inside marker:text-slate-800">
                <li>
                    <a href="{{ route('configuracion.comprobante') }}" class="text-gray-800 text-sm hover:underline">Gestionar comprobantes</a>
                </li>
                <li>
                    <a href="{{ route('configuracion.serie') }}" class="text-gray-800 text-sm hover:underline">Gestionar series</a>
                </li>
                <li>
                    <a href="{{ route('configuracion.metodopago') }}" class="text-gray-800 text-sm hover:underline">Metodo pago</a>
                </li>
            </ul>
        </div>
    </div>


    <div class="col-span-12 md:col-span-4 bg-white rounded-2xl shadow-md overflow-hidden">
        <div class="bg-blue-50 px-3 py-1">
            <h2 class="text-blue-900 font-bold text-base">Visual</h2>
        </div>
        <div class="px-6 py-6">
            <ul class="space-y-4 list-disc list-inside marker:text-slate-800">
                <li><a href="" class="text-gray-800 text-sm hover:underline">Login</a></li>
            </ul>
        </div>
    </div>

    <div class="col-span-12 md:col-span-4 bg-white rounded-2xl shadow-md overflow-hidden">
        <div class="bg-blue-50 px-3 py-1">
            <h2 class="text-blue-900 font-bold text-base">Permiso</h2>
        </div>
        <div class="px-6 py-6">
            <ul class="space-y-4 list-disc list-inside marker:text-slate-800">
                <li><a href="{{ route('configuracion.roles') }}" class="text-gray-800 text-sm hover:underline">Roles</a></li>
            </ul>
        </div>
    </div>
    <div class="col-span-12 md:col-span-4 bg-white rounded-2xl shadow-md overflow-hidden">
        <div class="bg-blue-50 px-3 py-1">
            <h2 class="text-blue-900 font-bold text-base">Préstamos</h2>
        </div>
        <div class="px-6 py-6">
            <ul class="space-y-4 list-disc list-inside marker:text-slate-800">
                <li>
                    <a href="{{ route('configuracion.tipointeres') }}"class="text-gray-800 text-sm hover:underline">Tipo de interés</a>
                </li>
                <li>
                    <a href="{{ route('configuracion.unidad') }}"class="text-gray-800 text-sm hover:underline">Unidad</a>
                </li>
                <li>
                    <a href="{{ route('configuracion.plazoprestamo') }}"class="text-gray-800 text-sm hover:underline">Plazo de préstamo</a>
                </li>
                <li>
                    <a href="{{ route('configuracion.tipogarantia') }}" class="text-gray-800 text-sm hover:underline"> Tipo de garantía</a>  
                </li>

            </ul>
        </div>
    </div>

</div>

@endsection