<?php
// ============================================================
//  config/auth.php – Helpers de autenticación y sesión
// ============================================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/** Clave bajo la que el usuario se guarda en $_SESSION */
const SESSION_KEY = 'libreria_usuario';

/**
 * Devuelve el array del usuario autenticado o null.
 */
function getUsuarioSesion(): ?array
{
    return $_SESSION[SESSION_KEY] ?? null;
}

/**
 * Devuelve true si hay un usuario autenticado.
 */
function estaAutenticado(): bool
{
    return isset($_SESSION[SESSION_KEY]);
}

/**
 * Devuelve true si el usuario tiene alguno de los roles indicados.
 *
 * @param string[] $roles  Ej. ['admin', 'vendedor']
 */
function tieneRol(array $roles): bool
{
    $user = getUsuarioSesion();
    if (!$user) return false;
    return in_array($user['rol'] ?? '', $roles, true);
}

/**
 * Devuelve el rol del usuario autenticado o '' si no hay sesión.
 */
function getRol(): string
{
    return getUsuarioSesion()['rol'] ?? '';
}

/**
 * Exige que haya sesión activa.
 * Si no, devuelve JSON de error (para endpoints AJAX) o redirige.
 *
 * @param bool $jsonMode  true → responde JSON; false → redirige
 */
function requireLogin(bool $jsonMode = false, string $redirect = ''): void
{
    if (!estaAutenticado()) {
        if ($jsonMode) {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'Debes iniciar sesión', 'redirect' => 'login']);
            exit;
        }
        $url = $redirect ?: (defined('BASE_URL') ? BASE_URL . '/?controller=auth&action=login' : '/');
        header('Location: ' . $url);
        exit;
    }
}

/**
 * Exige un rol específico.
 * Si no lo tiene, responde 403 JSON o redirige al inicio.
 *
 * @param string[] $roles
 */
function requireRole(array $roles, bool $jsonMode = false): void
{
    requireLogin($jsonMode);
    if (!tieneRol($roles)) {
        if ($jsonMode) {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'No tienes permisos para esta acción']);
            exit;
        }
        header('Location: ' . (defined('BASE_URL') ? BASE_URL . '/' : '/'));
        exit;
    }
}
