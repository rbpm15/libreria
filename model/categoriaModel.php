<?php
// ============================================================
//  categoriaModel.php – Modelo de Categorías (OOP + Traits)
// ============================================================

class Categoria {
    private PDO $db;

    use CategoriaReadTrait;
    use CategoriaCreateTrait;
    use CategoriaUpdateTrait;
    use CategoriaDeleteTrait;

    public function __construct() {
        $this->db = Database::getConnection();
    }
}
