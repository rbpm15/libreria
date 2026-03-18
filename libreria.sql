-- ============================================================
--  Sistema de Control de Librería – Schema Completo
--  Incluye: categorias, editoriales, libros,
--           usuarios, ventas, detalle_ventas
-- ============================================================

CREATE DATABASE IF NOT EXISTS libreria
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE libreria;

-- ── Categorías ────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS categorias (
    id_categoria INT          UNSIGNED NOT NULL AUTO_INCREMENT,
    nombre       VARCHAR(100) NOT NULL,
    descripcion  TEXT,
    created_at   TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id_categoria),
    UNIQUE KEY uq_categoria_nombre (nombre)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── Editoriales ───────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS editoriales (
    id_editorial INT          UNSIGNED NOT NULL AUTO_INCREMENT,
    nombre       VARCHAR(150) NOT NULL,
    pais         VARCHAR(80),
    sitio_web    VARCHAR(255),
    created_at   TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id_editorial),
    UNIQUE KEY uq_editorial_nombre (nombre)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── Libros ────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS libros (
    id_libro     INT           UNSIGNED NOT NULL AUTO_INCREMENT,
    titulo       VARCHAR(255)  NOT NULL,
    autor        VARCHAR(200)  NOT NULL,
    isbn         VARCHAR(20),
    id_categoria INT           UNSIGNED,
    id_editorial INT           UNSIGNED,
    anio_pub     YEAR,
    precio       DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    stock        INT           UNSIGNED NOT NULL DEFAULT 0,
    descripcion  TEXT,
    imagen       VARCHAR(500),
    activo       TINYINT(1)    NOT NULL DEFAULT 1,
    created_at   TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at   TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id_libro),
    UNIQUE KEY uq_libro_isbn (isbn),
    KEY idx_libro_categoria (id_categoria),
    KEY idx_libro_editorial (id_editorial),
    CONSTRAINT fk_libro_categoria FOREIGN KEY (id_categoria) REFERENCES categorias (id_categoria) ON DELETE SET NULL,
    CONSTRAINT fk_libro_editorial FOREIGN KEY (id_editorial) REFERENCES editoriales (id_editorial) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── Usuarios ──────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS usuarios (
    id_usuario    INT          UNSIGNED NOT NULL AUTO_INCREMENT,
    nombre        VARCHAR(100) NOT NULL,
    apellido      VARCHAR(100) NOT NULL,
    email         VARCHAR(200) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    rol           ENUM('admin','cliente') NOT NULL DEFAULT 'cliente',
    activo        TINYINT(1)   NOT NULL DEFAULT 1,
    created_at    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id_usuario),
    UNIQUE KEY uq_usuario_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── Ventas ────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS ventas (
    id_venta   INT           UNSIGNED NOT NULL AUTO_INCREMENT,
    id_usuario INT           UNSIGNED,
    total      DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    num_items  INT           UNSIGNED NOT NULL DEFAULT 0,
    estado     ENUM('pendiente','completada','cancelada') NOT NULL DEFAULT 'completada',
    fecha      TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id_venta),
    KEY idx_venta_usuario (id_usuario),
    KEY idx_venta_fecha   (fecha),
    CONSTRAINT fk_venta_usuario FOREIGN KEY (id_usuario) REFERENCES usuarios (id_usuario) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── Detalle de Ventas ─────────────────────────────────────────
