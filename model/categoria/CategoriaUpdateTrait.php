<?php
// ============================================================
//  model/categoria/CategoriaUpdateTrait.php – Actualizar
// ============================================================

trait CategoriaUpdateTrait {

    public function update(int $id, array $data): bool {
        $stmt = $this->db->prepare(
            "UPDATE categorias SET nombre = :nombre, descripcion = :descripcion WHERE id_categoria = :id"
        );
        return $stmt->execute([
            ':nombre'      => trim($data['nombre'] ?? ''),
            ':descripcion' => trim($data['descripcion'] ?? '') ?: null,
            ':id'          => $id,
        ]);
    }
}
