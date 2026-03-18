<?php
// ============================================================
//  Configuración global del sistema
// ============================================================

// ── Base URL dinámica ────────────────────────────────────────
// Calculamos siempre desde la ubicación física de config.php
// para que sea correcto sin importar qué script PHP es el entry-point.
$protocol    = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host        = $_SERVER['HTTP_HOST'] ?? 'localhost';

// Raíz física del proyecto = directorio padre de /config
$projectPhysical = dirname(__DIR__);  // ej: /opt/lampp/htdocs/libreria

// Raíz física del servidor web (puede diferir de DOCUMENT_ROOT en symlinks)
$docRootPhysical = realpath($_SERVER['DOCUMENT_ROOT'] ?? '/opt/lampp/htdocs');
if (!$docRootPhysical) {
    $docRootPhysical = rtrim($_SERVER['DOCUMENT_ROOT'], '/\\');
}

// Ruta web relativa: quitamos la parte del docroot del path físico
$basePath = str_replace(str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']), '', str_replace('\\', '/', dirname(__DIR__)));
if ($basePath === '') { $basePath = '/'; }

define('BASE_URL', $protocol . '://' . $host . $basePath);

// ── Base de datos ────────────────────────────────────────────
define('DB_HOST', 'localhost');
define('DB_NAME', 'libreria');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// ── Aplicación ───────────────────────────────────────────────
define('APP_NAME', 'Sistema de Librería');
define('APP_VERSION', '1.0.0');
