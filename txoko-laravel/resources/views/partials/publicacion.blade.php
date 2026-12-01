<article class="tarjeta tarjeta-sin-padding" aria-label="Publicación de {{ $p->usuario->username }}">
    <div class="publicacion-cabecera">
        <x-avatar :usuario="$p->usuario" />
        <div>
            <a href="{{ route('perfil', $p->usuario->username) }}">{{ $p->usuario->username }}</a>
            @if ($p->ubicacion)<div class="pequeno">{{ $p->ubicacion }}</div>@endif
        </div>
    </div>

    <div class="foto-caja">
        <a href="{{ route('publicacion', $p->idPublicacion) }}">
            <img class="publicacion-foto" src="{{ $p->urlImagen() }}" alt="{{ $p->textoAlt() }}" width="600" height="600" loading="lazy">
        </a>
        @if ($p->etiquetados->count() > 0)
            <span class="foto-etiquetas"><x-icono nombre="perfil" /> {{ $p->etiquetados->count() }} etiquetados</span>
        @endif
    </div>

    <div class="publicacion-acciones">
        @php($leGusta = $p->leDioLike($yo))
        <form method="POST" action="{{ route('like', $p->idPublicacion) }}">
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
        <p><strong>{{ $p->likes->count() }} Me gusta</strong>@if ($leGusta) <span class="pequeno">· Te gusta</span>@endif</p>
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
