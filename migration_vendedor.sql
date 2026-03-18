-- ============================================================
--  MIGRACIÓN: Actualizar roles de usuario
-- ============================================================

USE libreria;

-- Alterar la tabla para admitir el rol 'vendedor'
ALTER TABLE usuarios MODIFY COLUMN rol ENUM('admin', 'vendedor', 'cliente') NOT NULL DEFAULT 'cliente';

-- Opcional: Crear un usuario de prueba para el vendedor
INSERT IGNORE INTO usuarios (nombre, apellido, email, password_hash, rol) VALUES
  ('Carlos', 'Vendedor', 'ventas@libreria.com',
   '$2y$12$Y3jGgG5mCeSXqOifB8i/zOEhKb7vkEQYzCN3BjI.1a1eOIBVQVOZi', -- cliente123
   'vendedor');

SELECT 'Migración de rol vendedor completada' AS resultado;
