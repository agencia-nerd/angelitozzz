<?php

/**
 * Lección · temario (specs/leccion.md, Figma 4176:27857): los módulos del curso con sus lecciones y,
 * al final de cada módulo, los materiales del curso. Los módulos con título son plegables
 * (template-parts/accordions/leccion-modulos.php, abierto el de la lección actual); las lecciones sin
 * módulo van como lista suelta. La lista de cada módulo es template-parts/pages/leccion/modulo.php.
 * Se imprime dos veces: en la columna (escritorio, con encabezado) y dentro del acordeón (móvil, sin
 * encabezado); el JS de "Marcar como completo" actualiza las dos copias por data-leccion-estado.
 *
 * $args:
 * - temario    (array de angelitozzz_cursos_temario(): módulos con lecciones y materiales)
 * - con_acceso (bool: sin compra, las lecciones que no son vista previa van con candado y sin enlace)
 * - encabezado (bool: ícono y "Contenido del curso" como h2; por defecto false. También distingue la
 *               copia de escritorio de la de móvil para los id del acordeón)
 */

defined('ABSPATH') || exit;

$temario    = (array) ($args['temario'] ?? []);
$con_acceso = (bool) ($args['con_acceso'] ?? false);
$encabezado = (bool) ($args['encabezado'] ?? false);

if (!$temario) {
    return;
}

// Módulos con algo que mostrar, separados entre los que tienen título (plegables) y los que no.
$con_titulo = [];
$sin_titulo = [];
foreach ($temario as $modulo) {
    $materiales = $con_acceso ? (array) ($modulo['materiales'] ?? []) : [];
    if (empty($modulo['lecciones']) && !$materiales) {
        continue;
    }
    if (trim((string) ($modulo['titulo'] ?? '')) !== '') {
        $con_titulo[] = $modulo;
    } else {
        $sin_titulo[] = $modulo;
    }
}
?>
<div class="flex flex-col gap-[50px] max-lg:gap-6">
    <?php if ($encabezado) : ?>
        <div class="flex items-center gap-[22px]">
            <?= angelitozzz_svg('leccion/contenido', 'h-[41px] w-[47px] shrink-0 text-marca') // SVG fijo del tema. ?>
            <h2 class="text-h2 text-marca lg:max-xl:text-h3"><?= esc_html__('Contenido del curso', 'angelitozzz') ?></h2>
        </div>
    <?php endif; ?>

    <div class="flex flex-col gap-6">
        <?php
        get_template_part('template-parts/accordions/leccion-modulos', null, [
            'modulos'    => $con_titulo,
            'con_acceso' => $con_acceso,
            'contexto'   => $encabezado ? 'escritorio' : 'movil',
        ]);

        foreach ($sin_titulo as $modulo) {
            get_template_part('template-parts/pages/leccion/modulo', null, [
                'modulo'     => $modulo,
                'con_acceso' => $con_acceso,
            ]);
        }
        ?>
    </div>
</div>
