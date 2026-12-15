package eus.txoko.servlet;

import eus.txoko.Conexion;
import eus.txoko.Sesion;
import jakarta.servlet.annotation.WebServlet;
import jakarta.servlet.http.HttpServlet;
import jakarta.servlet.http.HttpServletRequest;
import jakarta.servlet.http.HttpServletResponse;

import java.io.IOException;
import java.sql.Connection;
import java.sql.ResultSet;
import java.sql.Statement;

/**
 * Página de comprobación: http://localhost:8080/txoko-rastro/estado
 * Dice si hay conexión con la base de datos y quién es el usuario de prueba.
 * Sirve de ejemplo de servlet: se registra solo con @WebServlet, sin tocar web.xml.
 */
@WebServlet("/estado")
public class EstadoServlet extends HttpServlet {

    @Override
    protected void doGet(HttpServletRequest request, HttpServletResponse response) throws IOException {
        response.setContentType("text/plain;charset=UTF-8");
        var salida = response.getWriter();
        salida.println("Usuario de prueba: " + Sesion.idUsuario(request));
        try (Connection c = Conexion.abrir();
             Statement st = c.createStatement();
             ResultSet rs = st.executeQuery("SELECT COUNT(*) FROM usuarios")) {
            rs.next();
            salida.println("Base de datos: conectada (" + rs.getInt(1) + " usuarios)");
        } catch (Exception e) {
            response.setStatus(500);
            salida.println("Base de datos: SIN conexión -> " + e.getMessage());
        }
    }
}
