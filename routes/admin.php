<?php

use App\Http\Controllers\Admin\AdminController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\Admin\ConceptosController;
use App\Http\Controllers\Admin\ConfiguracionController;
use App\Http\Controllers\ServiciosController;
use App\Http\Controllers\Admin\GastosController;
use App\Http\Controllers\Admin\LiquidacionesController;
use App\Http\Controllers\Admin\UsuariosController;

Route::get('/', [AdminController::class, 'index'])
    ->middleware(['can:access dashboard'])
    ->name('dashboard');
    
Route::resource('clients', ClientController::class)->middleware('can:manage clients');
Route::resource('servicios', ServiciosController::class)->middleware('can:manage servicios');
Route::resource('gastos', GastosController::class)->middleware('can:manage gastos');
Route::resource('conceptos', ConceptosController::class)->middleware('can:manage conceptos');
Route::resource('liquidaciones', LiquidacionesController::class)->middleware('can:manage liquidaciones');
Route::resource('usuarios', UsuariosController::class);

// rutas para la configuración de la empresa
Route::middleware(['can:manage configuraciones'])->group(function () {
    Route::get('configuracion', [ConfiguracionController::class, 'edit'])->name('configuracion.edit');
    Route::put('configuracion/empresa', [ConfiguracionController::class, 'updateEmpresa'])->name('configuracion.empresa.update');
    Route::put('configuracion/profile', [ConfiguracionController::class, 'updateProfile'])->name('configuracion.profile.update');
    Route::put('configuracion/password', [ConfiguracionController::class, 'updatePassword'])->name('configuracion.password.update');
    Route::post('configuracion/photo', [ConfiguracionController::class, 'updatePhoto'])->name('configuracion.photo.update');
});

