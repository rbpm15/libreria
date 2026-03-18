/* ============================================================
   carrito.js – Módulo del carrito de compras
   jQuery 3.7 · AJAX sessions
   ============================================================ */

(function () {
    'use strict';

    function getCartUrl() {
        var base = (typeof APP !== 'undefined' ? APP.baseUrl : '');
        return base + '/ajax/carrito.php';
    }

    /* ── API pública del carrito ───────────────────────────── */
    window.Carrito = {

        /* Agregar libro al carrito (solo require el id) */
        agregar: function (idLibro, datosExtra) {
            var postData = { action: 'agregar', id: idLibro };
            if (datosExtra) $.extend(postData, datosExtra);

            return $.post(getCartUrl(), postData, null, 'json')
                .done(function (resp) {
                    if (resp.success) {
                        Carrito._actualizarBadge(resp.count);
                        Carrito._toast('🛒 ' + (resp.message || 'Agregado al carrito'), 'success');
                    } else {
                        Carrito._toast(resp.message || 'Error al agregar', 'error');
                    }
                })
                .fail(function () {
                    Carrito._toast('Error de conexión', 'error');
                });
        },

        /* Actualizar badge del navbar */
        _actualizarBadge: function (count) {
            var $badge = $('#cart-count');
            $badge.text(count);
            if (count > 0) {
                $badge.removeClass('hidden');
                $badge.addClass('pulse');
                setTimeout(function () { $badge.removeClass('pulse'); }, 400);
            } else {
                $badge.addClass('hidden');
            }
        },

        /* Cargar conteo inicial del badge */
        cargarConteo: function () {
            $.get(getCartUrl(), { action: 'count' }, function (resp) {
                if (resp.success) Carrito._actualizarBadge(resp.count);
            }, 'json');
        },

        /* Toast reutilizando la función global de app.js si existe */
        _toast: function (msg, tipo) {
            if (typeof window.mostrarToast === 'function') {
                window.mostrarToast(msg, tipo);
                return;
            }
            var icons = { success: '✅', error: '❌', warning: '⚠️' };
            var $t = $('<div class="toast ' + tipo + '">' + (icons[tipo] || '') + ' ' + msg + '</div>');
            var $c = $('#toast-container');
            if (!$c.length) {
                $c = $('<div class="toast-container" id="toast-container">');
                $('body').append($c);
            }
            $c.append($t);
            setTimeout(function () { $t.remove(); }, 3200);
        }
    };

    /* ── Panel del carrito (drawer) ─────────────────────────── */
    function abrirCarritoPanel() {
        $('#carrito-panel').addClass('open');
        $('#carrito-panel-overlay').addClass('visible');
        $('body').css('overflow', 'hidden');
        cargarCarritoPanel();
    }

    function cerrarCarritoPanel() {
        $('#carrito-panel').removeClass('open');
        $('#carrito-panel-overlay').removeClass('visible');
        $('body').css('overflow', '');
    }

    function cargarCarritoPanel() {
        var $body = $('#carrito-panel-body');
        $body.html(
            '<div class="ventas-panel__loading">' +
            '<div class="spinner"></div><p>Cargando carrito…</p>' +
            '</div>'
        );
        $('#carrito-panel-footer').hide();

        $.get(getCartUrl(), { action: 'listar' }, function (resp) {
            if (resp.success) {
                Carrito._actualizarBadge(resp.count);
                renderCarritoPanel(resp.data, resp.total);
            } else {
                renderCarritoPanelVacio();
            }
        }, 'json').fail(function () {
            $body.html('<p class="ventas-panel__error">Error de conexión.</p>');
        });
    }

    function renderCarritoPanel(items, total) {
        var $body = $('#carrito-panel-body');

        if (!items || items.length === 0) {
            renderCarritoPanelVacio();
            return;
        }

        total = parseFloat(total || 0);
        var html = '<div class="cp-items-list">';

        items.forEach(function (it) {
            var precio = parseFloat(it.precio || 0);
            var subtot = (precio * it.cantidad).toFixed(2);
            var coverHtml = it.imagen
                ? '<img src="' + esc(it.imagen) + '" alt="' + esc(it.titulo) + '" onerror="this.parentElement.innerHTML=\'📖\'">'
                : '📖';

            html +=
                '<div class="cp-item" data-id="' + it.id_libro + '">' +
                '<div class="cp-item__cover">' + coverHtml + '</div>' +
                '<div class="cp-item__info">' +
                '<div class="cp-item__titulo">' + esc(it.titulo) + '</div>' +
                '<div class="cp-item__autor">' + esc(it.autor) + '</div>' +
                '<div class="cp-item__precio">$' + precio.toFixed(2) + ' × ' + it.cantidad + ' = <strong>$' + subtot + '</strong></div>' +
                '</div>' +
                '<button class="cp-item__remove btn-cp-remove" data-id="' + it.id_libro + '" title="Eliminar">' +
                '<i class="fas fa-times"></i>' +
                '</button>' +
                '</div>';
        });

        html += '</div>';
        $body.html(html);

        // Mostrar footer con total
        $('#cp-total').text('$' + total.toFixed(2));
        $('#carrito-panel-footer').show();
    }

    function renderCarritoPanelVacio() {
        $('#carrito-panel-body').html(
            '<div class="cp-empty">' +
            '<div class="cp-empty__icon">🛒</div>' +
            '<p class="cp-empty__text">Tu carrito está vacío</p>' +
            '<p class="cp-empty__sub">Agrega libros desde la lista</p>' +
            '</div>'
        );
        $('#carrito-panel-footer').hide();
    }

    function esc(str) {
        if (!str) return '';
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    /* ── Al cargar la página ────────────────────────────────── */
    $(function () {
        Carrito.cargarConteo();

        /* ── Abrir panel del carrito ─────────────────────────── */
        $(document).on('click', '#btn-abrir-carrito', function () {
            abrirCarritoPanel();
        });

        /* ── Cerrar panel del carrito ────────────────────────── */
        $(document).on('click', '#btn-cerrar-carrito-panel, #carrito-panel-overlay', function () {
            cerrarCarritoPanel();
        });

        /* ── Eliminar ítem desde el panel ────────────────────── */
        $(document).on('click', '.btn-cp-remove', function () {
            var id = $(this).data('id');
            $.post(getCartUrl(), { action: 'eliminar', id: id }, function (resp) {
                if (resp.success) {
                    Carrito._actualizarBadge(resp.count);
                    renderCarritoPanel(resp.data, resp.total);
                    Carrito._toast('Ítem eliminado', 'success');
                }
            }, 'json');
        });

        /* ── Vaciar carrito desde el panel ───────────────────── */
        $(document).on('click', '#cp-btn-vaciar', function () {
            if (!confirm('¿Seguro que quieres vaciar el carrito?')) return;
            $.post(getCartUrl(), { action: 'limpiar' }, function (resp) {
                if (resp.success) {
                    Carrito._actualizarBadge(0);
                    renderCarritoPanelVacio();
                    Carrito._toast('Carrito vaciado', 'success');
                }
            }, 'json');
        });

        /* ── Sólo ejecutar lógica de tabla si estamos en la página del carrito ── */
        if (!$('#cart-items-body').length) return;

        cargarCarrito();

        /* ── Vaciar ──────────────────────────────────────────── */
        $(document).on('click', '#btn-vaciar-carrito', function () {
            if (!confirm('¿Seguro que quieres vaciar el carrito?')) return;
            $.post(getCartUrl(), { action: 'limpiar' }, function (resp) {
                if (resp.success) {
                    Carrito._actualizarBadge(0);
                    mostrarEstado('empty');
                    Carrito._toast('Carrito vaciado', 'success');
                }
            }, 'json');
        });

        /* ── Eliminar ítem ───────────────────────────────────── */
        $(document).on('click', '.btn-cart-remove', function () {
            var id = $(this).data('id');
            $.post(getCartUrl(), { action: 'eliminar', id: id }, function (resp) {
                if (resp.success) {
                    Carrito._actualizarBadge(resp.count);
                    if (resp.count === 0) {
                        mostrarEstado('empty');
                    } else {
                        renderCarrito(resp.data, resp.total);
                    }
                    Carrito._toast('Ítem eliminado', 'success');
                }
            }, 'json');
        });

        /* ── Botón − (decrement) ─────────────────────────────── */
        $(document).on('click', '.qty-btn.minus', function () {
            var id = $(this).data('id');
            var $in = $(this).siblings('.qty-input');
            var v = Math.max(1, parseInt($in.val()) - 1);
            $in.val(v);
            actualizarCantidad(id, v);
        });

        /* ── Botón + (increment) ─────────────────────────────── */
        $(document).on('click', '.qty-btn.plus', function () {
            var id = $(this).data('id');
            var $in = $(this).siblings('.qty-input');
            var max = parseInt($in.data('max')) || 9999;
            var v = Math.min(max, parseInt($in.val()) + 1);
            $in.val(v);
            actualizarCantidad(id, v);
        });

        /* ── Input manual de cantidad ────────────────────────── */
        var qtyTimer;
        $(document).on('input', '.qty-input', function () {
            var id = $(this).data('id');
            var $in = $(this);
            clearTimeout(qtyTimer);
            qtyTimer = setTimeout(function () {
                var v = parseInt($in.val()) || 1;
                actualizarCantidad(id, v);
            }, 500);
        });
    });

    /* ── Helpers ─────────────────────────────────────────────── */

    /* Muestra el estado correcto de la página del carrito */
    function mostrarEstado(estado) {
        $('#cart-loading').hide();
        if (estado === 'empty') {
            $('#cart-empty-state').show();
            $('#cart-content').hide();
        } else {
            $('#cart-empty-state').hide();
            $('#cart-content').show();
        }
    }

    function cargarCarrito() {
        $('#cart-loading').show();
        $('#cart-empty-state').hide();
        $('#cart-content').hide();

        $.get(getCartUrl(), { action: 'listar' }, function (resp) {
            if (resp.success) {
                Carrito._actualizarBadge(resp.count);
                if (resp.data.length === 0) {
                    mostrarEstado('empty');
                } else {
                    renderCarrito(resp.data, resp.total);
                    mostrarEstado('items');
                }
            } else {
                mostrarEstado('empty');
            }
        }, 'json').fail(function () {
            mostrarEstado('empty');
        });
    }

    function actualizarCantidad(id, cantidad) {
        $.post(getCartUrl(), { action: 'actualizar', id: id, cantidad: cantidad }, function (resp) {
            if (resp.success) {
                Carrito._actualizarBadge(resp.count);
                if (resp.count === 0) {
                    mostrarEstado('empty');
                } else {
                    renderCarrito(resp.data, resp.total);
                }
            }
        }, 'json');
    }

    function renderCarrito(items, total) {
        var $body = $('#cart-items-body');
        var $total = $('#cart-total-value');
        var $subtot = $('#cart-subtotal-value');
        var $count = $('#cart-items-count');

        var totalItems = 0;
        items.forEach(function (it) { totalItems += it.cantidad; });
        total = parseFloat(total || 0);

        $count.text(totalItems + ' ítem' + (totalItems !== 1 ? 's' : ''));
        $subtot.text('$' + total.toFixed(2));
        $total.text('$' + total.toFixed(2));

        var html = '';
        items.forEach(function (it) {
            var precio = parseFloat(it.precio || 0);
            var subtot = (precio * it.cantidad).toFixed(2);
            var coverHtml = it.imagen
                ? '<img src="' + esc(it.imagen) + '" alt="' + esc(it.titulo) + '" onerror="this.parentElement.innerHTML=\'📖\'">'
                : '📖';
            html +=
                '<tr data-id="' + it.id_libro + '">' +
                '<td>' +
                '<div class="cart-book-cell">' +
                '<div class="cart-book-cover">' + coverHtml + '</div>' +
                '<div>' +
                '<div class="cart-book-name">' + esc(it.titulo) + '</div>' +
                '<div class="cart-book-author">' + esc(it.autor) + '</div>' +
                (it.categoria ? '<div class="cart-book-cat"><i class="fas fa-folder" style="font-size:.65rem"></i> ' + esc(it.categoria) + '</div>' : '') +
                '</div>' +
                '</div>' +
                '</td>' +
                '<td class="cart-price">$' + precio.toFixed(2) + '</td>' +
                '<td>' +
                '<div class="qty-control">' +
                '<button class="qty-btn minus" data-id="' + it.id_libro + '" title="Menos">−</button>' +
                '<input class="qty-input" type="number" value="' + it.cantidad + '" min="1" data-id="' + it.id_libro + '" data-max="' + (it.stock || 9999) + '">' +
                '<button class="qty-btn plus" data-id="' + it.id_libro + '" title="Más">+</button>' +
                '</div>' +
                '</td>' +
                '<td class="cart-subtotal">$' + subtot + '</td>' +
                '<td>' +
                '<button class="btn-cart-remove" data-id="' + it.id_libro + '" title="Eliminar">' +
                '<i class="fas fa-trash-alt"></i>' +
                '</button>' +
                '</td>' +
                '</tr>';
        });
        $body.html(html || '');
    }

}());
