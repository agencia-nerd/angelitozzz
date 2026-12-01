<?php

/**
 * Lección (specs/leccion.md): temario del curso, video, banner de Mundo o mensaje de Angelita Pro,
 * y las pestañas Resumen y Materiales. La misma plantilla sirve a todas las lecciones.
 *
 * El acceso lo controla el plugin angelitozzz-cursos antes de imprimir (sin sesión → iniciar sesión;
 * sin inscripción → la solución; la vista previa se ve sin comprar). Los datos salen solo de sus
 * funciones públicas angelitozzz_cursos_*; esta plantilla solo pinta.
 */

defined('ABSPATH') || exit;

get_header();
the_post();

$leccion_id = (int) get_the_ID();
$curso_id   = (int) wp_get_post_parent_id($leccion_id);
$plugin     = function_exists('angelitozzz_cursos_temario');

$temario    = $plugin ? angelitozzz_cursos_temario($curso_id, $leccion_id) : [];
// Con inscripción vigente (o quien gestiona cursos): guarda avance y ve los PDF del curso. Una vista previa sin compra, no.
$con_acceso = $plugin && is_user_logged_in() && angelitozzz_cursos_puede_ver_curso($curso_id, get_current_user_id());
// Beneficios de la primera lección (banner de Mundo, preámbulo y "Activa a Angelita"): solo con acceso al curso,
// también quien lo recibió de regalo; una vista previa sin compra no los ve (plugin 0.21.0, auditoría 2026-12-01).
$primera    = $plugin && function_exists('angelitozzz_cursos_ve_beneficios_primera') && angelitozzz_cursos_ve_beneficios_primera($leccion_id);

// "Mes gratis en Mundo" del curso (interruptor, enlace y textos del constructor; plugin 0.17.0). Null si no lo
// incluye o no tiene enlace. El preámbulo y "Activa a Angelita" los decide cada uno con su propio interruptor.
$mundo = $primera && function_exists('angelitozzz_cursos_mundo') ? angelitozzz_cursos_mundo($curso_id) : null;

// Estado de esta lección y la que sigue en el orden del temario (para la capa de fin del video).
$completada = false;
$siguiente  = null;
$vista      = false;
foreach ($temario as $modulo) {
    foreach ((array) ($modulo['lecciones'] ?? []) as $fila) {
        if ($vista && $siguiente === null) {
            $siguiente = $fila;
        }
        if ((int) ($fila['id'] ?? 0) === $leccion_id) {
            $completada = !empty($fila['completada']);
            $vista      = true;
        }
    }
}

$args_temario = ['temario' => $temario, 'con_acceso' => $con_acceso];
?>

<main id="main-content" class="bg-fondo">
    <div class="mx-auto grid max-w-[1551px] gap-y-8 px-4 py-30 max-lg:py-10 lg:grid-cols-[340px_minmax(0,1fr)] lg:gap-x-10 xl:grid-cols-[458px_minmax(0,1033px)] xl:gap-x-[60px]">
        <div class="flex min-w-0 flex-col gap-8 lg:col-start-2 lg:row-start-1">
            <?php
            get_template_part('template-parts/pages/leccion/cabecera', null, [
                'leccion_id' => $leccion_id,
                'curso_id'   => $curso_id,
                'con_acceso' => $con_acceso,
                'completada' => $completada,
            ]);
            ?>

            <div class="lg:hidden">
                <?php get_template_part('template-parts/accordions/leccion-temario', null, $args_temario); ?>
            </div>

            <?php
            // Preámbulo: lo decide su interruptor en el constructor (angelitozzz_cursos_preambulo(), plugin 0.16.0).
            if ($primera) {
                get_template_part('template-parts/pages/leccion/mensaje-angelita-pro', null, ['curso_id' => $curso_id]);
            }

            get_template_part('template-parts/pages/leccion/video', null, [
                'leccion_id' => $leccion_id,
                'con_acceso' => $con_acceso,
                'siguiente'  => $siguiente,
            ]);

            if ($mundo) {
                get_template_part('template-parts/components/banner-mundo', null, ['mundo' => $mundo, 'variante' => 'leccion']);
            }

            get_template_part('template-parts/pages/leccion/pestanas', null, ['leccion_id' => $leccion_id]);

            // "Activa a Angelita": debajo de las pestañas, como anuncia el preámbulo (encendido y con enlace).
            if ($primera) {
                get_template_part('template-parts/pages/leccion/activacion', null, ['curso_id' => $curso_id]);
            }
            ?>
        </div>

        <aside class="max-lg:hidden lg:col-start-1 lg:row-start-1" aria-label="<?= esc_attr__('Contenido del curso', 'angelitozzz') ?>">
            <?php get_template_part('template-parts/pages/leccion/temario', null, $args_temario + ['encabezado' => true]); ?>
        </aside>
    </div>
</main>

<?php
get_footer();
