<?php

namespace App\Http\Controllers;

use App\Models\Comentario;
use App\Models\Notificacion;
use App\Models\Publicacion;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PublicacionController extends Controller
{
    public function crear()
    {
        return view('publicaciones.crear');
    }

    public function guardar(Request $request)
    {
        $yo = $request->user();

        $request->validate([
            'imagen' => 'required|image|mimes:jpg,jpeg,png,webp|max:10240',
            'pieFoto' => 'nullable|max:500',
            'ubicacion' => 'nullable|max:100',
            'etiquetas' => 'nullable|string',
        ], [
            'imagen.required' => 'Tienes que elegir una foto.',
            'imagen.image' => 'El archivo tiene que ser una imagen.',
            'imagen.max' => 'La foto no puede pesar más de 10 MB.',
        ]);

        $publicacion = Publicacion::create([
            'imagenUrl' => $request->file('imagen')->store('publicaciones', 'public'),
            'pieFoto' => $request->pieFoto,
            'ubicacion' => $request->ubicacion,
            'idUsuario' => $yo->idUsuario,
        ]);

        if ($request->etiquetas) {
            $nombres = array_filter(array_map('trim', explode(',', str_replace('@', '', $request->etiquetas))));
            $etiquetados = Usuario::whereIn('username', $nombres)->get();
            foreach ($etiquetados as $u) {
                DB::table('etiquetas')->insert(['idPublicacion' => $publicacion->idPublicacion, 'idUsuario' => $u->idUsuario]);
                Notificacion::crear($u->idUsuario, $yo->idUsuario, 'etiqueta', $publicacion->idPublicacion);
            }
        }

        return redirect()->route('publicacion', $publicacion->idPublicacion)->with('ok', 'Publicación creada.');
    }

    public function ver(Request $request, $id)
    {
        $publicacion = Publicacion::with(['usuario', 'likes', 'etiquetados', 'comentarios.usuario'])->findOrFail($id);
        abort_unless($request->user()->puedeVerContenidoDe($publicacion->usuario), 403, 'Esta cuenta es privada.');

        return view('publicaciones.ver', compact('publicacion'));
    }

    public function borrar(Request $request, $id)
    {
        $publicacion = Publicacion::findOrFail($id);
        $yo = $request->user();
        abort_unless($publicacion->idUsuario == $yo->idUsuario || $yo->esAdmin(), 403);

        Storage::disk('public')->delete($publicacion->imagenUrl);
        $publicacion->delete();

        return redirect()->route('perfil', $yo->username)->with('ok', 'Publicación eliminada.');
    }

    public function like(Request $request, $id)
    {
        $publicacion = Publicacion::findOrFail($id);
        $yo = $request->user();

        $ya = DB::table('likes')->where('idUsuario', $yo->idUsuario)->where('idPublicacion', $id);
        $leGusta = !$ya->exists();
        if ($leGusta) {
            DB::table('likes')->insert(['idUsuario' => $yo->idUsuario, 'idPublicacion' => $id]);
            Notificacion::crear($publicacion->idUsuario, $yo->idUsuario, 'like', $id);
        } else {
            $ya->delete();
        }

        if ($request->expectsJson()) {
            return response()->json(['liked' => $leGusta, 'total' => $publicacion->likes()->count()]);
        }
        return back();
    }

    public function comentar(Request $request, $id)
    {
        $publicacion = Publicacion::findOrFail($id);
        $request->validate(['texto' => 'required|max:500'], ['texto.required' => 'Escribe algo para comentar.']);

        Comentario::create([
            'texto' => $request->texto,
            'idUsuario' => $request->user()->idUsuario,
            'idPublicacion' => $id,
        ]);
        Notificacion::crear($publicacion->idUsuario, $request->user()->idUsuario, 'comentario', $id);

        return back()->with('ok', 'Comentario enviado.');
    }

    public function borrarComentario(Request $request, $id)
    {
        $comentario = Comentario::findOrFail($id);
        $yo = $request->user();
        abort_unless($comentario->idUsuario == $yo->idUsuario || $yo->esAdmin(), 403);
        $comentario->delete();
        return back()->with('ok', 'Comentario eliminado.');
    }
}
