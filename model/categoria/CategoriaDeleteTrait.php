<?php
// ============================================================
//  model/categoria/CategoriaDeleteTrait.php – Eliminar (soft)
// ============================================================

trait CategoriaDeleteTrait {

    public function delete(int $id): bool {
        $stmt = $this->db->prepare("UPDATE categorias SET estado = 0 WHERE id_categoria = :id");
        return $stmt->execute([':id' => $id]);
    }
}
