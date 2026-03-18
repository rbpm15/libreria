<?php
// ============================================================
//  model/libro/LibroUpdateTrait.php – Actualizar Libros
// ============================================================

trait LibroUpdateTrait {

    // ── Actualizar ───────────────────────────────────────────
    public function update(int $id, array $data): bool {
        $sql = "
            UPDATE libros SET
                titulo       = :titulo,
                autor        = :autor,
                isbn         = :isbn,
                id_categoria = :id_categoria,
                id_editorial = :id_editorial,
                anio_pub     = :anio_pub,
                precio       = :precio,
                stock        = :stock,
                descripcion  = :descripcion,
                imagen       = :imagen,
                estado       = :estado
            WHERE id_libro = :id
        ";
        $params        = $this->sanitize($data);
        $params[':id'] = $id;
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }
}
