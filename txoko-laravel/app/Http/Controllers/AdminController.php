<?php

namespace App\Http\Controllers;

use App\Models\Publicacion;
use App\Models\Usuario;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $usuarios = Usuario::orderBy('username')->get();
        $publicaciones = Publicacion::with('usuario')->orderByDesc('fechaPublicacion')->limit(20)->get();
        return view('admin.index', compact('usuarios', 'publicaciones'));
    }

    public function cambiarRol(Request $request, $id)
    {
        $usuario = Usuario::findOrFail($id);
        abort_if($usuario->idUsuario == $request->user()->idUsuario, 400, 'No puedes cambiar tu propio rol.');

        $usuario->rol = $usuario->rol === 'admin' ? 'usuario' : 'admin';
        $usuario->save();
        return back()->with('ok', "Ahora {$usuario->username} es {$usuario->rol}.");
    }

    public function bloquear(Request $request, $id)
    {
        $usuario = Usuario::findOrFail($id);
        abort_if($usuario->idUsuario == $request->user()->idUsuario, 400, 'No puedes bloquear tu propia cuenta.');

        $usuario->confirmado = !$usuario->confirmado;
        $usuario->save();
        return back()->with('ok', $usuario->confirmado ? "{$usuario->username} desbloqueado." : "{$usuario->username} bloqueado.");
    }
}
