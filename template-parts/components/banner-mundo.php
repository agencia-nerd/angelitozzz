<?php

/**
 * Banner del mes gratis en Mundo Angelitozzz (componente Figma "Banner Mundo" 3586:1518).
 * Enlace y textos son los del curso (plugin 0.17.0: angelitozzz_cursos_mundo() o angelitozzz_cursos_mundo_de_pedido()),
 * que Bárbara edita en el constructor. Sin enlace no imprime nada. Lo usan la primera lección y la página de gracias.
 * Dibuja la tarjeta con banner-tarjeta (2026-11-29), con el logo de Mundo.
 *
 * $args:
 * - mundo    (array, requerido: titulo, texto, pie, boton, enlace)
 * - titulo   (string, opcional: reemplaza el del curso)
 * - variante ('leccion' | 'confirmacion', por defecto 'leccion')
 */

defined('ABSPATH') || exit;

$mundo = is_array($args['mundo'] ?? null) ? $args['mundo'] : [];
if (trim((string) ($mundo['enlace'] ?? '')) === '') {
    return;
}

get_template_part('template-parts/components/banner-tarjeta', null, [
    'imagen'   => get_theme_file_uri('assets/img/compra/banner-logo-mundo.webp'),
    'titulo'   => trim((string) ($args['titulo'] ?? '')) ?: trim((string) ($mundo['titulo'] ?? '')),
    'texto'    => trim((string) ($mundo['texto'] ?? '')),
    'pie'      => (string) ($mundo['pie'] ?? ''),
    'boton'    => (string) ($mundo['boton'] ?? ''),
    'enlace'   => (string) $mundo['enlace'],
    'variante' => ($args['variante'] ?? 'leccion') === 'confirmacion' ? 'confirmacion' : 'leccion',
]);
