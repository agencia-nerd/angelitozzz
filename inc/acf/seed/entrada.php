<?php
defined('ABSPATH') || exit;

/*
 * Entradas del blog: sin entradas de ejemplo. El blog tiene sus artículos reales (importados del sitio viejo
 * el 2026-12-01), así que la carga inicial solo crea las categorías del diseño.
 * Los ejemplos del diseño (12 tarjetas y el artículo completo) se quitaron: el motor (inc/acf/runner.php)
 * volvía a crear cualquiera que se borrara definitivamente.
 *
 * Grupo de cada entrada (specs/entrada.md): 'entrada_consejo' => sin valor inicial; el consejo se escribe
 * en cada artículo y, si queda vacío, la caja no sale.
 */

return [
    'post_type' => 'post',
    'terms'     => ['category' => ['Especiales', 'Bebés 0 – 4 meses', 'Bebés 4 – 24 meses', 'Bebés 24 meses – 4 años']],
    'items'     => [],
];
