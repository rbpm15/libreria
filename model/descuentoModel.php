<?php
// ============================================================
//  model/descuentoModel.php – Cupones / Descuentos
// ============================================================

class DescuentoModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Crea un nuevo cupón de descuento.
     */
    public function crear(array $datos): int
    {
        $codigo      = strtoupper(trim($datos['codigo'] ?? ''));
        $porcentaje  = (float) ($datos['porcentaje'] ?? 0);
        $usos_max    = (int) ($datos['usos_max'] ?? 0);
        $fecha_inicio = !empty($datos['fecha_inicio']) ? $datos['fecha_inicio'] : null;
        $fecha_fin    = !empty($datos['fecha_fin'])    ? $datos['fecha_fin']    : null;

        if (empty($codigo) || $porcentaje <= 0 || $porcentaje > 100) {
            throw new InvalidArgumentException('Código válido y porcentaje entre 0-100 son obligatorios');
        }

        $stmt = $this->db->prepare(
            'INSERT INTO descuentos (codigo, porcentaje, usos_max, activo, fecha_inicio, fecha_fin)
             VALUES (?, ?, ?, 1, ?, ?)'
        );
        $stmt->execute([$codigo, $porcentaje, $usos_max, $fecha_inicio, $fecha_fin]);
        return (int) $this->db->lastInsertId();
    }

    /**
     * Lista todos los cupones.
     */
    public function listar(): array
    {
        $stmt = $this->db->query(
            'SELECT * FROM descuentos ORDER BY created_at DESC'
        );
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Busca un cupón por código y verifica que sea válido.
     * Devuelve array del cupón o null si no existe/no es válido.
     */
    public function validarCodigo(string $codigo): ?array
    {
        $codigo = strtoupper(trim($codigo));
        $stmt = $this->db->prepare(
            'SELECT * FROM descuentos
             WHERE codigo = ?
               AND activo = 1
               AND (usos_max = 0 OR usos_actuales < usos_max)
               AND (fecha_inicio IS NULL OR fecha_inicio <= CURDATE())
               AND (fecha_fin   IS NULL OR fecha_fin   >= CURDATE())
             LIMIT 1'
        );
        $stmt->execute([$codigo]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    /**
     * Incrementa el contador de usos de un cupón.
     */
    public function registrarUso(int $id): void
    {
        $this->db->prepare('UPDATE descuentos SET usos_actuales = usos_actuales + 1 WHERE id_descuento = ?')
                 ->execute([$id]);
    }

    /**
     * Activa o desactiva un cupón.
     */
    public function toggleActivo(int $id): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE descuentos SET activo = 1 - activo WHERE id_descuento = ?'
        );
        return $stmt->execute([$id]);
    }

    /**
     * Elimina un cupón.
     */
    public function eliminar(int $id): bool
    {
        return $this->db->prepare('DELETE FROM descuentos WHERE id_descuento = ?')
                        ->execute([$id]);
    }
}
