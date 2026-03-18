<?php
// ============================================================
//  view/templates/libros/form.php – Modal de crear / editar
// ============================================================
?>
<div class="modal-overlay" id="modal-libro">
  <div class="modal" role="dialog" aria-modal="true" aria-labelledby="modal-titulo">

    <!-- Header -->
    <div class="modal-header">
      <h2 class="modal-title" id="modal-titulo">Nuevo Libro</h2>
      <button class="modal-close" id="modal-cerrar" aria-label="Cerrar">&times;</button>
    </div>

    <!-- Body -->
    <div class="modal-body">
      <form id="form-libro" novalidate>
        <input type="hidden" id="f-id" name="id">
        <input type="hidden" id="f-mode" name="action" value="crear">

        <div class="form-grid">

          <!-- Título -->
          <div class="form-group full">
            <label for="f-titulo">Título <span style="color:var(--danger)">*</span></label>
            <input type="text" id="f-titulo" name="titulo" class="form-control"
                   placeholder="Título del libro" required maxlength="255">
          </div>

          <!-- Autor -->
          <div class="form-group">
            <label for="f-autor">Autor <span style="color:var(--danger)">*</span></label>
            <input type="text" id="f-autor" name="autor" class="form-control"
                   placeholder="Nombre del autor" required maxlength="255">
          </div>

          <!-- ISBN -->
          <div class="form-group">
            <label for="f-isbn">ISBN</label>
            <input type="text" id="f-isbn" name="isbn" class="form-control"
                   placeholder="978-XXXXXXXXXXX" maxlength="20">
          </div>

          <!-- Categoría -->
          <div class="form-group">
            <label for="f-categoria">Categoría</label>
            <div class="input-with-add">
              <select id="f-categoria" name="id_categoria" class="form-control">
                <option value="">— Sin categoría —</option>
              </select>
              <button type="button" class="btn-add-quick" id="btn-nueva-categoria"
                      title="Registrar nueva categoría">
                <i class="fas fa-plus"></i>
              </button>
            </div>
          </div>

          <!-- Editorial -->
          <div class="form-group">
            <label for="f-editorial">Editorial</label>
            <div class="input-with-add">
              <select id="f-editorial" name="id_editorial" class="form-control">
                <option value="">— Sin editorial —</option>
              </select>
              <button type="button" class="btn-add-quick" id="btn-nueva-editorial"
                      title="Registrar nueva editorial">
                <i class="fas fa-plus"></i>
              </button>
            </div>
          </div>

          <!-- Año de publicación -->
          <div class="form-group">
            <label for="f-anio">Año de publicación</label>
            <input type="number" id="f-anio" name="anio_pub" class="form-control"
                   placeholder="Ej. 2024" min="1000" max="<?= date('Y') ?>">
          </div>

          <!-- Precio -->
          <div class="form-group">
            <label for="f-precio">Precio ($)</label>
            <input type="number" id="f-precio" name="precio" class="form-control"
                   placeholder="0.00" min="0" step="0.01">
          </div>

          <!-- Stock -->
          <div class="form-group">
            <label for="f-stock">Stock</label>
            <input type="number" id="f-stock" name="stock" class="form-control"
                   placeholder="0" min="0">
          </div>

          <!-- Estado -->
          <div class="form-group">
            <label for="f-estado">Estado</label>
            <select id="f-estado" name="estado" class="form-control">
              <option value="1">✅ Activo</option>
              <option value="0">❌ Inactivo</option>
            </select>
          </div>

          <!-- Imagen (URL) -->
          <div class="form-group full">
            <label for="f-imagen">URL de imagen (portada)</label>
            <input type="url" id="f-imagen" name="imagen" class="form-control"
                   placeholder="https://…/portada.jpg">
          </div>

          <!-- Descripción -->
          <div class="form-group full">
            <label for="f-descripcion">Descripción</label>
            <textarea id="f-descripcion" name="descripcion" class="form-control"
                      placeholder="Sinopsis o descripción del libro…" rows="3"></textarea>
          </div>

        </div><!-- /form-grid -->
      </form>
    </div>

    <!-- Footer -->
    <div class="modal-footer">
      <button type="button" class="btn btn-secondary" id="btn-cancelar">Cancelar</button>
      <button type="submit" form="form-libro" class="btn btn-success" id="btn-guardar">
        <i class="fas fa-save"></i> Guardar
      </button>
    </div>

  </div>
</div>

<!-- ── Mini-modal: Nueva Categoría ─────────────────────────── -->
<div class="modal-overlay mini-modal-overlay" id="modal-nueva-categoria">
  <div class="modal mini-modal" role="dialog" aria-modal="true" aria-labelledby="mini-cat-titulo">
    <div class="modal-header">
      <h2 class="modal-title" id="mini-cat-titulo">
        <i class="fas fa-folder-plus"></i> Nueva Categoría
      </h2>
      <button class="modal-close" id="mini-cat-cerrar" aria-label="Cerrar">&times;</button>
    </div>
    <div class="modal-body">
      <form id="form-nueva-categoria" novalidate>
        <div class="form-group">
          <label for="nc-nombre">Nombre <span style="color:var(--danger)">*</span></label>
          <input type="text" id="nc-nombre" name="nombre" class="form-control"
                 placeholder="Ej. Ciencia Ficción" maxlength="100" required>
        </div>
        <div class="form-group">
          <label for="nc-descripcion">Descripción</label>
          <textarea id="nc-descripcion" name="descripcion" class="form-control"
                    placeholder="Descripción breve…" rows="2"></textarea>
        </div>
      </form>
    </div>
    <div class="modal-footer">
      <button type="button" class="btn btn-secondary" id="mini-cat-cancelar">Cancelar</button>
      <button type="submit" form="form-nueva-categoria" class="btn btn-success" id="btn-guardar-categoria">
        <i class="fas fa-save"></i> Guardar Categoría
      </button>
    </div>
  </div>
</div>

<!-- ── Mini-modal: Nueva Editorial ─────────────────────────── -->
<div class="modal-overlay mini-modal-overlay" id="modal-nueva-editorial">
  <div class="modal mini-modal" role="dialog" aria-modal="true" aria-labelledby="mini-ed-titulo">
    <div class="modal-header">
      <h2 class="modal-title" id="mini-ed-titulo">
        <i class="fas fa-building"></i> Nueva Editorial
      </h2>
      <button class="modal-close" id="mini-ed-cerrar" aria-label="Cerrar">&times;</button>
    </div>
    <div class="modal-body">
      <form id="form-nueva-editorial" novalidate>
        <div class="form-group">
          <label for="ne-nombre">Nombre <span style="color:var(--danger)">*</span></label>
          <input type="text" id="ne-nombre" name="nombre" class="form-control"
                 placeholder="Ej. Planeta" maxlength="100" required>
        </div>
        <div class="form-group">
          <label for="ne-pais">País</label>
          <input type="text" id="ne-pais" name="pais" class="form-control"
                 placeholder="Ej. México" maxlength="100">
        </div>
      </form>
    </div>
    <div class="modal-footer">
      <button type="button" class="btn btn-secondary" id="mini-ed-cancelar">Cancelar</button>
      <button type="submit" form="form-nueva-editorial" class="btn btn-success" id="btn-guardar-editorial">
        <i class="fas fa-save"></i> Guardar Editorial
      </button>
    </div>
  </div>
</div>
