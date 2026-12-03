<?php

/**
 * Archivo de una etiqueta de tema del blog (specs/blog.md, notas de página): el mismo hero y listado
 * que el Blog, con el h1 "Tema: <nombre>" y sin pastilla de categoría activa. wp-query filtra y pagina.
 */

defined('ABSPATH') || exit;

get_header();

$termino     = get_queried_object();
$nombre      = $termino instanceof WP_Term ? $termino->name : '';
$descripcion = $termino instanceof WP_Term ? trim(wp_strip_all_tags($termino->description)) : '';

// El resto de textos del hero son los de la página de entradas (Ajustes → Lectura).
$hero = get_field('blog_hero', (int) get_option('page_for_posts')) ?: [];
?>

<main id="main-content">
    <?php
    get_template_part('template-parts/components/hero-blog', null, [
        'antetitulo' => (string) ($hero['antetitulo'] ?? ''),
        'titulo'     => sprintf(__('Tema: %s', 'angelitozzz'), $nombre),
        'bajada'     => $descripcion !== '' ? $descripcion : (string) ($hero['bajada'] ?? ''),
        'activa'     => '',
    ]);

    get_template_part('template-parts/components/blog-listado', null, [
        'titulo'      => sprintf(__('Artículos sobre %s', 'angelitozzz'), $nombre),
        'tema_actual' => $termino instanceof WP_Term ? $termino->slug : '',
    ]);
    ?>
</main>

<?php
get_footer();
