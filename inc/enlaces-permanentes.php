<?php
defined('ABSPATH') || exit;

/**
 * Enlaces permanentes del blog, iguales a los del sitio anterior para no perder posicionamiento
 * (specs/plan/blog-mapa.md y specs/seo/migracion/):
 * - entradas:    /<entrada>/
 * - categorías:  /category/<slug>/
 * - etiquetas:   /tag/<slug>/
 * La página del blog sigue en /blog/ (es una página, no una base).
 *
 * Se fija una sola vez por versión y solo si los ajustes siguen en un valor que puso el tema
 * (vacío o el /blog/ de la versión 7): no pisa lo que se elija desde Ajustes → Enlaces permanentes.
 * Las URL viejas de producción que cambian se redirigen aparte (fase F del plan del blog).
 */
const ANGELITOZZZ_ENLACES_VERSION = '8';

function angelitozzz_enlaces_permanentes()
{
    global $wp_rewrite;

    if (get_option('angelitozzz_enlaces_version') === ANGELITOZZZ_ENLACES_VERSION) {
        return;
    }

    $cambio = false;

    if (in_array((string) get_option('permalink_structure'), ['', '/blog/%postname%/'], true)) {
        // set_*() guardan la opción y reinician $wp_rewrite con el valor nuevo.
        $wp_rewrite->set_permalink_structure('/%postname%/');
        $cambio = true;
    }

    // El admin guarda la base con barra inicial ("/categoria"): se compara sin ella.
    // Vacía = la base por defecto de WordPress (/category/).
    if (in_array(trim((string) get_option('category_base'), '/'), ['categoria', 'blog/categoria'], true)) {
        $wp_rewrite->set_category_base('');
        $cambio = true;
    }

    if ($cambio) {
        // La taxonomía category ya se registró con la base anterior: se vuelve a registrar
        // para que las reglas nuevas usen la base actual.
        create_initial_taxonomies();
        flush_rewrite_rules(false);
    }

    update_option('angelitozzz_enlaces_version', ANGELITOZZZ_ENLACES_VERSION);
    delete_option('angelitozzz_categoria_base_ok');
}
add_action('init', 'angelitozzz_enlaces_permanentes', 20);

/**
 * Las taxonomías y tipos propios no llevan el frente de la estructura de las entradas.
 * Con /%postname%/ el frente está vacío; esto los protege si alguien vuelve a poner un prefijo.
 */
function angelitozzz_enlaces_taxonomias(array $args, string $taxonomia): array
{
    if (in_array($taxonomia, ['categoria_testimonio', 'edad', 'serie'], true)) {
        $args = angelitozzz_enlaces_sin_frente($args);
    }

    return $args;
}
add_filter('register_taxonomy_args', 'angelitozzz_enlaces_taxonomias', 10, 2);

/**
 * Soluciones (/soluciones-de-sueno/<slug>/) y testimonios (/testimonios/): ACF los registra con with_front.
 */
function angelitozzz_enlaces_tipos(array $args, string $tipo): array
{
    if (in_array($tipo, ['solucion', 'testimonio'], true)) {
        $args = angelitozzz_enlaces_sin_frente($args);
    }

    return $args;
}
add_filter('register_post_type_args', 'angelitozzz_enlaces_tipos', 10, 2);

/**
 * Quita el frente de los argumentos de registro. ACF puede mandar `rewrite` como
 * array, como `true` o vacío: si no es `false`, queda un array con `with_front` en false.
 */
function angelitozzz_enlaces_sin_frente(array $args): array
{
    if (($args['rewrite'] ?? true) === false) {
        return $args;
    }

    $rewrite = is_array($args['rewrite'] ?? null) ? $args['rewrite'] : [];
    $rewrite['with_front'] = false;
    $args['rewrite'] = $rewrite;

    return $args;
}
