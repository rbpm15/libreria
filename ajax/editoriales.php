<?php
// ============================================================
//  ajax/editoriales.php – Endpoint JSON para Editoriales
// ============================================================

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/autoload.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate');

$action    = $_REQUEST['action'] ?? '';
$editorial = new Editorial();

try {
    switch ($action) {

        // ── GET: listar todas ────────────────────────────────
        case 'listar':
            $rows = $editorial->getAll();
            echo json_encode(['success' => true, 'data' => $rows]);
            break;

        // ── POST: crear nueva editorial ──────────────────────
        case 'crear':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') throw new Exception('Método no permitido');
            $nombre = trim($_POST['nombre'] ?? '');
            if ($nombre === '') throw new Exception('El nombre es obligatorio');
            $id = $editorial->create($_POST);
            if ($id === false) throw new Exception('Error al guardar la editorial');
            echo json_encode([
                'success' => true,
                'id'      => $id,
                'nombre'  => $nombre,
                'message' => 'Editorial creada correctamente'
            ]);
            break;

        default:
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Acción no reconocida']);
    }
} catch (Exception $e) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
