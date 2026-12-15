# Txoko · El Rastro (Java / Jakarta EE)

Parte de **Compra y Venta de Segunda Mano** (libros). Vive en otro servidor que la red social,
pero **comparte la base de datos `txoko`** y debe verse como una sola web.

La parte de Compra tiene ya las pantallas en JSP con **datos de ejemplo** (sin base de datos ni servlets):
`catalogo.jsp`, `libro.jsp`, `carrito.jsp`, `confirmar.jsp`, `mis-compras.jsp`, `vender.jsp` y `mis-libros.jsp`.

- Cabecera común: `WEB-INF/tags/pagina.tag`. Estilos comunes: `css/rastro.css` (además de `txoko.css`).
- Datos de ejemplo: `WEB-INF/jspf/datos-ejemplo.jspf` (se borrará cuando haya DAO y servlets).
- Usan JSTL: Tomcat no la trae, así que va incluida en el WAR (ver `pom.xml`).

## Estructura (Maven, WAR)

```
txoko-rastro/
├─ pom.xml
└─ src/main/
   ├─ java/eus/txoko/
   │  ├─ modelo/        Libro, Autor, Editorial, Categoria, Pedido, LineaPedido
   │  ├─ dao/           acceso a MySQL con JDBC (uno por entidad)
   │  └─ servlet/       controladores (Catalogo, Libro, Carrito, Ventas...)
   ├─ resources/
   └─ webapp/
      ├─ WEB-INF/       web.xml y vistas (JSP) que no se abren directamente
      ├─ css/           ← copiar aquí public/css/txoko.css de la red social (misma hoja de estilos)
      ├─ js/            ← copiar aquí public/js/txoko.js (mismos ajustes: tema, tamaño de texto)
      └─ index.jsp
```

## Páginas (según el informe de necesidades)

| Página | Servlet sugerido |
|---|---|
| Catálogo (buscador, filtros, rejilla) | `CatalogoServlet` |
| Ficha de libro | `LibroServlet` |
| Carrito y compra | `CarritoServlet` |
| Panel de ventas (mis libros, autores, editoriales, categorías) | `VentasServlet` |

## Base de datos

Tablas del Rastro: `bd/rastro.sql` (se ejecuta **después** de crear las tablas de la red social con
`php artisan migrate`, porque usa la tabla `usuarios`). Borra y recrea las tablas del Rastro con datos de prueba.

Conexión: `eus.txoko.Conexion` (MySQL local, usuario `root` sin contraseña). Si el tuyo es distinto,
define las variables de entorno `RASTRO_DB_URL`, `RASTRO_DB_USER` y `RASTRO_DB_PASS` antes de arrancar Tomcat.
Usuario de prueba: `eus.txoko.Sesion` (por defecto el usuario 1, se cambia en `web.xml` o con `RASTRO_USUARIO`).

## Cómo trabajar sobre esta base

- Cada uno tiene su hoja de estilos: `css/xabi.css`, `css/ibai.css`, `css/david.css`, `css/iker.css` (ya enlazadas en `pagina.tag`).
- Los servlets se registran con `@WebServlet("/ruta")`: no hace falta tocar `web.xml`.
- Modelo en `eus.txoko.modelo` y DAO en `eus.txoko.dao`; un archivo por clase y cada uno los suyos.
- Mientras una pantalla no tenga servlet usa los datos de ejemplo (`WEB-INF/jspf/datos-ejemplo.jspf`).
- Comprobar la conexión: abre `/txoko-rastro/estado`.

## Cosas a resolver entre las dos partes

- **Sesión compartida**: ahora Laravel guarda `idUsuario` en su sesión. Para que el Rastro sepa
  quién es, hay que acordar una cookie común o un token (tarea de grupo).
- **Ajustes (tema, tamaño de texto)**: `localStorage` no se comparte entre puertos distintos
  (8000 y 8080). Habrá que usar una cookie del dominio o servir ambas partes bajo el mismo host.
- **Enlace "Volver a Txoko"** y avatar del usuario siempre visibles en la cabecera del Rastro.
- La dirección del Rastro se configura en Laravel con `RASTRO_URL` en el `.env`.

## Cómo ejecutarlo

`mvn clean package` y copiar `target/txoko-rastro.war` a `webapps/` de Tomcat 10.1 o superior.
Se abre en `http://localhost:8080/txoko-rastro`.
