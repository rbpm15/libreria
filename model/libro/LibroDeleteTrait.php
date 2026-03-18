<?php
// ============================================================
//  model/libro/LibroDeleteTrait.php – Eliminar Libros (soft)
// ============================================================

trait LibroDeleteTrait {

    // ── Eliminar (soft-delete) ───────────────────────────────
    public function delete(int $id): bool {
        $stmt = $this->db->prepare("UPDATE libros SET estado = 0 WHERE id_libro = :id");
        return $stmt->execute([':id' => $id]);
    }
}
