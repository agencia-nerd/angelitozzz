<?php

/**
 * Página de entradas del blog (specs/blog.md). WordPress la usa para la página fijada en Ajustes → Lectura.
 * Hero (buscador, pastillas de categoría y edad) y el listado de la consulta principal, que wp-query filtra y
 * pagina, con la columna de series (blog-listado).
 */

defined('ABSPATH') || exit;

get_header();

$blog_id = (int) get_option('page_for_posts');
$hero    = get_field('blog_hero', $blog_id) ?: [];
?>

<main id="main-content">
    <?php
    get_template_part('template-parts/components/hero-blog', null, [
        'antetitulo' => (string) ($hero['antetitulo'] ?? ''),
        'titulo'     => (string) get_post_field('post_title', $blog_id),
        'bajada'     => (string) ($hero['bajada'] ?? ''),
        'activa'     => '',
    ]);

    get_template_part('template-parts/components/blog-listado', null, [
        'titulo' => __('Todos los artículos', 'angelitozzz'),
    ]);
    ?>
</main>

<?php
get_footer();
