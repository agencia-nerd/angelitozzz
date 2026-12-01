<?php

/**
 * Template Name: Mundo Angelitozzz
 *
 * Comunidad de suscripción mensual (specs/mundo-angelitozzz.md).
 */

defined('ABSPATH') || exit;

get_header();

// Título y botón del grupo; las tarjetas son los testimonios de la categoría "Mundo Angelitozzz".
$testimonios_grupo = get_field('mundo_angelitozzz_testimonios') ?: [];
?>

<main id="main-content" class="overflow-x-clip">
    <?php
    get_template_part('template-parts/pages/mundo-angelitozzz/hero');
    get_template_part('template-parts/pages/mundo-angelitozzz/promocinar-marca');
    get_template_part('template-parts/pages/mundo-angelitozzz/que-incluye-mundo');

    get_template_part('template-parts/components/testimonios-slider', null, [
        'titulo'      => (string) ($testimonios_grupo['titulo'] ?? ''),
        'testimonios' => angelitozzz_testimonios_slider_items('mundo-angelitozzz'),
        'boton'       => $testimonios_grupo['boton'] ?? null,
    ]);

    get_template_part('template-parts/pages/mundo-angelitozzz/cta-mundo');
    ?>
</main>

<?php
get_footer();
