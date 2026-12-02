<?php

/**
 * Lección · video (specs/leccion.md → video, Figma 4176:28055): marco 16:9 con la portada del video y
 * el botón play. El reproductor es el de angelitozzz_cursos_video_html(): HTML ya escapado del plugin
 * (el único lugar que conoce al proveedor). Con Vimeo es su iframe y con un archivo privado un <video>
 * con la dirección firmada (F5-e); los dos llevan la marca de agua (dominio y correo) y el botón "Pantalla
 * completa". Va dentro de un <template> y src/js/modules/video-leccion.js lo pone al pulsar play: al
 * abrir la página solo se pide la portada (la miniatura de Vimeo o la del archivo). El mismo JS mueve
 * la marca, hace la pantalla completa del marco entero y, solo con un archivo privado, renueva la
 * dirección si vence (ruta REST del plugin). Los
 * estilos del reproductor están en src/css/leccion-video.css. Sin JS, el reproductor sale en
 * <noscript>, encima del botón. Sin video, la lección no muestra el marco.
 *
 * Fin del video (solo con acceso al curso): al terminar, video-leccion.js muestra la capa
 * [data-video-leccion-fin] dentro del marco (se ve también en pantalla completa) con "Ver de nuevo" y
 * "Continuar" (marca la lección con el botón de la cabecera y va a la siguiente) o, en la última
 * lección, "Ir a mis cursos".
 *
 * $args:
 * - leccion_id (int)
 * - con_acceso (bool: inscripción vigente o quien gestiona cursos; sin él no hay capa de fin)
 * - siguiente  (array|null: la lección que sigue en el temario, con `titulo` y `url`)
 */

defined('ABSPATH') || exit;

$leccion_id = (int) ($args['leccion_id'] ?? 0);
$html       = function_exists('angelitozzz_cursos_video_html') ? angelitozzz_cursos_video_html($leccion_id) : '';

if ($html === '') {
    return;
}

$titulo  = get_the_title($leccion_id);
$portada = function_exists('angelitozzz_cursos_video_portada') ? angelitozzz_cursos_video_portada($leccion_id) : '';
// Solo el archivo privado tiene dirección que vence; el enlace de Vimeo no se renueva.
$privado = function_exists('angelitozzz_cursos_video_tipo') && angelitozzz_cursos_video_tipo($leccion_id) === 'archivo';

// Capa de fin del video: a la lección siguiente o, en la última, a "Mis cursos".
$con_acceso = (bool) ($args['con_acceso'] ?? false);
$siguiente  = is_array($args['siguiente'] ?? null) ? $args['siguiente'] : null;
$sig_url    = $siguiente ? (string) ($siguiente['url'] ?? '') : '';
$ultima     = $sig_url === '';
$destino    = $ultima
    ? (function_exists('angelitozzz_cursos_url_pagina') ? angelitozzz_cursos_url_pagina('cuenta', 'cursos') : home_url('/cuenta/cursos/'))
    : $sig_url;
