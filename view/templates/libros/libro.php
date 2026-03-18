<?php
// ============================================================
//  view/templates/libros/index.php – Vista principal de libros
// ============================================================
$esStaff = tieneRol(['admin', 'vendedor']);
$isAdmin = tieneRol(['admin']);
?>
<main class="main-wrapper">

  <!-- Encabezado -->
  <div class="section-header">
    <h1 class="section-title">
      Catálogo de Libros
      <small>Gestión de inventario de libros</small>
    </h1>
    <?php if ($isAdmin): ?>
    <button class="btn btn-primary" id="btn-nuevo-libro">
      <i class="fas fa-plus"></i> Nuevo Libro
    </button>
    <?php endif; ?>
  </div>

  <!-- Toolbar de búsqueda y filtros -->
  <div class="toolbar">
    <div class="search-box">
      <span class="search-icon"><i class="fas fa-search"></i></span>
      <input type="text" id="busqueda" placeholder="Buscar por título, autor, ISBN, categoría, editorial…" autocomplete="off">
      <button class="search-clear" id="btn-limpiar-busqueda" title="Limpiar búsqueda" style="display:none">
        <i class="fas fa-times"></i>
      </button>
    </div>

    <!-- Filtros -->
    <div class="toolbar-divider"></div>
    <div class="filtros-group">
      <select id="filtro-categoria" class="filtro-select" title="Filtrar por categoría">
        <option value="0">📂 Todas las categorías</option>
        <?php foreach ($categorias as $cat): ?>
          <option value="<?= $cat['id_categoria'] ?>"><?= htmlspecialchars($cat['nombre']) ?></option>
        <?php endforeach; ?>
      </select>
      <select id="filtro-editorial" class=" filtro-select" title="Filtrar por editorial">
        <option value="0">🏢 Todas las editoriales</option>
        <?php foreach ($editoriales as $ed): ?>
          <option value="<?= $ed['id_editorial'] ?>"><?= htmlspecialchars($ed['nombre']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <span class="resultado-count" id="resultado-count"></span>
  </div>

  <?php if ($isAdmin): ?>
  <!-- Tabla de libros (Vista Administrador) -->
  <div class="card">
    <div class="table-wrapper">
      <table id="tabla-libros">
        <thead>
          <tr>
            <th class="sortable" data-col="titulo">
              Libro <span class="sort-icon">⇅</span>
            </th>
            <th class="sortable" data-col="isbn">
              ISBN <span class="sort-icon">⇅</span>
            </th>
            <th class="sortable" data-col="categoria">
              Categoría <span class="sort-icon">⇅</span>
            </th>
            <th class="sortable" data-col="editorial">
              Editorial <span class="sort-icon">⇅</span>
            </th>
            <th class="sortable" data-col="anio">
              Año <span class="sort-icon">⇅</span>
            </th>
            <th class="sortable" data-col="precio">
              Precio <span class="sort-icon">⇅</span>
            </th>
            <th class="sortable" data-col="stock">
              Stock <span class="sort-icon">⇅</span>
            </th>
            <th class="sortable" data-col="estado">
              Estado <span class="sort-icon">⇅</span>
            </th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody id="tabla-libros-body">
          <!-- Las filas se renderizan via jQuery AJAX -->
          <tr>
            <td colspan="9">
              <div class="spinner"></div>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
  <?php else: ?>
  <!-- Grid de libros (Vista Vendedor/Cliente) -->
  <div class="books-grid" id="grid-libros">
    <!-- Las tarjetas se renderizan via jQuery AJAX -->
    <div style="grid-column: 1 / -1; display: flex; justify-content: center; padding: 3rem;">
        <div class="spinner"></div>
    </div>
  </div>
  <?php endif; ?>

</main>

<!-- ── Modal: Formulario de libro ──────────────────────────── -->
<?php include __DIR__ . '/agregarLibro.php'; ?>

<!-- ── Modal: Detalle de libro ────────────────────────────── -->
<?php include __DIR__ . '/verLibro.php'; ?>

<!-- Datos del controlador para JS -->
<script>
  const APP = {
    baseUrl:     '<?= BASE_URL ?>',
    categorias:  <?= json_encode($categorias)  ?>,
    editoriales: <?= json_encode($editoriales) ?>,
    esStaff:     <?= tieneRol(['admin','vendedor']) ? 'true' : 'false' ?>,
    isAdmin:     <?= isset($isAdmin) && $isAdmin ? 'true' : 'false' ?>
  };
</script>
