@extends('layouts.app')
@section('titulo', 'Nueva publicación')

@section('contenido')
    <h1>Nueva publicación</h1>

    <form class="tarjeta" method="POST" action="{{ route('publicacion.guardar') }}" enctype="multipart/form-data">
        @csrf
        <div class="campo {{ $errors->has('imagen') ? 'campo-error' : '' }}">
            <label for="imagen">Foto</label>
            <input type="file" id="imagen" name="imagen" accept="image/jpeg,image/png,image/webp" required aria-describedby="ayuda-img">
            <p class="ayuda" id="ayuda-img">JPG, PNG o WebP. Máximo 10 MB.</p>
            @error('imagen')<p class="error">{{ $message }}</p>@enderror
            <img id="vista-previa" class="vista-previa" alt="Vista previa de la foto elegida" hidden>
        </div>
        <div class="campo">
            <label for="pieFoto">Pie de foto (opcional)</label>
            <textarea id="pieFoto" name="pieFoto" maxlength="500" data-contador="contador-pie" aria-describedby="ayuda-pie">{{ old('pieFoto') }}</textarea>
            <p class="contador" id="contador-pie" aria-hidden="true"></p>
            <p class="ayuda" id="ayuda-pie">Describe qué se ve en la foto: ayuda a quien usa lector de pantalla.</p>
        </div>
        <div class="campo">
            <label for="ubicacion">Ubicación (opcional)</label>
            <input type="text" id="ubicacion" name="ubicacion" maxlength="100" value="{{ old('ubicacion') }}">
        </div>
        <div class="campo">
            <label for="etiquetas">Etiquetar personas (opcional)</label>
            <input type="text" id="etiquetas" name="etiquetas" value="{{ old('etiquetas') }}" aria-describedby="ayuda-et">
            <p class="ayuda" id="ayuda-et">Nombres de usuario separados por comas. Ejemplo: ane, iker</p>
        </div>
        <button class="btn">Publicar</button>
        <a class="btn btn-secundario" href="{{ route('feed') }}">Cancelar</a>
    </form>
@endsection
