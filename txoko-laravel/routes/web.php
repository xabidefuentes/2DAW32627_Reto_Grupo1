<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/acceso', [AuthController::class, 'acceso'])->name('acceso');
Route::post('/registro', [AuthController::class, 'registrar'])->name('registro');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::get('/confirmar/{token}', [AuthController::class, 'confirmar'])->name('confirmar');

Route::middleware('logueado')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

});
