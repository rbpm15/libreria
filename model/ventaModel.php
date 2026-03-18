<?php
// ============================================================
//  model/ventaModel.php – Registro de ventas en BD
// ============================================================

class VentaModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    // ── Registrar una venta completa desde el carrito ────────
    public function registrar(array $items, float $total, ?int $idUsuario = null): int
    {
        $this->db->beginTransaction();

        try {
            // 1. Insertar cabecera de venta
            $numItems = array_reduce($items, fn($c, $i) => $c + (int)$i['cantidad'], 0);

            $stmt = $this->db->prepare(
                'INSERT INTO ventas (id_usuario, total, num_items, estado) VALUES (?, ?, ?, "completada")'
            );
            $stmt->execute([$idUsuario, $total, $numItems]);
            $idVenta = (int)$this->db->lastInsertId();

            // 2. Insertar detalle por cada ítem
            $stmtDet = $this->db->prepare(
                'INSERT INTO detalle_ventas
                    (id_venta, id_libro, titulo, precio_unit, cantidad, subtotal)
                 VALUES (?, ?, ?, ?, ?, ?)'
            );

            // 3. Actualizar stock de cada libro
            $stmtStock = $this->db->prepare(
                'UPDATE libros SET stock = GREATEST(0, stock - ?) WHERE id_libro = ?'
            );

            foreach ($items as $item) {
                $subtotal = round((float)$item['precio'] * (int)$item['cantidad'], 2);
                $stmtDet->execute([
                    $idVenta,
                    $item['id_libro'],
                    $item['titulo'],
                    $item['precio'],
                    $item['cantidad'],
                    $subtotal,
                ]);
                $stmtStock->execute([$item['cantidad'], $item['id_libro']]);
            }

            $this->db->commit();
            return $idVenta;

        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    // ── Listar ventas con paginación ─────────────────────────
    public function listar(int $limit = 50, int $offset = 0): array
    {
        $stmt = $this->db->prepare(
            'SELECT v.*,
                    COUNT(d.id_detalle)            AS num_lineas,
                    CONCAT(u.nombre, " ", u.apellido) AS nombre_cliente,
                    u.email                        AS email_cliente
             FROM ventas v
             LEFT JOIN detalle_ventas d ON d.id_venta = v.id_venta
             LEFT JOIN usuarios u       ON u.id_usuario = v.id_usuario
             GROUP BY v.id_venta
             ORDER BY v.fecha DESC
             LIMIT ? OFFSET ?'
        );
        $stmt->execute([$limit, $offset]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ── Obtener una venta con su detalle ─────────────────────
    public function obtener(int $idVenta): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM ventas WHERE id_venta = ?');
        $stmt->execute([$idVenta]);
        $venta = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$venta) return null;

        $stmt2 = $this->db->prepare(
            'SELECT * FROM detalle_ventas WHERE id_venta = ? ORDER BY id_detalle'
        );
        $stmt2->execute([$idVenta]);
        $venta['detalle'] = $stmt2->fetchAll(PDO::FETCH_ASSOC);

        return $venta;
    }
}
