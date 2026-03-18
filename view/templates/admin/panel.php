<?php
// ============================================================
//  view/templates/admin/panel.php – Panel de Administración
// ============================================================
$isAdmin    = tieneRol(['admin']);
$isStaff    = tieneRol(['admin', 'vendedor']);
?>
<?php include __DIR__ . '/../header.php'; ?>

<!-- ── PANEL ADMINISTRACIÓN ────────────────────────────────── -->
<div class="main-container" style="padding: 2rem 1.5rem;">

  <div class="page-header" style="margin-bottom:1.5rem;">
    <h1 style="color:var(--text);font-size:1.4rem;font-weight:700;display:flex;align-items:center;gap:.5rem;margin:0;">
      <i class="fas fa-cogs" style="color:#a78bfa"></i>
      Panel de <?= $isAdmin ? 'Administración' : 'Gestión' ?>
    </h1>
    <p style="color:var(--text-muted);font-size:.84rem;margin:.3rem 0 0;">
      <?= $isAdmin ? 'Gestiona usuarios, stock, devoluciones y descuentos' : 'Gestiona libros, devoluciones y descuentos' ?>
    </p>
  </div>

  <!-- Tabs de navegación -->
  <div class="admin-tabs" id="admin-main-tabs" style="margin-bottom:1.5rem;">
    <?php if ($isAdmin): ?>
    <button class="admin-tab active" data-tab="usuarios">
      <i class="fas fa-users"></i> Usuarios
    </button>
    <button class="admin-tab" data-tab="stock">
      <i class="fas fa-boxes"></i> Compras de Stock
    </button>
    <?php endif; ?>
    <button class="admin-tab <?= $isAdmin ? '' : 'active' ?>" data-tab="devoluciones">
      <i class="fas fa-undo"></i> Devoluciones
    </button>
    <button class="admin-tab" data-tab="descuentos">
      <i class="fas fa-tag"></i> Descuentos
    </button>
  </div>

  <!-- ── TAB USUARIOS (solo admin) ───────────────────────────── -->
  <?php if ($isAdmin): ?>
  <div class="admin-tab-content active" id="tab-usuarios">
    <div class="admin-section-header">
      <h3 class="admin-section-title"><i class="fas fa-users"></i> Gestión de Usuarios</h3>
      <div style="display:flex; gap:0.5rem;">
        <button class="admin-btn admin-btn--primary" id="btn-recargar-usuarios">
          <i class="fas fa-sync"></i> Actualizar
        </button>
        <button class="admin-btn admin-btn--success" id="btn-nuevo-usuario">
          <i class="fas fa-plus"></i> Nuevo Usuario
        </button>
      </div>
    </div>
    <div class="admin-table-wrap">
      <table class="admin-table" id="tabla-usuarios">
        <thead>
          <tr>
            <th>#</th>
            <th>Nombre</th>
            <th>Email</th>
            <th>Rol</th>
            <th>Estado</th>
            <th>Registro</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody id="tbody-usuarios">
          <tr><td colspan="7"><div class="admin-spinner"><i class="fas fa-spinner"></i></div></td></tr>
        </tbody>
      </table>
    </div>
  </div>

  <!-- ── TAB COMPRAS DE STOCK (solo admin) ───────────────────── -->
  <div class="admin-tab-content" id="tab-stock">
    <div class="admin-section-header">
      <h3 class="admin-section-title"><i class="fas fa-boxes"></i> Compras de Stock</h3>
    </div>

    <!-- Formulario -->
    <div class="admin-form">
      <h4 style="color:var(--primary);font-size:.85rem;margin:0 0 1rem;"><i class="fas fa-plus"></i> Registrar Compra</h4>
      <form id="form-compra-stock">
        <div class="admin-form-grid">
          <div class="admin-form-group">
            <label>Libro *</label>
            <select name="id_libro" id="cs-libro" class="form-control" required>
              <option value="">— Seleccionar libro —</option>
              <?php foreach ($libros as $l): ?>
              <option value="<?= $l['id_libro'] ?>"><?= htmlspecialchars($l['titulo']) ?> (Stock: <?= $l['stock'] ?>)</option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="admin-form-group">
            <label>Cantidad *</label>
            <input type="number" name="cantidad" id="cs-cantidad" class="form-control" min="1" value="1" required>
          </div>
          <div class="admin-form-group">
            <label>Precio Costo (por unidad)</label>
            <input type="number" name="precio_costo" id="cs-precio" class="form-control" min="0" step="0.01" placeholder="0.00">
          </div>
          <div class="admin-form-group">
            <label>Proveedor</label>
            <input type="text" name="proveedor" class="form-control" placeholder="Nombre del proveedor" maxlength="200">
          </div>
          <div class="admin-form-group full">
            <label>Notas</label>
            <input type="text" name="notas" class="form-control" placeholder="Notas opcionales…" maxlength="500">
          </div>
        </div>
        <button type="submit" class="admin-btn admin-btn--success" id="btn-guardar-stock">
          <i class="fas fa-save"></i> Registrar Compra
        </button>
      </form>
    </div>

    <!-- Historial -->
    <h4 style="color:var(--text-muted);font-size:.85rem;margin-bottom:.75rem;">Historial de Compras</h4>
    <div class="admin-table-wrap">
      <table class="admin-table">
        <thead>
          <tr>
            <th>#</th><th>Libro</th><th>Cantidad</th><th>Precio Costo</th><th>Total</th><th>Proveedor</th><th>Admin</th><th>Fecha</th>
          </tr>
        </thead>
        <tbody id="tbody-stock">
          <tr><td colspan="8"><div class="admin-spinner"><i class="fas fa-spinner"></i></div></td></tr>
        </tbody>
      </table>
    </div>
  </div>
  <?php endif; ?>

  <!-- ── TAB DEVOLUCIONES ─────────────────────────────────────── -->
  <div class="admin-tab-content <?= $isAdmin ? '' : 'active' ?>" id="tab-devoluciones">
    <div class="admin-section-header">
      <h3 class="admin-section-title"><i class="fas fa-undo"></i> Gestión de Devoluciones</h3>
    </div>

    <!-- Formulario -->
    <div class="admin-form">
      <h4 style="color:var(--primary);font-size:.85rem;margin:0 0 1rem;"><i class="fas fa-plus"></i> Registrar Devolución</h4>
      <form id="form-devolucion">
        <div class="admin-form-grid">
          <div class="admin-form-group">
            <label>Libro *</label>
            <select name="id_libro" id="dev-libro" class="form-control" required>
              <option value="">— Seleccionar libro —</option>
              <?php foreach ($libros as $l): ?>
              <option value="<?= $l['id_libro'] ?>" data-titulo="<?= htmlspecialchars($l['titulo']) ?>">
                <?= htmlspecialchars($l['titulo']) ?>
              </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="admin-form-group">
            <label>Cantidad *</label>
            <input type="number" name="cantidad" class="form-control" min="1" value="1" required>
          </div>
          <div class="admin-form-group">
            <label>ID Venta (opcional)</label>
            <input type="number" name="id_venta" class="form-control" min="1" placeholder="Número de venta">
          </div>
          <div class="admin-form-group">
            <label>ID Cliente (opcional)</label>
            <input type="number" name="id_usuario" class="form-control" min="1" placeholder="ID del cliente">
          </div>
          <div class="admin-form-group full">
            <label>Motivo</label>
            <input type="text" name="motivo" class="form-control" placeholder="Motivo de la devolución…" maxlength="500">
          </div>
        </div>
        <input type="hidden" name="titulo" id="dev-titulo">
        <button type="submit" class="admin-btn admin-btn--warning" id="btn-guardar-devolucion">
          <i class="fas fa-save"></i> Registrar Devolución
        </button>
      </form>
    </div>

    <!-- Lista -->
    <h4 style="color:var(--text-muted);font-size:.85rem;margin-bottom:.75rem;">Devoluciones Registradas</h4>
    <div class="admin-table-wrap">
      <table class="admin-table">
        <thead>
          <tr>
            <th>#</th><th>Libro</th><th>Cant.</th><th>Cliente</th><th>Motivo</th><th>Estado</th><th>Fecha</th><th>Acciones</th>
          </tr>
        </thead>
        <tbody id="tbody-devoluciones">
          <tr><td colspan="8"><div class="admin-spinner"><i class="fas fa-spinner"></i></div></td></tr>
        </tbody>
      </table>
    </div>
  </div>

  <!-- ── TAB DESCUENTOS ───────────────────────────────────────── -->
  <div class="admin-tab-content" id="tab-descuentos">
    <div class="admin-section-header">
      <h3 class="admin-section-title"><i class="fas fa-tag"></i> Cupones de Descuento</h3>
    </div>

    <!-- Formulario -->
    <div class="admin-form">
      <h4 style="color:var(--primary);font-size:.85rem;margin:0 0 1rem;"><i class="fas fa-plus"></i> Crear Cupón</h4>
      <form id="form-descuento">
        <div class="admin-form-grid">
          <div class="admin-form-group">
            <label>Código *</label>
            <input type="text" name="codigo" class="form-control" placeholder="Ej. VERANO25" maxlength="50" required
                   style="text-transform:uppercase;">
          </div>
          <div class="admin-form-group">
            <label>Descuento % *</label>
            <input type="number" name="porcentaje" class="form-control" min="1" max="100" step="0.01" placeholder="10.00" required>
          </div>
          <div class="admin-form-group">
            <label>Máx. usos (0 = ilimitado)</label>
            <input type="number" name="usos_max" class="form-control" min="0" value="0">
          </div>
          <div class="admin-form-group">
            <label>Válido desde</label>
            <input type="date" name="fecha_inicio" class="form-control">
          </div>
          <div class="admin-form-group">
            <label>Válido hasta</label>
            <input type="date" name="fecha_fin" class="form-control">
          </div>
        </div>
        <button type="submit" class="admin-btn admin-btn--success" id="btn-guardar-descuento">
          <i class="fas fa-save"></i> Crear Cupón
        </button>
      </form>
    </div>

    <!-- Lista -->
    <h4 style="color:var(--text-muted);font-size:.85rem;margin-bottom:.75rem;">Cupones Existentes</h4>
    <div class="admin-table-wrap">
      <table class="admin-table">
        <thead>
          <tr>
            <th>Código</th><th>Descuento</th><th>Usos</th><th>Válido hasta</th><th>Estado</th><th>Acciones</th>
          </tr>
        </thead>
        <tbody id="tbody-descuentos">
          <tr><td colspan="6"><div class="admin-spinner"><i class="fas fa-spinner"></i></div></td></tr>
        </tbody>
      </table>
    </div>
  </div>

