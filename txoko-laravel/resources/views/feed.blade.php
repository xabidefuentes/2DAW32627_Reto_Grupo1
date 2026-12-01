@extends('layouts.app')
@section('titulo', 'Inicio')

@section('contenido')
    <div class="barra-superior">
        <form method="GET" action="{{ route('feed') }}" role="search">
            <label class="solo-lectores" for="buscar">Buscar personas</label>
            <input type="search" id="buscar" name="q" value="{{ $q }}" placeholder="Buscar personas">
        </form>
        <a class="btn" href="{{ route('publicacion.crear') }}"><x-icono nombre="crear" /> Crear</a>
    </div>

    <nav class="historias" aria-label="Personas que sigues">
        <a class="historia" href="{{ route('perfil', $yo->username) }}">
            <span class="aro"><x-avatar :usuario="$yo" /></span>
            <span class="nombre tu">Tu perfil</span>
        </a>
        @foreach ($historias as $h)
            @php($nuevo = $h->publicaciones_max_fecha_publicacion && \Carbon\Carbon::parse($h->publicaciones_max_fecha_publicacion)->gt(now()->subDays(7)))
            <a class="historia" href="{{ route('perfil', $h->username) }}">
                <span class="aro {{ $nuevo ? 'aro-nuevo' : '' }}"><x-avatar :usuario="$h" /></span>
                <span class="nombre">{{ $h->username }}</span>
                @if ($nuevo)<span class="solo-lectores">con publicaciones nuevas</span>@endif
            </a>
        @endforeach
    </nav>

    @if ($resultados !== null)
        <section class="tarjeta" aria-labelledby="t-res">
            <h2 id="t-res">Resultados</h2>
            @forelse ($resultados as $u)
                <div class="sugerencia">
                    <x-avatar :usuario="$u" tam="avatar-s" />
                    <a href="{{ route('perfil', $u->username) }}">{{ $u->username }}</a>
                </div>
            @empty
                <p>No hemos encontrado a nadie con ese nombre.</p>
            @endforelse
        </section>
    @endif

    @if ($solicitudes->count() > 0)
        <section class="tarjeta" aria-labelledby="t-sol">
            <h2 id="t-sol">Solicitudes de seguimiento</h2>
            <ul class="lista">
                @foreach ($solicitudes as $s)
                    <li>
                        <x-avatar :usuario="$s" tam="avatar-s" />
                        <div class="cuerpo"><a href="{{ route('perfil', $s->username) }}">{{ $s->username }}</a> quiere seguirte</div>
                        <form method="POST" action="{{ route('solicitud', $s->idUsuario) }}" style="display:flex;gap:0.25rem">
                            @csrf
                            <button name="accion" value="aceptar" class="btn btn-pequeno">Aceptar</button>
                            <button name="accion" value="rechazar" class="btn btn-secundario btn-pequeno">Rechazar</button>
                        </form>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif

    @forelse ($publicaciones as $p)
        @include('partials.publicacion', ['p' => $p])
    @empty
        <div class="tarjeta vacio">
            <svg viewBox="0 0 100 100" aria-hidden="true"><rect x="12" y="20" width="76" height="60" rx="10" fill="#e9e5ff"/><circle cx="36" cy="40" r="7" fill="#4b2fe0"/><path d="M12 72l24-22 18 16 14-12 20 18v8a10 10 0 0 1-10 10H22a10 10 0 0 1-10-10z" fill="#4b2fe0"/></svg>
            <h2>Todavía no hay publicaciones</h2>
            <p>Sigue a gente o sube tu primera foto.</p>
            <a class="btn" href="{{ route('publicacion.crear') }}">Crear publicación</a>
        </div>
    @endforelse
@endsection

@section('derecha')
    <section class="tarjeta" aria-labelledby="t-sug">
        <h2 id="t-sug">Personas que quizá conozcas</h2>
        @forelse ($sugerencias as $u)
            <div class="sugerencia">
                <x-avatar :usuario="$u" tam="avatar-s" />
                <a href="{{ route('perfil', $u->username) }}">{{ $u->username }}</a>
                <form method="POST" action="{{ route('seguir', $u->username) }}">@csrf
                    <button class="btn btn-secundario btn-pequeno" aria-label="Seguir a {{ $u->username }}">Seguir</button>
                </form>
            </div>
        @empty
            <p>No hay sugerencias ahora mismo.</p>
        @endforelse
    </section>
    <section class="tarjeta promo-rastro" aria-labelledby="t-rastro">
        <div class="libros-mini" aria-hidden="true">
            <span style="background:#7c2d12"></span><span style="background:#f7c98b"></span><span style="background:#4b2fe0"></span><span style="background:#3e7c59"></span>
        </div>
        <h2 id="t-rastro">El Rastro</h2>
        <p>Compra y vende libros de segunda mano entre la gente de Txoko.</p>
        <a class="btn btn-rastro btn-bloque" href="{{ config('txoko.rastro_url') }}">Ir al Rastro</a>
    </section>
@endsection
