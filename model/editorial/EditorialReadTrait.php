<?php
// ============================================================
//  model/editorial/EditorialReadTrait.php – Lectura
// ============================================================

trait EditorialReadTrait {

    public function getAll(): array {
        return $this->db
            ->query("SELECT * FROM editoriales WHERE estado = 1 ORDER BY nombre")
            ->fetchAll();
    }

    public function getById(int $id): array|false {
        $stmt = $this->db->prepare("SELECT * FROM editoriales WHERE id_editorial = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }
}
