<?php
defined('ABSPATH') || exit;

/*
 * Tipo de contenido `solucion` (specs/soluciones-de-sueno.md y specs/solucion.md).
 * El tipo lo registra ACF desde acf-json/, con sus URL del spec (/soluciones-de-sueno/ y /soluciones-de-sueno/<slug>/).
 * Aquí: la tarjeta de producto-card de una solución (listado y relacionados). El botón de WhatsApp de las landings es angelitozzz_whatsapp() (inc/helpers/whatsapp.php).
 */

// Las URL del tipo necesitan refrescar las reglas de reescritura una sola vez (también al publicar el tema).
function angelitozzz_solucion_refrescar_reglas(): void
{
    $version = '2';
    if (get_option('angelitozzz_solucion_reglas') !== $version && post_type_exists('solucion')) {
        flush_rewrite_rules(false);
        update_option('angelitozzz_solucion_reglas', $version, false);
    }
}
add_action('init', 'angelitozzz_solucion_refrescar_reglas', 99);

/**
 * Argumentos de producto-card para una solución.
 * - 'completa' (listado): con descripción y beneficios; la etiqueta lleva el precio del producto.
 * - 'inicio' (¿Cómo puedo ayudarte?): con descripción, sin beneficios y sin precio, como en su diseño.
 * - 'corta' (relacionados): edad con el precio y botón "Más información".
 * Nombre, foto y edad según el Tipo de landing (inc/soluciones-curso.php); etiqueta e ícono, los del hero.
 * Sin ningún curso a la venta, la etiqueta de la esquina dice "En preparación" (sin ícono) en vez de la del cliente.
 */
function angelitozzz_solucion_tarjeta_args(int $post_id, string $variante = 'completa'): array
{
    $tarjeta = get_field('solucion_tarjeta', $post_id) ?: [];
    $hero    = get_field('solucion_hero', $post_id) ?: [];
    $url     = (string) get_permalink($post_id);
    $args    = [
        'imagen'         => angelitozzz_solucion_imagen($post_id),
        'titulo'         => angelitozzz_solucion_nombre($post_id),
        'etiqueta_icono' => (string) ($hero['etiqueta_icono'] ?? 'ninguno'),
    ];
    $edad_tarjeta = angelitozzz_solucion_edad($post_id);
    $etiqueta     = trim((string) ($hero['etiqueta'] ?? ''));
    // Precio del producto de Woo de sus cursos (inc/woocommerce/precios.php).
    $precio     = function_exists('angelitozzz_solucion_precio')
        ? angelitozzz_solucion_precio($post_id)
        : ['actual' => '', 'desde' => false];
    $preparando = [
        'etiqueta'       => __('En preparación', 'angelitozzz'),
        'etiqueta_icono' => 'ninguno',
    ];
    $a_la_venta = function_exists('angelitozzz_solucion_a_la_venta') && angelitozzz_solucion_a_la_venta($post_id, $precio);

    if ($variante === 'corta') {
        $edad = trim($edad_tarjeta, '() ');
        if ($precio['actual'] !== '') {
            $edad .= ($edad !== '' ? ' · ' : '') . ($precio['desde'] ? __('Desde', 'angelitozzz') . ' ' : '') . $precio['actual'];
        }

        return ($a_la_venta ? [] : $preparando) + $args + [
            'etiqueta' => $etiqueta,
            'edad'     => $edad,
            'boton'    => ['title' => __('Más información', 'angelitozzz'), 'url' => $url],
        ];
    }

    $boton = ['title' => (string) ($tarjeta['boton'] ?? ''), 'url' => $url];
    if ($variante === 'inicio') {
        return ($a_la_venta ? [] : $preparando) + $args + [
            'etiqueta'    => $etiqueta,
            'edad'        => $edad_tarjeta,
            'descripcion' => (string) ($tarjeta['descripcion'] ?? ''),
            'boton'       => $boton,
        ];
    }

    $beneficios = array_values(array_filter(array_map(
        static fn($fila) => trim((string) ($fila['texto'] ?? '')),
        (array) ($tarjeta['beneficios'] ?? [])
    )));

    // Etiqueta del listado como en el diseño: "<etiqueta> · <precio>" ("Nuevo · $67", "Curso Online · Desde $37").
    // El precio nunca se escribe en el campo: sale del producto de Woo (precio de lanzamiento si lo hay, sin "antes").
    if ($precio['actual'] !== '') {
        $precio_texto = ($precio['desde'] ? __('Desde', 'angelitozzz') . ' ' : '') . $precio['actual'];
        $etiqueta     = $etiqueta !== '' ? $etiqueta . ' · ' . $precio_texto : $precio_texto;
    }

    return ($a_la_venta ? [] : $preparando) + $args + [
        'etiqueta'    => $etiqueta,
        'edad'        => $edad_tarjeta,
        'descripcion' => (string) ($tarjeta['descripcion'] ?? ''),
        'beneficios'  => $beneficios,
        'boton'       => $boton,
    ];
}
