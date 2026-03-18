-- ============================================================
--  MIGRACIÓN: Agregar usuarios, ventas y detalle_ventas
--  Aplica sobre la BD 'libreria' ya existente sin perder datos.
--  Ejecutar: mysql -u root libreria < migration_usuarios_ventas.sql
-- ============================================================

USE libreria;

-- ── 1. Tabla usuarios ─────────────────────────────────────────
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

-- ── 2. Tabla ventas ───────────────────────────────────────────
CREATE TABLE IF NOT EXISTS ventas (
    id_venta   INT           UNSIGNED NOT NULL AUTO_INCREMENT,
    id_usuario INT           UNSIGNED DEFAULT NULL,
    total      DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    num_items  INT           UNSIGNED NOT NULL DEFAULT 0,
    estado     ENUM('pendiente','completada','cancelada') NOT NULL DEFAULT 'completada',
    fecha      TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id_venta),
    KEY idx_venta_usuario (id_usuario),
    KEY idx_venta_fecha   (fecha)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Si la tabla ventas ya existía sin id_usuario, agregar la columna
ALTER TABLE ventas
    ADD COLUMN IF NOT EXISTS id_usuario INT UNSIGNED DEFAULT NULL AFTER id_venta;

-- Agregar FK id_usuario → usuarios (si no existe)
SET @fk_exists = (
    SELECT COUNT(*) FROM information_schema.TABLE_CONSTRAINTS
    WHERE CONSTRAINT_SCHEMA = DATABASE()
      AND TABLE_NAME = 'ventas'
      AND CONSTRAINT_NAME = 'fk_venta_usuario'
      AND CONSTRAINT_TYPE = 'FOREIGN KEY'
);

SET @sql = IF(@fk_exists = 0,
    'ALTER TABLE ventas ADD CONSTRAINT fk_venta_usuario
     FOREIGN KEY (id_usuario) REFERENCES usuarios (id_usuario) ON DELETE SET NULL',
    'SELECT 1'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- ── 3. Tabla detalle_ventas ───────────────────────────────────
CREATE TABLE IF NOT EXISTS detalle_ventas (
    id_detalle  INT           UNSIGNED NOT NULL AUTO_INCREMENT,
    id_venta    INT           UNSIGNED NOT NULL,
    id_libro    INT           UNSIGNED DEFAULT NULL,
    titulo      VARCHAR(255)  NOT NULL,
    precio_unit DECIMAL(10,2) NOT NULL,
    cantidad    INT           UNSIGNED NOT NULL DEFAULT 1,
    subtotal    DECIMAL(12,2) NOT NULL,
    PRIMARY KEY (id_detalle),
    KEY idx_detalle_venta (id_venta),
    KEY idx_detalle_libro (id_libro),
    CONSTRAINT fk_detalle_venta FOREIGN KEY (id_venta) REFERENCES ventas (id_venta) ON DELETE CASCADE,
    CONSTRAINT fk_detalle_libro FOREIGN KEY (id_libro) REFERENCES libros (id_libro) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── 4. Usuarios de prueba ─────────────────────────────────────
-- Admin  (contraseña: Admin1234!)
INSERT IGNORE INTO usuarios (nombre, apellido, email, password_hash, rol) VALUES
  ('Admin', 'Sistema', 'admin@libreria.com',
   '$2y$12$LcxqW8.ozqE1LW9QK0EzN.TXemVFNLTAFJyGSXSWJrALMFv2fJBtO',
   'admin');

-- Cliente de ejemplo  (contraseña: cliente123)
INSERT IGNORE INTO usuarios (nombre, apellido, email, password_hash, rol) VALUES
  ('Juan', 'Pérez', 'juan@libreria.com',
   '$2y$12$Y3jGgG5mCeSXqOifB8i/zOEhKb7vkEQYzCN3BjI.1a1eOIBVQVOZi',
   'cliente');

SELECT 'Migración completada exitosamente' AS resultado;
