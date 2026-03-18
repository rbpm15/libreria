<?php
// ============================================================
//  ajax/devoluciones.php – Endpoint devoluciones (Admin / Vendedor)
// ============================================================

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/autoload.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate');

requireRole(['admin', 'vendedor'], true);

$model  = new DevolucionModel();
$action = $_REQUEST['action'] ?? '';
$user   = getUsuarioSesion();

try {
    switch ($action) {

        // ── Registrar devolución ──────────────────────────────
        case 'registrar':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') throw new Exception('Método no permitido');

            $id_libro = filter_input(INPUT_POST, 'id_libro', FILTER_VALIDATE_INT);
            $cantidad = filter_input(INPUT_POST, 'cantidad', FILTER_VALIDATE_INT, ['options' => ['default' => 1, 'min_range' => 1]]);
            $titulo   = trim($_POST['titulo'] ?? '');

            if (!$id_libro || empty($titulo)) throw new Exception('Libro y título son obligatorios');

            $id = $model->registrar([
                'id_libro'      => $id_libro,
                'id_venta'      => filter_input(INPUT_POST, 'id_venta', FILTER_VALIDATE_INT) ?: null,
                'id_usuario'    => filter_input(INPUT_POST, 'id_usuario', FILTER_VALIDATE_INT) ?: null,
                'id_gestionado' => $user['id_usuario'],
                'titulo'        => $titulo,
                'cantidad'      => $cantidad,
                'motivo'        => trim($_POST['motivo'] ?? ''),
                'estado'        => 'pendiente',
            ]);

            echo json_encode(['success' => true, 'id' => $id, 'message' => 'Devolución registrada']);
            break;

        // ── Aprobar devolución ────────────────────────────────
        case 'aprobar':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') throw new Exception('Método no permitido');
            $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
            if (!$id) throw new Exception('ID inválido');
            $ok = $model->aprobar($id, $user['id_usuario']);
            if (!$ok) throw new Exception('No se pudo aprobar (ya procesada o no encontrada)');
            echo json_encode(['success' => true, 'message' => 'Devolución aprobada y stock restaurado']);
            break;

        // ── Rechazar devolución ───────────────────────────────
        case 'rechazar':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') throw new Exception('Método no permitido');
            $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
            if (!$id) throw new Exception('ID inválido');
            $ok = $model->rechazar($id, $user['id_usuario']);
            if (!$ok) throw new Exception('No se pudo rechazar (ya procesada o no encontrada)');
            echo json_encode(['success' => true, 'message' => 'Devolución rechazada']);
            break;

        // ── Listar devoluciones ───────────────────────────────
        case 'listar':
            echo json_encode(['success' => true, 'data' => $model->listar()]);
            break;

        default:
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Acción no reconocida']);
    }
} catch (Exception $e) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
