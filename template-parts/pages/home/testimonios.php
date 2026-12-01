<?php

/**
 * Inicio · testimonios (specs/home.md, grupo home_testimonios).
 * Título y botón del grupo; las tarjetas son todos los testimonios publicados del tipo `testimonio`.
 */

defined('ABSPATH') || exit;

$testimonios = get_field('home_testimonios') ?: [];

get_template_part('template-parts/components/testimonios-slider', null, [
    'titulo'      => (string) ($testimonios['titulo'] ?? ''),
    'testimonios' => angelitozzz_testimonios_slider_items(),
    'boton'       => $testimonios['boton'] ?? null,
]);
