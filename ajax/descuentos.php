<?php
// ============================================================
//  ajax/descuentos.php – Endpoint cupones/descuentos
// ============================================================

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/autoload.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate');

$model  = new DescuentoModel();
$action = $_REQUEST['action'] ?? '';

try {
    switch ($action) {

        // ── Validar código (público, lo usa el carrito) ────────
        case 'validar':
            $codigo  = trim($_REQUEST['codigo'] ?? '');
            if (empty($codigo)) throw new Exception('Código requerido');
            $descuento = $model->validarCodigo($codigo);
            if (!$descuento) throw new Exception('Código inválido o expirado');
            echo json_encode([
                'success'    => true,
                'porcentaje' => $descuento['porcentaje'],
                'codigo'     => $descuento['codigo'],
                'id'         => $descuento['id_descuento'],
            ]);
            break;

        // ── Listar (admin/vendedor) ────────────────────────────
        case 'listar':
            requireRole(['admin', 'vendedor'], true);
            echo json_encode(['success' => true, 'data' => $model->listar()]);
            break;

        // ── Crear (admin/vendedor) ─────────────────────────────
        case 'crear':
            requireRole(['admin', 'vendedor'], true);
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') throw new Exception('Método no permitido');

            $codigo     = strtoupper(trim($_POST['codigo'] ?? ''));
            $porcentaje = (float) ($_POST['porcentaje'] ?? 0);
            if (empty($codigo)) throw new Exception('El código es obligatorio');
            if ($porcentaje <= 0 || $porcentaje > 100) throw new Exception('El porcentaje debe estar entre 0 y 100');

            $id = $model->crear([
                'codigo'      => $codigo,
                'porcentaje'  => $porcentaje,
                'usos_max'    => (int) ($_POST['usos_max'] ?? 0),
                'fecha_inicio' => $_POST['fecha_inicio'] ?? null,
                'fecha_fin'   => $_POST['fecha_fin'] ?? null,
            ]);
            echo json_encode(['success' => true, 'id' => $id, 'message' => "Cupón '$codigo' creado"]);
            break;

        // ── Toggle activo (admin/vendedor) ─────────────────────
        case 'toggleActivo':
            requireRole(['admin', 'vendedor'], true);
            $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
            if (!$id) throw new Exception('ID inválido');
            $model->toggleActivo($id);
            echo json_encode(['success' => true, 'message' => 'Estado actualizado']);
            break;

        // ── Eliminar (solo admin) ──────────────────────────────
        case 'eliminar':
            requireRole(['admin'], true);
            $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
            if (!$id) throw new Exception('ID inválido');
            $model->eliminar($id);
            echo json_encode(['success' => true, 'message' => 'Cupón eliminado']);
            break;

        default:
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Acción no reconocida']);
    }
} catch (Exception $e) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
