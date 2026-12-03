<?php

/**
 * Archivo de una serie del blog (/serie/<slug>/, specs/blog.md): el hero del Blog sin la fila de edad y
 * la grilla del blog con las partes numeradas en orden de lectura, todas en una página
 * (orden en inc/blog-taxonomias.php).
 */

defined('ABSPATH') || exit;

get_header();

$termino     = get_queried_object();
$nombre      = $termino instanceof WP_Term ? $termino->name : '';
$total       = $termino instanceof WP_Term ? (int) $termino->count : 0;
$descripcion = $termino instanceof WP_Term ? trim(wp_strip_all_tags($termino->description)) : '';

$hero = get_field('blog_hero', (int) get_option('page_for_posts')) ?: [];
?>

<main id="main-content">
    <?php
    get_template_part('template-parts/components/hero-blog', null, [
        'antetitulo' => sprintf(_n('Serie · %s artículo', 'Serie · %s artículos', $total, 'angelitozzz'), number_format_i18n($total)),
        'titulo'     => $nombre,
        'bajada'     => $descripcion !== '' ? $descripcion : (string) ($hero['bajada'] ?? ''),
        'activa'     => '',
        'edad'       => false,
    ]);

    // La grilla del blog (mismas zonas de wp-query: pastillas y buscador funcionan sin recargar desde aquí),
    // con el número de orden en cada tarjeta.
    get_template_part('template-parts/components/blog-listado', null, [
        'titulo'   => sprintf(__('Partes de la serie %s', 'angelitozzz'), $nombre),
        'numerado'     => true,
        'serie_actual' => $termino instanceof WP_Term ? $termino->slug : '',
    ]);
    ?>
</main>

<?php
get_footer();
