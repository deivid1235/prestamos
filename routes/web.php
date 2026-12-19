<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;


Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.authenticate');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {return view('admin.dashboard');})->name('dashboard')->middleware('auth', 'can:admin.dashboard');
    Route::get('/configuracion/menu', function () {return view('admin.configuracion.configuracion_menu');})->name('configuracion.menu');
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
    //Tipo cliente
    Route::get('/configuracion/tipocliente', [App\Http\Controllers\TipoClienteController::class, 'index'])->name('configuracion.tipocliente')->middleware('auth');
    Route::post('/configuracion/tipocliente', [App\Http\Controllers\TipoClienteController::class, 'store'])->name('configuracion.tipocliente.store')->middleware('auth');
    Route::get('/configuracion/tipocliente/{id}/edit', [App\Http\Controllers\TipoClienteController::class, 'edit'])->name('configuracion.tipocliente.edit')->middleware('auth');
    Route::put('/configuracion/tipocliente/{id}', [App\Http\Controllers\TipoClienteController::class, 'update'])->name('configuracion.tipocliente.update')->middleware('auth');
    Route::delete('/configuracion/tipocliente/{id}', [App\Http\Controllers\TipoClienteController::class, 'destroy'])->name('configuracion.tipocliente.destroy')->middleware('auth');
    //Cliente
    Route::get('/admin/cliente', [App\Http\Controllers\ClienteController::class, 'index'])->name('admin.cliente')->middleware('auth');
    Route::post('/admin/cliente', [App\Http\Controllers\ClienteController::class, 'store'])->name('admin.cliente.store')->middleware('auth');
    Route::get('/admin/cliente/{id}/edit', [App\Http\Controllers\ClienteController::class, 'edit'])->name('admin.cliente.edit')->middleware('auth');
    Route::put('/admin/cliente/{id}', [App\Http\Controllers\ClienteController::class, 'update'])->name('admin.cliente.update')->middleware('auth');
    Route::delete('/admin/cliente/{id}', [App\Http\Controllers\ClienteController::class, 'destroy'])->name('admin.cliente.destroy')->middleware('auth');
    //Reportecliente
    Route::get('/admin/cliente/reporte', [App\Http\Controllers\ReporteClienteController::class, 'index'])->name('admin.cliente.reporte')->middleware('auth');
    Route::get('/admin/cliente/reporte/pdf/{cliente}', [App\Http\Controllers\ReporteClienteController::class, 'pdf'])->name('admin.cliente.reporte.pdf')->middleware('auth');
    //Tipo Interes
    Route::get('/configuracion/tipointeres', [App\Http\Controllers\TipoInteresController::class, 'index'])->name('configuracion.tipointeres')->middleware('auth');
    Route::post('/configuracion/tipointeres', [App\Http\Controllers\TipoInteresController::class, 'store'])->name('configuracion.tipointeres.store')->middleware('auth');
    Route::get('/configuracion/tipointeres/{id}/edit', [App\Http\Controllers\TipoInteresController::class, 'edit'])->name('configuracion.tipointeres.edit')->middleware('auth');
    Route::put('/configuracion/tipointeres/{id}', [App\Http\Controllers\TipoInteresController::class, 'update'])->name('configuracion.tipointeres.update')->middleware('auth');
    Route::delete('/configuracion/tipointeres/{id}', [App\Http\Controllers\TipoInteresController::class, 'destroy'])->name('configuracion.tipointeres.destroy')->middleware('auth');
    //Unidad
    Route::get('/configuracion/unidad', [App\Http\Controllers\UnidadController::class, 'index'])->name('configuracion.unidad')->middleware('auth');
    Route::post('/configuracion/unidad', [App\Http\Controllers\UnidadController::class, 'store'])->name('configuracion.unidad.store')->middleware('auth');
    Route::get('/configuracion/unidad/{id}/edit', [App\Http\Controllers\UnidadController::class, 'edit'])->name('configuracion.unidad.edit')->middleware('auth');
    Route::put('/configuracion/unidad/{id}', [App\Http\Controllers\UnidadController::class, 'update'])->name('configuracion.unidad.update')->middleware('auth');
    Route::delete('/configuracion/unidad/{id}', [App\Http\Controllers\UnidadController::class, 'destroy'])->name('configuracion.unidad.destroy')->middleware('auth');
    // Plazo Prestamo
    Route::get('/configuracion/plazoprestamo', [App\Http\Controllers\PlazoPrestamoController::class, 'index'])->name('configuracion.plazoprestamo')->middleware('auth');
    Route::post('/configuracion/plazoprestamo', [App\Http\Controllers\PlazoPrestamoController::class, 'store'])->name('configuracion.plazoprestamo.store')->middleware('auth');
    Route::get('/configuracion/plazoprestamo/{id}/edit', [App\Http\Controllers\PlazoPrestamoController::class, 'edit'])->name('configuracion.plazoprestamo.edit')->middleware('auth');
    Route::put('/configuracion/plazoprestamo/{id}', [App\Http\Controllers\PlazoPrestamoController::class, 'update'])->name('configuracion.plazoprestamo.update')->middleware('auth');
    Route::delete('/configuracion/plazoprestamo/{id}', [App\Http\Controllers\PlazoPrestamoController::class, 'destroy'])->name('configuracion.plazoprestamo.destroy')->middleware('auth');
    //Tipo de comprobante
    Route::get('/configuracion/comprobante', [App\Http\Controllers\GestionComprobanteController::class, 'index'])->name('configuracion.comprobante')->middleware('auth');
    Route::post('/configuracion/comprobante', [App\Http\Controllers\GestionComprobanteController::class, 'store'])->name('configuracion.comprobante.store')->middleware('auth');
    Route::get('/configuracion/comprobante/{id}/edit', [App\Http\Controllers\GestionComprobanteController::class, 'edit'])->name('configuracion.comprobante.edit')->middleware('auth');
    Route::put('/configuracion/comprobante/{id}', [App\Http\Controllers\GestionComprobanteController::class, 'update'])->name('configuracion.comprobante.update')->middleware('auth');
    Route::delete('/configuracion/comprobante/{id}', [App\Http\Controllers\GestionComprobanteController::class, 'destroy'])->name('configuracion.comprobante.destroy')->middleware('auth');
    //Serie
    Route::get('/configuracion/serie', [App\Http\Controllers\SerieController::class, 'index'])->name('configuracion.serie')->middleware('auth');
    Route::post('/configuracion/serie', [App\Http\Controllers\SerieController::class, 'store'])->name('configuracion.serie.store')->middleware('auth');
    Route::get('/configuracion/serie/{id}/edit', [App\Http\Controllers\SerieController::class, 'edit'])->name('configuracion.serie.edit')->middleware('auth');
    Route::put('/configuracion/serie/{id}', [App\Http\Controllers\SerieController::class, 'update'])->name('configuracion.serie.update')->middleware('auth');
    Route::delete('/configuracion/serie/{id}', [App\Http\Controllers\SerieController::class, 'destroy'])->name('configuracion.serie.destroy')->middleware('auth');
    //Empresa
    Route::get('/configuracion/empresa', [App\Http\Controllers\EmpresaController::class, 'index'])->name('configuracion.empresa')->middleware('auth');
    Route::post('/configuracion/empresa', [App\Http\Controllers\EmpresaController::class, 'store'])->name('configuracion.empresa.store')->middleware('auth');
    Route::delete('/configuracion/empresa/{id}/eliminar-logo', [App\Http\Controllers\EmpresaController::class, 'eliminarLogo'])->name('configuracion.compania.eliminar-logo')->middleware('auth');
    Route::put('/configuracion/empresa/{id}', [App\Http\Controllers\EmpresaController::class, 'update'])->name('configuracion.empresa.update')->middleware('auth');
    //Metodo pago
    Route::get('/configuracion/metodopago', [App\Http\Controllers\MetodoPagoController::class, 'index'])->name('configuracion.metodopago')->middleware('auth');
    Route::post('/configuracion/metodopago', [App\Http\Controllers\MetodoPagoController::class, 'store'])->name('configuracion.metodopago.store')->middleware('auth');
    Route::put('/configuracion/metodopago/{id}', [App\Http\Controllers\MetodoPagoController::class, 'update'])->name('configuracion.metodopago.update')->middleware('auth');
    Route::delete('/configuracion/metodopago/{id}', [App\Http\Controllers\MetodoPagoController::class, 'destroy'])->name('configuracion.metodopago.destroy')->middleware('auth');

    // Tipo Garantia
    Route::get('/configuracion/tipogarantia', [App\Http\Controllers\TipoGarantiaController::class, 'index'])->name('configuracion.tipogarantia')->middleware('auth');
    Route::post('/configuracion/tipogarantia', [App\Http\Controllers\TipoGarantiaController::class, 'store'])->name('configuracion.tipogarantia.store')->middleware('auth');
    Route::get('/configuracion/tipogarantia/{id}/edit', [App\Http\Controllers\TipoGarantiaController::class, 'edit'])->name('configuracion.tipogarantia.edit')->middleware('auth');
    Route::put('/configuracion/tipogarantia/{id}', [App\Http\Controllers\TipoGarantiaController::class, 'update'])->name('configuracion.tipogarantia.update')->middleware('auth');
    Route::delete('/configuracion/tipogarantia/{id}', [App\Http\Controllers\TipoGarantiaController::class, 'destroy'])->name('configuracion.tipogarantia.destroy')->middleware('auth');
    // Prestamo
    Route::get('/admin/prestamo', [App\Http\Controllers\PrestamoController::class, 'index'])->name('admin.prestamo')->middleware('auth');
    Route::post('/admin/prestamo', [App\Http\Controllers\PrestamoController::class, 'store'])->name('admin.prestamo.store')->middleware('auth');
    Route::get('/admin/prestamo/create', [App\Http\Controllers\PrestamoController::class, 'create'])->name('admin.prestamo.create')->middleware('auth');
    Route::get('/admin/prestamo/{id}/edit', [App\Http\Controllers\PrestamoController::class, 'edit'])->name('admin.prestamo.edit')->middleware('auth');
    Route::put('/admin/prestamo/{id}', [App\Http\Controllers\PrestamoController::class, 'update'])->name('admin.prestamo.update')->middleware('auth');
    Route::delete('/admin/prestamo/{id}', [App\Http\Controllers\PrestamoController::class, 'destroy'])->name('admin.prestamo.destroy')->middleware('auth');
    //ReportePrestamo
    Route::get('/admin/prestamo/reporte', [App\Http\Controllers\ReportePrestamoController::class, 'index'])->name('admin.prestamo.reporte')->middleware('auth');
    Route::get('/admin/prestamo/reporte/pdf/{prestamo}', [App\Http\Controllers\ReportePrestamoController::class, 'pdf'])->name('admin.prestamo.reporte.pdf')->middleware('auth');
    //ReporteCuota
    Route::get('/admin/cuota/reporte', [App\Http\Controllers\ReporteCuotaController::class, 'index'])->name('admin.cuota.reporte')->middleware('auth');
    Route::get('/admin/cuota/reportess/pdf', [App\Http\Controllers\ReporteCuotaController::class, 'pdf'])->name('admin.cuota.reporte.pdf')->middleware('auth');
    //Usuario  
    Route::get('/admin/usuario', [App\Http\Controllers\UsuarioController::class, 'index'])->name('admin.usuario')->middleware('auth');
    Route::post('/admin/usuario', [App\Http\Controllers\UsuarioController::class, 'store'])->name('admin.usuario.store')->middleware('auth');
    Route::put('/admin/usuario/{usuario}', [App\Http\Controllers\UsuarioController::class, 'update'])->name('admin.usuario.update')->middleware('auth');
    Route::delete('/admin/usuario/{usuario}', [App\Http\Controllers\UsuarioController::class, 'destroy'])->name('admin.usuario.destroy')->middleware('auth');
    //Sucursal
    Route::get('/admin/sucursal', [App\Http\Controllers\SucursalController::class, 'index'])->name('admin.sucursal')->middleware('auth');
    Route::post('/admin/sucursal', [App\Http\Controllers\SucursalController::class, 'store'])->name('admin.sucursal.store')->middleware('auth');
    Route::put('/admin/sucursal/{id}', [App\Http\Controllers\SucursalController::class, 'update'])->name('admin.sucursal.update')->middleware('auth');
    Route::delete('/admin/sucursal/{id}', [App\Http\Controllers\SucursalController::class, 'destroy'])->name('admin.sucursal.destroy')->middleware('auth');
});