</div><!-- /main-container -->

<!-- ── MODAL USUARIO ───────────────────────────────────────── -->
<div class="modal-overlay" id="modal-usuario">
  <div class="modal">
    <div class="modal-header">
      <h3 class="modal-title" id="modal-usuario-title">Nuevo Usuario</h3>
      <button class="modal-close" id="btn-cerrar-usuario"><i class="fas fa-times"></i></button>
    </div>
    <div class="modal-body">
      <form id="form-usuario">
        <input type="hidden" id="usuario-id" name="id_usuario" value="0">
        
        <div class="auth-row" style="margin-bottom:1rem;">
          <div class="auth-field">
            <label>Nombre *</label>
            <input type="text" id="usuario-nombre" name="nombre" class="auth-input" required>
          </div>
          <div class="auth-field">
            <label>Apellido *</label>
            <input type="text" id="usuario-apellido" name="apellido" class="auth-input" required>
          </div>
        </div>

        <div class="auth-field">
          <label>Email *</label>
          <input type="email" id="usuario-email" name="email" class="auth-input" required>
        </div>

        <div class="auth-field" id="grupo-password">
          <label>Contraseña <span id="pwd-req"></span></label>
          <input type="password" id="usuario-password" name="password" class="auth-input">
        </div>

        <div class="auth-field">
          <label>Rol *</label>
          <select id="usuario-rol" name="rol" class="auth-input" required style="background: var(--bg-card) !important; color: var(--text);">
            <option value="cliente">Cliente</option>
            <option value="vendedor">Vendedor</option>
            <option value="admin">Administrador</option>
          </select>
        </div>

        <button type="submit" class="auth-btn auth-btn--success" id="btn-guardar-usuario" style="margin-top:1.5rem;">
          <i class="fas fa-save"></i> Guardar Usuario
        </button>
      </form>
    </div>
  </div>
</div>


<script>
  var APP = {
    baseUrl: '<?= BASE_URL ?>',
    isAdmin: <?= $isAdmin ? 'true' : 'false' ?>,
    categorias: [],
    editoriales: []
  };
</script>
<script src="<?= BASE_URL ?>/view/js/admin.js?v=<?= APP_VERSION ?>"></script>

<?php include __DIR__ . '/../footer.php'; ?>
