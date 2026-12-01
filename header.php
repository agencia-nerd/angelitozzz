<?php

/**
 * Cabecera del sitio (specs/opciones.md: cintillo-promociones, header).
 * Cintillo y header salen en todas las páginas; ninguna plantilla los repite.
 */

defined('ABSPATH') || exit;

$cintillo = get_field('opciones_cintillo_promociones', 'option') ?: [];

// Enlaces del diseño, solo mientras las ubicaciones no tengan un menú asignado (Apariencia > Menús).
$menu_principal = [
    ['texto' => 'Soluciones de Sueño', 'url' => '/soluciones-de-sueno/'],
    ['texto' => 'Blog', 'url' => '/blog/'],
    ['texto' => 'Mundo Angelitozzz', 'url' => '/mundo-angelitozzz/'],
    ['texto' => 'Conoce a Bárbara', 'url' => '/conoce-a-barbara/'],
    ['texto' => 'Testimonios', 'url' => '/testimonios/'],
];
$menu_derecha = [
    ['texto' => 'Contacto', 'url' => '/contacto/'],
];
// Cuenta: sin sesión, "Iniciar sesión" con vuelta a esta página (el plugin no la anida si ya estás en una
// página de acceso); con sesión, "Mi cuenta" lleva a la página de inicio de cada rol (alumna: /cuenta/;
// quien gestiona cursos, instructora o administradora como Bárbara: /administrador/). El carrito abre el drawer (template-parts/modals/carrito.php) y, sin JS,
// lleva a la página del carrito. La cantidad es template-parts/components/carrito-cuenta.php, que Woo cambia sin
// recargar con sus fragmentos (inc/woocommerce/carrito.php).
$con_sesion = is_user_logged_in();
if (function_exists('angelitozzz_cursos_url_login') && function_exists('angelitozzz_cursos_inicio_de')) {
    $url_cuenta = $con_sesion
        ? angelitozzz_cursos_inicio_de(get_current_user_id())
        : angelitozzz_cursos_url_login(home_url(add_query_arg([])));
} else {
    $url_cuenta = $con_sesion ? home_url('/cuenta/') : wp_login_url();
}
$cuenta           = ['url' => $url_cuenta, 'title' => $con_sesion ? __('Mi cuenta', 'angelitozzz') : __('Iniciar sesión', 'angelitozzz'), 'target' => ''];
$carrito          = ['url' => function_exists('wc_get_cart_url') ? wc_get_cart_url() : home_url('/carrito/'), 'title' => __('Carrito', 'angelitozzz'), 'target' => ''];

