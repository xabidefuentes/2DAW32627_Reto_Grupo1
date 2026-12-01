<?php

namespace App\Http\Controllers;

use App\Models\Notificacion;
use App\Models\Publicacion;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PerfilController extends Controller
{
    public function mostrar(Request $request, $username)
    {
        $perfil = Usuario::where('username', $username)->firstOrFail();
        $yo = $request->user();

        $puedeVer = $yo->puedeVerContenidoDe($perfil);
        $ver = $request->ver === 'etiquetadas' ? 'etiquetadas' : 'publicaciones';

        $publicaciones = collect();
        if ($puedeVer) {
            $consulta = $ver === 'etiquetadas'
                ? Publicacion::whereIn('idPublicacion', DB::table('etiquetas')->where('idUsuario', $perfil->idUsuario)->pluck('idPublicacion'))
                : $perfil->publicaciones();
            $publicaciones = $consulta->with(['usuario', 'etiquetados'])->orderByDesc('fechaPublicacion')->get();
        }

        return view('perfil.mostrar', [
            'perfil' => $perfil,
            'publicaciones' => $publicaciones,
            'puedeVer' => $puedeVer,
            'ver' => $ver,
            'total' => $perfil->publicaciones()->count(),
            'esMio' => $perfil->idUsuario == $yo->idUsuario,
            'estado' => $yo->estadoSeguimiento($perfil),
            'numSeguidores' => $perfil->seguidores()->count(),
            'numSiguiendo' => $perfil->siguiendo()->count(),
        ]);
    }

    public function lista(Request $request, $username, $tipo)
    {
        $perfil = Usuario::where('username', $username)->firstOrFail();
        abort_unless($request->user()->puedeVerContenidoDe($perfil), 403);

        $usuarios = $tipo === 'seguidores' ? $perfil->seguidores : $perfil->siguiendo;
        return view('perfil.lista', compact('perfil', 'usuarios', 'tipo'));
    }

    public function editar(Request $request)
    {
        return view('perfil.editar', ['perfil' => $request->user()]);
    }

    public function actualizar(Request $request)
    {
        $yo = $request->user();

        $datos = $request->validate([
            'bio' => 'nullable|max:300',
            'privacidad' => 'required|in:publica,privada',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ], [
            'foto.image' => 'El archivo tiene que ser una imagen.',
            'foto.max' => 'La foto no puede pesar más de 5 MB.',
        ]);

        if ($request->hasFile('foto')) {
            if ($yo->fotoPerfil) {
                Storage::disk('public')->delete($yo->fotoPerfil);
            }
            $yo->fotoPerfil = $request->file('foto')->store('perfiles', 'public');
        }
        $yo->bio = $datos['bio'];
        $yo->privacidad = $datos['privacidad'];
        $yo->save();

        return redirect()->route('perfil', $yo->username)->with('ok', 'Perfil actualizado.');
    }

    public function seguir(Request $request, $username)
    {
        $yo = $request->user();
        $otro = Usuario::where('username', $username)->firstOrFail();
        abort_if($otro->idUsuario == $yo->idUsuario, 400);

        if ($yo->estadoSeguimiento($otro)) {
            DB::table('sigue')->where('idSeguidor', $yo->idUsuario)
                ->where('idSeguido', $otro->idUsuario)->delete();
            return back()->with('ok', "Has dejado de seguir a $username.");
        }

        $estado = $otro->privacidad === 'privada' ? 'pendiente' : 'aceptado';
        DB::table('sigue')->insert([
            'idSeguidor' => $yo->idUsuario,
            'idSeguido' => $otro->idUsuario,
            'estado' => $estado,
        ]);
        Notificacion::crear($otro->idUsuario, $yo->idUsuario, $estado === 'pendiente' ? 'solicitud' : 'seguir');

        return back()->with('ok', $estado === 'pendiente' ? 'Solicitud enviada.' : "Ahora sigues a $username.");
    }

    public function responderSolicitud(Request $request, $idSeguidor)
    {
        $yo = $request->user();
        $filas = DB::table('sigue')->where('idSeguidor', $idSeguidor)
            ->where('idSeguido', $yo->idUsuario)->where('estado', 'pendiente');

        if ($request->accion === 'aceptar') {
            $filas->update(['estado' => 'aceptado']);
            $mensaje = 'Solicitud aceptada.';
        } else {
            $filas->delete();
            $mensaje = 'Solicitud rechazada.';
        }
        return back()->with('ok', $mensaje);
    }
}
