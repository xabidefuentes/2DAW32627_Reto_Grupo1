<?php

namespace App\Http\Middleware;

use App\Models\Usuario;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;

class Logueado
{
    public function handle(Request $request, Closure $next)
    {
        $usuario = Usuario::find(session('idUsuario'));

        if (!$usuario || !$usuario->confirmado) {
            session()->forget('idUsuario');
            return redirect()->route('acceso');
        }

        $request->setUserResolver(fn () => $usuario);
        View::share('yo', $usuario);

        return $next($request);
    }
}
