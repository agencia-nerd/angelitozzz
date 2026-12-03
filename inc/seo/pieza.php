<?php
/*
 * Pieza del grafo de Yoast con la entidad de la página (wp-seo 1.0.0). Se carga solo desde el filtro
 * wpseo_schema_graph_pieces de schema.php, cuando Yoast ya está cargado.
 */
defined('ABSPATH') || exit;

use Yoast\WP\SEO\Config\Schema_IDs;
use Yoast\WP\SEO\Generators\Schema\Abstract_Schema_Piece;

class angelitozzz_seo_pieza extends Abstract_Schema_Piece
{
    public $identifier = 'angelitozzz_entidad';

    public function is_needed()
    {
        return !empty(angelitozzz_seo_pagina()['entidad']) && is_singular() && !angelitozzz_seo_es_producto();
    }

    public function generate()
    {
        $nodo = angelitozzz_seo_entidad($this->context->site_url . Schema_IDs::ORGANIZATION_HASH);
        return $nodo ?: false;
    }
}
