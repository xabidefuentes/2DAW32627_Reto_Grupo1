@extends('layouts.app')
@section('titulo', 'Publicación de ' . $publicacion->usuario->username)
@section('ancho', 'contenido-ancho')

@section('contenido')
    @php($p = $publicacion)
    <p><a class="btn-icono" href="{{ route('feed') }}"><x-icono nombre="atras" /> Volver al feed</a></p>

    <div class="detalle">
        <div class="tarjeta tarjeta-sin-padding foto-caja">
            <img class="publicacion-foto" src="{{ $p->urlImagen() }}" alt="{{ $p->textoAlt() }}" width="800" height="800">
            @if ($p->etiquetados->count() > 0)
                <span class="foto-etiquetas"><x-icono nombre="perfil" /> {{ $p->etiquetados->count() }} etiquetados</span>
            @endif
        </div>

        <article class="tarjeta tarjeta-sin-padding detalle-panel" data-publicacion>
            <div class="publicacion-cabecera">
                <x-avatar :usuario="$p->usuario" />
                <div style="flex:1">
                    <a href="{{ route('perfil', $p->usuario->username) }}">{{ $p->usuario->username }}</a>
                    @if ($p->ubicacion)<div class="pequeno">{{ $p->ubicacion }}</div>@endif
                </div>
                @if ($p->idUsuario == $yo->idUsuario || $yo->esAdmin())
                    <form method="POST" action="{{ route('publicacion.borrar', $p->idPublicacion) }}" data-confirmar="¿Seguro que quieres eliminar esta publicación?">
                        @csrf @method('DELETE')
                        <button class="btn btn-peligro btn-pequeno">Eliminar</button>
                    </form>
                @endif
            </div>

            <div class="publicacion-texto">
                @if ($p->pieFoto)<p>{{ $p->pieFoto }}</p>@endif
                @if ($p->etiquetados->count() > 0)
                    <p>Con:
                        @foreach ($p->etiquetados as $e)
                            <a class="chip" href="{{ route('perfil', $e->username) }}">{{ $e->username }}</a>
                        @endforeach
                    </p>
                @endif
                <p class="tiempo" title="{{ $p->fechaPublicacion->format('d/m/Y H:i') }}">{{ $p->fechaPublicacion->diffForHumans() }}</p>
            </div>

            <h2 class="solo-lectores">Comentarios</h2>
            <ul class="lista" style="padding:0 1.1rem">
                @forelse ($p->comentarios as $c)
                    <li>
                        <x-avatar :usuario="$c->usuario" tam="avatar-s" />
                        <div class="cuerpo">
                            <a href="{{ route('perfil', $c->usuario->username) }}"><strong>{{ $c->usuario->username }}</strong></a>
                            {{ $c->texto }}
                            <div class="tiempo">{{ $c->fecha->diffForHumans() }}</div>
                        </div>
                        @if ($c->idUsuario == $yo->idUsuario || $yo->esAdmin())
                            <form method="POST" action="{{ route('comentario.borrar', $c->idComentario) }}" data-confirmar="¿Eliminar este comentario?">
                                @csrf @method('DELETE')
                                <button class="btn-icono" aria-label="Eliminar comentario de {{ $c->usuario->username }}">✕</button>
                            </form>
                        @endif
                    </li>
                @empty
                    <li>Sé la primera persona en comentar.</li>
                @endforelse
            </ul>

            <div class="publicacion-acciones">
                @php($leGusta = $p->leDioLike($yo))
                <form method="POST" action="{{ route('like', $p->idPublicacion) }}" data-like>@csrf
                    <button class="btn-icono" aria-pressed="{{ $leGusta ? 'true' : 'false' }}" aria-label="Me gusta">
                        <x-icono nombre="corazon" />
                    </button>
                </form>
                <strong data-likes>{{ $p->likes->count() }} Me gusta</strong>
            </div>

            <form class="comentar-linea" method="POST" action="{{ route('comentar', $p->idPublicacion) }}" id="comentar">
                @csrf
                <label class="solo-lectores" for="texto">Escribe un comentario</label>
                <input type="text" id="texto" name="texto" maxlength="500" placeholder="Añade un comentario…" required>
                <button type="submit">Publicar</button>
            </form>
            @error('texto')<p class="error" style="padding:0 1.1rem 1rem">{{ $message }}</p>@enderror
        </article>
    </div>
@endsection
