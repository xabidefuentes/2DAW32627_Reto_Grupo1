<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo', 'Txoko') · Txoko</title>
    <link rel="stylesheet" href="{{ asset('css/txoko.css') }}">
    <script src="{{ asset('js/txoko.js') }}"></script>
</head>
<body>
    <a class="saltar" href="#contenido">Saltar al contenido principal</a>
    @yield('cuerpo')
    @include('partials.modal-ajustes')
</body>
</html>
