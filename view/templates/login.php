<?php
// ============================================================
//  view/templates/login.php – Página de Login / Registro
// ============================================================
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Iniciar Sesión – <?= APP_NAME ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <script src="https://code.jquery.com/jquery-3.7.1.min.js" crossorigin="anonymous"></script>
  <link rel="stylesheet" href="<?= BASE_URL ?>/view/css/base.css?v=<?= APP_VERSION ?>">
  <link rel="stylesheet" href="<?= BASE_URL ?>/view/css/auth.css?v=<?= APP_VERSION ?>">
  <script>
    var APP = { baseUrl: '<?= BASE_URL ?>' };
  </script>
</head>
<body class="auth-body">

<!-- Toggle Módulo -->
<div class="theme-toggle" style="position: absolute; top: 1.5rem; right: 1.5rem; z-index: 10;">
  <button type="button" id="btn-theme-toggle" class="auth-btn-icon" title="Cambiar tema de color" style="background: var(--auth-card-bg); border: 1px solid var(--auth-border); color: var(--auth-text-dark); width: 45px; height: 45px; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all 0.3s ease; backdrop-filter: blur(10px); font-size: 1.2rem; box-shadow: 0 4px 12px var(--auth-shadow);">
    <i class="fas fa-moon"></i>
  </button>
</div>

<div class="auth-bg">
  <div class="auth-bubble auth-bubble--1"></div>
  <div class="auth-bubble auth-bubble--2"></div>
  <div class="auth-bubble auth-bubble--3"></div>
</div>

<div class="auth-container">

  <!-- Brand -->
  <div class="auth-brand">
    <div class="auth-brand__icon">📚</div>
    <h1 class="auth-brand__name"><?= APP_NAME ?></h1>
    <p class="auth-brand__tagline">Tu mundo de libros te espera</p>
  </div>

  <!-- Card -->
  <div class="auth-card">

    <!-- ── PANEL LOGIN ──────────────────────────────── -->
    <div class="auth-panel active" id="panel-login">
      <form id="form-login" novalidate>

        <div class="auth-field">
          <label for="login-email"><i class="fas fa-envelope"></i> Correo electrónico</label>
          <input type="email" id="login-email" name="email" class="auth-input"
                 placeholder="tu@correo.com" autocomplete="email" required>
        </div>

        <div class="auth-field">
          <label for="login-password"><i class="fas fa-lock"></i> Contraseña</label>
          <div class="auth-input-group">
            <input type="password" id="login-password" name="password" class="auth-input"
                   placeholder="••••••••" autocomplete="current-password" required>
            <button type="button" class="auth-toggle-pass" data-target="login-password" title="Ver contraseña">
              <i class="fas fa-eye"></i>
            </button>
          </div>
        </div>

        <div class="auth-error hidden" id="login-error"></div>

        <button type="submit" class="auth-btn" id="btn-login">
          <i class="fas fa-sign-in-alt"></i> Iniciar Sesión
        </button>

        <p class="auth-hint">
          <i class="fas fa-info-circle"></i>
          Demo → <code>admin@libreria.com</code> / <code>Admin1234!</code>
        </p>

      </form>
    </div><!-- /panel-login -->

  </div><!-- /auth-card -->

  <a href="<?= BASE_URL ?>/" class="auth-back">
    <i class="fas fa-arrow-left"></i> Volver al catálogo
  </a>

</div><!-- /auth-container -->

<script src="<?= BASE_URL ?>/view/js/auth.js?v=<?= APP_VERSION ?>"></script>
</body>
</html>
