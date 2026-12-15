// RF-07: vista previa del libro mientras se rellena el formulario de venta
(function () {
    var form = document.getElementById('form-vender');
    var vacio = { titulo: 'Título', autor: 'Autor', precio: '0,00', estado: '' };

    function pintar() {
        document.querySelectorAll('[data-vista]').forEach(function (el) {
            var campo = el.getAttribute('data-vista');
            var texto = form.elements[campo].value.trim() || vacio[campo];
            if (campo === 'precio') texto = texto.replace('.', ',') + ' €';
            el.textContent = texto;
        });
        var url = form.elements.imagenUrl.value.trim();
        var portada = document.getElementById('v-portada');
        portada.style.backgroundImage = /^https?:\/\//.test(url) ? 'url("' + encodeURI(url) + '")' : '';
    }

    form.addEventListener('input', pintar);
    pintar();
})();
