/* ============================================================
   admin.js – Lógica del Panel de Administración
   jQuery 3.7 · AJAX
   ============================================================ */

$(function () {
    'use strict';

    // ── Configuración de Rutas ──────────────────────────────────
    var BASE = (APP.baseUrl || '').replace(/\/$/, ''); // Quitar slash final si existe
    var USERS_URL = BASE + '/index.php?controller=admin';
    var STOCK_URL = BASE + '/ajax/comprasStock.php';
    var DEV_URL = BASE + '/ajax/devoluciones.php';
    var DESC_URL = BASE + '/ajax/descuentos.php';

    console.log('Admin JS Loaded. USERS_URL:', USERS_URL);

    // ── Helper: escapeHtml ──────────────────────────────────────
    function esc(s) {
        if (!s && s !== 0) return '—';
        return String(s)
            .replace(/&/g, '&amp;').replace(/</g, '&lt;')
            .replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    }

    // ── Helper: format date ─────────────────────────────────────
    function fmtDate(iso) {
        if (!iso) return '—';
        return new Date(iso).toLocaleDateString('es-MX', { day: '2-digit', month: 'short', year: 'numeric' });
    }

    // ── Toast reutilizada (en admin no está app.js, así que la definimos aquí) ───
    function toast(msg, tipo) {
        tipo = tipo || 'success';
        var icons = { success: '✅', error: '❌', warning: '⚠️' };
        var el = $('<div class="toast ' + tipo + '">' + icons[tipo] + ' ' + esc(msg) + '</div>');
        $('#toast-container').append(el);
        setTimeout(function () { el.remove(); }, 3500);
    }

    // ============================================================
    //  NAVEGACIÓN TABS
    // ============================================================
    $(document).on('click', '.admin-tab', function () {
        var tab = $(this).data('tab');
        $('.admin-tab').removeClass('active');
        $('.admin-tab-content').removeClass('active');
        $(this).addClass('active');
        $('#tab-' + tab).addClass('active');
        // Cargar datos al activar la tab
        cargarTab(tab);
    });

    function cargarTab(tab) {
        switch (tab) {
            case 'usuarios': cargarUsuarios(); break;
            case 'stock': cargarStock(); break;
            case 'devoluciones': cargarDevoluciones(); break;
            case 'descuentos': cargarDescuentos(); break;
        }
    }

    // Cargar tab activa al inicio
    var tabInicial = $('.admin-tab.active').data('tab');
    if (tabInicial) cargarTab(tabInicial);

    // ============================================================
    //  USUARIOS
    // ============================================================
    function cargarUsuarios() {
        console.log('[Admin] cargarUsuarios() called');
        var $tbody = $('#tbody-usuarios');
        if (!$tbody.length) {
            console.error('[Admin] Error: #tbody-usuarios not found in DOM');
            return;
        }

        $tbody.html('<tr><td colspan="7"><div class="admin-spinner"><i class="fas fa-spinner"></i></div></td></tr>');

        $.get(USERS_URL + '&action=listarUsuarios', function (resp) {
            console.log('[Admin] success response from server:', resp);
            if (!resp.success) {
                toast(resp.message || 'Error al cargar usuarios', 'error');
                return;
            }
            renderUsuarios(resp.data);
        }, 'json').fail(function (jqXHR, textStatus, errorThrown) {
            console.error('[Admin] AJAX failed:', textStatus, errorThrown);
            toast('Error de conexión al cargar usuarios', 'error');
        });
    }

    function renderUsuarios(data) {
        var $tbody = $('#tbody-usuarios');
        console.log('[Admin] renderUsuarios() with ' + (data ? data.length : 0) + ' items');

        if (!data || !data.length) {
            $tbody.html('<tr><td colspan="7"><div class="admin-empty"><i class="fas fa-users"></i><p>No hay usuarios</p></div></td></tr>');
            return;
        }

        var html = '';
        data.forEach(function (u) {
            var rolBadge = '<span class="badge-' + u.rol + '">' + u.rol + '</span>';
            var actBadge = (u.activo == 1)
                ? '<span class="badge-activo">Activo</span>'
                : '<span class="badge-inactivo">Inactivo</span>';

            // Escapar JSON para el atributo data-user (usando comillas dobles y escapando comillas)
            var userData = JSON.stringify(u).replace(/"/g, '&quot;');

            html += '<tr>' +
                '<td>' + u.id_usuario + '</td>' +
                '<td>' + esc(u.nombre + ' ' + u.apellido) + '</td>' +
                '<td style="color:rgba(255,255,255,.6)">' + esc(u.email) + '</td>' +
                '<td>' + rolBadge + '</td>' +
                '<td>' + actBadge + '</td>' +
                '<td>' + fmtDate(u.created_at) + '</td>' +
                '<td>' +
                '<div style="display:flex;gap:.35rem;flex-wrap:wrap">' +
                '<button class="admin-btn admin-btn--primary btn-editar-usuario" \
                                 data-user="' + userData + '" \
                                 style="padding:.25rem .6rem;font-size:.75rem;" title="Editar">' +
                '<i class="fas fa-edit"></i>' +
                '</button>' +
                '<button class="admin-btn admin-btn--ghost btn-toggle-activo" data-id="' + u.id_usuario + '" style="padding:.25rem .6rem;font-size:.75rem;" title="Alternar Activo">' +
                (u.activo == 1 ? '<i class="fas fa-ban"></i>' : '<i class="fas fa-check"></i>') +
                '</button>' +
                '</div>' +
                '</td>' +
                '</tr>';
        });

        console.log('[Admin] Generated HTML length:', html.length);
        $tbody.html(html);
        console.log('[Admin] tbody-usuarios innerHTML set');
    }

    // Modal nuevo usuario
    $('#btn-nuevo-usuario').on('click', function () {
        $('#form-usuario')[0].reset();
        $('#usuario-id').val(0);
        $('#modal-usuario-title').text('Nuevo Usuario');
        $('#pwd-req').text('*');
        $('#usuario-password').prop('required', true);
        $('#modal-usuario').addClass('active');
    });

    $('#btn-cerrar-usuario').on('click', function () {
        $('#modal-usuario').removeClass('active');
    });

    $(document).on('click', '.btn-editar-usuario', function () {
        var u = $(this).data('user');
        $('#usuario-id').val(u.id_usuario);
        $('#usuario-nombre').val(u.nombre);
        $('#usuario-apellido').val(u.apellido);
        $('#usuario-email').val(u.email);
        $('#usuario-rol').val(u.rol);
        $('#usuario-password').val('').prop('required', false);
        $('#pwd-req').text('(Opcional)');
        $('#modal-usuario-title').text('Editar Usuario');
        $('#modal-usuario').addClass('active');
    });

    $('#form-usuario').on('submit', function (e) {
        e.preventDefault();
        var id = parseInt($('#usuario-id').val(), 10);
        var act = id > 0 ? 'actualizarUsuario' : 'crearUsuario';
        var $btn = $('#btn-guardar-usuario');

        $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Guardando...');

        $.post(USERS_URL + '&action=' + act, $(this).serialize(), function (resp) {
            toast(resp.message || (resp.success ? 'Usuario guardado' : 'Error'), resp.success ? 'success' : 'error');
            if (resp.success) {
                $('#modal-usuario').removeClass('active');
                cargarUsuarios();
            }
        }, 'json').fail(function () {
            toast('Error de conexión', 'error');
        }).always(function () {
            $btn.prop('disabled', false).html('<i class="fas fa-save"></i> Guardar Usuario');
        });
    });

    // Toggle activo
    $(document).on('click', '.btn-toggle-activo', function () {
        var id = $(this).data('id');
        $.ajax({
            url: USERS_URL + '&action=toggleUsuario',
            type: 'POST',
            contentType: 'application/json',
            data: JSON.stringify({ id_usuario: id }),
            dataType: 'json',
            success: function (resp) {
                toast(resp.message || 'Estado actualizado', resp.success ? 'success' : 'error');
                if (resp.success) cargarUsuarios();
            },
            error: function () { toast('Error de conexión', 'error'); }
        });
    });

    $('#btn-recargar-usuarios').on('click', cargarUsuarios);

    // ============================================================
    //  COMPRAS DE STOCK
    // ============================================================
    function cargarStock() {
        if (!APP.isAdmin) return;
        $('#tbody-stock').html('<tr><td colspan="8"><div class="admin-spinner"><i class="fas fa-spinner"></i></div></td></tr>');
        $.get(STOCK_URL, { action: 'listar' }, function (resp) {
            if (!resp.success) { toast('Error al cargar stock', 'error'); return; }
            renderStock(resp.data);
        }, 'json').fail(function () { toast('Error de conexión', 'error'); });
    }

    function renderStock(data) {
        if (!data.length) {
            $('#tbody-stock').html('<tr><td colspan="8"><div class="admin-empty"><i class="fas fa-boxes"></i><p>Sin compras registradas</p></div></td></tr>');
            return;
        }
        var html = '';
        data.forEach(function (c) {
            html +=
                '<tr>' +
                '<td>' + c.id_compra + '</td>' +
                '<td>' + esc(c.titulo) + '</td>' +
                '<td><strong>' + c.cantidad + '</strong></td>' +
                '<td>$' + parseFloat(c.precio_costo || 0).toFixed(2) + '</td>' +
                '<td>$' + parseFloat(c.total || 0).toFixed(2) + '</td>' +
                '<td>' + esc(c.proveedor) + '</td>' +
                '<td>' + esc(c.admin_nombre + ' ' + c.admin_apellido) + '</td>' +
                '<td>' + fmtDate(c.fecha) + '</td>' +
                '</tr>';
        });
        $('#tbody-stock').html(html);
    }

    $('#form-compra-stock').on('submit', function (e) {
        e.preventDefault();
        var $btn = $('#btn-guardar-stock');
        $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Guardando…');
        $.post(STOCK_URL, $(this).serialize() + '&action=registrar', function (resp) {
            toast(resp.message || (resp.success ? 'Compra registrada' : 'Error'), resp.success ? 'success' : 'error');
            if (resp.success) {
                $('#form-compra-stock')[0].reset();
                cargarStock();
            }
        }, 'json').fail(function () {
            toast('Error de conexión', 'error');
        }).always(function () {
            $btn.prop('disabled', false).html('<i class="fas fa-save"></i> Registrar Compra');
        });
    });

    // ============================================================
    //  DEVOLUCIONES
    // ============================================================
    function cargarDevoluciones() {
        $('#tbody-devoluciones').html('<tr><td colspan="8"><div class="admin-spinner"><i class="fas fa-spinner"></i></div></td></tr>');
        $.get(DEV_URL, { action: 'listar' }, function (resp) {
            if (!resp.success) { toast('Error al cargar devoluciones', 'error'); return; }
            renderDevoluciones(resp.data);
        }, 'json').fail(function () { toast('Error de conexión', 'error'); });
    }

    function renderDevoluciones(data) {
        if (!data.length) {
            $('#tbody-devoluciones').html('<tr><td colspan="8"><div class="admin-empty"><i class="fas fa-undo"></i><p>Sin devoluciones</p></div></td></tr>');
            return;
        }
        var html = '';
        data.forEach(function (d) {
            var estBadge = '<span class="badge-' + d.estado + '">' + d.estado + '</span>';
            var cliente = d.cliente_nombre ? esc(d.cliente_nombre + ' ' + d.cliente_apellido) : '—';
            var acciones = '';
            if (d.estado === 'pendiente') {
                acciones =
                    '<button class="admin-btn admin-btn--success btn-aprobar-dev" data-id="' + d.id_devolucion + '" style="padding:.25rem .6rem;font-size:.72rem;">' +
                    '<i class="fas fa-check"></i> Aprobar</button> ' +
                    '<button class="admin-btn admin-btn--danger btn-rechazar-dev" data-id="' + d.id_devolucion + '" style="padding:.25rem .6rem;font-size:.72rem;">' +
                    '<i class="fas fa-times"></i> Rechazar</button>';
            }
            html +=
                '<tr>' +
                '<td>' + d.id_devolucion + '</td>' +
                '<td>' + esc(d.titulo) + '</td>' +
                '<td>' + d.cantidad + '</td>' +
                '<td>' + cliente + '</td>' +
                '<td style="color:rgba(255,255,255,.55)">' + esc(d.motivo) + '</td>' +
                '<td>' + estBadge + '</td>' +
                '<td>' + fmtDate(d.fecha) + '</td>' +
                '<td>' + acciones + '</td>' +
                '</tr>';
        });
        $('#tbody-devoluciones').html(html);
    }

    // Copiar título del libro seleccionado al campo hidden
    $(document).on('change', '#dev-libro', function () {
        var titulo = $(this).find('option:selected').data('titulo') || '';
        $('#dev-titulo').val(titulo);
    });

    $('#form-devolucion').on('submit', function (e) {
        e.preventDefault();
        var $btn = $('#btn-guardar-devolucion');
        $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Guardando…');
        $.post(DEV_URL, $(this).serialize() + '&action=registrar', function (resp) {
            toast(resp.message || (resp.success ? 'Devolución registrada' : 'Error'), resp.success ? 'success' : 'error');
            if (resp.success) {
                $('#form-devolucion')[0].reset();
                cargarDevoluciones();
            }
        }, 'json').fail(function () {
            toast('Error de conexión', 'error');
        }).always(function () {
            $btn.prop('disabled', false).html('<i class="fas fa-save"></i> Registrar Devolución');
        });
    });

    $(document).on('click', '.btn-aprobar-dev', function () {
        var id = $(this).data('id');
        $.post(DEV_URL, { action: 'aprobar', id: id }, function (resp) {
            toast(resp.message || 'Aprobada', resp.success ? 'success' : 'error');
            if (resp.success) cargarDevoluciones();
        }, 'json').fail(function () { toast('Error de conexión', 'error'); });
    });

    $(document).on('click', '.btn-rechazar-dev', function () {
        var id = $(this).data('id');
        $.post(DEV_URL, { action: 'rechazar', id: id }, function (resp) {
            toast(resp.message || 'Rechazada', resp.success ? 'success' : 'error');
            if (resp.success) cargarDevoluciones();
        }, 'json').fail(function () { toast('Error de conexión', 'error'); });
    });

    // ============================================================
    //  DESCUENTOS
    // ============================================================
    function cargarDescuentos() {
        $('#tbody-descuentos').html('<tr><td colspan="6"><div class="admin-spinner"><i class="fas fa-spinner"></i></div></td></tr>');
        $.get(DESC_URL, { action: 'listar' }, function (resp) {
            if (!resp.success) { toast('Error al cargar descuentos', 'error'); return; }
            renderDescuentos(resp.data);
        }, 'json').fail(function () { toast('Error de conexión', 'error'); });
    }

    function renderDescuentos(data) {
        if (!data.length) {
            $('#tbody-descuentos').html('<tr><td colspan="6"><div class="admin-empty"><i class="fas fa-tag"></i><p>Sin cupones</p></div></td></tr>');
            return;
        }
        var html = '';
        data.forEach(function (d) {
            var actBadge = d.activo == 1
                ? '<span class="badge-activo">Activo</span>'
                : '<span class="badge-inactivo">Inactivo</span>';
            var usos = d.usos_max == 0
                ? d.usos_actuales + ' / ∞'
                : d.usos_actuales + ' / ' + d.usos_max;
            html +=
                '<tr>' +
                '<td><span class="coupon-code">' + esc(d.codigo) + '</span></td>' +
                '<td><strong style="color:#a78bfa">' + d.porcentaje + '%</strong></td>' +
                '<td>' + usos + '</td>' +
                '<td>' + (d.fecha_fin ? fmtDate(d.fecha_fin) : '—') + '</td>' +
                '<td>' + actBadge + '</td>' +
                '<td>' +
                '<div style="display:flex;gap:.35rem">' +
                '<button class="admin-btn admin-btn--ghost btn-toggle-desc" data-id="' + d.id_descuento + '" style="padding:.25rem .6rem;font-size:.72rem;">' +
                (d.activo == 1 ? '<i class="fas fa-pause"></i>' : '<i class="fas fa-play"></i>') +
                '</button>' +
                (APP.isAdmin ? '<button class="admin-btn admin-btn--danger btn-del-desc" data-id="' + d.id_descuento + '" style="padding:.25rem .6rem;font-size:.72rem;"><i class="fas fa-trash"></i></button>' : '') +
                '</div>' +
                '</td>' +
                '</tr>';
        });
        $('#tbody-descuentos').html(html);
    }

    // Auto-uppercase código
    $('[name="codigo"]').on('input', function () {
        var pos = this.selectionStart;
        this.value = this.value.toUpperCase();
        this.setSelectionRange(pos, pos);
    });

    $('#form-descuento').on('submit', function (e) {
        e.preventDefault();
        var $btn = $('#btn-guardar-descuento');
        $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Guardando…');
        $.post(DESC_URL, $(this).serialize() + '&action=crear', function (resp) {
            toast(resp.message || (resp.success ? 'Cupón creado' : 'Error'), resp.success ? 'success' : 'error');
            if (resp.success) {
                $('#form-descuento')[0].reset();
                cargarDescuentos();
            }
        }, 'json').fail(function () {
            toast('Error de conexión', 'error');
        }).always(function () {
            $btn.prop('disabled', false).html('<i class="fas fa-save"></i> Crear Cupón');
        });
    });

    $(document).on('click', '.btn-toggle-desc', function () {
        var id = $(this).data('id');
        $.post(DESC_URL, { action: 'toggleActivo', id: id }, function (resp) {
            toast(resp.message || 'Estado actualizado', resp.success ? 'success' : 'error');
            if (resp.success) cargarDescuentos();
        }, 'json').fail(function () { toast('Error de conexión', 'error'); });
    });

    $(document).on('click', '.btn-del-desc', function () {
        if (!confirm('¿Eliminar este cupón? Esta acción no se puede deshacer.')) return;
        var id = $(this).data('id');
        $.post(DESC_URL, { action: 'eliminar', id: id }, function (resp) {
            toast(resp.message || 'Cupón eliminado', resp.success ? 'success' : 'error');
            if (resp.success) cargarDescuentos();
        }, 'json').fail(function () { toast('Error de conexión', 'error'); });
    });

    // ============================================================
    //  NAVBAR: Toggle dropdown usuario
    // ============================================================
    $('#btn-user-menu').on('click', function (e) {
        e.stopPropagation();
        var $btn = $(this);
        var $dropdown = $('#user-dropdown');
        var isOpen = $dropdown.hasClass('open');
        $btn.toggleClass('open', !isOpen);
        $dropdown.toggleClass('open', !isOpen);
    });

    $(document).on('click', function (e) {
        if (!$(e.target).closest('#navbar-user-menu').length) {
            $('#btn-user-menu').removeClass('open');
            $('#user-dropdown').removeClass('open');
        }
    });
});
