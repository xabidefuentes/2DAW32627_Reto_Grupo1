-- =====================================================================
-- EL RASTRO (compra y venta de segunda mano) - modelo E/R de libros
-- Misma base de datos que la red social: "txoko".
-- IMPORTANTE: ejecutar DESPUÉS de "php artisan migrate" en txoko-laravel,
-- porque la tabla USUARIOS la crea Laravel (es la tabla de la Red Social).
-- =====================================================================
USE txoko;
SET NAMES utf8mb4;   -- para que las tildes se guarden bien

CREATE TABLE IF NOT EXISTS categorias (
    idCategoria INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre      VARCHAR(80) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS editoriales (
    idEditorial INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre      VARCHAR(120) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS autores (
    idAutor   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre    VARCHAR(80)  NOT NULL,
    apellidos VARCHAR(120) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS libros (
    idLibro     INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    isbn        VARCHAR(20),
    titulo      VARCHAR(200) NOT NULL,
    descripcion TEXT,
    precio      DECIMAL(8,2) NOT NULL,
    estado      VARCHAR(20)  NOT NULL DEFAULT 'bueno',   -- nuevo, bueno, aceptable...
    stock       INT UNSIGNED NOT NULL DEFAULT 1,
    portadaUrl  VARCHAR(255),
    fechaAlta   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    idCategoria INT UNSIGNED NOT NULL,                   -- CLASIFICA
    idEditorial INT UNSIGNED NOT NULL,                   -- EDITA
    idVendedor  INT UNSIGNED NOT NULL,                   -- VENDE (usuarios de la red social)
    FOREIGN KEY (idCategoria) REFERENCES categorias (idCategoria),
    FOREIGN KEY (idEditorial) REFERENCES editoriales (idEditorial),
    FOREIGN KEY (idVendedor)  REFERENCES usuarios (idUsuario)
) ENGINE=InnoDB;

-- ESCRIBE / ESCRITO POR (N:M libros - autores)
CREATE TABLE IF NOT EXISTS libros_autores (
    idLibro INT UNSIGNED NOT NULL,
    idAutor INT UNSIGNED NOT NULL,
    PRIMARY KEY (idLibro, idAutor),
    FOREIGN KEY (idLibro) REFERENCES libros (idLibro) ON DELETE CASCADE,
    FOREIGN KEY (idAutor) REFERENCES autores (idAutor)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS pedidos (
    idPedido      INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    estado        VARCHAR(20) NOT NULL DEFAULT 'carrito', -- carrito, comprado...
    fechaCreacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fechaCompra   TIMESTAMP NULL,
    total         DECIMAL(10,2) NOT NULL DEFAULT 0,
    idComprador   INT UNSIGNED NOT NULL,                  -- REALIZA
    FOREIGN KEY (idComprador) REFERENCES usuarios (idUsuario)
) ENGINE=InnoDB;

-- CONTIENE / APARECE EN (N:M pedidos - libros)
CREATE TABLE IF NOT EXISTS lineas_pedido (
    idPedido       INT UNSIGNED NOT NULL,
    idLibro        INT UNSIGNED NOT NULL,
    cantidad       INT UNSIGNED NOT NULL DEFAULT 1,
    precioUnitario DECIMAL(8,2) NOT NULL,
    PRIMARY KEY (idPedido, idLibro),
    FOREIGN KEY (idPedido) REFERENCES pedidos (idPedido) ON DELETE CASCADE,
    FOREIGN KEY (idLibro)  REFERENCES libros (idLibro)
) ENGINE=InnoDB;

-- Datos de ejemplo (con id fijo e IGNORE: se puede ejecutar varias veces sin duplicar)
INSERT IGNORE INTO categorias (idCategoria, nombre) VALUES (1, 'Novela'), (2, 'Arte'), (3, 'Informática'), (4, 'Infantil');
INSERT IGNORE INTO editoriales (idEditorial, nombre) VALUES (1, 'Anagrama'), (2, 'Alfaguara'), (3, 'Anaya');
INSERT IGNORE INTO autores (idAutor, nombre, apellidos) VALUES (1, 'Bernardo', 'Atxaga'), (2, 'Miguel', 'Delibes');
