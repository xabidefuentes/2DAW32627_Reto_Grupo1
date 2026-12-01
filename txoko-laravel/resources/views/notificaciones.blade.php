@extends('layouts.app')
@section('titulo', 'Notificaciones')

@php
    $iconos = ['like' => 'corazon', 'comentario' => 'comentario', 'seguir' => 'perfil', 'solicitud' => 'perfil', 'etiqueta' => 'crear'];
    $grupos = $notificaciones->groupBy(fn ($n) => $n->fecha->isToday() ? 'Hoy' : ($n->fecha->gt(now()->subDays(7)) ? 'Esta semana' : 'Antes'));
@endphp

@section('contenido')
    <h1>Notificaciones</h1>

    @forelse ($grupos as $titulo => $lista)
        <h2 class="noti-grupo">{{ $titulo }}</h2>
        <section class="tarjeta" aria-label="{{ $titulo }}">
            <ul class="lista">
                @foreach ($lista as $n)
                    <li class="{{ $n->leida ? '' : 'no-leido' }}">
                        <span class="noti-icono">
                            <x-avatar :usuario="$n->emisor" />
                            <span class="noti-tipo noti-{{ $n->tipo }}"><x-icono :nombre="$iconos[$n->tipo] ?? 'campana'" /></span>
                        </span>
                        <div class="cuerpo">
                            <a href="{{ route('perfil', $n->emisor->username) }}"><strong>{{ $n->emisor->username }}</strong></a>
                            {{ $n->texto() }}
                            @if (!$n->leida)<span class="chip">Nueva</span>@endif
                            <div class="tiempo">
                                {{ $n->fecha->diffForHumans() }}
                                @if ($n->idPublicacion) · <a href="{{ route('publicacion', $n->idPublicacion) }}">Ver publicación</a> @endif
                                @if ($n->tipo === 'solicitud') · <a href="{{ route('feed') }}">Responder en Inicio</a> @endif
                            </div>
                        </div>
                    </li>
                @endforeach
            </ul>
        </section>
    @empty
        <div class="tarjeta vacio">
            <svg viewBox="0 0 100 100" aria-hidden="true"><circle cx="50" cy="50" r="46" fill="#e9e5ff"/><path d="M32 62V48a18 18 0 0 1 36 0v14l5 5H27z" fill="#4b2fe0"/><circle cx="50" cy="75" r="5" fill="#4b2fe0"/></svg>
            <h2>Todo al día</h2>
            <p>Cuando alguien te siga, comente o te etiquete, lo verás aquí.</p>
        </div>
    @endforelse
@endsection
