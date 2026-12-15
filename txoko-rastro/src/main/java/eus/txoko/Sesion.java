package eus.txoko;

import jakarta.servlet.http.HttpServletRequest;

/**
 * Quién es el usuario actual del Rastro.
 *
 * El Rastro vive en otro servidor que la red social, así que todavía no comparte su sesión.
 * Mientras tanto se usa un usuario de prueba (el de la tabla `usuarios`, por defecto el 1).
 * Cámbialo con el parámetro «usuarioPrueba» de web.xml o con la variable RASTRO_USUARIO.
 * Cuando se una el inicio de sesión, solo hay que tocar este método.
 */
public final class Sesion {

    private Sesion() {
    }

    /** Id del usuario que está usando la página. */
    public static int idUsuario(HttpServletRequest request) {
        Object enSesion = request.getSession().getAttribute("idUsuario");
        if (enSesion instanceof Integer id) {
            return id;
        }
        String config = System.getenv("RASTRO_USUARIO");
        if (config == null || config.isBlank()) {
            config = request.getServletContext().getInitParameter("usuarioPrueba");
        }
        try {
            return Integer.parseInt(config.trim());
        } catch (RuntimeException e) {
            return 1;
        }
    }
}
