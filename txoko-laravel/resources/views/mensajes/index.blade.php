@extends('layouts.app')
@section('titulo', 'Mensajes')
@section('ancho', 'contenido-ancho')

@section('contenido')
    <h1>Mensajes</h1>

    <div class="mensajes-layout">
        <section class="{{ $actual ? 'oculto-movil' : '' }}" aria-labelledby="t-chats">
            <h2 id="t-chats" class="solo-lectores">Tus chats</h2>
            <div class="tarjeta" style="padding:0.5rem">
                <ul class="lista chat-lista">
                    @forelse ($chats as $c)
                        @php
                            $sinLeer = !$c->pivot->leido;
                            $otro = $c->participantes->firstWhere('idUsuario', '!=', $yo->idUsuario);
                        @endphp
                        <li>
                            <a href="{{ route('mensajes', $c->idChat) }}" class="{{ $sinLeer ? 'sin-leer' : '' }}" @if ($actual && $actual->idChat == $c->idChat) aria-current="page" @endif>
                                @if ($c->esGrupo)
                                    <span class="avatar avatar-grupo" aria-hidden="true">{{ $c->participantes->count() }}</span>
                                @elseif ($otro)
                                    <x-avatar :usuario="$otro" />
                                @endif
                                <span class="cuerpo-chat">
                                    <span class="nombre">{{ $c->titulo($yo) }}@if ($sinLeer)<span class="solo-lectores"> (sin leer)</span>@endif</span>
                                    <span class="resumen">{{ $c->ultimoMensaje ? \Illuminate\Support\Str::limit($c->ultimoMensaje->texto, 38) : 'Sin mensajes todavía' }}</span>
                                </span>
                            </a>
                        </li>
                    @empty
                        <li style="padding:1rem">No tienes chats. Empieza uno desde el perfil de alguien o crea un grupo.</li>
                    @endforelse
                </ul>
            </div>

            <details class="tarjeta">
                <summary><strong>Nuevo chat privado</strong></summary>
                <ul class="lista">
                    @foreach ($contactos as $u)
                        <li>
                            <x-avatar :usuario="$u" tam="avatar-s" />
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
                        <legend>Miembros (máximo {{ config('txoko.max_grupo') }} contigo)</legend>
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

        <section class="{{ $actual ? '' : 'oculto-movil' }}" aria-labelledby="t-conv">
            @if ($actual)
                <p class="solo-movil"><a class="btn-icono" href="{{ route('mensajes') }}"><x-icono nombre="atras" /> Mis chats</a></p>
                <div class="tarjeta">
                    <div class="chat-cabecera">
                        @if ($actual->esGrupo)
                            <span class="avatar avatar-grupo" aria-hidden="true">{{ $actual->participantes->count() }}</span>
                        @elseif ($actual->participantes->firstWhere('idUsuario', '!=', $yo->idUsuario))
                            <x-avatar :usuario="$actual->participantes->firstWhere('idUsuario', '!=', $yo->idUsuario)" />
                        @endif
                        <div>
                            <h2 id="t-conv">{{ $actual->titulo($yo) }}</h2>
                            @if ($actual->esGrupo)
                                <span class="pequeno">{{ $actual->participantes->count() }} de {{ config('txoko.max_grupo') }} miembros</span>
                            @endif
                        </div>
                    </div>

                    <div class="mensajes-caja" role="log" aria-live="polite" aria-label="Conversación" data-chat-scroll>
                        @forelse ($actual->mensajes as $m)
                            @php($mio = $m->idUsuario == $yo->idUsuario)
                            <div class="burbuja {{ $mio ? 'burbuja-mia' : '' }}">
                                @if (!$mio && $actual->esGrupo)<span class="quien-habla">{{ $m->usuario->username }}</span>@endif
                                {{ $m->texto }}
                                <small>{{ $m->fecha->format('H:i') }}@if ($mio) · {{ $m->leido ? '✔✔ Leído' : '✔ Enviado' }}@endif</small>
                            </div>
                        @empty
                            <p class="pequeno" style="text-align:center">Todavía no hay mensajes. ¡Saluda!</p>
                        @endforelse
                    </div>

                    <form method="POST" action="{{ route('chat.enviar', $actual->idChat) }}" id="escribir">
                        @csrf
                        <div class="enviar-linea">
                            <label class="solo-lectores" for="texto-chat">Escribe un mensaje</label>
                            <input type="text" id="texto-chat" name="texto" maxlength="2000" placeholder="Escribe un mensaje…" required autofocus>
                            <button class="btn"><x-icono nombre="enviar" /> Enviar</button>
                        </div>
                        @error('texto')<p class="error">{{ $message }}</p>@enderror
                    </form>
                </div>
            @else
                <div class="tarjeta vacio">
                    <svg viewBox="0 0 100 100" aria-hidden="true"><circle cx="50" cy="50" r="46" fill="#e9e5ff"/><path d="M72 50a22 22 0 0 1-32 19.6L28 72l3-11A22 22 0 1 1 72 50z" fill="#4b2fe0"/></svg>
                    <h2>Tus mensajes</h2>
                    <p>Elige un chat de la lista o empieza una conversación nueva.</p>
                </div>
            @endif
        </section>
    </div>
@endsection
