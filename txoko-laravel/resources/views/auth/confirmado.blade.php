@extends('layouts.base')
@section('titulo', 'Confirmar correo')

@section('cuerpo')
<main id="contenido" class="acceso-form" tabindex="-1" style="min-height:100vh;display:flex;flex-direction:column;justify-content:center">
    @if ($correcto)
        <h1>¡Cuenta confirmada!</h1>
        <p class="aviso aviso-ok">✔ Ya puedes entrar en Txoko.</p>
        <a class="btn" href="{{ route('acceso') }}">Ir a entrar</a>
    @else
        <h1>Enlace no válido</h1>
        <p class="aviso aviso-error">✖ Este enlace ha caducado o ya se ha usado.</p>
        <a class="btn btn-secundario" href="{{ route('acceso') }}">Volver al acceso</a>
    @endif
</main>
@endsection
