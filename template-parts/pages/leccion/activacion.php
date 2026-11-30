<?php

/**
 * Lección · bloque "Activa a Angelita" (specs/leccion.md → activacion): solo en la primera lección de un curso con
 * el interruptor encendido en el constructor y con enlace, debajo de las pestañas. Título, texto, botón y enlace
 * (el WhatsApp del chatbot) salen del curso con angelitozzz_cursos_activacion() del plugin. Usa la tarjeta del
 * banner de Mundo (banner-tarjeta) con la luna de Angelita.
 *
 * $args: curso_id.
 */

defined('ABSPATH') || exit;

$activacion = function_exists('angelitozzz_cursos_activacion')
    ? angelitozzz_cursos_activacion((int) ($args['curso_id'] ?? 0))
    : null;
if (!$activacion) {
    return;
}

get_template_part('template-parts/components/banner-tarjeta', null, [
    'imagen' => get_theme_file_uri('assets/img/leccion/angelita-luna.svg'),
    'titulo' => (string) $activacion['titulo'],
    'texto'  => (string) $activacion['texto'],
    'boton'  => (string) $activacion['boton'],
    'enlace' => (string) $activacion['enlace'],
]);
