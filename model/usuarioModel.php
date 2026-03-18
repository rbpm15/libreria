<?php
// ============================================================
//  model/usuarioModel.php – Gestión de usuarios en BD
// ============================================================

class UsuarioModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    // ── Crear usuario ─────────────────────────────────────────
    public function crear(array $datos): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO usuarios (nombre, apellido, email, password_hash, rol)
             VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            trim($datos['nombre']   ?? ''),
            trim($datos['apellido'] ?? ''),
            strtolower(trim($datos['email'] ?? '')),
            password_hash($datos['password'] ?? '', PASSWORD_BCRYPT),
            in_array($datos['rol'] ?? '', ['admin', 'vendedor', 'cliente']) ? $datos['rol'] : 'cliente',
        ]);
        return (int) $this->db->lastInsertId();
    }

    // ── Autenticar (email + contraseña) ───────────────────────
    public function autenticar(string $email, string $password): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM usuarios WHERE email = ? AND activo = 1 LIMIT 1'
        );
        $stmt->execute([strtolower(trim($email))]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password_hash'])) {
            unset($user['password_hash']);   // nunca exponer el hash
            return $user;
        }
        return null;
    }

    // ── Obtener usuario por ID ────────────────────────────────
    public function obtener(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id_usuario, nombre, apellido, email, rol, activo, created_at
             FROM usuarios WHERE id_usuario = ? LIMIT 1'
        );
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    // ── Actualizar usuario ────────────────────────────────────
    public function actualizar(int $id, array $datos): bool
    {
        $fields = [
            'nombre'   => trim($datos['nombre'] ?? ''),
            'apellido' => trim($datos['apellido'] ?? ''),
            'email'    => strtolower(trim($datos['email'] ?? '')),
            'rol'      => in_array($datos['rol'] ?? '', ['admin', 'vendedor', 'cliente']) ? $datos['rol'] : 'cliente',
        ];

        $update_fields = 'nombre = :nombre, apellido = :apellido, email = :email, rol = :rol';

        if (!empty($datos['password'])) {
            $fields['password_hash'] = password_hash($datos['password'], PASSWORD_BCRYPT);
            $update_fields .= ', password_hash = :password_hash';
        }

        $fields['id'] = $id;

        $stmt = $this->db->prepare(
            "UPDATE usuarios SET $update_fields WHERE id_usuario = :id"
        );

        return $stmt->execute($fields);
    }

    // ── Listar todos los usuarios ─────────────────────────────
    public function listar(): array
    {
        $stmt = $this->db->query(
            'SELECT id_usuario, nombre, apellido, email, rol, activo, created_at
             FROM usuarios ORDER BY created_at DESC'
        );
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ── Historial de compras de un usuario ────────────────────
    public function historialVentas(int $idUsuario): array
    {
        $stmt = $this->db->prepare(
            'SELECT v.id_venta, v.total, v.num_items, v.estado, v.fecha,
                    COUNT(d.id_detalle) AS num_lineas
             FROM ventas v
             LEFT JOIN detalle_ventas d ON d.id_venta = v.id_venta
             WHERE v.id_usuario = ?
             GROUP BY v.id_venta
             ORDER BY v.fecha DESC'
        );
        $stmt->execute([$idUsuario]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ── Cambiar contraseña ────────────────────────────────────
    public function cambiarPassword(int $id, string $nuevaPassword): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE usuarios SET password_hash = ? WHERE id_usuario = ?'
        );
        return $stmt->execute([password_hash($nuevaPassword, PASSWORD_BCRYPT), $id]);
    }

    // ── Verificar si el email ya existe ──────────────────────
    public function emailExiste(string $email): bool
    {
        $stmt = $this->db->prepare(
            'SELECT COUNT(*) FROM usuarios WHERE email = ?'
        );
        $stmt->execute([strtolower(trim($email))]);
        return (int) $stmt->fetchColumn() > 0;
    }

    // ── Cambiar rol de usuario ────────────────────────────────
    public function cambiarRol(int $id, string $rol): bool
    {
        if (!in_array($rol, ['admin', 'vendedor', 'cliente'], true)) {
            throw new InvalidArgumentException("Rol '$rol' no válido");
        }
        $stmt = $this->db->prepare(
            'UPDATE usuarios SET rol = ? WHERE id_usuario = ?'
        );
        return $stmt->execute([$rol, $id]);
    }

    // ── Activar / desactivar usuario ──────────────────────────
    public function toggleActivo(int $id): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE usuarios SET activo = 1 - activo WHERE id_usuario = ?'
        );
        return $stmt->execute([$id]);
    }
}

