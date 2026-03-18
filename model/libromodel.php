<?php
// ============================================================
//  libromodel.php – Modelo de Libros (OOP + PDO + Traits)
// ============================================================

class Libro {
    private PDO $db;

    use LibroReadTrait;
    use LibroCreateTrait;
    use LibroUpdateTrait;
    use LibroDeleteTrait;

    public function __construct() {
        $this->db = Database::getConnection();
    }
}
