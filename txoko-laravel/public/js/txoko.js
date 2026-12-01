var CLAVE = 'txoko-ajustes';

function leerAjustes() {
    try {
        return JSON.parse(localStorage.getItem(CLAVE)) || {};
    } catch (e) {
        return {};
    }
}

function aplicarAjustes(a) {
    var html = document.documentElement;
    if (a.tema === 'claro' || a.tema === 'oscuro') {
        html.setAttribute('data-tema', a.tema);
    } else {
        html.removeAttribute('data-tema');
    }
    if (a.texto === 'grande' || a.texto === 'muygrande') {
        html.setAttribute('data-texto', a.texto);
    } else {
        html.removeAttribute('data-texto');
    }
    if (a.animaciones === 'reducidas') {
        html.setAttribute('data-animaciones', 'reducidas');
    } else {
        html.removeAttribute('data-animaciones');
    }
}

aplicarAjustes(leerAjustes());
document.documentElement.classList.add('js');

function ajustes() {
    var modal = document.getElementById('modal-ajustes');
    if (!modal) return;

    var form = modal.querySelector('form');
    var guardados = leerAjustes();
    var abridor = null;

    form.tema.value = guardados.tema || 'sistema';
    form.texto.value = guardados.texto || 'normal';
    form.animaciones.checked = guardados.animaciones === 'reducidas';

    document.querySelectorAll('[data-abrir-ajustes]').forEach(function (b) {
        b.addEventListener('click', function () {
            abridor = b;
            modal.showModal();
        });
    });

    form.addEventListener('change', function () {
        var nuevos = {
            tema: form.tema.value,
            texto: form.texto.value,
            animaciones: form.animaciones.checked ? 'reducidas' : 'normal'
        };
        localStorage.setItem(CLAVE, JSON.stringify(nuevos));
        aplicarAjustes(nuevos);
    });

    modal.querySelector('[data-cerrar]').addEventListener('click', function () {
        modal.close();
    });

    modal.addEventListener('close', function () {
        if (abridor) abridor.focus();
    });
}

function confirmaciones() {
    document.querySelectorAll('form[data-confirmar]').forEach(function (f) {
        f.addEventListener('submit', function (e) {
            if (!confirm(f.getAttribute('data-confirmar'))) {
                e.preventDefault();
            }
        });
    });
}

function pestanas() {
    var botones = document.querySelectorAll('[data-pestana]');
    botones.forEach(function (p) {
        p.addEventListener('click', function () {
            botones.forEach(function (o) {
                var activa = o === p;
                o.setAttribute('aria-selected', activa ? 'true' : 'false');
                document.getElementById(o.getAttribute('aria-controls')).classList.toggle('panel-oculto', !activa);
            });
        });
    });
}

function verClave() {
    document.querySelectorAll('[data-ver-clave]').forEach(function (b) {
        b.addEventListener('click', function () {
            var campo = document.getElementById(b.getAttribute('data-ver-clave'));
            var visible = campo.type === 'text';
            campo.type = visible ? 'password' : 'text';
            b.textContent = visible ? 'Mostrar' : 'Ocultar';
            b.setAttribute('aria-pressed', visible ? 'false' : 'true');
        });
    });
}

function avisos() {
    document.querySelectorAll('.toast').forEach(function (t) {
        var cerrar = function () {
            t.classList.add('toast-sale');
            setTimeout(function () { t.remove(); }, 250);
        };
        var boton = t.querySelector('[data-cerrar-toast]');
        if (boton) boton.addEventListener('click', cerrar);
        if (!t.classList.contains('toast-error')) setTimeout(cerrar, 6000);
    });
}

function pintarLike(form, datos) {
    var boton = form.querySelector('button');
    boton.setAttribute('aria-pressed', datos.liked ? 'true' : 'false');
    if (datos.liked) {
        boton.classList.remove('pop');
        void boton.offsetWidth;
        boton.classList.add('pop');
    }
    var tarjeta = form.closest('[data-publicacion]');
    tarjeta.querySelectorAll('[data-likes]').forEach(function (n) {
        n.textContent = datos.total + ' Me gusta';
    });
}

function enviarLike(form) {
    var envio = fetch(form.action, {
        method: 'POST',
        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        body: new FormData(form),
        credentials: 'same-origin'
    });
    return envio.then(function (r) {
        if (!r.ok) throw new Error('error');
        return r.json();
    }).then(function (datos) {
        pintarLike(form, datos);
    });
}

function likes() {
    document.querySelectorAll('form[data-like]').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            enviarLike(form).catch(function () { form.submit(); });
        });
    });

    document.querySelectorAll('[data-doble-clic]').forEach(function (caja) {
        caja.addEventListener('dblclick', function (e) {
            e.preventDefault();
            var tarjeta = caja.closest('[data-publicacion]');
            var form = tarjeta.querySelector('form[data-like]');
            var corazon = caja.querySelector('.corazon-grande');
            if (corazon) {
                corazon.classList.remove('activo');
                void corazon.offsetWidth;
                corazon.classList.add('activo');
            }
            if (form.querySelector('button').getAttribute('aria-pressed') !== 'true') {
                enviarLike(form).catch(function () {});
            }
        });
    });
}

function vistaPrevia() {
    var archivo = document.getElementById('imagen');
    var vista = document.getElementById('vista-previa');
    if (archivo && vista) {
        archivo.addEventListener('change', function () {
            var f = archivo.files[0];
            if (!f) return;
            vista.src = URL.createObjectURL(f);
            vista.hidden = false;
        });
    }

    document.querySelectorAll('[data-contador]').forEach(function (campo) {
        var salida = document.getElementById(campo.getAttribute('data-contador'));
        var max = campo.getAttribute('maxlength');
        var actualizar = function () {
            salida.textContent = campo.value.length + ' / ' + max;
        };
        campo.addEventListener('input', actualizar);
        actualizar();
    });
}

function chat() {
    var caja = document.querySelector('[data-chat-scroll]');
    if (caja) caja.scrollTop = caja.scrollHeight;
}

document.addEventListener('DOMContentLoaded', function () {
    ajustes();
    confirmaciones();
    pestanas();
    verClave();
    avisos();
    likes();
    vistaPrevia();
    chat();
});
