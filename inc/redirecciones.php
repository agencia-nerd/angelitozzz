<?php
defined('ABSPATH') || exit;

/*
 * URL del sitio anterior que siguen un patrón (specs/seo/migracion/mapeo.md, "regla del tema"). Las demás están en el
 * plugin Redirection, que responde antes. Solo actúa si la página da 404 y conserva los parámetros (?utm_source=…):
 * - /2019/04/11/<artículo>/  →  /<artículo>/, si el artículo existe;
 * - /courses/<curso>/…       →  la solución de ese curso (o el listado de soluciones).
 */
function angelitozzz_redirigir_url_vieja(): void
{
    if (!is_404()) {
        return;
    }

    $uri     = wp_unslash((string) ($_SERVER['REQUEST_URI'] ?? ''));
    $ruta    = (string) wp_parse_url($uri, PHP_URL_PATH);
    $destino = '';

    if (preg_match('#^/\d{4}/\d{2}/\d{2}/([^/]+)/?#', $ruta, $partes)) {
        $articulo = get_page_by_path(sanitize_title($partes[1]), OBJECT, 'post');
        $destino  = $articulo && $articulo->post_status === 'publish' ? (string) get_permalink($articulo) : '';
    } elseif (preg_match('#^/courses(?:/([^/]*)|$)#', $ruta, $partes)) {
        $destino = angelitozzz_solucion_de_curso_viejo($partes[1] ?? '');
    }

    if ($destino === '') {
        return;
    }

    $parametros = (string) wp_parse_url($uri, PHP_URL_QUERY);
    wp_safe_redirect($parametros !== '' ? $destino . '?' . $parametros : $destino, 301);
    exit;
}
// Prioridad 5: antes de redirect_canonical (10), que adivina la página por el slug.
add_action('template_redirect', 'angelitozzz_redirigir_url_vieja', 5);

/**
 * URL de la solución que reemplaza a un curso del sitio anterior, por su slug.
 */
function angelitozzz_solucion_de_curso_viejo(string $curso): string
{
    $soluciones = [
        'recien-nacidos'   => 'recien-nacidos-go',
        'a-dormir-por-fin' => 'a-dormir-por-fin',
        'taller'           => 'horarios-ideales',
    ];

    foreach ($soluciones as $inicio => $slug) {
        $solucion = str_starts_with($curso, $inicio) ? get_page_by_path($slug, OBJECT, 'solucion') : null;
        if ($solucion && $solucion->post_status === 'publish') {
            return (string) get_permalink($solucion);
        }
    }

    return (string) (get_post_type_archive_link('solucion') ?: home_url('/soluciones-de-sueno/'));
}
