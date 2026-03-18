<?php
// ============================================================
//  view/templates/carrito/carrito.php – Vista del carrito
// ============================================================
?>
<!-- Define APP para que carrito.js resuelva las rutas AJAX -->
<script>const APP = { baseUrl: '<?= BASE_URL ?>' };</script>

<main class="main-wrapper">

  <!-- Encabezado -->
  <div class="section-header">
    <h1 class="section-title">
      <i class="fas fa-shopping-cart" style="color:var(--primary);margin-right:.4rem"></i>
      Carrito de Compras
      <small>Revisa y gestiona los libros seleccionados</small>
    </h1>
    <a href="<?= BASE_URL ?>/" class="btn btn-secondary">
      <i class="fas fa-arrow-left"></i> Seguir comprando
    </a>
  </div>

  <!-- ── Estado: Vacío ──────────────────────────────────────── -->
  <div id="cart-empty-state" class="cart-empty-fullpage" style="display:none">
    <div class="cart-empty">
      <span class="cart-empty-icon">🛒</span>
      <h3>Tu carrito está vacío</h3>
      <p>No has agregado ningún libro todavía.</p>
      <a href="<?= BASE_URL ?>/" class="btn btn-primary">
        <i class="fas fa-book"></i> Ver catálogo
      </a>
    </div>
  </div>

  <!-- ── Estado: Con ítems ──────────────────────────────────── -->
  <div id="cart-content" class="cart-layout" style="display:none">

    <!-- Tabla de ítems -->
    <div id="cart-table-wrap" class="cart-table-wrap">
      <table class="cart-table">
        <thead>
          <tr>
            <th>Libro</th>
            <th>Precio unit.</th>
            <th>Cantidad</th>
            <th>Subtotal</th>
            <th></th>
          </tr>
        </thead>
        <tbody id="cart-items-body">
          <tr><td colspan="5"><div class="spinner"></div></td></tr>
        </tbody>
      </table>
    </div>

    <!-- Panel resumen -->
    <aside class="cart-summary" id="cart-summary-panel">
      <div class="cart-summary__header">
        <h3><i class="fas fa-receipt"></i> Resumen del pedido</h3>
        <p id="cart-items-count"></p>
      </div>
      <div class="cart-summary__body">
        <div class="summary-row">
          <span class="summary-row__label">Subtotal</span>
          <span class="summary-row__value" id="cart-subtotal-value">$0.00</span>
        </div>
        <div class="summary-row">
          <span class="summary-row__label">Envío</span>
          <span class="summary-row__value" style="color:var(--success)">Gratis</span>
        </div>
        <hr class="summary-divider">
        <div class="summary-total">
          <span class="summary-total__label">Total</span>
          <span class="summary-total__value" id="cart-total-value">$0.00</span>
        </div>
        <button class="btn-checkout" id="btn-checkout" type="button">
          <i class="fas fa-lock"></i> Proceder al pago
        </button>
        <button class="btn-vaciar" id="btn-vaciar-carrito" type="button">
          <i class="fas fa-trash"></i> Vaciar carrito
        </button>
      </div>
    </aside>

  </div><!-- /.cart-layout -->

  <!-- ── Estado: Cargando (spinner inicial) ────────────────── -->
  <div id="cart-loading" style="text-align:center;padding:4rem">
    <div class="spinner"></div>
  </div>

</main>

<!-- ── Modal de confirmación de venta ─────────────────────── -->
<div class="modal-overlay" id="modal-venta-ok">
  <div class="modal" style="max-width:460px;padding:0;overflow:hidden">

    <!-- Cabecera de celebración -->
    <div class="venta-ok-header">
      <div class="venta-ok-icon">🎉</div>
      <h2>¡Compra realizada!</h2>
      <p>Tu pedido fue registrado exitosamente</p>
    </div>

    <!-- Cuerpo con datos del folio -->
    <div class="venta-ok-body">
      <div class="venta-ok-folio">
        <div class="venta-ok-folio__row">
          <span class="venta-ok-folio__label">Folio</span>
          <span class="venta-ok-folio__value" id="modal-venta-id">#0000</span>
        </div>
        <div class="venta-ok-folio__row">
          <span class="venta-ok-folio__label">Total pagado</span>
          <span class="venta-ok-folio__value success" id="modal-venta-total">$0.00</span>
        </div>
        <div class="venta-ok-folio__row">
          <span class="venta-ok-folio__label">Estado</span>
          <span class="venta-ok-folio__value">
            <span class="badge badge-success"><i class="fas fa-check-circle"></i> Completada</span>
          </span>
        </div>
      </div>

      <div class="venta-ok-actions">
        <a href="<?= BASE_URL ?>/" class="btn btn-primary" style="flex:1;justify-content:center">
          <i class="fas fa-book"></i> Seguir comprando
        </a>
        <button class="btn btn-secondary" id="btn-ver-estadisticas" style="flex:1;justify-content:center" type="button">
          <i class="fas fa-chart-bar"></i> Ver estadísticas
        </button>
      </div>
    </div>

  </div>
</div>

<script>
(function () {
    var CART_URL = APP.baseUrl + '/ajax/carrito.php';

    // Botón: Proceder al pago → POST finalizar
    $(document).on('click', '#btn-checkout', function () {
        var $btn = $(this);
        $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Procesando…');

        $.post(CART_URL, { action: 'finalizar' }, function (resp) {
            if (resp.success) {
                if (typeof Carrito !== 'undefined') Carrito._actualizarBadge(0);

                // Poblar datos del folio
                $('#modal-venta-id').text('#' + String(resp.id_venta).padStart(4, '0'));
                $('#modal-venta-total').text('$' + parseFloat(resp.total).toFixed(2));

                // Mostrar modal usando clase .active (sistema unificado)
                $('#modal-venta-ok').addClass('active');
                $('body').css('overflow', 'hidden');

                // Ocultar carrito
                $('#cart-content').hide();
                $('#cart-empty-state').hide();
                $('#cart-loading').hide();
            } else {
                if (typeof Carrito !== 'undefined') {
                    Carrito._toast(resp.message || 'Error al procesar la compra', 'error');
                } else {
                    alert(resp.message || 'Error al procesar la compra');
                }
                $btn.prop('disabled', false).html('<i class="fas fa-lock"></i> Proceder al pago');
            }
        }, 'json').fail(function () {
            $btn.prop('disabled', false).html('<i class="fas fa-lock"></i> Proceder al pago');
            if (typeof Carrito !== 'undefined') Carrito._toast('Error de conexión', 'error');
        });
    });

    // Botón Ver estadísticas desde modal de venta
    $(document).on('click', '#btn-ver-estadisticas', function () {
        $('#modal-venta-ok').removeClass('active');
        $('body').css('overflow', '');
        if (typeof abrirPanelVentas === 'function') abrirPanelVentas();
    });

    // Cerrar modal al hacer click en el overlay
    $('#modal-venta-ok').on('click', function (e) {
        if ($(e.target).is('#modal-venta-ok')) {
            $(this).removeClass('active');
            $('body').css('overflow', '');
        }
    });
}());
</script>
