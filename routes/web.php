<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;


Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.authenticate');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {return view('admin.dashboard');})->name('dashboard');
    Route::get('/configuracion/menu', function () {
    return view('admin.configuracion.configuracion_menu');})->name('configuracion.menu');
    //Roles
    Route::get('/configuracion/roles', [App\Http\Controllers\RolesController::class, 'index'])->name('configuracion.roles')->middleware('auth');
    Route::post('/configuracion/roles', [App\Http\Controllers\RolesController::class, 'store'])->name('configuracion.roles.store')->middleware('auth');
    Route::get('/configuracion/roles/{role}/edit', [App\Http\Controllers\RolesController::class, 'edit'])->name('configuracion.roles.edit')->middleware('auth');
    Route::put('/configuracion/roles/{role}', [App\Http\Controllers\RolesController::class, 'update'])->name('configuracion.roles.update')->middleware('auth');
    Route::delete('/configuracion/roles/{role}', [App\Http\Controllers\RolesController::class, 'destroy'])->name('configuracion.roles.destroy')->middleware('auth');
    // Tipo de documento
    Route::get('/configuracion/tipodocumento', [App\Http\Controllers\TipoDocumentoController::class, 'index'])->name('configuracion.tipodocumento')->middleware('auth');
    Route::post('/configuracion/tipodocumento', [App\Http\Controllers\TipoDocumentoController::class, 'store'])->name('configuracion.tipodocumento.store')->middleware('auth');
    Route::get('/configuracion/tipodocumento/{id}/edit', [App\Http\Controllers\TipoDocumentoController::class, 'edit'])->name('configuracion.tipodocumento.edit')->middleware('auth');
    Route::put('/configuracion/tipodocumento/{id}', [App\Http\Controllers\TipoDocumentoController::class, 'update'])->name('configuracion.tipodocumento.update')->middleware('auth');
    Route::delete('/configuracion/tipodocumento/{id}', [App\Http\Controllers\TipoDocumentoController::class, 'destroy'])->name('configuracion.tipodocumento.destroy')->middleware('auth');
    // Género
    Route::get('/configuracion/genero', [App\Http\Controllers\GeneroController::class, 'index'])->name('configuracion.genero')->middleware('auth');
    Route::post('/configuracion/genero', [App\Http\Controllers\GeneroController::class, 'store'])->name('configuracion.genero.store')->middleware('auth');
    Route::get('/configuracion/genero/{id}/edit', [App\Http\Controllers\GeneroController::class, 'edit'])->name('configuracion.genero.edit')->middleware('auth');
    Route::put('/configuracion/genero/{id}', [App\Http\Controllers\GeneroController::class, 'update'])->name('configuracion.genero.update')->middleware('auth');
    Route::delete('/configuracion/genero/{id}', [App\Http\Controllers\GeneroController::class, 'destroy'])->name('configuracion.genero.destroy')->middleware('auth');
    // Estado Civil
    Route::get('/configuracion/estadocivil', [App\Http\Controllers\EstadoCivilController::class, 'index'])->name('configuracion.estadocivil')->middleware('auth');
    Route::post('/configuracion/estadocivil', [App\Http\Controllers\EstadoCivilController::class, 'store'])->name('configuracion.estadocivil.store')->middleware('auth');
    Route::get('/configuracion/estadocivil/{id}/edit', [App\Http\Controllers\EstadoCivilController::class, 'edit'])->name('configuracion.estadocivil.edit')->middleware('auth');
    Route::put('/configuracion/estadocivil/{id}', [App\Http\Controllers\EstadoCivilController::class, 'update'])->name('configuracion.estadocivil.update')->middleware('auth');
    Route::delete('/configuracion/estadocivil/{id}', [App\Http\Controllers\EstadoCivilController::class, 'destroy'])->name('configuracion.estadocivil.destroy')->middleware('auth');
    //Nivle de riesgo 
    Route::get('/configuracion/nivelriesgo', [App\Http\Controllers\NivelRiesgoController::class, 'index'])->name('configuracion.nivelriesgo')->middleware('auth');
    Route::post('/configuracion/nivelriesgo', [App\Http\Controllers\NivelRiesgoController::class, 'store'])->name('configuracion.nivelriesgo.store')->middleware('auth');
    Route::get('/configuracion/nivelriesgo/{id}/edit', [App\Http\Controllers\NivelRiesgoController::class, 'edit'])->name('configuracion.nivelriesgo.edit')->middleware('auth');
    Route::put('/configuracion/nivelriesgo/{id}', [App\Http\Controllers\NivelRiesgoController::class, 'update'])->name('configuracion.nivelriesgo.update')->middleware('auth');
    Route::delete('/configuracion/nivelriesgo/{id}', [App\Http\Controllers\NivelRiesgoController::class, 'destroy'])->name('configuracion.nivelriesgo.destroy')->middleware('auth');
    //Cliente
    Route::get('/admin/cliente', [App\Http\Controllers\ClienteController::class, 'index'])->name('admin.cliente')->middleware('auth');

});
