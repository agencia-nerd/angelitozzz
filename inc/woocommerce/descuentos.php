<?php
defined('ABSPATH') || exit;

/*
 * Descuento por cantidad de las soluciones por etapas (specs/solucion.md → compra).
 * Desde el plugin 0.20.0 lo aplica el plugin angelitozzz-cursos (includes/descuentos.php, con
 * woocommerce_cart_calculate_fees): el tema solo le pasa la escala que vive en el ACF de cada solución,
 * con el filtro angelitozzz_cursos_descuentos_cantidad (como el número de WhatsApp en inc/cursos-whatsapp.php).
 * Si el carrito tiene N cursos (no regalo) de las etapas de una solución y su repetidor solucion_compra.descuentos
 * tiene una fila con cantidad N, el plugin agrega un cargo negativo "Descuento <solución>" = total − suma de sus
 * precios. Ejemplo de Horarios Ideales: 2 etapas de $37 → $67 (−$7); 3 → $97 (−$14).
 */

/**
 * Soluciones por etapas con su escala: [post_id => ['titulo', 'cursos' => int[], 'escala' => [cantidad => total]]].
 *
 * @return array<int, array{titulo: string, cursos: int[], escala: array<int, float>}>
 */
function angelitozzz_descuentos_etapas(): array
{
    static $cache = null;
    if ($cache !== null) {
        return $cache;
    }

    // Sin campo de tipo (2026-11-29): son de etapas las que tienen un bloque `etapas` con cursos, que se
    // comprueba abajo con angelitozzz_solucion_cursos_etapas().
    $cache = [];
    $ids   = get_posts([
        'post_type'      => 'solucion',
        'post_status'    => 'publish',
        'posts_per_page' => -1,
        'fields'         => 'ids',
        'no_found_rows'  => true,
    ]);

    foreach ($ids as $id) {
        $escala = [];
        foreach ((array) ((get_field('solucion_compra', $id) ?: [])['descuentos'] ?? []) as $fila) {
            $cantidad = (int) ($fila['cantidad'] ?? 0);
            $total    = (float) ($fila['total'] ?? 0);
            if ($cantidad > 1 && $total > 0) {
                $escala[$cantidad] = $total;
            }
        }
        $cursos = angelitozzz_solucion_cursos_etapas((int) $id);
        if ($escala && $cursos) {
            $cache[(int) $id] = ['titulo' => get_the_title($id), 'cursos' => $cursos, 'escala' => $escala];
        }
    }
    return $cache;
}

add_filter('angelitozzz_cursos_descuentos_cantidad', static function ($grupos): array {
    return array_merge(is_array($grupos) ? $grupos : [], array_values(angelitozzz_descuentos_etapas()));
});
