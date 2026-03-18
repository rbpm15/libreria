<?php
// ============================================================
//  ajax/carrito.php – Endpoint AJAX del carrito (sesión)
//  Acciones: listar | agregar | actualizar | eliminar | limpiar | count | finalizar
// ============================================================

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/autoload.php';

if (session_status() === PHP_SESSION_NONE) session_start();

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate');

$carrito = new CarritoModel();
$action  = $_REQUEST['action'] ?? '';

try {
    switch ($action) {

        // ── Listar ítems y totales ────────────────────────────
        case 'listar':
            echo json_encode([
                'success' => true,
                'data'    => $carrito->listar(),
                'count'   => $carrito->count(),
                'total'   => $carrito->total(),
            ]);
            break;

        // ── Agregar libro ─────────────────────────────────────
        case 'agregar':
            $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
            if (!$id) throw new Exception('ID inválido');

            $datos = [];
            if (isset($_POST['titulo'])) {
                $datos = [
                    'titulo'    => $_POST['titulo']    ?? '',
                    'autor'     => $_POST['autor']     ?? '',
                    'precio'    => $_POST['precio']    ?? 0,
                    'imagen'    => $_POST['imagen']    ?? '',
                    'categoria' => $_POST['categoria'] ?? '',
                    'stock'     => $_POST['stock']     ?? 0,
                ];
            } else {
                $libro = new Libro();
                $row   = $libro->getById($id);
                if (!$row) throw new Exception('Libro no encontrado');
                $datos = [
                    'titulo'    => $row['titulo'],
                    'autor'     => $row['autor'],
                    'precio'    => $row['precio'],
                    'imagen'    => $row['imagen'] ?? '',
                    'categoria' => $row['categoria'] ?? '',
                    'stock'     => $row['stock'],
                ];
            }

            $carrito->agregar($id, $datos);
            echo json_encode([
                'success' => true,
                'message' => 'Libro agregado al carrito',
                'count'   => $carrito->count(),
                'total'   => $carrito->total(),
            ]);
            break;

        // ── Actualizar cantidad ───────────────────────────────
        case 'actualizar':
            $id       = filter_input(INPUT_POST, 'id',      FILTER_VALIDATE_INT);
            $cantidad = filter_input(INPUT_POST, 'cantidad', FILTER_VALIDATE_INT);
            if (!$id || $cantidad === false) throw new Exception('Datos inválidos');
            $carrito->actualizar($id, $cantidad);
            echo json_encode([
                'success' => true,
                'data'    => $carrito->listar(),
                'count'   => $carrito->count(),
                'total'   => $carrito->total(),
            ]);
            break;

        // ── Eliminar ítem ─────────────────────────────────────
        case 'eliminar':
            $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
            if (!$id) throw new Exception('ID inválido');
            $carrito->eliminar($id);
            echo json_encode([
                'success' => true,
                'message' => 'Ítem eliminado',
                'data'    => $carrito->listar(),
                'count'   => $carrito->count(),
                'total'   => $carrito->total(),
            ]);
            break;

        // ── Vaciar carrito ────────────────────────────────────
        case 'limpiar':
            $carrito->limpiar();
            echo json_encode([
                'success' => true,
                'message' => 'Carrito vaciado',
                'count'   => 0,
                'total'   => 0,
            ]);
            break;

        // ── Conteo rápido (para badge) ────────────────────────
        case 'count':
            echo json_encode([
                'success' => true,
                'count'   => $carrito->count(),
            ]);
            break;

        // ── Finalizar compra → guardar en BD ─────────────────
        case 'finalizar':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') throw new Exception('Método no permitido');

            $items     = $carrito->listar();
            if (empty($items)) throw new Exception('El carrito está vacío');

            $total      = $carrito->total();
            $idUsuario  = filter_input(INPUT_POST, 'id_usuario', FILTER_VALIDATE_INT) ?: null;
            $venta      = new VentaModel();
            $idVenta    = $venta->registrar($items, $total, $idUsuario);

            // Vaciar sesión del carrito después de vender
            $carrito->limpiar();

            echo json_encode([
                'success'  => true,
                'message'  => 'Venta registrada correctamente',
                'id_venta' => $idVenta,
                'total'    => $total,
                'count'    => 0,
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
