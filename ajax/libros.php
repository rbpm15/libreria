<?php
// ============================================================
//  ajax/libros.php – Endpoint JSON para jQuery
// ============================================================

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/autoload.php';

header('Content-Type: application/json; charset=utf-8');

// Prevenir caché en peticiones CRUD
header('Cache-Control: no-store, no-cache, must-revalidate');

$action = $_REQUEST['action'] ?? '';
$libro  = new Libro();

try {
    switch ($action) {

        // ── GET: listar todos (con búsqueda y filtros opcionales) ───
        case 'listar':
            $busqueda    = trim($_GET['q'] ?? '');
            $id_categoria = (int)($_GET['id_categoria'] ?? 0);
            $id_editorial = (int)($_GET['id_editorial'] ?? 0);
            $libros = $libro->getAll($busqueda, $id_categoria, $id_editorial);
            echo json_encode(['success' => true, 'data' => $libros]);
            break;

        // ── GET: obtener uno por ID ──────────────────────────
        case 'obtener':
            $id  = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
            if (!$id) throw new Exception('ID inválido');
            $row = $libro->getById($id);
            if (!$row) throw new Exception('Libro no encontrado');
            echo json_encode(['success' => true, 'data' => $row]);
            break;

        // ── POST: crear ──────────────────────────────────────
        case 'crear':
            requireRole(['admin', 'vendedor'], true);
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') throw new Exception('Método no permitido');
            if (empty($_POST['titulo'])) throw new Exception('El título es obligatorio');
            if (empty($_POST['autor']))  throw new Exception('El autor es obligatorio');
            $id = $libro->create($_POST);
            if ($id === false) throw new Exception('Error al guardar el libro');
            echo json_encode(['success' => true, 'id' => $id, 'message' => 'Libro creado correctamente']);
            break;

        // ── POST: actualizar ─────────────────────────────────
        case 'actualizar':
            requireRole(['admin', 'vendedor'], true);
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') throw new Exception('Método no permitido');
            $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
            if (!$id) throw new Exception('ID inválido');
            if (empty($_POST['titulo'])) throw new Exception('El título es obligatorio');
            if (empty($_POST['autor']))  throw new Exception('El autor es obligatorio');
            $ok = $libro->update($id, $_POST);
            if (!$ok) throw new Exception('Error al actualizar el libro');
            echo json_encode(['success' => true, 'message' => 'Libro actualizado correctamente']);
            break;

        // ── POST: eliminar (soft-delete) ─────────────────────
        case 'eliminar':
            requireRole(['admin', 'vendedor'], true);
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') throw new Exception('Método no permitido');
            $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
            if (!$id) throw new Exception('ID inválido');
            $ok = $libro->delete($id);
            if (!$ok) throw new Exception('Error al eliminar el libro');
            echo json_encode(['success' => true, 'message' => 'Libro eliminado correctamente']);
            break;

        default:
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Acción no reconocida']);
    }
} catch (Exception $e) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
