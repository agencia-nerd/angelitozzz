<?php

/**
 * Banner del mes gratis en Mundo Angelitozzz (componente Figma "Banner Mundo" 3586:1518).
 * Enlace, pie y texto del botón salen siempre de Ajustes del sitio (opciones_mes_gratis_mundo): son los mismos
 * para todo curso con "Incluye mes gratis" encendido. Sin enlace no imprime nada. Lo usan la primera lección y la
 * página de gracias. Dibuja la tarjeta con banner-tarjeta (2026-11-29), con el logo de Mundo.
 *
 * $args:
 * - titulo   (string, opcional: si no viene, el de Ajustes del sitio)
 * - texto    (string, opcional: ídem)
 * - variante ('leccion' | 'confirmacion', por defecto 'leccion')
 */

defined('ABSPATH') || exit;

$opciones = get_field('opciones_mes_gratis_mundo', 'option') ?: [];

get_template_part('template-parts/components/banner-tarjeta', null, [
    'imagen'   => get_theme_file_uri('assets/img/compra/banner-logo-mundo.webp'),
    'titulo'   => trim((string) ($args['titulo'] ?? '')) ?: trim((string) ($opciones['titulo'] ?? '')),
    'texto'    => trim((string) ($args['texto'] ?? '')) ?: trim((string) ($opciones['texto'] ?? '')),
    'pie'      => (string) ($opciones['pie'] ?? ''),
    'boton'    => (string) ($opciones['boton'] ?? ''),
    'enlace'   => (string) ($opciones['enlace'] ?? ''),
    'variante' => ($args['variante'] ?? 'leccion') === 'confirmacion' ? 'confirmacion' : 'leccion',
]);
