# Txoko · El Rastro (Java / Jakarta EE)

Parte de **Compra y Venta de Segunda Mano** (libros). Vive en otro servidor que la red social,
pero **comparte la base de datos `txoko`** y debe verse como una sola web.

Esta carpeta es solo el esqueleto: aún no hay código de negocio.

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

Tablas del modelo E/R de segunda mano: `/bd/rastro.sql`
(ejecutar **después** de `php artisan migrate` en `txoko-laravel`, porque usa la tabla `usuarios`).

Conexión (mismo MySQL de XAMPP/WAMP): `jdbc:mysql://localhost:3306/txoko`

## Cosas a resolver entre las dos partes

- **Sesión compartida**: ahora Laravel guarda `idUsuario` en su sesión. Para que el Rastro sepa
  quién es, hay que acordar una cookie común o un token (tarea de grupo).
- **Ajustes (tema, tamaño de texto)**: `localStorage` no se comparte entre puertos distintos
  (8000 y 8080). Habrá que usar una cookie del dominio o servir ambas partes bajo el mismo host.
- **Enlace "Volver a Txoko"** y avatar del usuario siempre visibles en la cabecera del Rastro.
- La dirección del Rastro se configura en Laravel con `RASTRO_URL` en el `.env`.

## Cómo ejecutarlo (cuando haya código)

Tomcat 10.1 (o superior, Jakarta EE 10) → `mvn clean package` y copiar `target/txoko-rastro.war`
a `webapps/`. Se abrirá en `http://localhost:8080/txoko-rastro`.
