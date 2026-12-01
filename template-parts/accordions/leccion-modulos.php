<?php

/**
 * Módulos del temario de la lección (specs/leccion.md → temario): cada módulo con título es un <details>
 * de wp-accordion. La cabecera verde es el <summary> (h3) y el panel es su lista
 * (template-parts/pages/leccion/modulo.php). Al cargar está abierto el módulo de la lección actual, o el
 * único si el curso tiene uno solo. Se pueden abrir varios a la vez.
 *
 * Con acceso, el avance del módulo ("3/12") se ve junto al chevron. El motor solo acepta texto en el
 * título, así que el avance va encima del summary, posicionado y con aria-hidden: para lectores de
 * pantalla el estado de cada lección ya se lee en su fila. leccion-completar.js lo recalcula al marcar
 * (data-temario-modulo y data-temario-avance).
 *
 * $args:
 * - modulos    (array: los módulos con título de angelitozzz_cursos_temario())
 * - con_acceso (bool)
 * - contexto   (escritorio | movil: el temario se imprime dos veces y los id deben ser únicos)
 */

defined('ABSPATH') || exit;

$modulos    = array_values((array) ($args['modulos'] ?? []));
$con_acceso = !empty($args['con_acceso']);
$contexto   = ($args['contexto'] ?? '') === 'movil' ? 'movil' : 'escritorio';

if (!$modulos) {
    return;
}

$un_modulo = count($modulos) === 1;

// Título centrado en la barra: a la derecha ocupan 51 px el chevron y su espacio (15 + 20 + 16) y, con
// acceso, 34 px más el avance; el relleno izquierdo iguala ese total (85 o 51 px).
$summary = 'min-h-[50px] rounded-[15px] bg-marca py-2 pr-[15px] ' . ($con_acceso ? 'pl-[85px]' : 'pl-[51px]') . ' text-blanco focus-visible:outline-marca';

angelitozzz_accordion_start('leccion-modulos-' . $contexto, [
    'icon'          => 'chevron',
    'heading'       => 3,
    'class'         => 'flex flex-col gap-6',
    'summary_class' => $summary,
    'title_class'   => 'text-center text-h5 text-blanco' . ($con_acceso ? ' pr-[34px]' : ''),
    'icon_class'    => 'text-blanco',
    'panel_class'   => 'pt-[10px]',
]);

foreach ($modulos as $modulo) {
    $lecciones = (array) ($modulo['lecciones'] ?? []);
    $es_actual = in_array(true, array_map(static fn($l): bool => !empty($l['actual']), $lecciones), true);
    $abierto   = $un_modulo || $es_actual;
    // Con varios módulos, el de la lección actual lleva un aro claro en la cabecera (se ve aunque se pliegue).
    $item_args = ['open' => $abierto];
    if ($es_actual && !$un_modulo) {
        $item_args['summary_class'] = $summary . ' ring-2 ring-inset ring-[#9ec0c0]';
    }
    $total     = count($lecciones);
    $hechas    = count(array_filter($lecciones, static fn($l): bool => !empty($l['completada'])));
    $avance    = $con_acceso && $total > 0;
    ?>
    <div class="relative"<?= $avance ? ' data-temario-modulo' : '' ?>>
        <?php
        angelitozzz_accordion_item_start((string) ($modulo['titulo'] ?? ''), $item_args);
        get_template_part('template-parts/pages/leccion/modulo', null, [
            'modulo'     => $modulo,
            'con_acceso' => $con_acceso,
        ]);
        angelitozzz_accordion_item_end();
        ?>
        <?php if ($avance) : ?>
            <span class="pointer-events-none absolute top-[25px] right-[48px] -translate-y-1/2 text-cuerpo-s text-blanco/80" aria-hidden="true"
                data-temario-avance data-total="<?= esc_attr((string) $total) ?>"><?= esc_html($hechas . '/' . $total) ?></span>
        <?php endif; ?>
    </div>
    <?php
}

angelitozzz_accordion_end();
