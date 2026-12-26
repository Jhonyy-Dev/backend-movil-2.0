<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RestablecerClaveController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\CitaController;
use App\Http\Controllers\DocumentoController;
use App\Http\Controllers\MigracionController;
use App\Http\Controllers\PolizaCoberturaController;
use App\Http\Controllers\DocumentoReclamoController;
use App\Http\Controllers\NotificacionesController;
use App\Http\Controllers\HistorialMedicoController;
use App\Http\Controllers\TarjetaDigitalController;
use App\Http\Controllers\PortadaEditableController;
use App\Http\Controllers\ReporteIaController;


Route::get('/user', [UserController::class, 'user'])->middleware('auth:sanctum');
Route::post('/actualizarPerfil', [UserController::class, 'actualizarPerfil'])->middleware('auth:sanctum');
Route::post('/registrarUsuario', [UserController::class, 'registrarUsuario'])->middleware('throttle:registro');

Route::post('/login', [AuthController::class, 'login'])->name('login')->middleware('throttle:login');
Route::post('/loginAdmin', [AuthController::class, 'loginAdmin']);

Route::resource('/categoria', CategoriaController::class)->only(['index']);

Route::post('/validarCodigoReferido/{codigo}', [RestablecerClaveController::class, 'validarCodigoReferido']);

// Quien olvidó su contraseña no tiene sesión: van fuera de auth:sanctum, con límite de intentos.
Route::middleware('throttle:10,1')->group(function () {
    Route::post('/recuperar-clave', [RestablecerClaveController::class, 'restablecerClave']);
    Route::post('/validar-codigo', [RestablecerClaveController::class, 'validarCodigo']);
    Route::post('/cambiar-clave', [RestablecerClaveController::class, 'cambiarClave']);
});

Route::middleware('auth:sanctum')->group(function () {

    Route::post('/actualizarContraseña', [UserController::class, 'actualizarContraseña']);
    Route::resource('/citas', CitaController::class);
    Route::get('citasUsuarios', [CitaController::class, 'citasUsuarios']);
    
    Route::resource('/documentosUsuario', DocumentoController::class);
    Route::resource('/documentos', DocumentoController::class);
    Route::get('/documentos/descargar/{nombre_documento}', [documentoController::class, 'descargar']);
    
    Route::get('migracionesUsuarios', [MigracionController::class, 'migracionesUsuarios']);
    Route::get('/diasMigratoriasUsuario', [MigracionController::class, 'diasMigratoriasUsuario']);

    Route::resource('/polizaCoberturas', PolizaCoberturaController::class);
    Route::get('/polizaCoberturas/descargar/{id}', [PolizaCoberturaController::class, 'descargarPoliza']);

    Route::get('/documentoReclamos/recibidos', [DocumentoReclamoController::class, 'recibidos']);
    Route::get('/documentoReclamos/subidos', [DocumentoReclamoController::class, 'subidos']);
    Route::post('/documentoReclamos', [DocumentoReclamoController::class, 'store']);
    Route::get('/documentoReclamos/descargar/{id}', [DocumentoReclamoController::class, 'descargarDocumentoReclamo']);
    Route::delete('/documentoReclamos/{id}', [DocumentoReclamoController::class, 'destroy']);

    Route::get('/historialMedico', [HistorialMedicoController::class, 'index']);
    Route::get('/historialMedico/descargar/{id}', [HistorialMedicoController::class, 'descargar']);

    Route::get('/tarjetaDigital', [TarjetaDigitalController::class, 'index']);

    Route::get('/portadaEditable', [PortadaEditableController::class, 'index']);

    Route::post('/reportarRespuestaIA', [ReporteIaController::class, 'store'])->middleware('throttle:20,1');

    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/eliminarCuenta', [UserController::class, 'eliminarCuenta'])->middleware('throttle:6,1');

});


Route::post('/fcm/registrar-token', [NotificacionesController::class, 'registrarToken'])->middleware('auth:sanctum');

// Verificar cumpleaños (para cron job)
Route::post('/fcm/verificar-cumpleanos', [NotificacionesController::class, 'verificarCumpleanos']);

// Enviar notificación manual (solo administradores)
Route::post('/fcm/enviar-notificacion', [NotificacionesController::class, 'enviarNotificacionManual'])->middleware('auth:sanctum');







