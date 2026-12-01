# Txoko · Reto 1 (Grupo 1)

Red social + compra/venta de libros de segunda mano.

Integrantes: Xabier De Fuentes, David San Martín, Ibai García, Iker Murias.

| Carpeta | Qué es |
|---|---|
| `txoko-laravel/` | Red social (PHP + Laravel + MySQL) |
| `txoko-rastro/` | Segunda mano (Java + Jakarta EE). Esqueleto preparado |
| `bd/rastro.sql` | Tablas de la segunda mano (modelo E/R de libros) |

## Poner en marcha la red social (XAMPP o WAMP)

1. Arranca Apache y MySQL.
2. En phpMyAdmin crea la base de datos `txoko` (cotejamiento `utf8mb4_unicode_ci`).
3. En `txoko-laravel/.env` revisa `DB_USERNAME` y `DB_PASSWORD` (XAMPP: `root` sin contraseña).
4. En una terminal, dentro de `txoko-laravel`:

```powershell
composer install
copy .env.example .env      # solo si no tienes .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Abre http://localhost:8000. Usuarios de prueba (contraseña `txoko1234`):
`admin@txoko.test` (admin), `ane@txoko.test`, `iker@txoko.test`, `maialen@txoko.test` (cuenta privada), `jon@txoko.test`.

> PHP necesita las extensiones `zip`, `fileinfo`, `mbstring`, `pdo_mysql` y `gd` activadas en `php.ini`.

Al registrarse, el enlace de confirmación sale en pantalla (modo desarrollo) y en `storage/logs/laravel.log`.

Tests: `php artisan test`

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
