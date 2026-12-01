<?php

/**
 * Lección · bloque "Activa a Angelita" (specs/leccion.md → activacion; Figma 3639:1652): solo en la primera lección
 * de un curso con el interruptor encendido en el constructor, debajo de las pestañas. Título, texto, nota final y
 * los dos botones salen del curso con angelitozzz_cursos_activacion() del plugin (0.18.0), con los enlaces ya
 * armados: por defecto el principal va al WhatsApp y el secundario (enlace subrayado) al WhatsApp coach de Ajustes
 * del sitio; en el constructor se cambia con "Lleva a". Sin enlace en el principal, el plugin devuelve null y no se
 * muestra; sin enlace en el secundario, solo se omite ese enlace.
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

$titulo     = trim((string) ($activacion['titulo'] ?? ''));
$texto      = trim((string) ($activacion['texto'] ?? ''));
$pie        = trim((string) ($activacion['pie'] ?? ''));
$secundario = is_array($activacion['secundario'] ?? null) ? $activacion['secundario'] : null;
$id_titulo  = wp_unique_id('activacion-titulo-');
?>
<section class="flex w-full items-center gap-8 overflow-hidden rounded-tarjeta bg-marca py-9 pl-10 pr-11 max-md:flex-col max-md:items-start max-md:gap-5 max-md:p-6"<?= $titulo !== '' ? ' aria-labelledby="' . esc_attr($id_titulo) . '"' : '' ?>>
    <img class="size-[72px] shrink-0 max-md:size-14" src="<?= esc_url(get_theme_file_uri('assets/img/leccion/icono-whatsapp.svg')) ?>" alt="" aria-hidden="true" width="72" height="72" loading="lazy">

    <div class="flex min-w-0 flex-1 flex-col items-start gap-3">
        <?php if ($titulo !== '') : ?>
            <h2 id="<?= esc_attr($id_titulo) ?>" class="text-h3 text-fondo max-md:text-h4"><?= esc_html($titulo) ?></h2>
        <?php endif; ?>
        <?php if ($texto !== '') : ?>
            <p class="text-cuerpo-l text-neutro max-md:text-cuerpo"><?= angelitozzz_highlight($texto) ?></p>
        <?php endif; ?>

        <div class="flex flex-wrap items-center gap-x-6 gap-y-4 max-md:w-full">
            <?php get_template_part('template-parts/components/boton', null, [
                'enlace'   => ['url' => (string) $activacion['enlace'], 'title' => (string) $activacion['boton'], 'target' => '_blank'],
                'variante' => 'claro',
                'clase'    => 'max-md:w-full max-md:justify-center max-md:whitespace-normal max-md:text-center',
            ]); ?>
            <?php if ($secundario) : ?>
                <?= angelitozzz_link(
                    ['url' => (string) $secundario['enlace'], 'title' => (string) $secundario['boton'], 'target' => '_blank'],
                    ['class' => 'text-rotulo text-fondo-rosa underline hover:text-fondo focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-fondo']
                ) ?>
            <?php endif; ?>
        </div>

        <?php if ($pie !== '') : ?>
            <p class="text-nota italic text-etiqueta"><?= esc_html($pie) ?></p>
        <?php endif; ?>
    </div>
</section>
