<?php
// ============================================================
//  ajax/comprasStock.php – Endpoint compras de stock (Admin)
// ============================================================

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/autoload.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate');

requireRole(['admin'], true);

$model  = new CompraStockModel();
$action = $_REQUEST['action'] ?? '';

try {
    switch ($action) {

        // ── Registrar compra de stock ─────────────────────────
        case 'registrar':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') throw new Exception('Método no permitido');

            $user     = getUsuarioSesion();
            $id_libro = filter_input(INPUT_POST, 'id_libro', FILTER_VALIDATE_INT);
            $cantidad = filter_input(INPUT_POST, 'cantidad', FILTER_VALIDATE_INT);

            if (!$id_libro || !$cantidad || $cantidad < 1) {
                throw new Exception('Libro y cantidad válidos son obligatorios');
            }

            $id = $model->registrar([
                'id_libro'     => $id_libro,
                'id_usuario'   => $user['id_usuario'],
                'cantidad'     => $cantidad,
                'precio_costo' => (float) ($_POST['precio_costo'] ?? 0),
                'proveedor'    => trim($_POST['proveedor'] ?? ''),
                'notas'        => trim($_POST['notas']     ?? ''),
            ]);

            echo json_encode(['success' => true, 'id' => $id, 'message' => 'Compra de stock registrada y stock actualizado']);
            break;

        // ── Listar compras ────────────────────────────────────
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
