<?php

namespace App\Http\Controllers;

use App\Models\Notificacion;
use App\Models\Publicacion;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CrearController extends Controller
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
}
