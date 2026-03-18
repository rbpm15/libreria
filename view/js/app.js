/* ============================================================
   app.js – Sistema de Control de Librería
   jQuery 3.7 · AJAX · CRUD de Libros + Filtros + Creación Rápida + Sort + Carrito
   ============================================================ */

$(function () {
    'use strict';

    // ── Rutas AJAX ──────────────────────────────────────────────
    const AJAX_URL = APP.baseUrl + '/ajax/libros.php';
    const CAT_URL = APP.baseUrl + '/ajax/categorias.php';
    const ED_URL = APP.baseUrl + '/ajax/editoriales.php';

    // ── Cache de libros para sort client-side ───────────────────
    var librosCache = [];

    // ── Inicialización ──────────────────────────────────────────
    poblarSelects();
    cargarLibros();

    // Exponer para sort.js
    window.getLibrosCache = function () { return librosCache; };
    window.renderLibrosDesdeCache = renderFilas;

    // ============================================================
    //  POBLAR SELECTS de categoría y editorial en el modal
    // ============================================================
    function poblarSelects() {
        APP.categorias.forEach(function (c) {
            $('#f-categoria').append(
                $('<option>').val(c.id_categoria).text(c.nombre)
            );
        });
        APP.editoriales.forEach(function (e) {
            $('#f-editorial').append(
                $('<option>').val(e.id_editorial).text(e.nombre)
            );
        });
    }

    // ============================================================
    //  CARGAR tabla de libros (con búsqueda y filtros opcionales)
    // ============================================================
    function cargarLibros(busqueda) {
        busqueda = busqueda || '';
        var id_categoria = parseInt($('#filtro-categoria').val()) || 0;
        var id_editorial = parseInt($('#filtro-editorial').val()) || 0;

        $('#tabla-libros-body').html('<tr><td colspan="9"><div class="spinner"></div></td></tr>');

        // Mostrar / ocultar botón de limpiar
        if (busqueda) {
            $('#btn-limpiar-busqueda').show();
        } else {
            $('#btn-limpiar-busqueda').hide();
            if (!id_categoria && !id_editorial) $('#resultado-count').text('');
        }

        $.get(AJAX_URL, {
            action: 'listar',
            q: busqueda,
            id_categoria: id_categoria,
            id_editorial: id_editorial
        }, function (resp) {
            if (!resp.success) { mostrarToast('Error al cargar libros', 'error'); return; }

            librosCache = resp.data;

            // Actualizar contador del navbar
            $('#total-libros').text(librosCache.length);

            // Mostrar contador de resultados en el toolbar
            var filtrosActivos = busqueda || id_categoria || id_editorial;
            if (filtrosActivos) {
                var parts = [];
                if (busqueda) parts.push('"' + escHtml(busqueda) + '"');
                var txt = librosCache.length === 0
                    ? 'Sin resultados' + (parts.length ? ' para ' + parts.join(', ') : '')
                    : librosCache.length + ' resultado' + (librosCache.length !== 1 ? 's' : '') + (parts.length ? ' para ' + parts.join(', ') : '');
                $('#resultado-count').text(txt);
            } else {
                $('#resultado-count').text(librosCache.length + ' libro' + (librosCache.length !== 1 ? 's' : '') + ' en total');
            }

            // Reset sort al recargar nueva lista
            if (typeof resetSort === 'function') resetSort();

            renderFilas(librosCache);

            // Inicializar listeners de sort
            if (typeof initSort === 'function') {
                initSort(window.getLibrosCache, window.renderLibrosDesdeCache);
            }

        }, 'json').fail(function () {
            mostrarToast('Error de conexión', 'error');
        });
    }

    // Renderizar filas o tarjetas (reutilizada por sort.js al ordenar)
    function renderFilas(libros) {
        var isGrid = $('#grid-libros').length > 0;
        var container = isGrid ? $('#grid-libros') : $('#tabla-libros-body');

        if (libros.length === 0) {
            if (isGrid) {
                container.html(
                    '<div style="grid-column: 1 / -1; text-align: center; padding: 4rem 1rem; color: var(--text-muted);">' +
                    '<div style="font-size: 3rem; margin-bottom: 1rem;">📭</div><p>No se encontraron libros</p></div>'
                );
            } else {
                container.html(
                    '<tr><td colspan="9"><div class="empty-state">' +
                    '<div class="empty-icon">📭</div><p>No se encontraron libros</p></div></td></tr>'
                );
            }
            return;
        }

        var html = '';
        libros.forEach(function (l) {
            var stockClass = l.stock > 10 ? 'stock-alto' : (l.stock > 3 ? 'stock-medio' : 'stock-bajo');
            var estadoBadge = l.estado == 1
                ? '<span class="badge badge-success">Activo</span>'
                : '<span class="badge badge-danger">Inactivo</span>';

            var coverSrc = l.imagen ? escHtml(l.imagen) : APP.baseUrl + '/view/css/img/placeholder.png'; // Fallback if no image

            if (isGrid) {
                // Generar un número del 1 al 4 basado en el ID del libro para la clase del gradiente
                var gradNum = (parseInt(l.id_libro) % 4) + 1;
                var fallbackHtml = !l.imagen ? '<div class="book-card__title-fallback">' + escHtml(l.titulo) + '</div>' : '';
                var coverClass = l.imagen ? 'book-card__cover' : 'book-card__cover book-cover-grad-' + gradNum;

                // Modo Vendedor/Cliente (Tarjetas)
                html +=
                    '<article class="book-card fila-libro" data-id="' + l.id_libro + '">' +
                    '<div class="' + coverClass + '" style="' + (l.imagen ? 'background-image: url(\'' + coverSrc + '\');' : '') + '">' +
                    fallbackHtml +
                    '</div>' +
                    '<div class="book-card__body">' +
                    '<h3 class="book-card__title" title="' + escHtml(l.titulo) + '">' + escHtml(l.titulo) + '</h3>' +
                    '<p class="book-card__author">' + escHtml(l.autor) + '</p>' +
                    '<div class="book-card__price-row">' +
                    '<span class="book-card__price">$' + parseFloat(l.precio || 0).toFixed(2) + '</span>' +
                    '<button class="book-card__cart-btn btn-carrito-agregar" data-id="' + l.id_libro + '" title="Agregar al carrito">' +
                    '<i class="fas fa-shopping-cart"></i>' +
                    '</button>' +
                    '</div>' +
                    '</div>' +
                    '</article>';
            } else {
                // Modo Administrador (Tabla)
                var coverHtml = l.imagen
                    ? '<div class="book-cover"><img src="' + escHtml(l.imagen) + '" alt="' + escHtml(l.titulo) + '" onerror="this.parentElement.innerHTML=\'📖\'"></div>'
                    : '<div class="book-cover">📖</div>';

                html +=
                    '<tr class="fila-libro" data-id="' + l.id_libro + '">' +
                    '<td>' +
                    '<div class="book-info">' + coverHtml +
                    '<div>' +
                    '<div class="book-title">' + escHtml(l.titulo) + '</div>' +
                    '<div class="book-author">' + escHtml(l.autor) + '</div>' +
                    '</div></div></td>' +
                    '<td>' + (l.isbn ? escHtml(l.isbn) : '\u2014') + '</td>' +
                    '<td>' + (l.categoria ? '<span class="badge badge-info">' + escHtml(l.categoria) + '</span>' : '\u2014') + '</td>' +
                    '<td>' + (l.editorial ? escHtml(l.editorial) : '\u2014') + '</td>' +
                    '<td>' + (l.anio_pub || '\u2014') + '</td>' +
                    '<td>$' + parseFloat(l.precio || 0).toFixed(2) + '</td>' +
                    '<td><span class="badge ' + stockClass + '">' + l.stock + '</span></td>' +
                    '<td>' + estadoBadge + '</td>' +
                    '<td>' +
                    '<div style="display:flex;gap:.4rem">' +
                    (APP.esStaff ? '<button class="btn-icon edit btn-editar" data-id="' + l.id_libro + '" title="Editar"><i class="fas fa-edit"></i></button>' : '') +
                    '<button class="btn-icon cart btn-carrito-agregar" data-id="' + l.id_libro + '" title="Agregar al carrito"><i class="fas fa-shopping-cart"></i></button>' +
                    (APP.esStaff ? '<button class="btn-icon delete btn-eliminar" data-id="' + l.id_libro + '" data-titulo="' + escHtml(l.titulo) + '" title="Eliminar"><i class="fas fa-trash"></i></button>' : '') +
                    '</div></td>' +
                    '</tr>';
            }
        });

        container.html(html);
    }

    // ============================================================
    //  BÚSQUEDA en tiempo real (debounce 350ms)
    // ============================================================
    var searchTimer;
    $('#busqueda').on('input', function () {
        var q = $(this).val().trim();
        clearTimeout(searchTimer);
        searchTimer = setTimeout(function () { cargarLibros(q); }, 350);
    });

    // Limpiar búsqueda con el botón ×
    $('#btn-limpiar-busqueda').on('click', function () {
        $('#busqueda').val('').trigger('input').focus();
    });

    // Filtros de categoría y editorial
    $('#filtro-categoria, #filtro-editorial').on('change', function () {
        // Marcar visualmente si hay filtro activo
        $(this).toggleClass('activo', parseInt($(this).val()) !== 0);
        cargarLibros($('#busqueda').val().trim());
    });

    // ============================================================
    //  MODAL – Abrir para CREAR
    // ============================================================
    $('#btn-nuevo-libro').on('click', function () {
        resetForm('crear');
        $('#modal-titulo').text('Nuevo Libro');
        abrirModal();
    });

    // ============================================================
    //  MODAL – Abrir para EDITAR (delegado)
    // ============================================================
    $(document).on('click', '.btn-editar', function (e) {
        e.stopPropagation(); // no propagar al click de fila
        var id = $(this).data('id');
        $('#modal-titulo').text('Editar Libro');
        abrirModal();

        $.get(AJAX_URL, { action: 'obtener', id: id }, function (resp) {
            if (!resp.success) { mostrarToast('No se pudo cargar el libro', 'error'); return; }
            var l = resp.data;
            $('#f-id').val(l.id_libro);
            $('#f-mode').val('actualizar');
            $('#f-titulo').val(l.titulo);
            $('#f-autor').val(l.autor);
            $('#f-isbn').val(l.isbn);
            $('#f-categoria').val(l.id_categoria);
            $('#f-editorial').val(l.id_editorial);
            $('#f-anio').val(l.anio_pub);
            $('#f-precio').val(l.precio);
            $('#f-stock').val(l.stock);
            $('#f-estado').val(l.estado);
            $('#f-imagen').val(l.imagen);
            $('#f-descripcion').val(l.descripcion);
        }, 'json').fail(function () {
            mostrarToast('Error de conexión', 'error');
        });
    });

    // ============================================================
    //  ELIMINAR (delegado + confirmación)
    // ============================================================
    $(document).on('click', '.btn-eliminar', function (e) {
        e.stopPropagation(); // no propagar al click de fila
        var id = $(this).data('id');
        var titulo = $(this).data('titulo');

        if (!confirm('¿Eliminar el libro "' + titulo + '"?\nEsta acción lo marcará como inactivo.')) return;

        $.post(AJAX_URL, { action: 'eliminar', id: id }, function (resp) {
            if (resp.success) {
                mostrarToast(resp.message, 'success');
                cargarLibros($('#busqueda').val().trim());
            } else {
                mostrarToast(resp.message || 'Error al eliminar', 'error');
            }
        }, 'json').fail(function () {
            mostrarToast('Error de conexión', 'error');
        });
    });

    // ============================================================
    //  AGREGAR AL CARRITO – botón inline en fila
    // ============================================================
    $(document).on('click', '.btn-carrito-agregar', function (e) {
        e.stopPropagation();
        var id = $(this).data('id');
        if (typeof Carrito !== 'undefined') {
            Carrito.agregar(id);
        }
    });

    // ============================================================
    //  SUBMIT del formulario (crear/actualizar)
    // ============================================================
    $('#form-libro').on('submit', function (e) {
        e.preventDefault();

        var titulo = $('#f-titulo').val().trim();
        var autor = $('#f-autor').val().trim();
        if (!titulo) { mostrarToast('El título es obligatorio', 'warning'); $('#f-titulo').focus(); return; }
        if (!autor) { mostrarToast('El autor es obligatorio', 'warning'); $('#f-autor').focus(); return; }

        var data = $(this).serialize();
        var action = $('#f-mode').val();

        $('#btn-guardar').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Guardando…');

        $.post(AJAX_URL, data, function (resp) {
            if (resp.success) {
                mostrarToast(resp.message, 'success');
                cerrarModal();
                cargarLibros($('#busqueda').val().trim());
            } else {
                mostrarToast(resp.message || 'Error al guardar', 'error');
            }
        }, 'json').fail(function () {
            mostrarToast('Error de conexión', 'error');
        }).always(function () {
            $('#btn-guardar').prop('disabled', false).html('<i class="fas fa-save"></i> Guardar');
        });
    });

    // ============================================================
    //  MODAL VER – abrir al hacer click en una fila
    // ============================================================
    var _libroActualId = null;

    $(document).on('click', '.fila-libro', function (e) {
        if ($(e.target).closest('.btn-carrito-agregar, .btn-editar, .btn-eliminar').length) return;
        _libroActualId = $(this).data('id');
        abrirModalVer();

        $.get(AJAX_URL, { action: 'obtener', id: _libroActualId }, function (resp) {
            if (!resp.success) { mostrarToast('No se pudo cargar el libro', 'error'); cerrarModalVer(); return; }
            poblarModalVer(resp.data);
        }, 'json').fail(function () {
            mostrarToast('Error de conexión', 'error');
            cerrarModalVer();
        });
    });

    function poblarModalVer(l) {
        // Normalizar nombres de categoria/editorial
        l.categoria = l.categoria || l.categoria_nombre || null;
        l.editorial = l.editorial || l.editorial_nombre || null;

        // Título, autor
        $('#ver-libro-titulo').text(l.titulo || '—');
        $('#ver-autor').text('✍ ' + (l.autor || '—'));

        // Portada
        if (l.imagen) {
            $('#ver-cover-img').attr('src', l.imagen).attr('alt', l.titulo).show();
            $('#ver-cover-placeholder').hide();
        } else {
            $('#ver-cover-img').hide();
            $('#ver-cover-placeholder').show();
        }

        // Badges
        var badgeHtml = '';
        if (l.categoria) badgeHtml += '<span class="badge"><i class="fas fa-folder"></i> ' + escHtml(l.categoria) + '</span>';
        if (l.estado == 1)
            badgeHtml += '<span class="badge"><i class="fas fa-circle" style="font-size:.5rem"></i> Activo</span>';
        else
            badgeHtml += '<span class="badge" style="background:rgba(239,68,68,.3)"><i class="fas fa-circle" style="font-size:.5rem"></i> Inactivo</span>';
        $('#ver-badges').html(badgeHtml);

        // Chips de meta (editorial, año)
        var metaHtml = '';
        if (l.editorial) metaHtml += '<span class="meta-chip"><i class="fas fa-building"></i> ' + escHtml(l.editorial) + '</span>';
        if (l.anio_pub) metaHtml += '<span class="meta-chip"><i class="fas fa-calendar"></i> ' + escHtml(l.anio_pub) + '</span>';
        if (l.isbn) metaHtml += '<span class="meta-chip"><i class="fas fa-barcode"></i> ' + escHtml(l.isbn) + '</span>';
        $('#ver-meta-row').html(metaHtml);

        // Stat-cards (solamente Administradores)
        if (APP.isAdmin) {
            var precio = parseFloat(l.precio || 0).toFixed(2);
            var stockClass = parseInt(l.stock) > 10 ? '#10b981' : (parseInt(l.stock) > 3 ? '#f59e0b' : '#ef4444');
            $('#ver-stats').html(
                '<div class="stat-card">' +
                '<div class="stat-card__value" style="color:var(--primary)">$' + precio + '</div>' +
                '<div class="stat-card__label">Precio</div>' +
                '</div>' +
                '<div class="stat-card">' +
                '<div class="stat-card__value" style="color:' + stockClass + '">' + (l.stock || 0) + '</div>' +
                '<div class="stat-card__label">En Stock</div>' +
                '</div>' +
                (l.anio_pub ? '<div class="stat-card"><div class="stat-card__value">' + escHtml(l.anio_pub) + '</div><div class="stat-card__label">Año</div></div>' : '')
            ).show();
        } else {
            $('#ver-stats').hide();
        }

        // Descripción
        if (l.descripcion && l.descripcion.trim()) {
            $('#ver-descripcion').text(l.descripcion);
            $('#ver-desc-section').show();
        } else {
            $('#ver-desc-section').hide();
        }

        // Detalles técnicos
        var detalles = [
            { label: 'ISBN', value: l.isbn || '—' },
            { label: 'Categoría', value: l.categoria || '—' },
            { label: 'Editorial', value: l.editorial || '—' },
            { label: 'Año pub.', value: l.anio_pub || '—' },
            { label: 'Precio', value: '$' + precio },
            { label: 'Stock', value: l.stock || '0' }
        ];
        var gridHtml = detalles.map(function (d) {
            return '<div class="detail-row">' +
                '<span class="detail-row__label">' + d.label + '</span>' +
                '<span class="detail-row__value">' + escHtml(String(d.value)) + '</span>' +
                '</div>';
        }).join('');
        $('#ver-details-grid').html(gridHtml);
    }

    function abrirModalVer() { $('#modal-ver-libro').addClass('active'); $('body').css('overflow', 'hidden'); }
    function cerrarModalVer() { $('#modal-ver-libro').removeClass('active'); $('body').css('overflow', ''); }

    $('#ver-cerrar, #ver-cancelar').on('click', cerrarModalVer);
    $('#modal-ver-libro').on('click', function (e) {
        if ($(e.target).is('#modal-ver-libro')) cerrarModalVer();
    });

    // Botón Agregar al carrito desde detalle del libro
    $('#btn-comprar').on('click', function () {
        if (!_libroActualId) return;
        if (typeof Carrito !== 'undefined') {
            Carrito.agregar(_libroActualId);
        }
    });

    // ============================================================
    //  MODAL – helpers
    // ============================================================
    function abrirModal() { $('#modal-libro').addClass('active'); $('body').css('overflow', 'hidden'); }
    function cerrarModal() { $('#modal-libro').removeClass('active'); $('body').css('overflow', ''); }
    function resetForm(action) {
        $('#form-libro')[0].reset();
        $('#f-id').val('');
        $('#f-mode').val(action || 'crear');
    }

    $('#modal-cerrar, #btn-cancelar').on('click', cerrarModal);
    $('#modal-libro').on('click', function (e) {
        if ($(e.target).is('#modal-libro')) cerrarModal();
    });
    $(document).on('keydown', function (e) {
        if (e.key === 'Escape') {
            cerrarModal();
            cerrarModalVer();
            cerrarMiniModal('#modal-nueva-categoria');
            cerrarMiniModal('#modal-nueva-editorial');
        }
    });

    // ============================================================
    //  MINI-MODAL: Nueva Categoría
    // ============================================================
    $('#btn-nueva-categoria').on('click', function () {
        $('#form-nueva-categoria')[0].reset();
        abrirMiniModal('#modal-nueva-categoria');
        $('#nc-nombre').focus();
    });

    $('#mini-cat-cerrar, #mini-cat-cancelar').on('click', function () {
        cerrarMiniModal('#modal-nueva-categoria');
    });

    $('#form-nueva-categoria').on('submit', function (e) {
        e.preventDefault();
        var nombre = $('#nc-nombre').val().trim();
        if (!nombre) { mostrarToast('El nombre es obligatorio', 'warning'); return; }

        $('#btn-guardar-categoria').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i>');

        $.post(CAT_URL, {
            action: 'crear',
            nombre: nombre,
            descripcion: $('#nc-descripcion').val().trim()
        }, function (resp) {
            if (resp.success) {
                var opt = $('<option>').val(resp.id).text(resp.nombre);
                // Agregar al select del modal principal y al filtro del toolbar
                $('#f-categoria').append(opt.clone()).val(resp.id);
                $('#filtro-categoria').append($('<option>').val(resp.id).text(resp.nombre));
                mostrarToast(resp.message, 'success');
                cerrarMiniModal('#modal-nueva-categoria');
            } else {
                mostrarToast(resp.message || 'Error al guardar', 'error');
            }
        }, 'json').fail(function () {
            mostrarToast('Error de conexión', 'error');
        }).always(function () {
            $('#btn-guardar-categoria').prop('disabled', false).html('<i class="fas fa-save"></i> Guardar Categoría');
        });
    });

    // ============================================================
    //  MINI-MODAL: Nueva Editorial
    // ============================================================
    $('#btn-nueva-editorial').on('click', function () {
        $('#form-nueva-editorial')[0].reset();
        abrirMiniModal('#modal-nueva-editorial');
        $('#ne-nombre').focus();
    });

    $('#mini-ed-cerrar, #mini-ed-cancelar').on('click', function () {
        cerrarMiniModal('#modal-nueva-editorial');
    });

    $('#form-nueva-editorial').on('submit', function (e) {
        e.preventDefault();
        var nombre = $('#ne-nombre').val().trim();
        if (!nombre) { mostrarToast('El nombre es obligatorio', 'warning'); return; }

        $('#btn-guardar-editorial').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i>');

        $.post(ED_URL, {
            action: 'crear',
            nombre: nombre,
            pais: $('#ne-pais').val().trim()
        }, function (resp) {
            if (resp.success) {
                var opt = $('<option>').val(resp.id).text(resp.nombre);
                // Agregar al select del modal principal y al filtro del toolbar
                $('#f-editorial').append(opt.clone()).val(resp.id);
                $('#filtro-editorial').append($('<option>').val(resp.id).text(resp.nombre));
                mostrarToast(resp.message, 'success');
                cerrarMiniModal('#modal-nueva-editorial');
            } else {
                mostrarToast(resp.message || 'Error al guardar', 'error');
            }
        }, 'json').fail(function () {
            mostrarToast('Error de conexión', 'error');
        }).always(function () {
            $('#btn-guardar-editorial').prop('disabled', false).html('<i class="fas fa-save"></i> Guardar Editorial');
        });
    });

    // Mini-modal helpers
    function abrirMiniModal(sel) { $(sel).addClass('active'); }
    function cerrarMiniModal(sel) { $(sel).removeClass('active'); }

    $(document).on('click', '.mini-modal-overlay', function (e) {
        if ($(e.target).hasClass('mini-modal-overlay')) cerrarMiniModal('#' + $(this).attr('id'));
    });

    // ============================================================
    //  TOAST notifications
    // ============================================================
    window.mostrarToast = function mostrarToast(msg, tipo) {
        tipo = tipo || 'success';
        var icons = { success: '✅', error: '❌', warning: '⚠️' };
        var toast = $('<div class="toast ' + tipo + '">' + (icons[tipo] || '') + ' ' + escHtml(msg) + '</div>');
        $('#toast-container').append(toast);
        setTimeout(function () { toast.remove(); }, 3000);
    };

    // ============================================================
    //  Utilidad: escapar HTML
    // ============================================================
    function escHtml(str) {
        if (!str) return '';
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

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

    // ============================================================
    //  DESCUENTO: Aplicar cupón en el carrito
    // ============================================================
    var descuentoActivo = null;

    $(document).on('click', '#btn-aplicar-cupon', function () {
        var codigo = $('#input-cupon').val().trim().toUpperCase();
        if (!codigo) { mostrarToast('Ingresa un código de cupón', 'warning'); return; }

        var $btn = $(this);
        $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i>');

        $.get(APP.baseUrl + '/ajax/descuentos.php', { action: 'validar', codigo: codigo }, function (resp) {
            if (resp.success) {
                descuentoActivo = resp;
                $('#cupon-info').text('🎉 ' + resp.porcentaje + '% de descuento aplicado').show();
                $('#input-cupon').prop('disabled', true);
                $('#btn-aplicar-cupon').html('<i class="fas fa-check"></i> Aplicado').prop('disabled', true);
                mostrarToast('Cupón ' + resp.codigo + ' aplicado: -' + resp.porcentaje + '%', 'success');
                // Notificar a carrito.js si existe
                if (typeof window.Carrito !== 'undefined' && window.Carrito.aplicarDescuento) {
                    window.Carrito.aplicarDescuento(resp.porcentaje);
                }
            } else {
                mostrarToast(resp.message || 'Cupón inválido', 'error');
                $btn.prop('disabled', false).html('<i class="fas fa-tag"></i> Aplicar');
            }
        }, 'json').fail(function () {
            mostrarToast('Error al validar el cupón', 'error');
            $btn.prop('disabled', false).html('<i class="fas fa-tag"></i> Aplicar');
        });
    });

    // Quitar cupón
    $(document).on('click', '#btn-quitar-cupon', function () {
        descuentoActivo = null;
        $('#input-cupon').val('').prop('disabled', false);
        $('#btn-aplicar-cupon').html('<i class="fas fa-tag"></i> Aplicar').prop('disabled', false);
        $('#cupon-info').hide();
        if (typeof window.Carrito !== 'undefined' && window.Carrito.aplicarDescuento) {
            window.Carrito.aplicarDescuento(0);
        }
        mostrarToast('Cupón eliminado', 'warning');
    });
});
