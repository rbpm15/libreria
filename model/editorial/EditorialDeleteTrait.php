<?php
// ============================================================
//  model/editorial/EditorialDeleteTrait.php – Eliminar (soft)
// ============================================================

trait EditorialDeleteTrait {

    public function delete(int $id): bool {
        $stmt = $this->db->prepare("UPDATE editoriales SET estado = 0 WHERE id_editorial = :id");
        return $stmt->execute([':id' => $id]);
    }
}
