<?php

namespace App\Http\Controllers;

use App\Models\Chat;
use App\Models\Mensaje;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ChatController extends Controller
{
    public function index(Request $request, $idChat = null)
    {
        $yo = $request->user();

        $chats = $yo->chats()->with(['participantes', 'ultimoMensaje'])->get()
            ->sortByDesc(fn ($c) => optional($c->ultimoMensaje)->idMensaje ?? 0);

        $actual = null;
        if ($idChat) {
            $actual = $chats->firstWhere('idChat', $idChat);
            abort_unless($actual, 403);
            $actual->load('mensajes.usuario');

            Mensaje::where('idChat', $idChat)->where('idUsuario', '!=', $yo->idUsuario)->update(['leido' => true]);
            DB::table('participa')->where('idChat', $idChat)->where('idUsuario', $yo->idUsuario)->update(['leido' => true]);
        }

        $contactos = Usuario::where('confirmado', true)->where('idUsuario', '!=', $yo->idUsuario)
            ->orderBy('username')->get();

        return view('mensajes.index', compact('chats', 'actual', 'contactos'));
    }

    public function abrirPrivado(Request $request, $username)
    {
        $yo = $request->user();
        $otro = Usuario::where('username', $username)->firstOrFail();

        $existente = $yo->chats()->where('esGrupo', false)->get()
            ->first(fn ($c) => $c->participantes()->where('usuarios.idUsuario', $otro->idUsuario)->exists());

        if (!$existente) {
            $existente = Chat::create(['esGrupo' => false]);
            $existente->participantes()->attach([$yo->idUsuario, $otro->idUsuario]);
        }
        return redirect()->route('mensajes', $existente->idChat);
    }

    public function crearGrupo(Request $request)
    {
        $max = config('txoko.max_grupo');

        $request->validate([
            'nombreGrupo' => 'required|max:60',
            'miembros' => 'required|array|min:1',
        ], [
            'nombreGrupo.required' => 'Ponle un nombre al grupo.',
            'miembros.required' => 'Elige al menos una persona.',
        ]);

        if (count($request->miembros) + 1 > $max) {
            return back()->withInput()->withErrors(['miembros' => "Un grupo puede tener como máximo $max personas."]);
        }

        $chat = Chat::create(['esGrupo' => true, 'nombreGrupo' => $request->nombreGrupo]);
        $ids = array_unique(array_merge($request->miembros, [$request->user()->idUsuario]));
        $chat->participantes()->attach($ids);

        return redirect()->route('mensajes', $chat->idChat);
    }

    public function enviar(Request $request, $idChat)
    {
        $yo = $request->user();
        abort_unless($yo->chats()->where('chats.idChat', $idChat)->exists(), 403);

        $request->validate(['texto' => 'required|max:2000']);

        Mensaje::create(['texto' => $request->texto, 'idChat' => $idChat, 'idUsuario' => $yo->idUsuario]);

        DB::table('participa')->where('idChat', $idChat)->where('idUsuario', '!=', $yo->idUsuario)->update(['leido' => false]);

        return redirect()->to(route('mensajes', $idChat) . '#escribir');
    }
}