$fin_id     = 'video-leccion-fin-' . $leccion_id;
$boton_base = 'inline-flex cursor-pointer items-center justify-center gap-[10px] rounded-full py-[14px] text-rotulo whitespace-nowrap focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-fondo @max-3xl:py-[11px] @max-md:gap-2 @max-md:py-[9px] @max-md:text-cuerpo-s';
?>
<div class="leccion-video @container relative aspect-video w-full overflow-hidden rounded-[15px] bg-neutro" data-video-leccion
    <?php if ($privado) : ?>
    data-video-leccion-url="<?= esc_url(rest_url('angelitozzz/v1/lecciones/' . $leccion_id . '/video')) ?>"
    data-video-leccion-nonce="<?= esc_attr(wp_create_nonce('wp_rest')) ?>"
    <?php endif; ?>
    data-texto-salir="<?= esc_attr__('Salir de pantalla completa', 'angelitozzz') ?>"
    data-texto-error="<?= esc_attr__('No pudimos cargar el video. Recarga la página.', 'angelitozzz') ?>">
    <template data-video-leccion-plantilla><?= $html // HTML ya escapado por el plugin. ?></template>
    <?php if ($portada !== '') : ?>
        <img class="absolute inset-0 size-full object-cover" src="<?= esc_url($portada) ?>" alt="" data-video-leccion-portada>
    <?php endif; ?>
    <button class="absolute inset-0 flex cursor-pointer items-center justify-center focus-visible:outline-2 focus-visible:-outline-offset-4 focus-visible:outline-marca" type="button" data-video-leccion-play>
        <span class="flex size-[88px] items-center justify-center rounded-full bg-fondo text-marca shadow-[0_8px_24px_rgba(35,69,73,0.12)] max-md:size-16">
            <?= angelitozzz_svg('leccion/play', 'size-8 max-md:size-6') // SVG fijo del tema. ?>
        </span>
        <span class="sr-only"><?= esc_html(sprintf(
            /* translators: %s: título de la lección */
            __('Reproducir video: %s', 'angelitozzz'),
            $titulo
        )) ?></span>
    </button>
    <p class="absolute inset-x-4 bottom-4 rounded-xl bg-blanco px-4 py-3 text-cuerpo-s text-tinta" role="alert" hidden data-video-leccion-error></p>
    <?php if ($con_acceso) : ?>
        <div class="leccion-video-fin absolute inset-0 z-[3] flex flex-col items-center justify-center gap-6 overflow-y-auto px-6 py-8 text-center @max-3xl:gap-4 @max-3xl:px-4 @max-3xl:py-5 @max-md:gap-3 @max-md:p-3" role="region" aria-labelledby="<?= esc_attr($fin_id) ?>" hidden data-video-leccion-fin data-leccion-id="<?= esc_attr((string) $leccion_id) ?>">
            <span class="flex size-16 shrink-0 items-center justify-center rounded-full bg-[#9cb09d] text-blanco @max-3xl:size-12 @max-md:hidden" aria-hidden="true">
                <?= angelitozzz_svg('leccion/check', 'h-6 w-7 @max-3xl:h-5 @max-3xl:w-6') // SVG fijo del tema. ?>
            </span>
            <div class="flex flex-col gap-2 @max-3xl:gap-1 @max-md:gap-0.5">
                <p class="text-h3 text-fondo @max-3xl:text-h4 @max-md:text-cuerpo @max-md:font-semibold" id="<?= esc_attr($fin_id) ?>">
                    <?= esc_html($ultima ? __('¡Llegaste al final del curso!', 'angelitozzz') : __('¡Llegaste al final de la lección!', 'angelitozzz')) ?>
                </p>
                <p class="text-cuerpo-l text-neutro @max-3xl:text-cuerpo @max-md:text-caption">
                    <?php if ($ultima) : ?>
                        <?= esc_html__('Gracias por acompañarnos hasta aquí.', 'angelitozzz') ?>
                    <?php else : ?>
                        <?= esc_html(sprintf(
                            /* translators: %s: título de la lección siguiente */
                            __('Sigue: %s', 'angelitozzz'),
                            (string) ($siguiente['titulo'] ?? '')
                        )) ?>
                    <?php endif; ?>
                </p>
            </div>
            <div class="flex items-center gap-4 @max-3xl:gap-3 @max-md:gap-2">
                <button class="<?= esc_attr($boton_base . ' border-[1.5px] border-fondo px-[28px] @max-md:px-4 text-fondo hover:bg-fondo/10') ?>" type="button" data-video-leccion-repetir>
                    <?= esc_html__('Ver de nuevo', 'angelitozzz') ?>
                </button>
                <a class="<?= esc_attr($boton_base . ' bg-fondo pl-[28px] pr-[24px] @max-md:pl-4 @max-md:pr-3 text-marca aria-disabled:cursor-progress aria-disabled:opacity-60') ?>" href="<?= esc_url($destino) ?>" data-video-leccion-continuar>
                    <span><?= esc_html($ultima ? __('Ir a mis cursos', 'angelitozzz') : __('Continuar', 'angelitozzz')) ?></span>
                    <svg class="size-[18px] shrink-0" viewBox="0 0 18 18" fill="none" stroke="currentColor" stroke-width="1.35" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M3.75 9h10.5M9 3.75 14.25 9 9 14.25" /></svg>
                </a>
            </div>
            <p class="max-w-[420px] rounded-xl bg-blanco px-4 py-3 text-cuerpo-s text-acento" role="alert" hidden data-video-leccion-fin-error></p>
        </div>
    <?php endif; ?>
    <noscript><div class="absolute inset-0 z-10"><?= $html // HTML ya escapado por el plugin. ?></div></noscript>
</div>