CREATE TABLE IF NOT EXISTS detalle_ventas (
    id_detalle  INT           UNSIGNED NOT NULL AUTO_INCREMENT,
    id_venta    INT           UNSIGNED NOT NULL,
    id_libro    INT           UNSIGNED,
    titulo      VARCHAR(255)  NOT NULL,
    precio_unit DECIMAL(10,2) NOT NULL,
    cantidad    INT           UNSIGNED NOT NULL DEFAULT 1,
    subtotal    DECIMAL(12,2) NOT NULL,
    PRIMARY KEY (id_detalle),
    KEY idx_detalle_venta (id_venta),
    KEY idx_detalle_libro (id_libro),
    CONSTRAINT fk_detalle_venta FOREIGN KEY (id_venta)  REFERENCES ventas (id_venta)  ON DELETE CASCADE,
    CONSTRAINT fk_detalle_libro FOREIGN KEY (id_libro)  REFERENCES libros (id_libro)  ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
--  Datos de Ejemplo
-- ============================================================

-- Categorías
INSERT IGNORE INTO categorias (nombre, descripcion) VALUES
  ('Literatura',      'Novelas, cuentos y poesía'),
  ('Ciencia Ficción', 'Futuro, tecnología y mundos alternativos'),
  ('No Ficción',      'Historia, ciencia y ensayo'),
  ('Tecnología',      'Programación, diseño y sistemas'),
  ('Filosofía',       'Pensamiento crítico y reflexión');

-- Editoriales
INSERT IGNORE INTO editoriales (nombre, pais) VALUES
  ('Planeta',       'México'),
  ('Sudamericana',  'Argentina'),
  ('Alfaguara',     'España'),
  ('O\'Reilly',     'Estados Unidos'),
  ('Cátedra',       'España');

-- Libros
INSERT IGNORE INTO libros (titulo, autor, isbn, id_categoria, id_editorial, anio_pub, precio, stock, descripcion) VALUES
  ('Cien años de soledad',      'Gabriel García Márquez', '978-8497592208', 1, 2, 1967, 289.00, 15, 'La obra maestra del realismo mágico latinoamericano.'),
  ('1984',                      'George Orwell',          '978-8499890944', 2, 2, 1949, 199.00, 8,  'Distopía sobre un estado totalitario que vigila a sus ciudadanos.'),
  ('El Quijote',                'Miguel de Cervantes',    '978-8424922580', 1, 5, 1901, 350.00, 5,  'Primera novela moderna de la literatura occidental.'),
  ('Clean Code',                'Robert C. Martin',       '978-0132350884', 4, 4, 2008, 620.00, 12, 'Guía para escribir código limpio y mantenible.'),
  ('Sapiens',                   'Yuval Noah Harari',      '978-6075910543', 3, 1, 2011, 349.00, 20, 'Breve historia de la humanidad desde los homínidos hasta el presente.'),
  ('El nombre de la rosa',      'Umberto Eco',            '978-8432228261', 1, 2, 1980, 279.00, 7,  'Novela histórica ambientada en una abadía medieval.'),
  ('Fundación',                 'Isaac Asimov',           '978-8497598606', 2, 2, 1951, 235.00, 10, 'El inicio de la saga galáctica más famosa de la ciencia ficción.'),
  ('JavaScript: The Good Parts','Douglas Crockford',      '978-0596517748', 4, 4, 2008, 480.00, 6,  'Las partes esenciales y elegantes de JavaScript.'),
  ('Más Platón y menos Prozac', 'Lou Marinoff',           '978-9584227614', 5, 1, 2000, 199.00, 18, 'Cómo la filosofía puede resolver los problemas de la vida cotidiana.'),
  ('Rayuela',                   'Julio Cortázar',         '978-8437604572', 1, 2, 1963, 310.00, 9,  'Novela experimental de la literatura latinoamericana.');

-- Usuario administrador por defecto  (contraseña: Admin1234!)
INSERT IGNORE INTO usuarios (nombre, apellido, email, password_hash, rol) VALUES
  ('Admin', 'Sistema', 'admin@libreria.com',
   '$2y$12$LcxqW8.ozqE1LW9QK0EzN.TXemVFNLTAFJyGSXSWJrALMFv2fJBtO',
   'admin');

-- Usuario cliente de ejemplo  (contraseña: cliente123)
INSERT IGNORE INTO usuarios (nombre, apellido, email, password_hash, rol) VALUES
  ('Juan', 'Pérez', 'juan@libreria.com',
   '$2y$12$Y3jGgG5mCeSXqOifB8i/zOEhKb7vkEQYzCN3BjI.1a1eOIBVQVOZi',
   'cliente');
