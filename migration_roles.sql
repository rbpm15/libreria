-- ============================================================
--  MIGRACIÓN: Sistema de Roles + Stock Purchases + Returns + Discounts
--  Aplica sobre la BD 'libreria' ya existente sin perder datos.
--  Ejecutar: /opt/lampp/bin/mysql -u root libreria < migration_roles.sql
-- ============================================================

USE libreria;

-- ── 1. Agregar rol 'vendedor' al ENUM de usuarios ─────────────
ALTER TABLE usuarios
    MODIFY COLUMN rol ENUM('admin','vendedor','cliente') NOT NULL DEFAULT 'cliente';

-- ── 2. Tabla compras_stock (admin repone inventario) ──────────
-- Nota: id_libro = int(11), id_usuario = int(10) unsigned para que coincida con las PK
CREATE TABLE IF NOT EXISTS compras_stock (
    id_compra    INT           NOT NULL AUTO_INCREMENT,
    id_libro     INT           NOT NULL,
    id_usuario   INT UNSIGNED  NOT NULL,
    cantidad     INT           NOT NULL DEFAULT 1,
    precio_costo DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    total        DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    proveedor    VARCHAR(200),
    notas        TEXT,
    fecha        TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id_compra),
    KEY idx_cs_libro   (id_libro),
    KEY idx_cs_usuario (id_usuario),
    CONSTRAINT fk_cs_libro   FOREIGN KEY (id_libro)   REFERENCES libros    (id_libro)   ON DELETE CASCADE,
    CONSTRAINT fk_cs_usuario FOREIGN KEY (id_usuario) REFERENCES usuarios  (id_usuario) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── 3. Tabla devoluciones ─────────────────────────────────────
CREATE TABLE IF NOT EXISTS devoluciones (
    id_devolucion INT           NOT NULL AUTO_INCREMENT,
    id_venta      INT UNSIGNED  DEFAULT NULL,
    id_libro      INT           DEFAULT NULL,
    id_usuario    INT UNSIGNED  DEFAULT NULL,
    id_gestionado INT UNSIGNED  DEFAULT NULL,
    titulo        VARCHAR(255)  NOT NULL,
    cantidad      INT           NOT NULL DEFAULT 1,
    motivo        VARCHAR(500),
    estado        ENUM('pendiente','aprobada','rechazada') NOT NULL DEFAULT 'pendiente',
    fecha         TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id_devolucion),
    KEY idx_dev_venta   (id_venta),
    KEY idx_dev_libro   (id_libro),
    KEY idx_dev_usuario (id_usuario),
    CONSTRAINT fk_dev_venta    FOREIGN KEY (id_venta)      REFERENCES ventas   (id_venta)   ON DELETE SET NULL,
    CONSTRAINT fk_dev_libro    FOREIGN KEY (id_libro)      REFERENCES libros   (id_libro)   ON DELETE SET NULL,
    CONSTRAINT fk_dev_usuario  FOREIGN KEY (id_usuario)    REFERENCES usuarios (id_usuario) ON DELETE SET NULL,
    CONSTRAINT fk_dev_gestiona FOREIGN KEY (id_gestionado) REFERENCES usuarios (id_usuario) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── 4. Tabla descuentos (cupones) ─────────────────────────────
CREATE TABLE IF NOT EXISTS descuentos (
    id_descuento  INT           NOT NULL AUTO_INCREMENT,
    codigo        VARCHAR(50)   NOT NULL,
    porcentaje    DECIMAL(5,2)  NOT NULL DEFAULT 0.00,
    usos_max      INT           NOT NULL DEFAULT 0,
    usos_actuales INT           NOT NULL DEFAULT 0,
    activo        TINYINT(1)    NOT NULL DEFAULT 1,
    fecha_inicio  DATE          DEFAULT NULL,
    fecha_fin     DATE          DEFAULT NULL,
    created_at    TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id_descuento),
    UNIQUE KEY uq_descuento_codigo (codigo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── 5. Datos de ejemplo ───────────────────────────────────────
INSERT IGNORE INTO descuentos (codigo, porcentaje, usos_max, activo) VALUES
    ('PROMO10', 10.00, 100, 1),
    ('VERANO20', 20.00, 50, 1);

-- Vendedor de ejemplo (contraseña: cliente123)
INSERT IGNORE INTO usuarios (nombre, apellido, email, password_hash, rol) VALUES
    ('Carlos', 'Vendedor', 'vendedor@libreria.com',
     '$2y$12$Y3jGgG5mCeSXqOifB8i/zOEhKb7vkEQYzCN3BjI.1a1eOIBVQVOZi',
     'vendedor');

SELECT 'Migración de roles completada exitosamente' AS resultado;
