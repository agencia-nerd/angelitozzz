<?php
defined('ABSPATH') || exit;

/*
 * Entradas del blog: sin entradas de ejemplo. El blog tiene sus artículos reales (importados del sitio viejo
 * el 2026-12-01) con sus categorías, así que aquí no se crea nada. Las categorías del diseño se quitaron el
 * 2026-12-03: el motor las volvía a crear vacías al activar el tema.
 * Los ejemplos del diseño (12 tarjetas y el artículo completo) se quitaron: el motor (inc/acf/runner.php)
 * volvía a crear cualquiera que se borrara definitivamente.
 *
 * Grupo de cada entrada (specs/entrada.md): 'entrada_consejo' => sin valor inicial; el consejo se escribe
 * en cada artículo y, si queda vacío, la caja no sale.
 */

return [
    'post_type' => 'post',
    'items'     => [],
];
