@extends('layouts.app')
@section('titulo', 'Editar perfil')

@section('contenido')
    <h1>Editar perfil</h1>

    <form class="tarjeta" method="POST" action="{{ route('perfil.actualizar') }}" enctype="multipart/form-data">
        @csrf
        <div class="campo">
            <x-avatar :usuario="$perfil" tam="avatar-l" />
        </div>
        <div class="campo {{ $errors->has('foto') ? 'campo-error' : '' }}">
            <label for="foto">Foto de perfil</label>
            <input type="file" id="foto" name="foto" accept="image/jpeg,image/png,image/webp" aria-describedby="ayuda-foto">
            <p class="ayuda" id="ayuda-foto">JPG, PNG o WebP. Máximo 5 MB.</p>
            @error('foto')<p class="error">{{ $message }}</p>@enderror
        </div>
        <div class="campo {{ $errors->has('bio') ? 'campo-error' : '' }}">
            <label for="bio">Cuéntanos algo sobre ti</label>
            <textarea id="bio" name="bio" maxlength="300">{{ old('bio', $perfil->bio) }}</textarea>
            @error('bio')<p class="error">{{ $message }}</p>@enderror
        </div>
        <fieldset>
            <legend>Privacidad</legend>
            <label class="opcion"><input type="radio" name="privacidad" value="publica" @checked(old('privacidad', $perfil->privacidad) === 'publica')> Pública: cualquiera puede seguirme</label>
            <label class="opcion"><input type="radio" name="privacidad" value="privada" @checked(old('privacidad', $perfil->privacidad) === 'privada')> Privada: tengo que aceptar las solicitudes</label>
        </fieldset>
        <button class="btn">Guardar cambios</button>
        <a class="btn btn-secundario" href="{{ route('perfil', $perfil->username) }}">Cancelar</a>
    </form>
@endsection
