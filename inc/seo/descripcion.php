<?php
/*
 * Meta descripción de respaldo (wp-seo 1.0.0). Si la caja del plugin de SEO de esa página está vacía y
 * el spec dice de qué campo sale ("Descripción:" en la línea SEO), se usa el primer campo con texto: sin HTML, sin
 * marcadores de color y recortado en ~155 caracteres. También para la vista previa al compartir (Open Graph y X).
 * Lo escrito a mano en la caja del plugin siempre gana.
 */
defined('ABSPATH') || exit;

function angelitozzz_seo_descripcion_acf(): string
{
    $rutas = (array) (angelitozzz_seo_pagina()['descripcion'] ?? []);
    foreach ($rutas as $ruta) {
        if ($ruta === 'extracto') {
            $id = get_queried_object_id();
            $valor = $id && is_singular() ? get_the_excerpt($id) : '';
        } else {
            $valor = angelitozzz_seo_valor((array) $ruta);
        }
        $texto = angelitozzz_seo_texto(is_array($valor) ? implode(' ', array_filter($valor, 'is_string')) : $valor);
        if ($texto !== '') {
            return angelitozzz_seo_recortar($texto);
        }
    }
    return '';
}

function angelitozzz_seo_descripcion_respaldo($descripcion)
{
    return trim((string) $descripcion) === '' ? angelitozzz_seo_descripcion_acf() : $descripcion;
}

add_filter('wpseo_metadesc', 'angelitozzz_seo_descripcion_respaldo');
add_filter('wpseo_opengraph_desc', 'angelitozzz_seo_descripcion_respaldo');
add_filter('wpseo_twitter_description', 'angelitozzz_seo_descripcion_respaldo');
add_filter('rank_math/frontend/description', 'angelitozzz_seo_descripcion_respaldo');
