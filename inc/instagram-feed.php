<?php
defined('ABSPATH') || exit;

/*
 * Smash Balloon Instagram Feed (sección de Instagram de Inicio).
 * El tema difiere jQuery (inc/rendimiento.php) y el script del feed se imprime al pie sin defer:
 * correría antes que jQuery y las fotos quedarían invisibles. Se difiere también, para que corra después.
 */
function angelitozzz_instagram_feed_diferido(): void
{
    if (wp_script_is('sbi_scripts', 'enqueued')) {
        wp_script_add_data('sbi_scripts', 'strategy', 'defer');
    }
}
add_action('wp_footer', 'angelitozzz_instagram_feed_diferido', 1);
