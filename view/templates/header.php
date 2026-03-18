<?php
// ============================================================
//  view/templates/header.php – Plateilla de cabecera (con autenticación)
// ============================================================
$sesionUser = getUsuarioSesion();
$esAdmin    = tieneRol(['admin']);
$esStaff    = tieneRol(['admin', 'vendedor']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Sistema de control y administración de inventario de librería">
  <title><?= APP_NAME ?></title>

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <!-- Estilos (separados por componente) -->
  <link rel="stylesheet" href="<?= BASE_URL ?>/view/css/base.css?v=<?= APP_VERSION ?>">
  <link rel="stylesheet" href="<?= BASE_URL ?>/view/css/navbar.css?v=<?= APP_VERSION ?>">
  <link rel="stylesheet" href="<?= BASE_URL ?>/view/css/layout.css?v=<?= APP_VERSION ?>">
  <link rel="stylesheet" href="<?= BASE_URL ?>/view/css/buttons.css?v=<?= APP_VERSION ?>">
  <link rel="stylesheet" href="<?= BASE_URL ?>/view/css/table.css?v=<?= APP_VERSION ?>">
  <link rel="stylesheet" href="<?= BASE_URL ?>/view/css/forms.css?v=<?= APP_VERSION ?>">
  <link rel="stylesheet" href="<?= BASE_URL ?>/view/css/modals.css?v=<?= APP_VERSION ?>">
  <link rel="stylesheet" href="<?= BASE_URL ?>/view/css/modal-detalle.css?v=<?= APP_VERSION ?>">
  <link rel="stylesheet" href="<?= BASE_URL ?>/view/css/toasts.css?v=<?= APP_VERSION ?>">
  <link rel="stylesheet" href="<?= BASE_URL ?>/view/css/carrito.css?v=<?= APP_VERSION ?>">
  <link rel="stylesheet" href="<?= BASE_URL ?>/view/css/ventas-panel.css?v=<?= APP_VERSION ?>">
  <link rel="stylesheet" href="<?= BASE_URL ?>/view/css/admin.css?v=<?= APP_VERSION ?>">

  <!-- jQuery & Font Awesome -->
  <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

<!-- ── Navbar ─────────────────────────────────────────────── -->
<nav class="navbar">
  <div class="navbar__brand">
    <div class="brand-icon">📚</div>
    <a href="<?= BASE_URL ?>/" style="color:inherit;text-decoration:none;"><?= APP_NAME ?></a>
  </div>
  <div class="navbar__right">
    <div class="navbar__stats" id="navbar-stats">
      <div class="stat-pill">
        📖 Total libros: <span id="total-libros">…</span>
      </div>
    </div>

    <!-- Botón Estadísticas de Ventas -->
    <button class="nav-cart-btn" id="btn-abrir-ventas" title="Estadísticas de ventas" type="button">
      <i class="fas fa-chart-bar"></i>
    </button>

    <!-- Botón Carrito -->
    <button class="nav-cart-btn" title="Ver carrito" id="btn-abrir-carrito" type="button">
      <i class="fas fa-shopping-cart"></i>
      <span class="cart-badge hidden" id="cart-count">0</span>
    </button>

    <?php if ($esAdmin): ?>
    <!-- Botón Panel Admin (solo admin) -->
    <a href="<?= BASE_URL ?>/?controller=admin" class="nav-cart-btn" title="Panel de administración"
       style="display:flex;align-items:center;justify-content:center;text-decoration:none;">
      <i class="fas fa-cogs"></i>
    </a>
    <?php endif; ?>

    <?php if ($sesionUser): ?>
    <!-- Usuario autenticado -->
    <div class="navbar__user-menu" id="navbar-user-menu">
      <button class="nav-cart-btn" id="btn-user-menu" type="button" title="Menú de usuario">
        <i class="fa-solid fa-user-circle" style="color: #64748b; font-size: 1.1rem;"></i>
      </button>
      <div class="navbar__dropdown" id="user-dropdown">
        <div class="navbar__dropdown-header">
          <strong><?= htmlspecialchars($sesionUser['nombre'] . ' ' . $sesionUser['apellido']) ?></strong>
          <small><?= htmlspecialchars($sesionUser['email']) ?></small>
        </div>
        <hr class="navbar__dropdown-divider">
        <?php if ($esAdmin): ?>
        <a href="<?= BASE_URL ?>/?controller=admin" class="navbar__dropdown-item">
          <i class="fas fa-cogs"></i> Panel Admin
        </a>
        <?php endif; ?>
        <a href="<?= BASE_URL ?>/?controller=auth&action=logout" class="navbar__dropdown-item navbar__dropdown-item--danger">
          <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
        </a>
      </div>
    </div>

    <?php else: ?>
    <!-- No autenticado -->
    <a href="<?= BASE_URL ?>/?controller=auth&action=login" class="nav-login-btn" id="btn-login-nav">
      <i class="fas fa-sign-in-alt"></i> Iniciar Sesión
    </a>
    <?php endif; ?>

  </div>
</nav>

<!-- ── Contenedor de toasts ────────────────────────────────── -->
<div class="toast-container" id="toast-container"></div>
