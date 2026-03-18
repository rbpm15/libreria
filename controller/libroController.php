<?php
// ============================================================
//  LibroController.php – Controlador de Libros
// ============================================================

class LibroController {
    private Libro     $libroModel;
    private Categoria $categoriaModel;
    private Editorial $editorialModel;

    public function __construct() {
        $this->libroModel     = new Libro();
        $this->categoriaModel = new Categoria();
        $this->editorialModel = new Editorial();
    }

    // ── Vista principal (listado de libros) ──────────────────
    public function index(): void {
        $categorias  = $this->categoriaModel->getAll();
        $editoriales = $this->editorialModel->getAll();
        $totalLibros = $this->libroModel->count();

        include __DIR__ . '/../view/templates/header.php';
        include __DIR__ . '/../view/templates/libros/libro.php';
        include __DIR__ . '/../view/templates/footer.php';
    }
}
