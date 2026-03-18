<?php
// ============================================================
//  model/compraStockModel.php – Compras de stock (Admin)
// ============================================================

class CompraStockModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Registra una compra y suma la cantidad al stock del libro.
     */
    public function registrar(array $datos): int
    {
        $id_libro     = (int) ($datos['id_libro']     ?? 0);
        $id_usuario   = (int) ($datos['id_usuario']   ?? 0);
        $cantidad     = (int) ($datos['cantidad']     ?? 0);
        $precio_costo = (float) ($datos['precio_costo'] ?? 0);
        $proveedor    = trim($datos['proveedor'] ?? '');
        $notas        = trim($datos['notas']     ?? '');
        $total        = $cantidad * $precio_costo;

        if ($id_libro <= 0 || $cantidad <= 0) {
            throw new InvalidArgumentException('Libro y cantidad son obligatorios');
        }

        // Insertar registro de compra
        $stmt = $this->db->prepare(
            'INSERT INTO compras_stock (id_libro, id_usuario, cantidad, precio_costo, total, proveedor, notas)
             VALUES (?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([$id_libro, $id_usuario, $cantidad, $precio_costo, $total, $proveedor ?: null, $notas ?: null]);
        $id = (int) $this->db->lastInsertId();

        // Sumar stock al libro
        $this->db->prepare('UPDATE libros SET stock = stock + ? WHERE id_libro = ?')
                 ->execute([$cantidad, $id_libro]);

        return $id;
    }

    /**
     * Lista todas las compras con datos del libro y el admin.
     */
    public function listar(): array
    {
        $stmt = $this->db->query(
            'SELECT cs.*, l.titulo, l.stock as stock_actual,
                    u.nombre AS admin_nombre, u.apellido AS admin_apellido
             FROM compras_stock cs
             JOIN libros   l ON l.id_libro   = cs.id_libro
             JOIN usuarios u ON u.id_usuario = cs.id_usuario
             ORDER BY cs.fecha DESC'
        );
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Obtiene una compra por ID.
     */
    public function obtener(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT cs.*, l.titulo
             FROM compras_stock cs
             JOIN libros l ON l.id_libro = cs.id_libro
             WHERE cs.id_compra = ? LIMIT 1'
        );
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }
}
