<?php
// ============================================================
//  index.php – Front Controller / Router
// ============================================================

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/autoload.php';

// Si no está autenticado y no va a Auth, forzar login
$controller = $_GET['controller'] ?? 'libro';
$action     = $_GET['action']     ?? 'index';

if (!estaAutenticado() && strtolower($controller) !== 'auth') {
    $controller = 'auth';
    $action     = 'login';
}

switch (strtolower($controller)) {
    case 'libro':
        $ctrl = new LibroController();
        if (method_exists($ctrl, $action)) {
            call_user_func([$ctrl, $action]);
        } else {
            http_response_code(404);
            echo '<h2>Acción no encontrada</h2>';
        }
        break;

    case 'carrito':
        $ctrl = new CarritoController();
        if (method_exists($ctrl, $action)) {
            call_user_func([$ctrl, $action]);
        } else {
            $ctrl->index();
        }
        break;

    case 'auth':
        $ctrl = new AuthController();
        if (method_exists($ctrl, $action)) {
            call_user_func([$ctrl, $action]);
        } else {
            $ctrl->login();
        }
        break;

    case 'admin':
        $ctrl = new AdminController();
        if (method_exists($ctrl, $action)) {
            call_user_func([$ctrl, $action]);
        } else {
            $ctrl->index();
        }
        break;

    default:
        // Redirigir a libros si no se reconoce el controlador
        header('Location: ' . BASE_URL . '/');
        exit;
}
