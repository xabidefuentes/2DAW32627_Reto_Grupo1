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

document.addEventListener('DOMContentLoaded', function () {
    var modal = document.getElementById('modal-ajustes');
    var botones = document.querySelectorAll('[data-abrir-ajustes]');
    var abridor = null;

    if (modal) {
        var form = modal.querySelector('form');
        var ajustes = leerAjustes();

        form.tema.value = ajustes.tema || 'sistema';
        form.texto.value = ajustes.texto || 'normal';
        form.animaciones.checked = ajustes.animaciones === 'reducidas';

        botones.forEach(function (b) {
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

    document.querySelectorAll('form[data-confirmar]').forEach(function (f) {
        f.addEventListener('submit', function (e) {
            if (!confirm(f.getAttribute('data-confirmar'))) {
                e.preventDefault();
            }
        });
    });

    var pestanas = document.querySelectorAll('[data-pestana]');
    pestanas.forEach(function (p) {
        p.addEventListener('click', function () {
            pestanas.forEach(function (o) {
                var activa = o === p;
                o.setAttribute('aria-selected', activa ? 'true' : 'false');
                document.getElementById(o.getAttribute('aria-controls')).classList.toggle('panel-oculto', !activa);
            });
        });
    });
});
