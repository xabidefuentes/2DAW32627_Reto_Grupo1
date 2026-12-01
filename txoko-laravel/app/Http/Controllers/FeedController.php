<?php

namespace App\Http\Controllers;

use App\Models\Publicacion;
use App\Models\Usuario;
use Illuminate\Http\Request;

class FeedController extends Controller
{
    public function index(Request $request)
    {
        $yo = $request->user();

        $ids = $yo->siguiendo()->pluck('usuarios.idUsuario')->push($yo->idUsuario);

        $publicaciones = Publicacion::with(['usuario', 'likes', 'etiquetados', 'comentarios.usuario'])
            ->whereIn('idUsuario', $ids)
            ->orderByDesc('fechaPublicacion')
            ->limit(30)
            ->get();

        $historias = $yo->siguiendo()->withMax('publicaciones', 'fechaPublicacion')->get();

        $sugerencias = Usuario::where('confirmado', true)
            ->whereNotIn('idUsuario', $ids)
            ->limit(5)
            ->get();

        $solicitudes = Usuario::join('sigue', 'sigue.idSeguidor', '=', 'usuarios.idUsuario')
            ->where('sigue.idSeguido', $yo->idUsuario)
            ->where('sigue.estado', 'pendiente')
            ->select('usuarios.*')
            ->get();

        $q = trim((string) $request->q);
        $resultados = null;
        if ($q !== '') {
            $resultados = Usuario::where('confirmado', true)
                ->where('username', 'like', "%$q%")->limit(10)->get();
        }

        return view('feed', compact('publicaciones', 'historias', 'sugerencias', 'solicitudes', 'q', 'resultados'));
    }
}
