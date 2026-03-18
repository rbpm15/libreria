/* ============================================================
   ventas.js – Panel de estadísticas de ventas
   jQuery 3.7 · AJAX
   ============================================================ */

(function () {
    'use strict';

    function getVentasUrl() {
        var base = (typeof APP !== 'undefined' ? APP.baseUrl : '');
        return base + '/ajax/ventas.php';
    }

    /* ── Abrir / cerrar panel ─────────────────────────────────── */
    window.abrirPanelVentas = function () {
        $('#ventas-panel').addClass('open');
        $('#ventas-panel-overlay').addClass('visible');
        $('body').css('overflow', 'hidden');
        cargarEstadisticas();
    };

    function cerrarPanel() {
        $('#ventas-panel').removeClass('open');
        $('#ventas-panel-overlay').removeClass('visible');
        $('body').css('overflow', '');
    }

    /* ── Event listeners ──────────────────────────────────────── */
    $(function () {
        // Botón del navbar
        $(document).on('click', '#btn-abrir-ventas', function () {
            window.abrirPanelVentas();
        });

        // Cerrar con el botón X
        $(document).on('click', '#btn-cerrar-ventas', cerrarPanel);

        // Cerrar haciendo click en el overlay
        $(document).on('click', '#ventas-panel-overlay', cerrarPanel);

        // Tecla Escape
        $(document).on('keydown', function (e) {
            if (e.key === 'Escape') cerrarPanel();
        });

        // Recargar al hacer click en el botón refresh
        $(document).on('click', '#btn-recargar-ventas', function () {
            cargarEstadisticas();
        });
    });

    /* ── Cargar estadísticas vía AJAX ────────────────────────── */
    function cargarEstadisticas() {
        var $body = $('#ventas-panel-body');
        $body.html(
            '<div class="ventas-panel__loading">' +
            '<div class="spinner"></div><p>Cargando estadísticas…</p>' +
            '</div>'
        );

        $.get(getVentasUrl(), { action: 'stats' }, function (resp) {
            if (resp.success) {
                renderEstadisticas(resp.data);
            } else {
                $body.html('<p class="ventas-panel__error">Error al cargar estadísticas.</p>');
            }
        }, 'json').fail(function () {
            $body.html('<p class="ventas-panel__error">Error de conexión.</p>');
        });
    }

    /* ── Renderizar contenido del panel ──────────────────────── */
    function renderEstadisticas(d) {
        var html = '';

        /* ─ KPI grid ─ */
        html += '<div class="vp-kpi-grid">';
        html += kpiCard('fas fa-shopping-bag', 'Total ventas', d.total_ventas, '', 'primary');
        html += kpiCard('fas fa-dollar-sign', 'Ingresos totales', '$' + fmt(d.ingresos_total), '', 'success');
        html += kpiCard('fas fa-book', 'Libros vendidos', d.libros_vendidos, '', 'accent');
        html += kpiCard('fas fa-receipt', 'Ticket promedio', '$' + fmt(d.ticket_promedio), '', 'warning');
        html += '</div>';

        /* ─ Hoy ─ */
        html += '<div class="vp-section">';
        html += '<div class="vp-section__title"><i class="fas fa-sun"></i> Ventas de hoy</div>';
        html += '<div class="vp-today">';
        html += '<div class="vp-today__item"><span class="vp-today__num">' + d.ventas_hoy + '</span><span class="vp-today__label">ventas</span></div>';
        html += '<div class="vp-today__sep"></div>';
        html += '<div class="vp-today__item"><span class="vp-today__num">' + '$' + fmt(d.ingresos_hoy) + '</span><span class="vp-today__label">ingresos</span></div>';
        html += '</div></div>';

        /* ─ Últimas ventas ─ */
        if (d.ultimas_ventas && d.ultimas_ventas.length) {
            html += '<div class="vp-section">';
            html += '<div class="vp-section__title"><i class="fas fa-clock"></i> Últimas ventas</div>';
            html += '<div class="vp-ventas-list">';
            d.ultimas_ventas.forEach(function (v) {
                var fecha = new Date(v.fecha.replace(' ', 'T'));
                var fechaStr = fecha.toLocaleDateString('es-MX', { day: '2-digit', month: 'short' }) +
                    ' ' + fecha.toLocaleTimeString('es-MX', { hour: '2-digit', minute: '2-digit' });
                var cliente = (v.cliente && v.cliente.trim()) ? esc(v.cliente.trim()) : 'Invitado';
                html += '<div class="vp-venta-row">' +
                    '<div class="vp-venta-folio">#' + String(v.id_venta).padStart(4, '0') + '</div>' +
                    '<div class="vp-venta-meta">' +
                    '<div class="vp-venta-cliente">' + cliente + '</div>' +
                    '<div class="vp-venta-fecha">' + fechaStr + ' · ' + v.num_items + ' ítem' + (v.num_items !== 1 ? 's' : '') + '</div>' +
                    '</div>' +
                    '<div class="vp-venta-total">$' + fmt(v.total) + '</div>' +
                    '</div>';
            });
            html += '</div></div>';
        } else {
            html += '<div class="vp-section"><p class="ventas-panel__empty">Aún no hay ventas registradas.</p></div>';
        }

        /* ─ Acciones ─ */
        html += '<div class="vp-actions">' +
            '<button class="btn btn-secondary" id="btn-recargar-ventas" type="button">' +
            '<i class="fas fa-sync-alt"></i> Actualizar</button>' +
            '</div>';

        $('#ventas-panel-body').html(html);
    }

    /* ── Helpers ─────────────────────────────────────────────── */
    function fmt(n) {
        return parseFloat(n || 0).toLocaleString('es-MX', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    function esc(str) {
        if (!str) return '';
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function kpiCard(icon, label, value, sub, color) {
        return '<div class="vp-kpi vp-kpi--' + color + '">' +
            '<div class="vp-kpi__icon"><i class="' + icon + '"></i></div>' +
            '<div class="vp-kpi__data">' +
            '<div class="vp-kpi__value">' + value + '</div>' +
            '<div class="vp-kpi__label">' + label + (sub ? '<span>' + sub + '</span>' : '') + '</div>' +
            '</div>' +
            '</div>';
    }

}());
