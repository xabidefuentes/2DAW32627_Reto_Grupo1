<article class="tarjeta tarjeta-sin-padding" data-publicacion aria-label="Publicación de {{ $p->usuario->username }}">
    <div class="publicacion-cabecera">
        <x-avatar :usuario="$p->usuario" />
        <div class="quien">
            <a href="{{ route('perfil', $p->usuario->username) }}">{{ $p->usuario->username }}</a>
            @if ($p->ubicacion)<div class="pequeno">{{ $p->ubicacion }}</div>@endif
        </div>
        <time class="tiempo" datetime="{{ $p->fechaPublicacion->toIso8601String() }}" title="{{ $p->fechaPublicacion->format('d/m/Y H:i') }}">{{ $p->fechaPublicacion->diffForHumans() }}</time>
    </div>

    <div class="foto-caja" data-doble-clic>
        <a href="{{ route('publicacion', $p->idPublicacion) }}">
            <img class="publicacion-foto" src="{{ $p->urlImagen() }}" alt="{{ $p->textoAlt() }}" width="600" height="600" loading="lazy">
        </a>
        <svg class="icono corazon-grande" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s-8-5-8-11a4.5 4.5 0 0 1 8-2.8A4.5 4.5 0 0 1 20 10c0 6-8 11-8 11z"/></svg>
        @if ($p->etiquetados->count() > 0)
            <span class="foto-etiquetas"><x-icono nombre="perfil" /> {{ $p->etiquetados->count() }} etiquetados</span>
        @endif
    </div>

    <div class="publicacion-acciones">
        @php($leGusta = $p->leDioLike($yo))
        <form method="POST" action="{{ route('like', $p->idPublicacion) }}" data-like>
            @csrf
            <button type="submit" class="btn-icono" aria-pressed="{{ $leGusta ? 'true' : 'false' }}" aria-label="Me gusta">
                <x-icono nombre="corazon" />
            </button>
        </form>
        <a class="btn-icono" href="{{ route('publicacion', $p->idPublicacion) }}#comentar" aria-label="Comentar">
            <x-icono nombre="comentario" />
        </a>
    </div>

    <div class="publicacion-texto">
        <p><strong data-likes>{{ $p->likes->count() }} Me gusta</strong></p>
        @if ($p->pieFoto)
            <p><strong>{{ $p->usuario->username }}</strong> {{ $p->pieFoto }}</p>
        @endif
        @if ($p->comentarios->count() > 0)
            <p><a class="pequeno" href="{{ route('publicacion', $p->idPublicacion) }}">Ver los {{ $p->comentarios->count() }} comentarios</a></p>
            @php($ultimo = $p->comentarios->last())
            <p><strong>{{ $ultimo->usuario->username }}</strong> {{ $ultimo->texto }}</p>
        @endif
    </div>

    <form class="comentar-linea" method="POST" action="{{ route('comentar', $p->idPublicacion) }}">
        @csrf
        <label class="solo-lectores" for="comentario-{{ $p->idPublicacion }}">Añade un comentario</label>
        <input type="text" id="comentario-{{ $p->idPublicacion }}" name="texto" maxlength="500" placeholder="Añade un comentario…" required>
        <button type="submit">Publicar</button>
    </form>
</article>
