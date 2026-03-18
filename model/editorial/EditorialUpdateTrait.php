<?php
// ============================================================
//  model/editorial/EditorialUpdateTrait.php – Actualizar
// ============================================================

trait EditorialUpdateTrait {

    public function update(int $id, array $data): bool {
        $stmt = $this->db->prepare(
            "UPDATE editoriales SET nombre = :nombre, pais = :pais WHERE id_editorial = :id"
        );
        return $stmt->execute([
            ':nombre' => trim($data['nombre'] ?? ''),
            ':pais'   => trim($data['pais']   ?? '') ?: null,
            ':id'     => $id,
        ]);
    }
}
