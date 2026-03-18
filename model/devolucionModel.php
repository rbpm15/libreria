<?php
// ============================================================
//  model/devolucionModel.php – Devoluciones (Admin / Vendedor)
// ============================================================

class DevolucionModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Registra una devolución pendiente.
     */
    public function registrar(array $datos): int
    {
        $id_libro    = (int) ($datos['id_libro']    ?? 0);
        $id_usuario  = !empty($datos['id_usuario'])  ? (int) $datos['id_usuario']  : null;
        $id_venta    = !empty($datos['id_venta'])    ? (int) $datos['id_venta']    : null;
        $id_gestiona = !empty($datos['id_gestionado']) ? (int) $datos['id_gestionado'] : null;
        $cantidad    = (int) ($datos['cantidad']    ?? 1);
        $motivo      = trim($datos['motivo']   ?? '');
        $titulo      = trim($datos['titulo']   ?? '');

        if ($id_libro <= 0 || $cantidad <= 0 || empty($titulo)) {
            throw new InvalidArgumentException('Libro, título y cantidad son obligatorios');
        }

        $stmt = $this->db->prepare(
            'INSERT INTO devoluciones (id_venta, id_libro, id_usuario, id_gestionado, titulo, cantidad, motivo, estado)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $id_venta,
            $id_libro,
            $id_usuario,
            $id_gestiona,
            $titulo,
            $cantidad,
            $motivo ?: null,
            $datos['estado'] ?? 'pendiente',
        ]);
        return (int) $this->db->lastInsertId();
    }

    /**
     * Aprueba una devolución y devuelve el stock al libro.
     */
    public function aprobar(int $id, int $idGestionado): bool
    {
        // Obtener datos de la devolución
        $stmt = $this->db->prepare('SELECT * FROM devoluciones WHERE id_devolucion = ? AND estado = "pendiente" LIMIT 1');
        $stmt->execute([$id]);
        $dev = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$dev) return false;

        // Actualizar estado
        $this->db->prepare(
            'UPDATE devoluciones SET estado = "aprobada", id_gestionado = ? WHERE id_devolucion = ?'
        )->execute([$idGestionado, $id]);

        // Devolver stock al libro
        if ($dev['id_libro']) {
            $this->db->prepare('UPDATE libros SET stock = stock + ? WHERE id_libro = ?')
                     ->execute([$dev['cantidad'], $dev['id_libro']]);
        }
        return true;
    }

    /**
     * Rechaza una devolución.
     */
    public function rechazar(int $id, int $idGestionado): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE devoluciones SET estado = "rechazada", id_gestionado = ?
             WHERE id_devolucion = ? AND estado = "pendiente"'
        );
        $stmt->execute([$idGestionado, $id]);
        return $stmt->rowCount() > 0;
    }

    /**
     * Lista todas las devoluciones con datos de libro y usuario.
     */
    public function listar(): array
    {
        $stmt = $this->db->query(
            'SELECT d.*,
                    u.nombre AS cliente_nombre, u.apellido AS cliente_apellido,
                    g.nombre AS gestor_nombre, g.apellido AS gestor_apellido
             FROM devoluciones d
             LEFT JOIN usuarios u ON u.id_usuario = d.id_usuario
             LEFT JOIN usuarios g ON g.id_usuario = d.id_gestionado
             ORDER BY d.fecha DESC'
        );
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
