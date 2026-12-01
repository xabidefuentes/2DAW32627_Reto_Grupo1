@extends('layouts.base')

@section('cuerpo')
@php
    $notificacionesNuevas = \App\Models\Notificacion::where('idUsuario', $yo->idUsuario)->where('leida', false)->count();
    $chatsSinLeer = $yo->chats()->wherePivot('leido', false)->count();
@endphp
<div class="app">
    <header class="cabecera-movil">
        <x-logo />
        <div class="acciones">
            <a class="btn btn-rastro btn-pequeno" href="{{ config('txoko.rastro_url') }}">Rastro</a>
            <button type="button" class="btn-icono" data-abrir-ajustes aria-label="Ajustes de accesibilidad">
                <x-icono nombre="ajustes" />
            </button>
        </div>
    </header>

    <nav class="menu" aria-label="Principal">
        <ul>
            <li class="menu-logo"><x-logo /></li>
            <li><a href="{{ route('feed') }}" @if (request()->routeIs('feed')) aria-current="page" @endif>
                <x-icono nombre="inicio" /><span class="menu-texto">Inicio</span></a></li>
            <li><a href="{{ route('mensajes') }}" @if (request()->routeIs('mensajes')) aria-current="page" @endif>
                <x-icono nombre="mensajes" /><span class="menu-texto">Mensajes</span>
                @if ($chatsSinLeer > 0)<span class="insignia">{{ $chatsSinLeer }}<span class="solo-lectores"> sin leer</span></span>@endif
            </a></li>
            <li><a href="{{ route('publicacion.crear') }}" @if (request()->routeIs('publicacion.crear')) aria-current="page" @endif>
                <x-icono nombre="crear" /><span class="menu-texto">Crear</span></a></li>
            <li><a href="{{ route('notificaciones') }}" @if (request()->routeIs('notificaciones')) aria-current="page" @endif>
                <x-icono nombre="campana" /><span class="menu-texto">Avisos</span>
                @if ($notificacionesNuevas > 0)<span class="insignia">{{ $notificacionesNuevas }}<span class="solo-lectores"> sin leer</span></span>@endif
            </a></li>
            <li><a href="{{ route('perfil', $yo->username) }}" @if (request()->routeIs('perfil*')) aria-current="page" @endif>
                <x-icono nombre="perfil" /><span class="menu-texto">Perfil</span></a></li>

            <li class="solo-escritorio separado"><a class="enlace-rastro" href="{{ config('txoko.rastro_url') }}">
                <x-icono nombre="libro" /><span class="menu-texto">El Rastro</span></a></li>
            @if ($yo->esAdmin())
                <li class="solo-escritorio"><a href="{{ route('admin') }}" @if (request()->routeIs('admin*')) aria-current="page" @endif>
                    <x-icono nombre="admin" /><span class="menu-texto">Administración</span></a></li>
            @endif
            <li class="solo-escritorio"><button type="button" class="menu-enlace" data-abrir-ajustes>
                <x-icono nombre="ajustes" /><span class="menu-texto">Ajustes</span></button></li>
            <li class="solo-escritorio">
                <form method="POST" action="{{ route('logout') }}">@csrf
                    <button type="submit" class="menu-enlace"><x-icono nombre="salir" /><span class="menu-texto">Salir</span></button>
                </form>
            </li>
        </ul>
    </nav>

    <main id="contenido" class="contenido @yield('ancho')" tabindex="-1">
        @include('partials.avisos')
        @yield('contenido')
    </main>

    <aside class="columna-derecha" aria-label="Sugerencias">
        @yield('derecha')
    </aside>
</div>
@endsection
