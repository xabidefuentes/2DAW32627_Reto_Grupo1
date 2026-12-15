@extends('layouts.app')
@section('titulo', 'Nueva publicación')

@section('contenido')
    <h1>Nueva publicación</h1>

    <form class="tarjeta crear-publicacion" method="POST" action="{{ route('publicacion.guardar') }}" enctype="multipart/form-data" data-editor-publicacion>
        @csrf
        <div class="campo {{ $errors->has('imagen') ? 'campo-error' : '' }}">
            <label for="imagen">Foto</label>
            <div class="zona-foto" data-soltar-foto>
                <input type="file" id="imagen" name="imagen" accept="image/jpeg,image/png,image/webp" required aria-describedby="ayuda-img">
                <p class="zona-foto-titulo">Arrastra una foto aquí</p>
                <p class="ayuda" id="ayuda-img">JPG, PNG o WebP. Máximo 10 MB.</p>
            </div>
            @error('imagen')<p class="error">{{ $message }}</p>@enderror
            <div class="editor-foto" data-editor-foto hidden>
                <canvas id="vista-previa" class="vista-previa" width="800" height="800" aria-label="Vista previa de la foto elegida"></canvas>
                <div class="controles-foto">
                    <label for="zoom-foto">Zoom
                        <input type="range" id="zoom-foto" min="1" max="2.5" step="0.05" value="1">
                    </label>
                    <label for="eje-x">Horizontal
                        <input type="range" id="eje-x" min="-100" max="100" value="0">
                    </label>
                    <label for="eje-y">Vertical
                        <input type="range" id="eje-y" min="-100" max="100" value="0">
                    </label>
                </div>
                <fieldset class="filtros-foto">
                    <legend>Filtros</legend>
                    <button type="button" class="btn btn-secundario btn-pequeno" data-filtro="original" aria-pressed="true">Original</button>
                    <button type="button" class="btn btn-secundario btn-pequeno" data-filtro="brillo" aria-pressed="false">Brillo</button>
                    <button type="button" class="btn btn-secundario btn-pequeno" data-filtro="contraste" aria-pressed="false">Contraste</button>
                    <button type="button" class="btn btn-secundario btn-pequeno" data-filtro="blanco-negro" aria-pressed="false">Blanco y negro</button>
                </fieldset>
                <input type="hidden" name="filtro" value="original" data-filtro-valor>
            </div>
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
            <input type="text" id="etiquetas" name="etiquetas" value="{{ old('etiquetas') }}" aria-describedby="ayuda-et" autocomplete="off" data-etiquetas>
            <p class="ayuda" id="ayuda-et">Nombres de usuario separados por comas. Ejemplo: ane, iker</p>
            <div class="sugerencias-usuarios" data-sugerencias role="listbox" aria-label="Usuarios sugeridos" hidden></div>
        </div>
        <button class="btn" data-publicar>Publicar</button>
        <a class="btn btn-secundario" href="{{ route('feed') }}">Cancelar</a>
    </form>

    <script>
    (function () {
        var form = document.querySelector('[data-editor-publicacion]');
        if (!form) return;

        var entrada = document.getElementById('imagen');
        var zona = form.querySelector('[data-soltar-foto]');
        var editor = form.querySelector('[data-editor-foto]');
        var canvas = document.getElementById('vista-previa');
        var ctx = canvas.getContext('2d');
        var imagen = new Image();
        var filtro = 'original';

        function filtroCanvas(nombre) {
            if (nombre === 'brillo') return 'brightness(1.18) contrast(1.02)';
            if (nombre === 'contraste') return 'contrast(1.28) saturate(1.08)';
            if (nombre === 'blanco-negro') return 'grayscale(1) contrast(1.08)';
            return 'none';
        }

        function dibujar() {
            if (!imagen.src) return;
            var zoom = Number(document.getElementById('zoom-foto').value);
            var desplazamientoX = Number(document.getElementById('eje-x').value) / 100;
            var desplazamientoY = Number(document.getElementById('eje-y').value) / 100;
            var escala = Math.max(canvas.width / imagen.naturalWidth, canvas.height / imagen.naturalHeight) * zoom;
            var ancho = imagen.naturalWidth * escala;
            var alto = imagen.naturalHeight * escala;
            var x = (canvas.width - ancho) / 2 + desplazamientoX * canvas.width * 0.25;
            var y = (canvas.height - alto) / 2 + desplazamientoY * canvas.height * 0.25;

            ctx.clearRect(0, 0, canvas.width, canvas.height);
            ctx.filter = filtroCanvas(filtro);
            ctx.drawImage(imagen, x, y, ancho, alto);
            ctx.filter = 'none';
        }

        function cargarArchivo(archivo) {
            if (!archivo) return;
            if (!/^image\/(jpeg|png|webp)$/.test(archivo.type)) return;
            var url = URL.createObjectURL(archivo);
            imagen.onload = function () {
                editor.hidden = false;
                dibujar();
                URL.revokeObjectURL(url);
            };
            imagen.src = url;
        }

        entrada.addEventListener('change', function () {
            cargarArchivo(entrada.files[0]);
        });

        ['dragenter', 'dragover'].forEach(function (evento) {
            zona.addEventListener(evento, function (e) {
                e.preventDefault();
                zona.classList.add('zona-activa');
            });
        });
        ['dragleave', 'drop'].forEach(function (evento) {
            zona.addEventListener(evento, function () {
                zona.classList.remove('zona-activa');
            });
        });
        zona.addEventListener('drop', function (e) {
            e.preventDefault();
            if (!e.dataTransfer.files.length) return;
            var dt = new DataTransfer();
            dt.items.add(e.dataTransfer.files[0]);
            entrada.files = dt.files;
            cargarArchivo(e.dataTransfer.files[0]);
        });

        ['zoom-foto', 'eje-x', 'eje-y'].forEach(function (id) {
            document.getElementById(id).addEventListener('input', dibujar);
        });

        form.querySelectorAll('[data-filtro]').forEach(function (boton) {
            boton.addEventListener('click', function () {
                filtro = boton.getAttribute('data-filtro');
                form.querySelector('[data-filtro-valor]').value = filtro;
                form.querySelectorAll('[data-filtro]').forEach(function (otro) {
                    otro.setAttribute('aria-pressed', otro === boton ? 'true' : 'false');
                });
                dibujar();
            });
        });

        var etiquetas = form.querySelector('[data-etiquetas]');
        var sugerencias = form.querySelector('[data-sugerencias]');
        var temporizador;

        function seleccionarUsuario(username) {
            var partes = etiquetas.value.split(',');
            partes[partes.length - 1] = '@' + username;
            etiquetas.value = partes.join(', ') + ', ';
            sugerencias.hidden = true;
            etiquetas.focus();
        }

        etiquetas.addEventListener('input', function () {
            clearTimeout(temporizador);
            var termino = etiquetas.value.split(',').pop().trim().replace(/^@/, '');
            if (termino.length < 1) {
                sugerencias.hidden = true;
                return;
            }
            temporizador = setTimeout(function () {
                fetch('{{ route('usuarios.buscar') }}?q=' + encodeURIComponent(termino), {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                }).then(function (r) { return r.ok ? r.json() : []; }).then(function (usuarios) {
                    sugerencias.innerHTML = '';
                    usuarios.forEach(function (usuario) {
                        var boton = document.createElement('button');
                        boton.type = 'button';
                        boton.className = 'sugerencia-usuario';
                        boton.setAttribute('role', 'option');
                        boton.innerHTML = '<span class="avatar avatar-s">' + usuario.iniciales.replace(/[<>&]/g, '') + '</span><span>@' + usuario.username.replace(/[<>&]/g, '') + '</span>';
                        boton.addEventListener('click', function () { seleccionarUsuario(usuario.username); });
                        sugerencias.appendChild(boton);
                    });
                    sugerencias.hidden = usuarios.length === 0;
                }).catch(function () {
                    sugerencias.hidden = true;
                });
            }, 180);
        });

        form.addEventListener('submit', function (e) {
            if (!imagen.src || !e.submitter || e.submitter.hasAttribute('data-publicar') === false) return;
            e.preventDefault();
            var boton = form.querySelector('[data-publicar]');
            boton.disabled = true;
            dibujar();
            canvas.toBlob(function (blob) {
                if (!blob) {
                    boton.disabled = false;
                    form.submit();
                    return;
                }
                var dt = new DataTransfer();
                dt.items.add(new File([blob], 'publicacion.jpg', { type: 'image/jpeg' }));
                entrada.files = dt.files;
                form.submit();
            }, 'image/jpeg', 0.92);
        });
    }());
    </script>
@endsection
