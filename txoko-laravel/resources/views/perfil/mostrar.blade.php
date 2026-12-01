@extends('layouts.app')
@section('titulo', $perfil->username)
@section('ancho', 'contenido-ancho')

@section('contenido')
    <div class="perfil-banner" aria-hidden="true"></div>
    <section class="perfil-cabecera" aria-labelledby="nombre-perfil">
        <x-avatar :usuario="$perfil" tam="avatar-l" />
        <div style="flex:1;min-width:14rem">
            <h1 id="nombre-perfil">{{ $perfil->username }}</h1>
            <span class="chip">{{ $perfil->privacidad === 'privada' ? 'Cuenta privada' : 'Cuenta pública' }}</span>

            <ul class="contadores">
                <li><strong>{{ $total }}</strong> publicaciones</li>
                <li><a href="{{ route('perfil.lista', [$perfil->username, 'seguidores']) }}"><strong>{{ $numSeguidores }}</strong> seguidores</a></li>
                <li><a href="{{ route('perfil.lista', [$perfil->username, 'siguiendo']) }}"><strong>{{ $numSiguiendo }}</strong> siguiendo</a></li>
            </ul>

            @if ($perfil->bio)<p>{{ $perfil->bio }}</p>@endif

            <div class="botones">
                @if ($esMio)
                    <a class="btn btn-secundario" href="{{ route('perfil.editar') }}">Editar perfil</a>
                    <a class="btn btn-rastro" href="{{ config('txoko.rastro_url') }}">Mis ventas</a>
                @else
                    <form method="POST" action="{{ route('seguir', $perfil->username) }}"
                          @if ($estado) data-confirmar="¿Seguro que quieres dejar de seguir a {{ $perfil->username }}?" @endif>
                        @csrf
                        <button class="btn {{ $estado ? 'btn-secundario' : '' }}">
                            @if ($estado === 'aceptado') Dejar de seguir
                            @elseif ($estado === 'pendiente') Solicitud enviada (cancelar)
                            @else Seguir @endif
                        </button>
                    </form>
                    <form method="POST" action="{{ route('chat.privado', $perfil->username) }}">@csrf
                        <button class="btn btn-secundario">Mensaje</button>
                    </form>
                @endif
            </div>
        </div>
    </section>

    <nav class="pestanas-perfil" aria-label="Contenido del perfil">
        <a href="{{ route('perfil', $perfil->username) }}" @if ($ver === 'publicaciones') aria-current="page" @endif>Publicaciones</a>
        <a href="{{ route('perfil', [$perfil->username, 'ver' => 'etiquetadas']) }}" @if ($ver === 'etiquetadas') aria-current="page" @endif>Etiquetadas</a>
        <a href="{{ config('txoko.rastro_url') }}">En venta</a>
    </nav>

    @if (!$puedeVer)
        <p class="tarjeta">Esta cuenta es privada. Sigue a {{ $perfil->username }} para ver sus fotos.</p>
    @elseif ($publicaciones->isEmpty())
        <p class="tarjeta">Todavía no hay publicaciones.</p>
    @else
        <div class="rejilla">
            @foreach ($publicaciones as $p)
                <a href="{{ route('publicacion', $p->idPublicacion) }}">
                    <img src="{{ $p->urlImagen() }}" alt="{{ $p->textoAlt() }}" width="300" height="300" loading="lazy">
                </a>
            @endforeach
        </div>
    @endif
@endsection
