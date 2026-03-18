<?php
// ============================================================
//  ajax/usuarios.php – Endpoint AJAX de usuarios
//  Acciones: crear | autenticar | obtener | listar | historial
// ============================================================

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/autoload.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate');

if (session_status() === PHP_SESSION_NONE) session_start();

$usuario = new UsuarioModel();
$action  = $_REQUEST['action'] ?? '';

try {
    switch ($action) {

        // ── Crear usuario ─────────────────────────────────────
        case 'crear':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') throw new Exception('Método no permitido');

            $email = trim($_POST['email'] ?? '');
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) throw new Exception('Email inválido');
            if ($usuario->emailExiste($email)) throw new Exception('El email ya está registrado');

            $nombre   = trim($_POST['nombre']   ?? '');
            $apellido = trim($_POST['apellido'] ?? '');
            $password = $_POST['password'] ?? '';
            $rol      = $_POST['rol'] ?? 'cliente';

            if (empty($nombre) || empty($apellido)) throw new Exception('Nombre y apellido son requeridos');
            if (strlen($password) < 6) throw new Exception('La contraseña debe tener al menos 6 caracteres');

            $id = $usuario->crear([
                'nombre'   => $nombre,
                'apellido' => $apellido,
                'email'    => $email,
                'password' => $password,
                'rol'      => $rol,
            ]);

            $datos = $usuario->obtener($id);
            echo json_encode(['success' => true, 'id' => $id, 'data' => $datos]);
            break;

        // ── Autenticar ────────────────────────────────────────
        case 'autenticar':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') throw new Exception('Método no permitido');

            $email    = trim($_POST['email']    ?? '');
            $password = $_POST['password'] ?? '';

            $user = $usuario->autenticar($email, $password);
            if (!$user) throw new Exception('Credenciales incorrectas');

            // Guardar en sesión
            $_SESSION['libreria_usuario'] = $user;

            echo json_encode(['success' => true, 'data' => $user]);
            break;

        // ── Obtener usuario por ID ────────────────────────────
        case 'obtener':
            $id   = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
            if (!$id) throw new Exception('ID inválido');
            $datos = $usuario->obtener($id);
            if (!$datos) throw new Exception('Usuario no encontrado');
            echo json_encode(['success' => true, 'data' => $datos]);
            break;

        // ── Listar usuarios ───────────────────────────────────
        case 'listar':
            echo json_encode([
                'success' => true,
                'data'    => $usuario->listar(),
            ]);
            break;

        // ── Historial de ventas de un usuario ─────────────────
        case 'historial':
            $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
            if (!$id) throw new Exception('ID inválido');
            echo json_encode([
                'success' => true,
                'data'    => $usuario->historialVentas($id),
            ]);
            break;

        // ── Cerrar sesión ─────────────────────────────────────
        case 'logout':
            unset($_SESSION['libreria_usuario']);
            echo json_encode(['success' => true, 'message' => 'Sesión cerrada']);
            break;

        // ── Usuario en sesión actual ──────────────────────────
        case 'sesion':
            $sesionActual = $_SESSION['libreria_usuario'] ?? null;
            echo json_encode(['success' => true, 'data' => $sesionActual]);
            break;

        // ── Cambiar rol de un usuario (solo admin) ────────────────
        case 'cambiarRol':
            requireRole(['admin'], true);
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') throw new Exception('Método no permitido');
            $id  = filter_input(INPUT_POST, 'id',  FILTER_VALIDATE_INT);
            $rol = trim($_POST['rol'] ?? '');
            if (!$id) throw new Exception('ID inválido');
            $usuario->cambiarRol($id, $rol);
            echo json_encode(['success' => true, 'message' => "Rol actualizado a '$rol'"]);
            break;

        // ── Activar / desactivar usuario (solo admin) ────────────
        case 'toggleActivo':
            requireRole(['admin'], true);
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') throw new Exception('Método no permitido');
            $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
            if (!$id) throw new Exception('ID inválido');
            $usuario->toggleActivo($id);
            echo json_encode(['success' => true, 'message' => 'Estado de usuario actualizado']);
            break;

        default:
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Acción no reconocida']);
    }
} catch (Exception $e) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
