<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('codigo') · Txoko</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="stylesheet" href="{{ asset('css/txoko.css') }}">
    <script src="{{ asset('js/txoko.js') }}"></script>
</head>
<body>
    <main class="pagina-error">
        <span class="codigo">@yield('codigo')</span>
        <h1>@yield('titulo')</h1>
        <p>@yield('mensaje')</p>
        <a class="btn" href="{{ url('/') }}">Volver al inicio</a>
    </main>
</body>
</html>
