<?php
defined('ABSPATH') || exit;

/*
 * Blog nuevo (specs/blog.md, specs/articulo-blog.md, specs/plan/blog-mapa.md):
 * - el orden de las pastillas de categoría (campo blog_categorias_orden de la página Blog);
 * - la serie: orden de lectura (de la primera parte a la última) y datos para el índice del artículo;
 * - la edad: /edad/<slug>/ redirige al filtro del Blog y sale del sitemap de Yoast.
 */

/**
 * Slugs de categoría en el orden del campo blog_categorias_orden (sin repetidos).
 */
function angelitozzz_blog_orden_categorias(): array
{
    $blog_id = (int) get_option('page_for_posts');
    $grupo   = $blog_id ? (get_field('blog_categorias', $blog_id) ?: []) : [];
    $slugs   = [];

    foreach ((array) ($grupo['orden'] ?? []) as $fila) {
        $termino = $fila['categoria'] ?? null;
        $termino = is_numeric($termino) ? get_term((int) $termino, 'category') : $termino;
        if ($termino instanceof WP_Term && !in_array($termino->slug, $slugs, true)) {
            $slugs[] = $termino->slug;
        }
    }

    return $slugs;
}

/**
 * Ordena una lista de elementos con clave 'slug': primero los del campo, en su orden; el resto
 * al final, como venían (la lista de wp-query llega en orden alfabético).
 */
function angelitozzz_blog_ordenar_categorias(array $items): array
{
    $orden = array_flip(angelitozzz_blog_orden_categorias());
    $total = count($orden);

    $con_indice = [];
    foreach (array_values($items) as $i => $item) {
        $con_indice[] = [$orden[$item['slug']] ?? $total + $i, $item];
    }
    usort($con_indice, static fn(array $a, array $b): int => $a[0] <=> $b[0]);

    return array_column($con_indice, 1);
}

/**
 * La serie de una entrada: el término, sus entradas en orden de lectura (fecha ascendente) y la
 * posición de la entrada (1 = primera parte). null si la entrada no tiene serie.
 */
function angelitozzz_blog_serie(int $post_id): ?array
{
    $terminos = get_the_terms($post_id, 'serie');
    if (!is_array($terminos) || !$terminos) {
        return null;
    }
    $termino = $terminos[0];

    // Lista secundaria de solo lectura: no toca la consulta principal.
    $ids = array_map('intval', get_posts([
        'post_type'        => 'post',
        'post_status'      => 'publish',
        'posts_per_page'   => -1,
        'fields'           => 'ids',
        'orderby'          => 'date',
        'order'            => 'ASC',
        'no_found_rows'    => true,
        'suppress_filters' => false,
        'tax_query'        => [[
            'taxonomy' => 'serie',
            'field'    => 'term_id',
            'terms'    => (int) $termino->term_id,
        ]],
    ]));

    $posicion = array_search($post_id, $ids, true);

    return [
        'termino'  => $termino,
        'entradas' => $ids,
        'posicion' => $posicion === false ? 0 : $posicion + 1,
    ];
}

/**
 * El archivo de una serie se lee en orden: de la primera parte a la última, todas en una página.
 * Prioridad 30: después del motor de wp-query (20), que fija la paginación del listado.
 */
function angelitozzz_blog_orden_serie(WP_Query $query): void
{
    if (is_admin() || !$query->is_main_query() || !$query->is_tax('serie')) {
        return;
    }
    $query->set('orderby', 'date');
    $query->set('order', 'ASC');
    $query->set('posts_per_page', -1);
}
add_action('pre_get_posts', 'angelitozzz_blog_orden_serie', 30);

/**
 * /edad/<slug>/ no tiene plantilla: es el filtro de edad del Blog.
 */
function angelitozzz_blog_edad_redireccion(): void
{
    if (!is_tax('edad')) {
        return;
    }
    $termino = get_queried_object();
    $blog_id = (int) get_option('page_for_posts');
    if (!$termino instanceof WP_Term || !$blog_id) {
        return;
    }
    wp_safe_redirect(add_query_arg('edades', $termino->slug, get_permalink($blog_id)), 301);
    exit;
}
add_action('template_redirect', 'angelitozzz_blog_edad_redireccion');

/**
 * La edad no tiene páginas propias: fuera del sitemap de Yoast.
 */
function angelitozzz_blog_sitemap_sin_edad($excluir, $taxonomia)
{
    return $taxonomia === 'edad' ? true : $excluir;
}
add_filter('wpseo_sitemap_exclude_taxonomy', 'angelitozzz_blog_sitemap_sin_edad', 10, 2);
