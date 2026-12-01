@extends('layouts.app')
@section('titulo', 'Notificaciones')

@section('contenido')
    <h1>Notificaciones</h1>

    <section class="tarjeta">
        <ul class="lista">
            @forelse ($notificaciones as $n)
                <li class="{{ $n->leida ? '' : 'no-leido' }}">
                    <x-avatar :usuario="$n->emisor" tam="avatar-s" />
                    <div class="cuerpo">
                        <a href="{{ route('perfil', $n->emisor->username) }}">{{ $n->emisor->username }}</a>
                        {{ $n->texto() }}
                        @if (!$n->leida)<span class="chip">Nueva</span>@endif
                        <div class="pequeno">
                            {{ $n->fecha->format('d/m/Y H:i') }}
                            @if ($n->idPublicacion) · <a href="{{ route('publicacion', $n->idPublicacion) }}">Ver publicación</a> @endif
                            @if ($n->tipo === 'solicitud') · <a href="{{ route('feed') }}">Responder en Inicio</a> @endif
                        </div>
                    </div>
                </li>
            @empty
                <li>No tienes notificaciones.</li>
            @endforelse
        </ul>
    </section>
@endsection
