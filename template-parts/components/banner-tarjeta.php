<?php

/**
 * Tarjeta verde del banner (specs/_shared.md → banner-tarjeta; sale del componente Figma "Banner Mundo" 3586:1518).
 * La usa banner-mundo (mes gratis en Mundo). "Activa a Angelita" tenía esta tarjeta hasta el Figma 3639:1652 (2026-11-30).
 * Sin título, botón o enlace válido no imprime nada.
 *
 * Responsive según su propio ancho (@container), no el de la pantalla: en la lección, entre 1024 y 1280 px la
 * columna es angosta por el temario. Desde 768 px de banner, imagen, texto y botón en una fila; si no, el botón
 * baja bajo el texto, alineado con él (con sangría solo desde 768 px de pantalla y en un banner de más de 384 px).
 * En la confirmación (720 px) el botón siempre va bajo el texto.
 *
 * $args:
 * - imagen   (string, URL de una imagen fija del tema: decorativa, en el círculo de 96 px con borde dorado)
 * - titulo   (string, requerido)
 * - texto    (string, opcional: con angelitozzz_highlight())
 * - pie      (string, opcional: en cursiva)
 * - boton    (string, requerido)
 * - enlace   (string, requerido: se abre en pestaña nueva)
 * - variante ('leccion' | 'confirmacion', por defecto 'leccion')
 */

defined('ABSPATH') || exit;

$imagen   = (string) ($args['imagen'] ?? '');
$titulo   = trim((string) ($args['titulo'] ?? ''));
$texto    = trim((string) ($args['texto'] ?? ''));
$pie      = trim((string) ($args['pie'] ?? ''));
$boton    = trim((string) ($args['boton'] ?? ''));
$enlace   = trim((string) ($args['enlace'] ?? ''));
$variante = ($args['variante'] ?? 'leccion') === 'confirmacion' ? 'confirmacion' : 'leccion';

if ($titulo === '' || $boton === '' || $enlace === '' || angelitozzz_link_attrs(['url' => $enlace]) === '') {
    return;
}

$id_titulo   = wp_unique_id('banner-tarjeta-titulo-');
$clase_boton = $variante === 'confirmacion' ? 'w-full pl-32 max-md:pl-0' : '@max-3xl:w-full md:@max-3xl:pl-32 md:@max-sm:pl-0';
?>
<section class="<?= esc_attr('@container relative mx-auto flex w-full flex-wrap items-center gap-8 overflow-hidden rounded-tarjeta bg-[linear-gradient(156.57deg,#1c3a3e_11.54%,#234549_57.69%,#3e6b6d_88.46%)] py-8 pl-8 pr-10 shadow-[0_16px_40px_rgba(36,69,74,0.18)] max-md:flex-col max-md:items-center max-md:px-6 max-md:text-center' . ($variante === 'confirmacion' ? ' max-w-[720px]' : '')) ?>" aria-labelledby="<?= esc_attr($id_titulo) ?>">
    <img class="pointer-events-none absolute -top-[30px] right-[8%] h-[72px] w-[74px] rotate-[165deg]" src="<?= esc_url(get_theme_file_uri('assets/img/compra/banner-vector-decorativo.svg')) ?>" alt="" aria-hidden="true" width="74" height="72" loading="lazy">

    <?php if ($imagen !== '') : ?>
        <span class="relative size-24 shrink-0 overflow-hidden rounded-full border-[3px] border-estrella bg-fondo shadow-[0_0_16px_2px_rgba(247,245,240,0.15)]">
            <img class="size-full object-contain" src="<?= esc_url($imagen) ?>" alt="" aria-hidden="true" width="96" height="96" loading="lazy">
        </span>
    <?php endif; ?>

    <div class="flex min-w-0 flex-1 basis-[220px] flex-col gap-2 max-md:basis-auto">
        <h2 id="<?= esc_attr($id_titulo) ?>" class="text-h3 text-fondo max-md:text-h4"><?= esc_html($titulo) ?></h2>
        <?php if ($texto !== '') : ?>
            <p class="text-cuerpo text-neutro"><?= angelitozzz_highlight($texto) ?></p>
        <?php endif; ?>
        <?php if ($pie !== '') : ?>
            <p class="text-cuerpo italic text-blanco/80"><?= esc_html($pie) ?></p>
        <?php endif; ?>
    </div>

    <div class="<?= esc_attr('relative shrink-0 ' . $clase_boton) ?>">
        <?php get_template_part('template-parts/components/boton', null, [
            'enlace'   => ['url' => $enlace, 'title' => $boton, 'target' => '_blank'],
            'variante' => 'claro',
            'flecha'   => false,
        ]); ?>
    </div>
</section>
