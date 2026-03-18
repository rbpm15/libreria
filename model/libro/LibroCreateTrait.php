<?php
// ============================================================
//  model/libro/LibroCreateTrait.php – Crear Libros
// ============================================================

trait LibroCreateTrait {

    // ── Crear ────────────────────────────────────────────────
    public function create(array $data): int|false {
        $sql = "
            INSERT INTO libros
                (titulo, autor, isbn, id_categoria, id_editorial,
                 anio_pub, precio, stock, descripcion, imagen, estado)
            VALUES
                (:titulo, :autor, :isbn, :id_categoria, :id_editorial,
                 :anio_pub, :precio, :stock, :descripcion, :imagen, :estado)
        ";
        $stmt = $this->db->prepare($sql);
        $ok   = $stmt->execute($this->sanitize($data));
        return $ok ? (int)$this->db->lastInsertId() : false;
    }

    // ── Sanitizar parámetros ─────────────────────────────────
    private function sanitize(array $data): array {
        return [
            ':titulo'       => trim($data['titulo']       ?? ''),
            ':autor'        => trim($data['autor']        ?? ''),
            ':isbn'         => trim($data['isbn']         ?? '') ?: null,
            ':id_categoria' => !empty($data['id_categoria']) ? (int)$data['id_categoria'] : null,
            ':id_editorial' => !empty($data['id_editorial']) ? (int)$data['id_editorial'] : null,
            ':anio_pub'     => !empty($data['anio_pub'])     ? (int)$data['anio_pub']     : null,
            ':precio'       => isset($data['precio'])        ? (float)$data['precio']     : 0,
            ':stock'        => isset($data['stock'])         ? (int)$data['stock']        : 0,
            ':descripcion'  => trim($data['descripcion']  ?? '') ?: null,
            ':imagen'       => trim($data['imagen']       ?? '') ?: null,
            ':estado'       => isset($data['estado'])        ? (int)$data['estado']       : 1,
        ];
    }
}
