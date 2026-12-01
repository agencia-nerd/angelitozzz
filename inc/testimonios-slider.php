<?php

defined('ABSPATH') || exit;

/*
 * Tarjetas del slider de testimonios (template-parts/components/testimonios-slider.php): salen solas de los
 * testimonios publicados del tipo `testimonio`. Inicio muestra todos; Mundo Angelitozzz, solo su categoría.
 */

/**
 * Filas para el argumento `testimonios` del slider: texto, autora, detalle (edad del bebé) y estrellas.
 *
 * @param string $categoria Slug de categoria_testimonio ('' = todos).
 * @return array<int, array{texto: string, autora: string, detalle: string, estrellas: int}>
 */
function angelitozzz_testimonios_slider_items(string $categoria = ''): array
{
    $consulta = [
        'post_type'        => 'testimonio',
        'post_status'      => 'publish',
        'posts_per_page'   => -1,
        'orderby'          => ['date' => 'DESC', 'ID' => 'DESC'],
        'no_found_rows'    => true,
        'suppress_filters' => false,
    ];

    if ($categoria !== '') {
        $consulta['tax_query'] = [[
            'taxonomy' => 'categoria_testimonio',
            'field'    => 'slug',
            'terms'    => $categoria,
        ]];
    }

    $items = [];
    foreach (get_posts($consulta) as $testimonio) {
        $ficha = get_field('testimonio_ficha', $testimonio->ID) ?: [];

        $items[] = [
            'texto'     => trim(wp_strip_all_tags((string) $testimonio->post_content)),
            'autora'    => get_the_title($testimonio),
            'detalle'   => (string) ($ficha['edad'] ?? ''),
            'estrellas' => (int) ($ficha['estrellas'] ?? 5) ?: 5,
        ];
    }

    return $items;
}
