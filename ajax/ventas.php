<?php
// ============================================================
//  ajax/ventas.php – Estadísticas y listado de ventas
//  Acciones: stats | listar | obtener
// ============================================================

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/autoload.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate');

$venta  = new VentaModel();
$action = $_REQUEST['action'] ?? '';

try {
    switch ($action) {

        // ── Estadísticas generales ────────────────────────────
        case 'stats':
            $db = Database::getConnection();

            // Totales globales
            $row = $db->query(
                "SELECT
                    COUNT(*)                      AS total_ventas,
                    COALESCE(SUM(total), 0)       AS ingresos_total,
                    COALESCE(SUM(num_items), 0)   AS libros_vendidos,
                    COALESCE(AVG(total), 0)        AS ticket_promedio
                 FROM ventas
                 WHERE estado = 'completada'"
            )->fetch();

            // Ventas de hoy
            $hoy = $db->query(
                "SELECT COUNT(*) AS ventas_hoy, COALESCE(SUM(total),0) AS ingresos_hoy
                 FROM ventas
                 WHERE DATE(fecha) = CURDATE() AND estado = 'completada'"
            )->fetch();

            // Top 5 libros más vendidos
            $top = $db->query(
                "SELECT d.id_libro, d.titulo, SUM(d.cantidad) AS total_vendidos,
                        SUM(d.subtotal) AS ingresos
                 FROM detalle_ventas d
                 JOIN ventas v ON v.id_venta = d.id_venta
                 WHERE v.estado = 'completada'
                 GROUP BY d.id_libro, d.titulo
                 ORDER BY total_vendidos DESC
                 LIMIT 5"
            )->fetchAll(PDO::FETCH_ASSOC);


            // Últimas 5 ventas
            $ultimas = $db->query(
                "SELECT v.id_venta, v.total, v.num_items, v.fecha,
                        CONCAT(COALESCE(u.nombre,''), ' ', COALESCE(u.apellido,'')) AS cliente
                 FROM ventas v
                 LEFT JOIN usuarios u ON u.id_usuario = v.id_usuario
                 WHERE v.estado = 'completada'
                 ORDER BY v.fecha DESC
                 LIMIT 5"
            )->fetchAll(PDO::FETCH_ASSOC);

            echo json_encode([
                'success' => true,
                'data'    => [
                    'total_ventas'    => (int)$row['total_ventas'],
                    'ingresos_total'  => (float)$row['ingresos_total'],
                    'libros_vendidos' => (int)$row['libros_vendidos'],
                    'ticket_promedio' => (float)$row['ticket_promedio'],
                    'ventas_hoy'      => (int)$hoy['ventas_hoy'],
                    'ingresos_hoy'    => (float)$hoy['ingresos_hoy'],
                    'top_libros'      => $top,
                    'ultimas_ventas'  => $ultimas,
                ],
            ]);
            break;

        // ── Listar ventas (paginado) ──────────────────────────
        case 'listar':
            $limit  = min(100, max(1, (int)($_GET['limit']  ?? 50)));
            $offset = max(0, (int)($_GET['offset'] ?? 0));
            echo json_encode([
                'success' => true,
                'data'    => $venta->listar($limit, $offset),
            ]);
            break;

        // ── Obtener venta con detalle ─────────────────────────
        case 'obtener':
            $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
            if (!$id) throw new Exception('ID inválido');
            $datos = $venta->obtener($id);
            if (!$datos) throw new Exception('Venta no encontrada');
            echo json_encode(['success' => true, 'data' => $datos]);
            break;

        default:
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Acción no reconocida']);
    }
} catch (Exception $e) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
