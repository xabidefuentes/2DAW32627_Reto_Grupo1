@extends('layouts.app')
@section('titulo', 'Mensajes')
@section('ancho', 'contenido-ancho')

@section('contenido')
    <h1>Mensajes</h1>

    <div class="mensajes-layout">
                <section class="panel-lista {{ $actual ? 'oculto-movil' : '' }}" aria-labelledby="t-chats">
            <h2 id="t-chats">Tus chats</h2>
            <div class="tarjeta">
                <ul class="lista">
                    @forelse ($chats as $c)
                        @php($sinLeer = !$c->pivot->leido)
                        <li class="{{ $sinLeer ? 'no-leido' : '' }}">
                            <div class="cuerpo">
                                <a href="{{ route('mensajes', $c->idChat) }}" @if ($actual && $actual->idChat == $c->idChat) aria-current="page" @endif>
                                    {{ $c->esGrupo ? '👥 ' : '' }}{{ $c->titulo($yo) }}
                                </a>
                                @if ($sinLeer)<span class="chip">Sin leer</span>@endif
                                @if ($c->ultimoMensaje)<div class="pequeno">{{ \Illuminate\Support\Str::limit($c->ultimoMensaje->texto, 40) }}</div>@endif
                            </div>
                        </li>
                    @empty
                        <li>No tienes chats. Empieza uno desde el perfil de alguien o crea un grupo.</li>
                    @endforelse
                </ul>
            </div>

                        <details class="tarjeta">
                <summary><strong>Nuevo chat privado</strong></summary>
                <ul class="lista">
                    @foreach ($contactos as $u)
                        <li>
                            <div class="cuerpo">{{ $u->username }}</div>
                            <form method="POST" action="{{ route('chat.privado', $u->username) }}">@csrf
                                <button class="btn btn-secundario btn-pequeno" aria-label="Chatear con {{ $u->username }}">Chatear</button>
                            </form>
                        </li>
                    @endforeach
                </ul>
            </details>

                        <details class="tarjeta" @if ($errors->has('miembros') || $errors->has('nombreGrupo')) open @endif>
                <summary><strong>Nuevo grupo</strong></summary>
                <form method="POST" action="{{ route('chat.grupo') }}" style="margin-top:0.75rem">
                    @csrf
                    <div class="campo">
                        <label for="nombreGrupo">Nombre del grupo</label>
                        <input type="text" id="nombreGrupo" name="nombreGrupo" maxlength="60" value="{{ old('nombreGrupo') }}" required>
                    </div>
                    <fieldset>
                        <legend>Miembros (máximo {{ config('txoko.max_grupo') }} con tu persona)</legend>
                        @foreach ($contactos as $u)
                            <label class="opcion">
                                <input type="checkbox" name="miembros[]" value="{{ $u->idUsuario }}" @checked(in_array($u->idUsuario, old('miembros', [])))>
                                {{ $u->username }}
                            </label>
                        @endforeach
                    </fieldset>
                    <button class="btn">Crear grupo</button>
                </form>
            </details>
        </section>

                <section class="panel-chat {{ $actual ? '' : 'oculto-movil' }}" aria-labelledby="t-conv">
            @if ($actual)
                <p class="solo-movil"><a href="{{ route('mensajes') }}">← Volver a mis chats</a></p>
                <h2 id="t-conv">{{ $actual->titulo($yo) }}
                    @if ($actual->esGrupo)<span class="pequeno">({{ $actual->participantes->count() }} de {{ config('txoko.max_grupo') }})</span>@endif
                </h2>

                                <div class="tarjeta">
                    <div class="mensajes-caja" role="log" aria-live="polite" aria-label="Conversación">
                        @forelse ($actual->mensajes as $m)
                            @php($mio = $m->idUsuario == $yo->idUsuario)
                            <div class="burbuja {{ $mio ? 'burbuja-mia' : '' }}">
                                <strong>{{ $mio ? 'Tú' : $m->usuario->username }}:</strong> {{ $m->texto }}
                                <small>{{ $m->fecha->format('d/m H:i') }}
                                    @if ($mio) · {{ $m->leido ? '✔✔ Leído' : '✔ Enviado' }} @endif
                                </small>
                            </div>
                        @empty
                            <p>Todavía no hay mensajes. ¡Saluda!</p>
                        @endforelse
                    </div>

                    <form method="POST" action="{{ route('chat.enviar', $actual->idChat) }}" id="escribir">
                        @csrf
                        <div class="campo {{ $errors->has('texto') ? 'campo-error' : '' }}">
                            <label for="texto-chat">Escribe un mensaje</label>
                            <input type="text" id="texto-chat" name="texto" maxlength="2000" required autofocus>
                            @error('texto')<p class="error">{{ $message }}</p>@enderror
                        </div>
                        <button class="btn"><x-icono nombre="enviar" /> Enviar</button>
                    </form>
                </div>
            @else
                <p class="tarjeta">Elige un chat para ver la conversación.</p>
            @endif
        </section>
    </div>
@endsection
