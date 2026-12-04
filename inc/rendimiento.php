<?php
defined('ABSPATH') || exit;

/*
 * Carga de recursos para PageSpeed (2026-12-04): precargas, tamaño del logo y jQuery diferido.
 */

// Precarga las tipografías de texto y, donde se usa, el fondo de nubes (es lo más grande de la primera pantalla).
function angelitozzz_precargas(): void
{
    $manifest = angelitozzz_is_vite_dev() ? null : angelitozzz_get_manifest();
    if (!$manifest) {
        return;
    }

    $dist = get_template_directory_uri() . '/dist/';

    foreach (['400', '500', '600'] as $peso) {
        $archivo = $manifest["src/fonts/barlow-condensed-latin-$peso-normal.woff2"]['file'] ?? '';
        if ($archivo !== '') {
            echo '<link rel="preload" href="' . esc_url($dist . $archivo) . '" as="font" type="font/woff2" crossorigin>' . "\n";
        }
    }

    $nubes = $manifest['src/img/pagina-fondo-nubes.svg']['file'] ?? '';
    if ($nubes !== '' && (is_front_page() || is_post_type_archive('solucion') || is_singular('solucion'))) {
        echo '<link rel="preload" href="' . esc_url($dist . $nubes) . '" as="image" type="image/svg+xml" fetchpriority="high">' . "\n";
    }
}
add_action('wp_head', 'angelitozzz_precargas', 2);

// El logo se ve a 87 px de ancho: el navegador elige la versión chica y no le quita prioridad a la foto principal.
function angelitozzz_logo_atributos(array $atributos): array
{
    $atributos['sizes']         = '87px';
    $atributos['fetchpriority'] = 'auto';

    return $atributos;
}
add_filter('get_custom_logo_image_attributes', 'angelitozzz_logo_atributos');

// jQuery no frena la primera pintura. WordPress lo carga normal si otro script de la página lo necesita antes.
// Carrito, pago y cuenta quedan como estaban: la pasarela puede usar jQuery suelto en la página.
function angelitozzz_jquery_diferido(): void
{
    if (function_exists('is_woocommerce') && (is_cart() || is_checkout() || is_account_page())) {
        return;
    }

    wp_script_add_data('jquery-core', 'strategy', 'defer');
    wp_script_add_data('jquery-migrate', 'strategy', 'defer');
}
add_action('wp_enqueue_scripts', 'angelitozzz_jquery_diferido', 20);
