<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#4b2fe0">
    <title>@yield('titulo', 'Txoko') · Txoko</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preload" href="{{ asset('fonts/archivo-latin.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="{{ asset('css/txoko.css') }}">
    <link rel="stylesheet" href="{{ asset('css/xabi.css') }}">
    <link rel="stylesheet" href="{{ asset('css/ibai.css') }}">
    <link rel="stylesheet" href="{{ asset('css/david.css') }}">
    <link rel="stylesheet" href="{{ asset('css/iker.css') }}">
    <script src="{{ asset('js/txoko.js') }}"></script>
</head>
<body>
    <a class="saltar" href="#contenido">Saltar al contenido principal</a>
    @yield('cuerpo')
    @include('partials.pie')
    @include('partials.avisos')
    @include('partials.modal-ajustes')
</body>
</html>
