<?php
// ============================================================
//  editorialModel.php – Modelo de Editoriales (OOP + Traits)
// ============================================================

class Editorial {
    private PDO $db;

    use EditorialReadTrait;
    use EditorialCreateTrait;
    use EditorialUpdateTrait;
    use EditorialDeleteTrait;

    public function __construct() {
        $this->db = Database::getConnection();
    }
}
