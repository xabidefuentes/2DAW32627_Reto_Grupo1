# Txoko · Reto 1 (Grupo 1)

Red social + compra/venta de libros de segunda mano.

Integrantes: Xabier De Fuentes, David San Martín, Ibai García, Iker Murias.

| Carpeta | Qué es |
|---|---|
| `txoko-laravel/` | Red social (PHP + Laravel + MySQL) |
| `txoko-rastro/` | Segunda mano (Java + Jakarta EE). Esqueleto preparado |
| `bd/rastro.sql` | Tablas de la segunda mano (modelo E/R de libros) |

Para trabajar en equipo (ramas, tests, Rastro): [TRABAJAR.md](TRABAJAR.md).

## Requisitos

- PHP **8.4.1 o superior** (comprueba con `php -v`; algunas versiones de XAMPP traen una anterior)
- Composer, Git y MySQL (WAMP o XAMPP)
- Para el Rastro: JDK 17 o superior, Maven y Tomcat 10.1

## Poner en marcha la red social (XAMPP o WAMP)

1. Arranca Apache y MySQL.
2. En phpMyAdmin crea la base de datos `txoko` (cotejamiento `utf8mb4_unicode_ci`).
3. En `txoko-laravel/.env` revisa `DB_USERNAME` y `DB_PASSWORD` (XAMPP: `root` sin contraseña).
4. En PowerShell, en la carpeta del proyecto (crea la base, las tablas y los usuarios de prueba):

```powershell
.\instalar.ps1 -Password "tu_contraseña"
.\servir.ps1
```

Sin contraseña en MySQL (XAMPP por defecto) basta con `.\instalar.ps1`.

Abre http://localhost:8000. Usuarios de prueba (contraseña `txoko1234`):
`admin@txoko.test` (admin), `ane@txoko.test`, `iker@txoko.test`, `maialen@txoko.test` (cuenta privada), `jon@txoko.test`.

> Los scripts activan solo para su ventana las extensiones de PHP que faltan (`zip`, `fileinfo`, `mbstring`, `pdo_mysql`, `gd`, `pdo_sqlite`, `sqlite3`).
> Si usas `php artisan serve` a mano, actívalas antes en `php.ini`.

Al registrarse, el enlace de confirmación sale en pantalla (modo desarrollo) y en `storage/logs/laravel.log`.

Tests: `.\probar.ps1`

## Modelo E/R → Laravel

Las tablas y columnas son las del diagrama (`idUsuario`, `passwordHash`, `fechaRegistro`...).
Cada modelo indica su `$table` y `$primaryKey`.

| Tabla | Modelo |
|---|---|
| usuarios | `Usuario` |
| publicaciones | `Publicacion` |
| comentarios (COMENTA) | `Comentario` |
| likes (DA LIKE), etiquetas (ETIQUETA), sigue (SIGUE), participa (PARTICIPA) | relaciones N:M en los modelos |
| chats, mensajes | `Chat`, `Mensaje` |
| notificaciones | `Notificacion` |

## Diseño

Sigue el diseño de Figma (fuente Archivo, morado `#4B2FE0`, fondo crema `#F6F5F1`, naranja para el Rastro).
Todo el estilo está en `public/css/txoko.css` con variables (modo oscuro, texto grande, foco visible,
objetivos de 44 px). Los ajustes se guardan en `localStorage` (`public/js/txoko.js`).
El mismo CSS y JS se copian a `txoko-rastro/src/main/webapp/` para que el Rastro se vea igual.
