<?php
// ============================================================
//  footer.php – Plantilla de pie de página
// ============================================================
?>

<!-- ── Panel de Estadísticas de Ventas (drawer lateral) ─────── -->
<div class="ventas-panel-overlay" id="ventas-panel-overlay"></div>
<aside class="ventas-panel" id="ventas-panel" aria-label="Estadísticas de ventas">

  <div class="ventas-panel__head">
    <div class="ventas-panel__title">
      <i class="fas fa-chart-bar"></i> Estadísticas de Ventas
    </div>
    <button class="ventas-panel__close" id="btn-cerrar-ventas" title="Cerrar" type="button">
      <i class="fas fa-times"></i>
    </button>
  </div>

  <div class="ventas-panel__body" id="ventas-panel-body">
    <div class="ventas-panel__loading">
      <div class="spinner"></div>
      <p>Cargando estadísticas…</p>
    </div>
  </div>

</aside>

<!-- ── Panel del Carrito (drawer lateral) ───────────────────── -->
<div class="ventas-panel-overlay" id="carrito-panel-overlay"></div>
<aside class="ventas-panel carrito-panel" id="carrito-panel" aria-label="Carrito de compras">

  <div class="ventas-panel__head carrito-panel__head">
    <div class="ventas-panel__title">
      <i class="fas fa-shopping-cart"></i> Mi Carrito
    </div>
    <button class="ventas-panel__close" id="btn-cerrar-carrito-panel" title="Cerrar" type="button">
      <i class="fas fa-times"></i>
    </button>
  </div>

  <div class="ventas-panel__body" id="carrito-panel-body">
    <div class="ventas-panel__loading">
      <div class="spinner"></div>
      <p>Cargando carrito…</p>
    </div>
  </div>

  <div class="carrito-panel__footer" id="carrito-panel-footer" style="display:none">

    <!-- Código de descuento -->
    <div style="padding:.5rem 0;border-bottom:1px solid rgba(189, 185, 185, 0.07);margin-bottom:.75rem;">
      <div style="font-size:.75rem;color:rgba(255,255,255,.5);margin-bottom:.4rem;"><i class="fas fa-tag"></i> Cupón de descuento</div>
      <div style="display:flex;gap:.4rem;">
        <input type="text" id="input-cupon" placeholder="Código" maxlength="50"
          style="flex:1;padding-left:.7rem;background:rgba(255,255,255,.06);border:1px solid rgba(189, 189, 189, 0.1);border-radius:8px;font-family:'Poppins',sans-serif;font-size:.8rem;">
        <button type="button" id="btn-aplicar-cupon"
          style="padding:.45rem .8rem;background:linear-gradient(135deg,#8b5cf6,#6d28d9);border:none;border-radius:8px;color:#fff;font-size:.78rem;cursor:pointer;white-space:nowrap;">
          <i class="fas fa-tag"></i> Aplicar
        </button>
        <button type="button" id="btn-quitar-cupon"
          style="padding:.45rem .6rem;background:rgba(239,68,68,.15);border:1px solid rgba(239,68,68,.25);border-radius:8px;color:#f87171;font-size:.78rem;cursor:pointer;" title="Quitar cupón">
          <i class="fas fa-times"></i>
        </button>
      </div>
      <div id="cupon-info" style="display:none;font-size:.75rem;color:#6ee7b7;margin-top:.3rem;"></div>
    </div>

    <div class="carrito-panel__total-row">
      <span class="carrito-panel__total-label">Total</span>
      <span class="carrito-panel__total-value" id="cp-total">$0.00</span>
    </div>
    <a href="<?= BASE_URL ?>/?controller=carrito" class="btn btn-primary carrito-panel__pay-btn" id="cp-btn-pagar">
      <i class="fas fa-credit-card"></i> Ir a pagar
    </a>
    <button class="btn btn-secondary carrito-panel__clear-btn" id="cp-btn-vaciar" type="button">
      <i class="fas fa-trash-alt"></i> Vaciar carrito
    </button>
  </div>

</aside>

<!-- ── Scripts ─────────────────────────────────────────────── -->
<script src="<?= BASE_URL ?>/view/js/app.js"></script>
<script src="<?= BASE_URL ?>/view/js/sort.js"></script>
<script src="<?= BASE_URL ?>/view/js/carrito.js"></script>
<script src="<?= BASE_URL ?>/view/js/ventas.js"></script>
</body>

<footer>
  <p>
    &copy; <?= date('Y') ?> <?= APP_NAME ?> &nbsp;·&nbsp; v<?= APP_VERSION ?>
    &nbsp;·&nbsp; Desarrollado con PHP, jQuery &amp; MySQL
  </p>
</footer>
</html>
