<?php

/**
 * Lección · lista de un módulo del temario (specs/leccion.md → temario): sus lecciones y, al final, los
 * materiales del curso con la dirección firmada del plugin y el ícono de su tipo
 * (angelitozzz_icono_material(), inc/leccion.php). La imprime template-parts/pages/leccion/temario.php,
 * sola (módulo sin título) o dentro del acordeón de módulos (template-parts/accordions/leccion-modulos.php).
 *
 * $args:
 * - modulo     (array: un módulo de angelitozzz_cursos_temario(), con lecciones y materiales)
 * - con_acceso (bool: sin compra, las lecciones que no son vista previa van con candado y sin enlace)
 */

defined('ABSPATH') || exit;

$modulo     = (array) ($args['modulo'] ?? []);
$con_acceso = (bool) ($args['con_acceso'] ?? false);
$lecciones  = (array) ($modulo['lecciones'] ?? []);
$materiales = $con_acceso ? (array) ($modulo['materiales'] ?? []) : [];

if (!$lecciones && !$materiales) {
    return;
}

$img = static fn(string $nombre): string => esc_url(get_theme_file_uri('assets/img/leccion/' . $nombre . '.svg'));

// Duración en m:ss (de _angelitozzz_duracion, en segundos).
$duracion = static fn(int $segundos): string => $segundos > 0 ? sprintf('%d:%02d', intdiv($segundos, 60), $segundos % 60) : '';

// Sin color de texto: cada fila pone el suyo (text-tinta y text-marca juntos chocan y gana el de la hoja).
$fila = 'flex h-[50px] items-center gap-[10px] rounded-[15px] px-[15px] text-cuerpo';
$foco = 'focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-marca';
?>
<ul class="flex flex-col gap-[10px]">
    <?php foreach ($lecciones as $leccion) :
        $id          = (int) ($leccion['id'] ?? 0);
        $titulo      = (string) ($leccion['titulo'] ?? '');
        $completada  = !empty($leccion['completada']);
        $actual      = !empty($leccion['actual']);
        $bloqueada   = !$con_acceso && empty($leccion['vista_previa']);
        $tiempo      = $duracion((int) ($leccion['duracion'] ?? 0));
        $estado      = $completada ? __('completada', 'angelitozzz') : __('pendiente', 'angelitozzz');
        // Actual: borde #9ec0c0 y barra verde a la izquierda, además del color (no depende solo de él).
        $clase       = $fila . ' ' . ($actual ? 'bg-[#fafeff] font-semibold text-marca ring-1 ring-inset ring-[#9ec0c0] shadow-[inset_4px_0_0_var(--color-marca)]' : 'bg-blanco ' . ($bloqueada ? 'text-tinta-suave' : 'text-tinta'));
        ?>
        <li>
            <?php if ($bloqueada) : ?>
                <div class="<?= esc_attr($clase) ?>" title="<?= esc_attr($titulo) ?>">
                    <svg class="size-6 shrink-0 text-etiqueta" viewBox="0 0 18 18" fill="none" stroke="currentColor" stroke-width="1.35" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M3.75 8.25h10.5a1.5 1.5 0 0 1 1.5 1.5V15a1.5 1.5 0 0 1-1.5 1.5H3.75a1.5 1.5 0 0 1-1.5-1.5V9.75a1.5 1.5 0 0 1 1.5-1.5Z" /><path d="M5.25 8.25v-3a3.75 3.75 0 0 1 7.5 0v3" /></svg>
                    <span class="min-w-0 flex-1 truncate"><?= esc_html($titulo) ?></span>
                    <span class="sr-only">(<?= esc_html__('disponible al comprar el curso', 'angelitozzz') ?>)</span>
                    <?php if ($tiempo !== '') : ?><span class="shrink-0"><?= esc_html($tiempo) ?></span><?php endif; ?>
                </div>
            <?php else : ?>
                <a class="<?= esc_attr($clase . ' ' . $foco . ($actual ? '' : ' hover:bg-[#fafeff]')) ?>" href="<?= esc_url((string) ($leccion['url'] ?? '')) ?>" title="<?= esc_attr($titulo) ?>"<?= $actual ? ' aria-current="page"' : '' ?>>
                    <img class="size-6 shrink-0" src="<?= $img('video') ?>" alt="" width="24" height="24" loading="lazy">
                    <span class="min-w-0 flex-1 truncate"><?= esc_html($titulo) ?></span>
                    <?php if ($actual) : ?><span class="sr-only">(<?= esc_html__('lección actual', 'angelitozzz') ?>)</span><?php endif; ?>
                    <?php if ($tiempo !== '') : ?><span class="shrink-0 text-cuerpo-s"><?= esc_html($tiempo) ?></span><?php endif; ?>
                    <span class="flex size-6 shrink-0 items-center justify-center rounded-full border border-[#9ec0c0] text-transparent data-[completada=true]:border-[#9cb09d] data-[completada=true]:bg-[#9cb09d] data-[completada=true]:text-blanco"
                        data-leccion-estado="<?= esc_attr((string) $id) ?>" data-completada="<?= $completada ? 'true' : 'false' ?>">
                        <?= angelitozzz_svg('leccion/check', 'h-3 w-[14px]') // SVG fijo del tema. ?>
                    </span>
                    <span class="sr-only" data-leccion-estado-texto="<?= esc_attr((string) $id) ?>">(<?= esc_html($estado) ?>)</span>
                </a>
            <?php endif; ?>
        </li>
    <?php endforeach; ?>

    <?php foreach ($materiales as $material) :
        $nombre = (string) ($material['nombre'] ?? '');
        $icono  = angelitozzz_icono_material($material);
        ?>
        <li>
            <a class="<?= esc_attr($fila . ' bg-blanco text-tinta hover:bg-[#fafeff] ' . $foco) ?>" href="<?= esc_url((string) ($material['url_descarga'] ?? $material['url'] ?? '')) ?>">
                <img class="size-6 shrink-0" src="<?= $img($icono === 'documento' ? 'pdf' : 'tipo-' . $icono) ?>" alt="" width="24" height="24" loading="lazy">
                <span class="min-w-0 flex-1 truncate"><span class="sr-only"><?= esc_html__('Descargar', 'angelitozzz') ?> </span><?= esc_html($nombre) ?></span>
                <?= angelitozzz_svg('leccion/descargar', 'size-[22px] shrink-0 text-marca') // SVG fijo del tema. ?>
            </a>
        </li>
    <?php endforeach; ?>
</ul>
