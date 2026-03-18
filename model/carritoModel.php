<?php
// ============================================================
//  model/carritoModel.php – Gestión del carrito vía Session
// ============================================================

class CarritoModel
{
    // Clave de sesión
    private const KEY = 'libreria_carrito';

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (!isset($_SESSION[self::KEY])) {
            $_SESSION[self::KEY] = [];
        }
    }

    // ── Obtener todos los ítems ──────────────────────────────
    public function listar(): array
    {
        return array_values($_SESSION[self::KEY]);
    }

    // ── Agregar o incrementar ────────────────────────────────
    public function agregar(int $id, array $datos): void
    {
        if (isset($_SESSION[self::KEY][$id])) {
            $_SESSION[self::KEY][$id]['cantidad']++;
        } else {
            $_SESSION[self::KEY][$id] = [
                'id_libro'  => $id,
                'titulo'    => $datos['titulo']    ?? 'Sin título',
                'autor'     => $datos['autor']     ?? '',
                'precio'    => (float)($datos['precio'] ?? 0),
                'imagen'    => $datos['imagen']    ?? '',
                'categoria' => $datos['categoria'] ?? '',
                'stock'     => (int)($datos['stock'] ?? 0),
                'cantidad'  => 1,
            ];
        }
    }

    // ── Actualizar cantidad de un ítem ───────────────────────
    public function actualizar(int $id, int $cantidad): bool
    {
        if (!isset($_SESSION[self::KEY][$id])) return false;
        if ($cantidad <= 0) {
            $this->eliminar($id);
        } else {
            $max = $_SESSION[self::KEY][$id]['stock'];
            $_SESSION[self::KEY][$id]['cantidad'] = ($max > 0 && $cantidad > $max) ? $max : $cantidad;
        }
        return true;
    }

    // ── Eliminar un ítem ────────────────────────────────────
    public function eliminar(int $id): bool
    {
        if (!isset($_SESSION[self::KEY][$id])) return false;
        unset($_SESSION[self::KEY][$id]);
        return true;
    }

    // ── Vaciar carrito ──────────────────────────────────────
    public function limpiar(): void
    {
        $_SESSION[self::KEY] = [];
    }

    // ── Total monetario ─────────────────────────────────────
    public function total(): float
    {
        $t = 0;
        foreach ($_SESSION[self::KEY] as $item) {
            $t += $item['precio'] * $item['cantidad'];
        }
        return round($t, 2);
    }

    // ── Conteo de ítems (suma de cantidades) ────────────────
    public function count(): int
    {
        $c = 0;
        foreach ($_SESSION[self::KEY] as $item) {
            $c += $item['cantidad'];
        }
        return $c;
    }
}
