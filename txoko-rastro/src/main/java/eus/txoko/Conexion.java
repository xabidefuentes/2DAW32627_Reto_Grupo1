package eus.txoko;

import java.sql.Connection;
import java.sql.DriverManager;
import java.sql.SQLException;

/**
 * Conexión a la base de datos compartida «txoko» (la misma que usa la red social).
 *
 * Por defecto: MySQL en localhost, usuario root y sin contraseña (XAMPP).
 * Si tu MySQL es distinto, define estas variables de entorno antes de arrancar Tomcat
 * (no escribas contraseñas en el código):
 *   RASTRO_DB_URL, RASTRO_DB_USER, RASTRO_DB_PASS
 *
 * Uso en un DAO:
 *   try (Connection c = Conexion.abrir()) { ... }
 */
public final class Conexion {

    private static final String URL = valor("RASTRO_DB_URL",
            "jdbc:mysql://localhost:3306/txoko?useUnicode=true&characterEncoding=UTF-8&serverTimezone=Europe/Madrid");
    private static final String USUARIO = valor("RASTRO_DB_USER", "root");
    private static final String CLAVE = valor("RASTRO_DB_PASS", "");

    private Conexion() {
    }

    public static Connection abrir() throws SQLException {
        try {
            // En Tomcat el driver de dentro del WAR no siempre se registra solo
            Class.forName("com.mysql.cj.jdbc.Driver");
        } catch (ClassNotFoundException e) {
            throw new SQLException("Falta el driver de MySQL en el WAR (revisa pom.xml)", e);
        }
        return DriverManager.getConnection(URL, USUARIO, CLAVE);
    }

    private static String valor(String variable, String porDefecto) {
        String v = System.getenv(variable);
        return (v == null || v.isBlank()) ? porDefecto : v;
    }
}
