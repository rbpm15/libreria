<?php
// ============================================================
//  model/libro/LibroReadTrait.php – Lectura de Libros
// ============================================================

trait LibroReadTrait {

    // ── Listar todos (con búsqueda y filtros opcionales) ─────
    public function getAll(
        string $busqueda    = '',
        int    $id_categoria = 0,
        int    $id_editorial = 0
    ): array {
        $sql = "
            SELECT
                l.id_libro,
                l.titulo,
                l.autor,
                l.isbn,
                l.anio_pub,
                l.precio,
                l.stock,
                l.imagen,
                l.estado,
                l.created_at,
                c.nombre AS categoria,
                e.nombre AS editorial
            FROM libros l
            LEFT JOIN categorias  c ON l.id_categoria = c.id_categoria
            LEFT JOIN editoriales e ON l.id_editorial  = e.id_editorial
        ";

        $sql .= " WHERE l.estado = 1";

        if ($id_categoria > 0) {
            $sql .= " AND l.id_categoria = :id_cat";
        }
        if ($id_editorial > 0) {
            $sql .= " AND l.id_editorial = :id_ed";
        }

        if ($busqueda !== '') {
            $sql .= " AND (
                         l.titulo    LIKE :q1
                         OR l.autor  LIKE :q2
                         OR l.isbn   LIKE :q3
                         OR c.nombre LIKE :q4
                         OR e.nombre LIKE :q5
                     )";
        }

        $sql .= " ORDER BY l.titulo ASC";

        $stmt = $this->db->prepare($sql);

        if ($id_categoria > 0) {
            $stmt->bindValue(':id_cat', $id_categoria, PDO::PARAM_INT);
        }
        if ($id_editorial > 0) {
            $stmt->bindValue(':id_ed', $id_editorial, PDO::PARAM_INT);
        }

        if ($busqueda !== '') {
            $like = '%' . $busqueda . '%';
            $stmt->bindValue(':q1', $like);
            $stmt->bindValue(':q2', $like);
            $stmt->bindValue(':q3', $like);
            $stmt->bindValue(':q4', $like);
            $stmt->bindValue(':q5', $like);
        }

        $stmt->execute();
        return $stmt->fetchAll();
    }

    // ── Obtener uno por ID ───────────────────────────────────
    public function getById(int $id): array|false {
        $sql = "
            SELECT
                l.*,
                c.nombre AS categoria_nombre,
                e.nombre AS editorial_nombre
            FROM libros l
            LEFT JOIN categorias  c ON l.id_categoria = c.id_categoria
            LEFT JOIN editoriales e ON l.id_editorial  = e.id_editorial
            WHERE l.id_libro = :id
            LIMIT 1
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    // ── Contar registros ─────────────────────────────────────
    public function count(): int {
        return (int)$this->db->query("SELECT COUNT(*) FROM libros WHERE estado = 1")->fetchColumn();
    }
}
