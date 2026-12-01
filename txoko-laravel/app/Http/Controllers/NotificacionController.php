<?php

namespace App\Http\Controllers;

use App\Models\Notificacion;
use Illuminate\Http\Request;

class NotificacionController extends Controller
{
    public function index(Request $request)
    {
        $yo = $request->user();

        $notificaciones = Notificacion::with('emisor')
            ->where('idUsuario', $yo->idUsuario)
            ->orderByDesc('fecha')->limit(50)->get();

        $vista = $notificaciones->map(fn ($n) => clone $n);
        Notificacion::where('idUsuario', $yo->idUsuario)->update(['leida' => true]);

        return view('notificaciones', ['notificaciones' => $vista]);
    }
}
