<?php
// ============================================================
//  model/editorial/EditorialCreateTrait.php – Crear
// ============================================================

trait EditorialCreateTrait {

    public function create(array $data): int|false {
        $stmt = $this->db->prepare(
            "INSERT INTO editoriales (nombre, pais) VALUES (:nombre, :pais)"
        );
        $ok = $stmt->execute([
            ':nombre' => trim($data['nombre'] ?? ''),
            ':pais'   => trim($data['pais']   ?? '') ?: null,
        ]);
        return $ok ? (int)$this->db->lastInsertId() : false;
    }
}
