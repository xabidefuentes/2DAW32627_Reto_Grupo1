<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\FeedController;
use App\Http\Controllers\PublicacionController;
use Illuminate\Support\Facades\Route;

Route::get('/acceso', [AuthController::class, 'acceso'])->name('acceso');
Route::post('/registro', [AuthController::class, 'registrar'])->name('registro');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::get('/confirmar/{token}', [AuthController::class, 'confirmar'])->name('confirmar');

Route::middleware('logueado')->group(function () {
    Route::get('/', [FeedController::class, 'index'])->name('feed');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/publicar', [PublicacionController::class, 'crear'])->name('publicacion.crear');
    Route::post('/publicar', [PublicacionController::class, 'guardar'])->name('publicacion.guardar');
    Route::get('/p/{id}', [PublicacionController::class, 'ver'])->name('publicacion');
    Route::delete('/p/{id}', [PublicacionController::class, 'borrar'])->name('publicacion.borrar');
    Route::post('/p/{id}/like', [PublicacionController::class, 'like'])->name('like');
    Route::post('/p/{id}/comentar', [PublicacionController::class, 'comentar'])->name('comentar');
    Route::delete('/comentarios/{id}', [PublicacionController::class, 'borrarComentario'])->name('comentario.borrar');

});
