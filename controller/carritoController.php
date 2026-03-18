<?php
// ============================================================
//  controller/carritoController.php
// ============================================================

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/autoload.php';

class CarritoController
{
    public function index(): void
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $carrito = new CarritoModel();
        $items   = $carrito->listar();
        $total   = $carrito->total();
        $count   = $carrito->count();

        include __DIR__ . '/../view/templates/header.php';
        include __DIR__ . '/../view/templates/carrito/carrito.php';
        include __DIR__ . '/../view/templates/footer.php';
    }
}
