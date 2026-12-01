@extends('layouts.base')
@section('titulo', 'Acceso')

@section('cuerpo')
@php
    $registro = old('username') !== null || $errors->has('username') || $errors->has('password');
@endphp
<div class="acceso">
    <div class="acceso-lado">
        <div><x-logo /></div>
        <div>
            <h1>Tu gente.<br>Tus fotos.<br><span>Tu txoko.</span></h1>
            <p>Comparte fotos, sigue a tu cuadrilla, charlas en grupo y compra o vende libros de segunda mano en el Rastro.</p>
            <div class="acceso-azulejos" aria-hidden="true">
                <svg viewBox="0 0 100 100"><rect width="100" height="100" fill="#f4a95a"/><circle cx="50" cy="48" r="17" fill="#ffe0a3"/><rect y="62" width="100" height="38" fill="#24425e"/></svg>
                <svg viewBox="0 0 100 100"><rect width="100" height="100" fill="#2b2550"/><circle cx="68" cy="34" r="16" fill="#6e56ff"/><circle cx="34" cy="42" r="10" fill="#e8508c"/><circle cx="47" cy="64" r="8" fill="#4fd1c5"/></svg>
                <svg viewBox="0 0 100 100"><rect width="100" height="100" fill="#cfe7d8"/><path d="M0 100V70L32 40l22 24 18-20 28 30v32z" fill="#3e7c59"/></svg>
            </div>
        </div>
        <p class="pie">Proyecto Reto 1 · DAW 2º · Prototipo navegable</p>
    </div>

    <main id="contenido" class="acceso-form" tabindex="-1">
        <div class="segmentos" role="tablist" aria-label="Acceso">
            <button type="button" role="tab" id="tab-entrar" data-pestana aria-controls="panel-entrar" aria-selected="{{ $registro ? 'false' : 'true' }}">Entrar</button>
            <button type="button" role="tab" id="tab-crear" data-pestana aria-controls="panel-crear" aria-selected="{{ $registro ? 'true' : 'false' }}">Crear cuenta</button>
        </div>

        <section id="panel-entrar" role="tabpanel" aria-labelledby="tab-entrar" class="{{ $registro ? 'panel-oculto' : '' }}">
            <h2>Hola de nuevo</h2>
            <p class="ayuda" style="margin-bottom:1.25rem">Entra con tu correo y tu contraseña.</p>
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="campo">
                    <label for="login-email">Correo electrónico</label>
                    <input type="email" id="login-email" name="email" value="{{ old('email') }}" autocomplete="email" placeholder="ane@txoko.test" required>
                </div>
                <div class="campo">
                    <label for="login-password">Contraseña</label>
                    <div class="campo-clave">
                        <input type="password" id="login-password" name="password" autocomplete="current-password" placeholder="••••••••" required>
                        <button type="button" data-ver-clave="login-password" aria-pressed="false">Mostrar</button>
                    </div>
                </div>
                <button type="submit" class="btn btn-bloque">Entrar</button>
            </form>
            <div class="separador">o visita sin cuenta</div>
            <a class="btn btn-secundario btn-bloque" href="{{ config('txoko.rastro_url') }}"><x-icono nombre="libro" /> Explorar libros en el Rastro</a>
        </section>

        <section id="panel-crear" role="tabpanel" aria-labelledby="tab-crear" class="{{ $registro ? '' : 'panel-oculto' }}">
            <h2>Crea tu cuenta</h2>
            <p class="ayuda" style="margin-bottom:1.25rem">Es gratis y solo te llevará un minuto.</p>
            <form method="POST" action="{{ route('registro') }}">
                @csrf
                <div class="campo {{ $errors->has('username') ? 'campo-error' : '' }}">
                    <label for="reg-username">Nombre de usuario</label>
                    <input type="text" id="reg-username" name="username" value="{{ old('username') }}" autocomplete="username" required>
                    @error('username')<p class="error">{{ $message }}</p>@enderror
                </div>
                <div class="campo {{ $registro && $errors->has('email') ? 'campo-error' : '' }}">
                    <label for="reg-email">Correo electrónico</label>
                    <input type="email" id="reg-email" name="email" value="{{ $registro ? old('email') : '' }}" autocomplete="email" required>
                    @if ($registro && $errors->has('email'))
                        <p class="error">{{ $errors->first('email') }}</p>
                    @endif
                </div>
                <div class="campo {{ $errors->has('password') ? 'campo-error' : '' }}">
                    <label for="reg-password">Contraseña</label>
                    <div class="campo-clave">
                        <input type="password" id="reg-password" name="password" autocomplete="new-password" required aria-describedby="ayuda-pass">
                        <button type="button" data-ver-clave="reg-password" aria-pressed="false">Mostrar</button>
                    </div>
                    <p class="ayuda" id="ayuda-pass">Mínimo 8 caracteres.</p>
                    @error('password')<p class="error">{{ $message }}</p>@enderror
                </div>
                <div class="campo">
                    <label for="reg-password2">Repite la contraseña</label>
                    <input type="password" id="reg-password2" name="password_confirmation" autocomplete="new-password" required>
                </div>
                <button type="submit" class="btn btn-bloque">Crear cuenta</button>
            </form>
        </section>
    </main>
</div>
@endsection
