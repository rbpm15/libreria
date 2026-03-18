<?php
// ============================================================
//  controller/adminController.php – Panel de Administración
// ============================================================

class AdminController
{
    public function index(): void
    {
        // Administrador tiene acceso al panel
        requireRole(['admin'], false);

        $libroModel = new Libro();
        $libros     = $libroModel->getAll();

        include __DIR__ . '/../view/templates/admin/panel.php';
    }

    // ── Endpoints AJAX de Usuarios (solo admin) ─────────────────

    public function listarUsuarios(): void
    {
        requireRole(['admin'], true);
        $usuarioModel = new UsuarioModel();
        echo json_encode(['success' => true, 'data' => $usuarioModel->listar()]);
    }

    public function crearUsuario(): void
    {
        requireRole(['admin'], true);
        $usuarioModel = new UsuarioModel();
        
        $datos = [
            'nombre'   => trim($_POST['nombre'] ?? ''),
            'apellido' => trim($_POST['apellido'] ?? ''),
            'email'    => trim($_POST['email'] ?? ''),
            'password' => trim($_POST['password'] ?? ''),
            'rol'      => trim($_POST['rol'] ?? 'cliente'),
        ];

        if (empty($datos['nombre']) || empty($datos['email']) || empty($datos['password'])) {
            echo json_encode(['success' => false, 'message' => 'Faltan campos obligatorios']);
            return;
        }

        if ($usuarioModel->emailExiste($datos['email'])) {
            echo json_encode(['success' => false, 'message' => 'El correo ya está registrado']);
            return;
        }

        try {
            $usuarioModel->crear($datos);
            echo json_encode(['success' => true, 'message' => 'Usuario creado exitosamente']);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Error al crear el usuario']);
        }
    }

    public function actualizarUsuario(): void
    {
        requireRole(['admin'], true);
        $usuarioModel = new UsuarioModel();
        $id = (int)($_POST['id_usuario'] ?? 0);

        if ($id <= 0) {
            echo json_encode(['success' => false, 'message' => 'ID de usuario inválido']);
            return;
        }

        $datos = [
            'nombre'   => trim($_POST['nombre'] ?? ''),
            'apellido' => trim($_POST['apellido'] ?? ''),
            'email'    => trim($_POST['email'] ?? ''),
            'rol'      => trim($_POST['rol'] ?? 'cliente'),
        ];

        if (!empty($_POST['password'])) {
            $datos['password'] = trim($_POST['password']);
        }

        try {
            $usuarioModel->actualizar($id, $datos);
            echo json_encode(['success' => true, 'message' => 'Usuario actualizado exitosamente']);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Error al actualizar el usuario']);
        }
    }

    public function toggleUsuario(): void
    {
        requireRole(['admin'], true);
        $usuarioModel = new UsuarioModel();
        
        // Se espera JSON
        $input = json_decode(file_get_contents('php://input'), true);
        $id = (int)($input['id_usuario'] ?? 0);

        if ($id <= 0) {
            echo json_encode(['success' => false, 'message' => 'ID inválido']);
            return;
        }

        try {
            $usuarioModel->toggleActivo($id);
            echo json_encode(['success' => true, 'message' => 'Estado del usuario actualizado']);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Error al cambiar estado']);
        }
    }
}
