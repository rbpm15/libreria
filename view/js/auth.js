/* ============================================================
   auth.js – Login, Registro y Logout
   jQuery 3.7 · AJAX
   ============================================================ */

$(function () {
    'use strict';

    var USERS_URL = APP.baseUrl + '/ajax/usuarios.php';

    // ── Theme Toggle ─────────────────────────────────────────────
    var $body = $('body');
    var $themeIcon = $('#btn-theme-toggle i');

    if (localStorage.getItem('auth_theme') === 'dark') {
        $body.addClass('dark-theme');
        $themeIcon.removeClass('fa-moon').addClass('fa-sun');
    }

    $('#btn-theme-toggle').on('click', function () {
        $body.toggleClass('dark-theme');
        var isDark = $body.hasClass('dark-theme');
        localStorage.setItem('auth_theme', isDark ? 'dark' : 'light');
        $themeIcon.toggleClass('fa-moon', !isDark).toggleClass('fa-sun', isDark);
    });

    // ── Toggle password visibility ───────────────────────────────
    $(document).on('click', '.auth-toggle-pass', function () {
        var targetId = $(this).data('target');
        var input = $('#' + targetId);
        var isPass = input.attr('type') === 'password';
        input.attr('type', isPass ? 'text' : 'password');
        $(this).find('i').toggleClass('fa-eye fa-eye-slash');
    });

    // ── LOGIN ────────────────────────────────────────────────────
    $('#form-login').on('submit', function (e) {
        e.preventDefault();

        var email = $('#login-email').val().trim();
        var password = $('#login-password').val();
        var $err = $('#login-error');

        $err.addClass('hidden').text('');

        if (!email || !password) {
            $err.text('Por favor, completa todos los campos.').removeClass('hidden');
            return;
        }

        var $btn = $('#btn-login');
        $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Entrando…');

        $.post(USERS_URL, {
            action: 'autenticar',
            email: email,
            password: password
        }, function (resp) {
            if (resp.success) {
                // Redirigir según el rol
                var rol = resp.data.rol;
                if (rol === 'admin') {
                    window.location.href = APP.baseUrl + '/?controller=admin';
                } else {
                    window.location.href = APP.baseUrl + '/';
                }
            } else {
                $err.text(resp.message || 'Credenciales incorrectas').removeClass('hidden');
                $btn.prop('disabled', false).html('<i class="fas fa-sign-in-alt"></i> Iniciar Sesión');
            }
        }, 'json').fail(function (jqXHR) {
            var msg = 'Error de conexión. Intenta de nuevo.';
            if (jqXHR.responseJSON && jqXHR.responseJSON.message) {
                msg = jqXHR.responseJSON.message;
            }
            $err.text(msg).removeClass('hidden');
            $btn.prop('disabled', false).html('<i class="fas fa-sign-in-alt"></i> Iniciar Sesión');
        });
    });
});
