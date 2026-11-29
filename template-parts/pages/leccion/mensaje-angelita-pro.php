<?php

/**
 * Lección · preámbulo de un curso de suscripción (specs/leccion.md → mensaje-angelita-pro, Figma 4205:98):
 * solo en la primera lección, arriba del video. Los textos salen del curso (tarjeta "Preámbulo de la primera
 * lección" del constructor) con angelitozzz_cursos_preambulo() del plugin; sin guardar, los de Angelita Pro.
 * "Antes de empezar" es fijo del tema.
 *
 * $args: curso_id.
 */

defined('ABSPATH') || exit;

$preambulo = function_exists('angelitozzz_cursos_preambulo')
    ? angelitozzz_cursos_preambulo((int) ($args['curso_id'] ?? 0))
    : null;
if (!$preambulo) {
    return;
}

$img         = static fn(string $ruta): string => esc_url(get_theme_file_uri('assets/img/' . $ruta));
$titulo      = (string) $preambulo['titulo'];
$descripcion = trim((string) $preambulo['descripcion']);
$pasos       = (array) $preambulo['pasos'];
$nota        = trim((string) $preambulo['nota']);
?>
<section class="relative flex items-center gap-6 overflow-hidden rounded-tarjeta bg-fondo-rosa px-8 py-7 shadow-[0_8px_24px_rgba(35,69,73,0.08)] max-md:flex-col max-md:items-start max-md:px-6" aria-labelledby="leccion-angelita-pro-titulo">
    <?php // Decoración (nube dormida y destellos), recortada por la tarjeta. ?>
    <img class="pointer-events-none absolute -right-6 -bottom-10 h-[96px] w-[160px] opacity-70 max-md:hidden" src="<?= $img('acceso/decoracion-nube.svg') ?>" alt="" aria-hidden="true" width="160" height="96">
    <img class="pointer-events-none absolute -right-2 -top-5 h-[46px] w-[90px] opacity-50 max-md:hidden" src="<?= $img('acceso/decoracion-nube.svg') ?>" alt="" aria-hidden="true" width="90" height="46">
    <img class="pointer-events-none absolute right-[100px] top-9 h-[23px] w-[22px] max-md:hidden" src="<?= $img('leccion/angelita-destello.svg') ?>" alt="" aria-hidden="true" width="22" height="23">
    <img class="pointer-events-none absolute right-[284px] bottom-9 h-[15px] w-[14px] max-md:hidden" src="<?= $img('leccion/angelita-destello-chico.svg') ?>" alt="" aria-hidden="true" width="14" height="15">

    <img class="relative size-[88px] shrink-0" src="<?= $img('leccion/angelita-luna.svg') ?>" alt="" aria-hidden="true" width="88" height="88">

    <div class="relative flex flex-col gap-2">
        <p class="text-[14px] font-medium uppercase tracking-[0.08em] text-acento"><?= esc_html__('Antes de empezar', 'angelitozzz') ?></p>
        <h2 id="leccion-angelita-pro-titulo" class="text-[28px] font-medium leading-[1.2] text-marca"><?= esc_html($titulo) ?></h2>
        <?php if ($descripcion !== '') : ?>
            <p class="text-cuerpo text-tinta"><?= nl2br(esc_html($descripcion)) // Escapado; cada Enter es otra línea. ?></p>
        <?php endif; ?>
        <?php if ($pasos) : ?>
            <ol class="flex flex-wrap gap-[10px] max-md:flex-col">
                <?php foreach (array_values($pasos) as $n => $paso) : ?>
                    <li class="flex items-center gap-[10px] rounded-full bg-blanco py-[7px] pl-[7px] pr-[14px] text-[16px] font-medium text-marca">
                        <span class="flex size-6 shrink-0 items-center justify-center rounded-full bg-marca text-[15px] font-semibold text-fondo" aria-hidden="true"><?= esc_html((string) ($n + 1)) ?></span>
                        <?= esc_html((string) $paso) ?>
                    </li>
                <?php endforeach; ?>
            </ol>
        <?php endif; ?>
        <?php if ($nota !== '') : ?>
            <p class="text-[15px] italic text-marca-suave"><?= esc_html($nota) ?></p>
        <?php endif; ?>
    </div>
</section>
