<dialog id="modal-ajustes" aria-labelledby="titulo-ajustes">
    <h2 id="titulo-ajustes">Ajustes de accesibilidad</h2>
    <p class="ayuda">Se guardan en este navegador.</p>
    <form method="dialog">
        <fieldset>
            <legend>Tema</legend>
            <label class="opcion"><input type="radio" name="tema" value="sistema"> Igual que el sistema</label>
            <label class="opcion"><input type="radio" name="tema" value="claro"> Claro</label>
            <label class="opcion"><input type="radio" name="tema" value="oscuro"> Oscuro</label>
        </fieldset>
        <fieldset>
            <legend>Tamaño del texto</legend>
            <label class="opcion"><input type="radio" name="texto" value="normal"> Normal</label>
            <label class="opcion"><input type="radio" name="texto" value="grande"> Grande</label>
            <label class="opcion"><input type="radio" name="texto" value="muygrande"> Muy grande</label>
        </fieldset>
        <label class="opcion"><input type="checkbox" name="animaciones"> Reducir animaciones</label>
        <button type="button" class="btn btn-bloque" data-cerrar>Cerrar</button>
    </form>
</dialog>
