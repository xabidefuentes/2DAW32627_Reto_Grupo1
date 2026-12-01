@extends('layouts.app')
@section('titulo', 'Administración')
@section('ancho', 'contenido-ancho')

@section('contenido')
    <h1>Administración</h1>

    <section class="tarjeta" aria-labelledby="t-usu">
        <h2 id="t-usu">Usuarios</h2>
        <div class="tabla-caja">
            <table>
                <caption class="solo-lectores">Lista de usuarios</caption>
                <thead>
                    <tr><th scope="col">Usuario</th><th scope="col">Correo</th><th scope="col">Rol</th><th scope="col">Estado</th><th scope="col">Acciones</th></tr>
                </thead>
                <tbody>
                    @foreach ($usuarios as $u)
                        <tr>
                            <td>{{ $u->username }}</td>
                            <td>{{ $u->email }}</td>
                            <td>{{ $u->rol === 'admin' ? 'Administrador' : 'Usuario' }}</td>
                            <td>{{ $u->confirmado ? 'Activo' : 'Bloqueado / sin confirmar' }}</td>
                            <td>
                                @if ($u->idUsuario != $yo->idUsuario)
                                    <div class="botones">
                                        <form method="POST" action="{{ route('admin.rol', $u->idUsuario) }}">@csrf
                                            <button class="btn btn-secundario btn-pequeno">{{ $u->rol === 'admin' ? 'Quitar admin' : 'Hacer admin' }}</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.bloquear', $u->idUsuario) }}"
                                              @if ($u->confirmado) data-confirmar="¿Bloquear a {{ $u->username }}?" @endif>@csrf
                                            <button class="btn {{ $u->confirmado ? 'btn-peligro' : '' }} btn-pequeno">{{ $u->confirmado ? 'Bloquear' : 'Desbloquear' }}</button>
                                        </form>
                                    </div>
                                @else
                                    (tú)
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <section class="tarjeta" aria-labelledby="t-pub">
        <h2 id="t-pub">Últimas publicaciones</h2>
        <ul class="lista">
            @forelse ($publicaciones as $p)
                <li>
                    <div class="cuerpo">
                        <a href="{{ route('publicacion', $p->idPublicacion) }}">Publicación #{{ $p->idPublicacion }}</a>
                        de {{ $p->usuario->username }} · {{ $p->fechaPublicacion->format('d/m/Y') }}
                        @if ($p->pieFoto)<div class="pequeno">{{ \Illuminate\Support\Str::limit($p->pieFoto, 80) }}</div>@endif
                    </div>
                    <form method="POST" action="{{ route('publicacion.borrar', $p->idPublicacion) }}" data-confirmar="¿Eliminar esta publicación?">
                        @csrf @method('DELETE')
                        <button class="btn btn-peligro btn-pequeno">Eliminar</button>
                    </form>
                </li>
            @empty
                <li>No hay publicaciones.</li>
            @endforelse
        </ul>
    </section>
@endsection
