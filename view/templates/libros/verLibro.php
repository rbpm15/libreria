<?php
// ============================================================
//  view/templates/libros/verLibro.php – Modal vista detalle
// ============================================================
?>
<!-- ── Modal: Detalle de libro ──────────────────────────────── -->
<div class="modal-overlay" id="modal-ver-libro">
  <div class="modal modal-detalle" role="dialog" aria-modal="true" aria-labelledby="ver-libro-titulo">

    <!-- Header con gradiente -->
    <div class="modal-detalle__header">
      <div class="modal-detalle__cover-wrap" id="ver-cover-wrap">
        <div class="modal-detalle__cover-placeholder" id="ver-cover-placeholder">📖</div>
        <img id="ver-cover-img" src="" alt="" class="modal-detalle__cover-img" style="display:none"
             onerror="this.style.display='none';document.getElementById('ver-cover-placeholder').style.display='flex'">
      </div>
      <div class="modal-detalle__header-info">
        <div class="modal-detalle__badges" id="ver-badges"></div>
        <h2 class="modal-detalle__titulo" id="ver-libro-titulo">Cargando…</h2>
        <p class="modal-detalle__autor" id="ver-autor"></p>
        <div class="modal-detalle__meta-row" id="ver-meta-row"></div>
      </div>
      <button class="modal-close modal-detalle__close" id="ver-cerrar" aria-label="Cerrar">&#10005;</button>
    </div>

    <!-- Body -->
    <div class="modal-body modal-detalle__body">

      <!-- Stats pills -->
      <div class="modal-detalle__stats" id="ver-stats"></div>

      <!-- Descripción -->
      <div class="modal-detalle__section" id="ver-desc-section" style="display:none">
        <h3 class="modal-detalle__section-title">
          <i class="fas fa-align-left"></i> Descripción
        </h3>
        <p class="modal-detalle__desc" id="ver-descripcion"></p>
      </div>

      <!-- Detalles técnicos -->
      <div class="modal-detalle__section">
        <h3 class="modal-detalle__section-title">
          <i class="fas fa-info-circle"></i> Detalles
        </h3>
        <div class="modal-detalle__details-grid" id="ver-details-grid"></div>
      </div>

    </div>

    <!-- Footer -->
    <div class="modal-footer modal-detalle__footer">
      <button type="button" class="btn btn-secondary" id="ver-cancelar">
        <i class="fas fa-times"></i> Cerrar
      </button>
      <button type="button" class="btn btn-comprar" id="btn-comprar">
        <i class="fas fa-shopping-cart"></i>
        <span>Agregar al carrito</span>
      </button>
    </div>

  </div>
</div>
