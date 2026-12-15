<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\CrearController;
use App\Http\Controllers\FeedController;
use App\Http\Controllers\NotificacionController;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\PublicacionController;
use Illuminate\Support\Facades\Route;

Route::get('/acceso', [AuthController::class, 'acceso'])->name('acceso');
Route::post('/registro', [AuthController::class, 'registrar'])->name('registro');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::get('/confirmar/{token}', [AuthController::class, 'confirmar'])->name('confirmar');

Route::middleware('logueado')->group(function () {
    Route::get('/', [FeedController::class, 'index'])->name('feed');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/ajustes/perfil', [PerfilController::class, 'editar'])->name('perfil.editar');
    Route::post('/ajustes/perfil', [PerfilController::class, 'actualizar'])->name('perfil.actualizar');
    Route::get('/u/{username}', [PerfilController::class, 'mostrar'])->name('perfil');
    Route::get('/u/{username}/{tipo}', [PerfilController::class, 'lista'])
        ->where('tipo', 'seguidores|siguiendo')->name('perfil.lista');
    Route::post('/u/{username}/seguir', [PerfilController::class, 'seguir'])->name('seguir');
    Route::post('/solicitudes/{idSeguidor}', [PerfilController::class, 'responderSolicitud'])->name('solicitud');

    Route::get('/publicar', [CrearController::class, 'crear'])->name('publicacion.crear');
    Route::post('/publicar', [CrearController::class, 'guardar'])->name('publicacion.guardar');
    Route::get('/p/{id}', [PublicacionController::class, 'ver'])->name('publicacion');
    Route::delete('/p/{id}', [PublicacionController::class, 'borrar'])->name('publicacion.borrar');
    Route::post('/p/{id}/like', [PublicacionController::class, 'like'])->name('like');
    Route::post('/p/{id}/comentar', [PublicacionController::class, 'comentar'])->name('comentar');
    Route::delete('/comentarios/{id}', [PublicacionController::class, 'borrarComentario'])->name('comentario.borrar');

    Route::get('/mensajes/{idChat?}', [ChatController::class, 'index'])->whereNumber('idChat')->name('mensajes');
    Route::post('/mensajes/con/{username}', [ChatController::class, 'abrirPrivado'])->name('chat.privado');
    Route::post('/mensajes/grupo', [ChatController::class, 'crearGrupo'])->name('chat.grupo');
    Route::post('/mensajes/{idChat}/enviar', [ChatController::class, 'enviar'])->name('chat.enviar');

    Route::get('/notificaciones', [NotificacionController::class, 'index'])->name('notificaciones');

    Route::middleware('admin')->prefix('admin')->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('admin');
        Route::post('/usuarios/{id}/rol', [AdminController::class, 'cambiarRol'])->name('admin.rol');
        Route::post('/usuarios/{id}/bloquear', [AdminController::class, 'bloquear'])->name('admin.bloquear');
    });
});

/*
|--------------------------------------------------------------------------
| Rutas por persona
|--------------------------------------------------------------------------
| Cada uno añade aquí sus rutas nuevas, solo bajo su nombre.
| Las pantallas que requieren sesión van dentro de Route::middleware('logueado').
*/

// --- Xabi ---

// --- Ibai ---
Route::middleware('logueado')->get('/usuarios/buscar', [CrearController::class, 'buscarUsuarios'])->name('usuarios.buscar');

// --- David ---

// --- Iker ---