$clase_cuenta  = 'flex h-[46px] items-center gap-2 rounded-full border border-neutro bg-blanco pl-[14px] pr-[18px] text-rotulo-s text-marca focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-marca';
$clase_carrito = 'relative flex size-[46px] items-center justify-center rounded-full border border-neutro bg-blanco text-marca focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-marca';
$attrs_cuenta  = angelitozzz_link_attrs($cuenta, ['class' => $clase_cuenta]);
$attrs_carrito = angelitozzz_link_attrs($carrito, ['class' => $clase_carrito]);
$icono_persona = '<svg class="size-[22px] shrink-0" viewBox="0 0 22 22" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="11" cy="7.33" r="4.13" /><path d="M3.67 19.25a7.33 7.33 0 0 1 14.66 0" /></svg>';
// "Iniciar sesión": el mismo enlace en la barra (escritorio) y en el panel del menú móvil.
$cuenta_html = '<a' . ($attrs_cuenta !== '' ? $attrs_cuenta : ' class="' . esc_attr($clase_cuenta) . '" aria-disabled="true"') . '>'
    . $icono_persona . '<span class="whitespace-nowrap">' . esc_html($cuenta['title']) . '</span></a>';
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>
    <a class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded-full focus:bg-blanco focus:px-5 focus:py-3 focus:text-rotulo focus:text-marca" href="#main-content"><?= esc_html__('Saltar al contenido', 'angelitozzz') ?></a>

    <?php get_template_part('template-parts/components/cintillo-promociones', null, [
        'texto' => (string) ($cintillo['texto'] ?? ''),
        'modal' => 'modal-coach',
    ]); ?>

    <?php // Fijo arriba; se oculta al bajar y aparece al subir (src/js/modules/header-scroll.js). Con la barra de WordPress, debajo de ella (en ≤ 600 px esa barra no es fija). ?>
    <header class="sticky top-[var(--wp-admin--admin-bar--height,0px)] z-30 bg-fondo shadow-header transition-transform duration-300 ease-out motion-reduce:transition-none data-oculto:-translate-y-full max-[600px]:top-0" data-header>
        <div class="mx-auto flex max-w-[1364px] items-center justify-between gap-6 px-4 py-4">
            <div class="shrink-0 [&_img]:h-[63px] [&_img]:w-auto max-lg:[&_img]:h-12">
                <?php if (has_custom_logo()) : ?>
                    <?php the_custom_logo(); ?>
                <?php else : ?>
                    <a class="text-h4 text-marca" href="<?= esc_url(home_url('/')) ?>" rel="home"><?php bloginfo('name'); ?></a>
                <?php endif; ?>
            </div>

            <nav class="max-lg:hidden" aria-label="<?= esc_attr__('Principal', 'angelitozzz') ?>">
                <?php angelitozzz_menu('principal', $menu_principal, [
                    'clase'        => 'flex items-center gap-6 text-cuerpo-s xl:gap-11 [&_a:hover]:text-marca [&_a]:whitespace-nowrap [&_[aria-current]]:text-marca',
                    'clase_enlace' => '',
                ]); ?>
            </nav>

            <div class="flex items-center gap-[38px] max-lg:gap-3">
                <nav class="max-lg:hidden" aria-label="<?= esc_attr__('Contacto', 'angelitozzz') ?>">
                    <?php angelitozzz_menu('cabecera-derecha', $menu_derecha, [
                        'clase'        => 'flex items-center gap-6 text-cuerpo [&_a:hover]:text-marca [&_[aria-current]]:text-marca',
                        'clase_enlace' => '',
                    ]); ?>
                </nav>
                <div class="flex items-center gap-3">
                    <div class="max-lg:hidden"><?= $cuenta_html ?></div>

                    <a<?= $attrs_carrito !== '' ? $attrs_carrito : ' class="' . esc_attr($clase_carrito) . '" aria-disabled="true"' ?><?php angelitozzz_modal_trigger_attrs('carrito', ['link' => true]); ?>>
                        <svg class="h-5 w-[23px]" viewBox="0 0 22.67 20.23" fill="none" stroke="currentColor" stroke-width="1.29" stroke-linecap="round" aria-hidden="true" focusable="false"><path d="M.65.65h2.7l4.03 13.39c.22.73.89 1.23 1.65 1.23h9.23c.75 0 1.42-.49 1.65-1.21l2.04-6.48c.35-1.12-.48-2.25-1.65-2.25H5.19" /><circle cx="17.82" cy="18.39" r="1.2" /><circle cx="9.87" cy="18.39" r="1.2" /></svg>
                        <?php get_template_part('template-parts/components/carrito-cuenta'); ?>
                    </a>

                    <button type="button" class="group flex size-[46px] items-center justify-center rounded-full border border-neutro bg-blanco text-marca focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-marca lg:hidden" aria-expanded="false" aria-controls="menu-movil" data-menu-toggle>
                        <span class="sr-only"><?= esc_html__('Menú', 'angelitozzz') ?></span>
                        <svg class="size-[22px]" viewBox="0 0 22 22" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" aria-hidden="true" focusable="false">
                            <?php // Abierto (aria-expanded="true"): la raya de arriba y la de abajo bajan/suben al centro y giran (X); la del medio se recoge. ?>
                            <path class="origin-[11px_11px] transition-[transform,opacity,scale] duration-300 ease-out [transform-box:view-box] group-aria-expanded:[transform:rotate(45deg)_translateY(4.58px)] motion-reduce:transition-none" d="M3.67 6.42h14.66" />
                            <path class="origin-[11px_11px] transition-[transform,opacity,scale] duration-300 ease-out [transform-box:view-box] group-aria-expanded:scale-x-0 group-aria-expanded:opacity-0 motion-reduce:transition-none" d="M3.67 11h14.66" />
                            <path class="origin-[11px_11px] transition-[transform,opacity,scale] duration-300 ease-out [transform-box:view-box] group-aria-expanded:[transform:rotate(-45deg)_translateY(-4.58px)] motion-reduce:transition-none" d="M3.67 15.58h14.66" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <div id="menu-movil" class="max-h-[calc(100dvh-80px)] overflow-y-auto border-t border-neutro bg-fondo px-4 pb-8 pt-4 lg:hidden" hidden data-menu-panel>
            <nav aria-label="<?= esc_attr__('Principal', 'angelitozzz') ?>">
                <?php angelitozzz_menu('principal', $menu_principal, [
                    'clase'        => 'flex flex-col text-cuerpo [&_a]:block [&_a]:py-3 [&_span]:block [&_span]:py-3 [&_[aria-current]]:text-marca',
                    'clase_enlace' => '',
                ]); ?>
                <?php angelitozzz_menu('cabecera-derecha', $menu_derecha, [
                    'clase'        => 'flex flex-col border-t border-neutro text-cuerpo [&_a]:block [&_a]:py-3 [&_[aria-current]]:text-marca',
                    'clase_enlace' => '',
                ]); ?>
            </nav>
            <div class="mt-4 flex"><?= $cuenta_html ?></div>
        </div>
    </header>
