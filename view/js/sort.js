/* ============================================================
   sort.js – Ordenamiento de columnas en la tabla de libros
   ============================================================ */

(function () {
    'use strict';

    // Estado del sort: columna activa y dirección
    var sortState = { col: null, dir: 'asc' };

    // Map de columna → clave en el objeto libro
    var colMap = {
        titulo: function (l) { return (l.titulo || '').toLowerCase(); },
        autor: function (l) { return (l.autor || '').toLowerCase(); },
        isbn: function (l) { return (l.isbn || '').toLowerCase(); },
        categoria: function (l) { return (l.categoria || '').toLowerCase(); },
        editorial: function (l) { return (l.editorial || '').toLowerCase(); },
        anio: function (l) { return parseInt(l.anio_pub) || 0; },
        precio: function (l) { return parseFloat(l.precio) || 0; },
        stock: function (l) { return parseInt(l.stock) || 0; },
        estado: function (l) { return parseInt(l.estado) || 0; },
    };

    /* ── Inicializar: adjuntar eventos a los <th sortable> ──── */
    window.initSort = function (getLibrosFn, renderFn) {
        $(document).off('click.sort', 'thead th.sortable');
        $(document).on('click.sort', 'thead th.sortable', function () {
            var col = $(this).data('col');

            if (sortState.col === col) {
                // Ciclo: asc → desc → none
                if (sortState.dir === 'asc') { sortState.dir = 'desc'; }
                else if (sortState.dir === 'desc') { sortState.col = null; sortState.dir = 'asc'; }
            } else {
                sortState.col = col;
                sortState.dir = 'asc';
            }

            // Actualizar íconos en todos los headers
            $('thead th.sortable').each(function () {
                var $ico = $(this).find('.sort-icon');
                var c = $(this).data('col');
                if (c === sortState.col) {
                    $ico.html(sortState.dir === 'asc' ? '↑' : '↓');
                    $(this).addClass('sort-active');
                } else {
                    $ico.html('⇅');
                    $(this).removeClass('sort-active');
                }
            });

            // Re-renderizar con datos ordenados
            var libros = getLibrosFn();
            renderFn(sortarLibros(libros));
        });
    };

    /* ── Ordenar array de libros ────────────────────────────── */
    window.sortarLibros = function (libros) {
        if (!sortState.col || !colMap[sortState.col]) return libros;
        var fn = colMap[sortState.col];
        var dir = sortState.dir === 'asc' ? 1 : -1;
        return libros.slice().sort(function (a, b) {
            var av = fn(a), bv = fn(b);
            if (av < bv) return -dir;
            if (av > bv) return dir;
            return 0;
        });
    };

    /* ── Exponer estado por si app.js lo necesita ───────────── */
    window.getSortState = function () { return sortState; };

    /* ── Reset al recargar una nueva lista ─────────────────── */
    window.resetSort = function () {
        sortState = { col: null, dir: 'asc' };
        $('thead th.sortable').each(function () {
            $(this).find('.sort-icon').html('⇅');
            $(this).removeClass('sort-active');
        });
    };

}());
