<?php
// ============================================================
//  model/categoria/CategoriaReadTrait.php – Lectura
// ============================================================

trait CategoriaReadTrait {

    public function getAll(): array {
        return $this->db
            ->query("SELECT * FROM categorias WHERE estado = 1 ORDER BY nombre")
            ->fetchAll();
    }

    public function getById(int $id): array|false {
        $stmt = $this->db->prepare("SELECT * FROM categorias WHERE id_categoria = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }
}
