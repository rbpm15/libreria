<?php
// ============================================================
//  autoload.php – Carga de clases del sistema
// ============================================================

$base = dirname(__DIR__);

// ── Núcleo: base de datos + autenticación ────────────────────
require_once $base . '/config/Database.php';
require_once $base . '/config/auth.php';

// ── Traits de Libro ──────────────────────────────────────────
require_once $base . '/model/libro/LibroReadTrait.php';
require_once $base . '/model/libro/LibroCreateTrait.php';
require_once $base . '/model/libro/LibroUpdateTrait.php';
require_once $base . '/model/libro/LibroDeleteTrait.php';

// ── Traits de Categoría ──────────────────────────────────────
require_once $base . '/model/categoria/CategoriaReadTrait.php';
require_once $base . '/model/categoria/CategoriaCreateTrait.php';
require_once $base . '/model/categoria/CategoriaUpdateTrait.php';
require_once $base . '/model/categoria/CategoriaDeleteTrait.php';

// ── Traits de Editorial ──────────────────────────────────────
require_once $base . '/model/editorial/EditorialReadTrait.php';
require_once $base . '/model/editorial/EditorialCreateTrait.php';
require_once $base . '/model/editorial/EditorialUpdateTrait.php';
require_once $base . '/model/editorial/EditorialDeleteTrait.php';

// ── Modelos ──────────────────────────────────────────────────
require_once $base . '/model/libromodel.php';
require_once $base . '/model/categoriaModel.php';
require_once $base . '/model/editorialModel.php';
require_once $base . '/model/carritoModel.php';
require_once $base . '/model/ventaModel.php';
require_once $base . '/model/usuarioModel.php';
require_once $base . '/model/compraStockModel.php';
require_once $base . '/model/devolucionModel.php';
require_once $base . '/model/descuentoModel.php';

// ── Controladores ────────────────────────────────────────────
require_once $base . '/controller/libroController.php';
require_once $base . '/controller/carritoController.php';
require_once $base . '/controller/authController.php';
require_once $base . '/controller/adminController.php';
