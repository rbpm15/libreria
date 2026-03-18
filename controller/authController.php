<?php
// ============================================================
//  controller/authController.php – Login / Logout / Registro
// ============================================================

class AuthController
{
    public function login(): void
    {
        // Si ya está autenticado, redirigir al inicio
        if (estaAutenticado()) {
            header('Location: ' . BASE_URL . '/');
            exit;
        }
        include __DIR__ . '/../view/templates/login.php';
    }

    public function logout(): void
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        session_destroy();
        header('Location: ' . BASE_URL . '/');
        exit;
    }
}
