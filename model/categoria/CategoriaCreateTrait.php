<?php
// ============================================================
//  model/categoria/CategoriaCreateTrait.php – Crear
// ============================================================

trait CategoriaCreateTrait {

    public function create(array $data): int|false {
        $stmt = $this->db->prepare(
            "INSERT INTO categorias (nombre, descripcion) VALUES (:nombre, :descripcion)"
        );
        $ok = $stmt->execute([
            ':nombre'      => trim($data['nombre'] ?? ''),
            ':descripcion' => trim($data['descripcion'] ?? '') ?: null,
        ]);
        return $ok ? (int)$this->db->lastInsertId() : false;
    }
}
