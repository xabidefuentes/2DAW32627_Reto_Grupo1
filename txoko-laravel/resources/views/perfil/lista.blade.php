@extends('layouts.app')
@section('titulo', ucfirst($tipo) . ' de ' . $perfil->username)

@section('contenido')
    <p><a href="{{ route('perfil', $perfil->username) }}">← Volver al perfil de {{ $perfil->username }}</a></p>
    <h1>{{ $tipo === 'seguidores' ? 'Seguidores' : 'Siguiendo' }}</h1>

    <section class="tarjeta">
        <ul class="lista">
            @forelse ($usuarios as $u)
                <li>
                    <x-avatar :usuario="$u" tam="avatar-s" />
                    <div class="cuerpo"><a href="{{ route('perfil', $u->username) }}">{{ $u->username }}</a></div>
                </li>
            @empty
                <li>No hay nadie todavía.</li>
            @endforelse
        </ul>
    </section>
@endsection
