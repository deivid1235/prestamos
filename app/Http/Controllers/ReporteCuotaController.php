<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ReporteCuotaController extends Controller
{
    public function index()
    {
        return view('admin.prestamo.cuota.index');
    }
}
