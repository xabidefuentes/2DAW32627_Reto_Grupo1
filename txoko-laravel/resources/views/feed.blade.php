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
        <div class="tarjeta">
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
