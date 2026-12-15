-- =====================================================================
-- EL RASTRO - Base de datos del modelo E/R "Libros, funcionalidad restringida"
-- (versión con herencia: PRODUCTOS -> PRODUCTOS_LIBRO -> LIBROS)
-- Misma base de datos que la red social: "txoko".
--
-- Ejecutar DESPUÉS de crear la red social (tabla usuarios), con
-- "php artisan migrate --seed" o importando bd/txoko.sql.
--
-- ATENCIÓN: este script BORRA y vuelve a crear las tablas del Rastro
-- (también las del modelo anterior). No toca las tablas de la red social.
-- =====================================================================
USE txoko;
SET NAMES utf8mb4;

DROP TABLE IF EXISTS pedidos_productos, lineas_pedido, pedidos,
                     productos_libro, productos,
                     libros_autores, libros, autores, editoriales, categorias;

CREATE TABLE categorias (
    idCategoria INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre      VARCHAR(80) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE libros (
    idLibro     INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    isbn        VARCHAR(20) UNIQUE,
    titulo      VARCHAR(200) NOT NULL,
    editorial   VARCHAR(120),
    idCategoria INT UNSIGNED NOT NULL,                     -- CLASIFICA
    FOREIGN KEY (idCategoria) REFERENCES categorias (idCategoria)
) ENGINE=InnoDB;

CREATE TABLE autores (
    idAutor INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre  VARCHAR(160) NOT NULL
) ENGINE=InnoDB;

-- ESCRIBE (N:M)
CREATE TABLE libros_autores (
    idLibro INT UNSIGNED NOT NULL,
    idAutor INT UNSIGNED NOT NULL,
    PRIMARY KEY (idLibro, idAutor),
    FOREIGN KEY (idLibro) REFERENCES libros (idLibro) ON DELETE CASCADE,
    FOREIGN KEY (idAutor) REFERENCES autores (idAutor)
) ENGINE=InnoDB;

-- Supertipo: lo común a cualquier artículo de segunda mano
CREATE TABLE productos (
    idProducto  INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    precio      DECIMAL(8,2) NOT NULL CHECK (precio > 0),
    estado      ENUM('como nuevo', 'buen estado', 'aceptable') NOT NULL DEFAULT 'buen estado',
    descripcion TEXT,
    imagenUrl   VARCHAR(255),
    fechaAlta   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    idVendedor  INT UNSIGNED NOT NULL,                     -- VENDE
    FOREIGN KEY (idVendedor) REFERENCES usuarios (idUsuario)
) ENGINE=InnoDB;

-- Subtipo "ES UN": comparte la clave primaria con productos
CREATE TABLE productos_libro (
    idProducto INT UNSIGNED PRIMARY KEY,
    idLibro    INT UNSIGNED NOT NULL,                      -- EJEMPLAR DE
    FOREIGN KEY (idProducto) REFERENCES productos (idProducto) ON DELETE CASCADE,
    FOREIGN KEY (idLibro)    REFERENCES libros (idLibro)
) ENGINE=InnoDB;

CREATE TABLE pedidos (
    idPedido    INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    estado      ENUM('carrito', 'pendiente', 'completado', 'cancelado') NOT NULL DEFAULT 'carrito',
    fecha       TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    idComprador INT UNSIGNED NOT NULL,                     -- REALIZA
    FOREIGN KEY (idComprador) REFERENCES usuarios (idUsuario)
) ENGINE=InnoDB;

-- CONTIENE (N:M)
CREATE TABLE pedidos_productos (
    idPedido   INT UNSIGNED NOT NULL,
    idProducto INT UNSIGNED NOT NULL,
    PRIMARY KEY (idPedido, idProducto),
    FOREIGN KEY (idPedido)   REFERENCES pedidos (idPedido) ON DELETE CASCADE,
    FOREIGN KEY (idProducto) REFERENCES productos (idProducto)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Carga de datos de ejemplo
-- ---------------------------------------------------------------------
INSERT INTO categorias (idCategoria, nombre) VALUES
    (1, 'Novela'), (2, 'Arte'), (3, 'Informática'), (4, 'Infantil');

INSERT INTO libros (idLibro, isbn, titulo, editorial, idCategoria) VALUES
    (1, '978-84-339-0001-0', 'Obabakoak', 'Anagrama', 1),
    (2, '978-84-204-0002-0', 'El camino', 'Alfaguara', 1),
    (3, '978-84-667-0003-0', 'Historia del arte', 'Anaya', 2),
    (4, '978-84-415-0004-0', 'Java para todos', 'Anaya', 3);

INSERT INTO autores (idAutor, nombre) VALUES
    (1, 'Bernardo Atxaga'), (2, 'Miguel Delibes'), (3, 'Ernst Gombrich'), (4, 'Varios autores');

INSERT INTO libros_autores (idLibro, idAutor) VALUES (1, 1), (2, 2), (3, 3), (4, 4);

-- Los vendedores y compradores son usuarios de la red social (los tres primeros)
SET @u1 = (SELECT idUsuario FROM usuarios ORDER BY idUsuario LIMIT 1);
SET @u2 = (SELECT idUsuario FROM usuarios ORDER BY idUsuario LIMIT 1 OFFSET 1);
SET @u3 = (SELECT idUsuario FROM usuarios ORDER BY idUsuario LIMIT 1 OFFSET 2);

INSERT INTO productos (idProducto, precio, estado, descripcion, idVendedor) VALUES
    (1,  8.50, 'como nuevo',  'Sin marcas ni subrayados.', @u1),
    (2,  5.00, 'buen estado', 'Algo amarillento por el tiempo.', @u2),
    (3, 12.00, 'aceptable',   'Cubierta rozada, interior completo.', @u2),
    (4, 15.00, 'buen estado', 'Con algunas notas a lápiz.', @u3),
    (5,  7.00, 'buen estado', 'Segundo ejemplar del mismo libro.', @u3);

INSERT INTO productos_libro (idProducto, idLibro) VALUES (1, 1), (2, 2), (3, 3), (4, 4), (5, 1);

INSERT INTO pedidos (idPedido, estado, idComprador) VALUES (1, 'completado', @u1), (2, 'carrito', @u3);
INSERT INTO pedidos_productos (idPedido, idProducto) VALUES (1, 4), (2, 2);
