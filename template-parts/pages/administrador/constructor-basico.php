<?php

/**
 * Constructor · paso 1 "Básico" (specs/admin-constructor.md → paso-basico, Figma 4185:30609): tarjetas
 * "Información del curso" e "Imagen de portada" y los botones "Guardar borrador" y "Continuar:
 * agregar contenido". Sin "Estado": la visibilidad se elige en el paso 3.
 *
 * Todo se guarda por la API del plugin desde src/js/modules/constructor-basico.js ([data-constructor-basico]):
 * POST cursos (nuevo) o cursos/<id>, y la portada aparte (POST|DELETE cursos/<id>/portada). La
 * validación del navegador es solo ayuda: el servidor devuelve los errores por campo (data.campos).
 *
 * $args: curso (array de angelitozzz_cursos_admin_curso()), curso_id (int, 0 = nuevo).
 */

defined('ABSPATH') || exit;

$curso    = (array) ($args['curso'] ?? []);
$curso_id = (int) ($args['curso_id'] ?? 0);

$duraciones = [
    4  => __('4 meses', 'angelitozzz'),
    6  => __('6 meses', 'angelitozzz'),
    12 => __('12 meses', 'angelitozzz'),
    0  => __('Acceso ilimitado', 'angelitozzz'),
];

// "Suscripción" (select Sí / No desde el 2026-11-29; antes, el select "Tipo"): guarda `suscripcion` o
// `curso_online`; un curso viejo con `asesoria` es "No".
$suscripcion = ($curso['tipo'] ?? '') === 'suscripcion';
$duracion    = (int) ($curso['duracion'] ?? 4);
$portada_url = (string) ($curso['portada_url'] ?? '');

$tarjeta  = 'flex flex-col gap-6 rounded-[20px] bg-blanco p-8 max-md:p-5';
$titulo_t = 'text-h5 text-marca';
$campo    = 'w-full rounded-[12px] border border-neutro bg-fondo px-4 py-3 text-cuerpo text-tinta placeholder:text-tinta-suave focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-marca aria-invalid:border-acento';
$etiqueta = 'text-rotulo text-marca';
$ayuda    = 'text-caption text-tinta-suave';
$error    = 'text-caption text-acento empty:hidden';
$select   = $campo . ' cursor-pointer appearance-none pr-10';

// Select con su flecha (decorativa) a la derecha.
$con_flecha = static fn(string $control): string => '<div class="relative">' . $control
    . '<svg class="pointer-events-none absolute right-4 top-1/2 size-3 -translate-y-1/2 text-marca" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="m2.5 4.5 3.5 3.5 3.5-3.5" /></svg></div>';

// Un campo con su etiqueta, el control, su ayuda opcional debajo (2026-11-29, pedido del usuario), un extra
// opcional (un aviso) y su zona de error (el JS la llena con data.campos).
$campo_html = static function (string $nombre, string $texto, string $control, string $texto_ayuda = '', string $extra = '') use ($etiqueta, $ayuda, $error): void {
    $id = 'constructor-' . str_replace('_', '-', $nombre);
    ?>
    <div class="flex min-w-0 flex-col gap-2">
        <label class="<?= esc_attr($etiqueta) ?>" for="<?= esc_attr($id) ?>"><?= esc_html($texto) ?></label>
        <?= $control // Armado abajo con valores escapados. ?>
        <?php if ($texto_ayuda !== '') : ?>
            <p class="<?= esc_attr($ayuda) ?>" id="<?= esc_attr($id . '-ayuda') ?>"><?= esc_html($texto_ayuda) ?></p>
        <?php endif; ?>
        <?= $extra // Armado abajo con valores escapados. ?>
        <p class="<?= esc_attr($error) ?>" id="<?= esc_attr($id . '-error') ?>" data-error-de="<?= esc_attr($nombre) ?>"></p>
    </div>
    <?php
};
?>
<form class="flex flex-col gap-[30px] max-md:gap-6" novalidate
    data-constructor-basico
    data-guardado="<?= esc_attr__('Guardado', 'angelitozzz') ?>"
    data-error-portada="<?= esc_attr__('No pudimos subir la imagen. Revisa que sea JPG, PNG o WebP de hasta 8 MB.', 'angelitozzz') ?>"
    data-resumen-errores="<?= esc_attr__('Revisa los campos marcados.', 'angelitozzz') ?>">

    <div class="empty:hidden rounded-[15px] border border-acento bg-blanco p-5 text-cuerpo text-acento" role="alert" tabindex="-1" data-errores></div>

    <section class="<?= esc_attr($tarjeta) ?>" aria-labelledby="constructor-informacion-titulo">
        <h2 id="constructor-informacion-titulo" class="<?= esc_attr($titulo_t) ?>"><?= esc_html__('Información del curso', 'angelitozzz') ?></h2>

        <?php
        $campo_html('titulo', __('Título del curso', 'angelitozzz'), sprintf(
            '<input class="%1$s" id="constructor-titulo" name="titulo" type="text" required maxlength="200" autocomplete="off" value="%2$s" placeholder="%3$s" aria-describedby="constructor-titulo-error">',
            esc_attr($campo),
            esc_attr((string) ($curso['titulo'] ?? '')),
            esc_attr__('Ej. Recién Nacidos Go', 'angelitozzz')
        ));

        $campo_html('descripcion', __('Descripción corta', 'angelitozzz'), sprintf(
            '<textarea class="%1$s min-h-[88px] resize-y" id="constructor-descripcion" name="descripcion" rows="3" placeholder="%3$s" aria-describedby="constructor-descripcion-error">%2$s</textarea>',
            esc_attr($campo),
            esc_textarea((string) ($curso['descripcion'] ?? '')),
            esc_attr__('Ej. Todo lo que necesitas saber para que tu recién nacido duerma mejor — desde los primeros días.', 'angelitozzz')
        ));
        ?>

        <?php
        // Avisos (no bloquean; constructor-basico.js los muestra u oculta al cambiar los controles; sin JS se ven si
        // ya venían así).
        $mundo_activo      = !empty($curso['mes_mundo']);
        $mundo             = (array) ($curso['mundo'] ?? []);
        $preambulo         = (array) ($curso['preambulo'] ?? []);
        $con_preambulo     = !empty($curso['con_preambulo']);
        $activacion        = (array) ($curso['activacion'] ?? []);
        $con_activacion    = !empty($curso['con_activacion']);
        $ilimitado_aviso   = $suscripcion && $duracion === 0;
        $icono_aviso       = '<svg class="mt-px size-4 shrink-0" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" aria-hidden="true" focusable="false"><circle cx="8" cy="8" r="7" /><path d="M8 4.5v4.25M8 11.25v.25" /></svg>';
        $aviso_html        = static fn(string $dato, bool $visible, string $texto): string => sprintf(
            '<p class="%1$s" data-aviso="%2$s">%3$s<span>%4$s</span></p>',
            esc_attr('flex items-start gap-2 text-caption text-acento' . ($visible ? '' : ' hidden')),
            esc_attr($dato),
            $icono_aviso,
            esc_html($texto)
        );
        ?>
        <div class="grid grid-cols-1 gap-x-5 gap-y-6 md:grid-cols-2">
            <?php
            $campo_html('edad', __('Categoría (edad)', 'angelitozzz'), sprintf(
                '<input class="%1$s" id="constructor-edad" name="edad" type="text" maxlength="100" autocomplete="off" value="%2$s" placeholder="%3$s" aria-describedby="constructor-edad-error">',
                esc_attr($campo),
                esc_attr((string) ($curso['edad'] ?? '')),
                esc_attr__('Ej. 0 a 12 semanas', 'angelitozzz')
            ));

            // Suscripción (select Sí / No): guarda `suscripcion` o `curso_online`; un curso viejo con `asesoria` es "No".
            // Solo decide la renovación: lo de la primera lección tiene sus propios interruptores.
            $campo_html('tipo', __('Suscripción', 'angelitozzz'), $con_flecha(sprintf(
                '<select class="%1$s" id="constructor-tipo" name="tipo" aria-describedby="constructor-tipo-ayuda constructor-tipo-aviso constructor-tipo-error"><option value="curso_online"%2$s>%3$s</option><option value="suscripcion"%4$s>%5$s</option></select>',
                esc_attr($select),
                selected($suscripcion, false, false),
                esc_html__('No', 'angelitozzz'),
                selected($suscripcion, true, false),
                esc_html__('Sí', 'angelitozzz')
            )), __('Se renueva al terminar la duración del acceso: aviso por correo 7 días antes y botón "Renovar" en Mi cuenta.', 'angelitozzz'), '<div id="constructor-tipo-aviso" role="status">' . $aviso_html(
                'ilimitado',
                $ilimitado_aviso,
                __('Un acceso ilimitado no vence, así que no se renueva. Elige 4, 6 o 12 meses.', 'angelitozzz')
            ) . '</div>');

            $campo_html('precio', __('Precio (USD)', 'angelitozzz'), sprintf(
                '<input class="%1$s" id="constructor-precio" name="precio" type="number" inputmode="decimal" required min="0" step="0.01" value="%2$s" placeholder="%3$s" aria-describedby="constructor-precio-error">',
                esc_attr($campo),
                esc_attr((string) ($curso['precio'] ?? '')),
                esc_attr__('Ej. 97.00', 'angelitozzz')
            ));

            $campo_html('precio_lanzamiento', __('Precio de lanzamiento (opcional)', 'angelitozzz'), sprintf(
                '<input class="%1$s" id="constructor-precio-lanzamiento" name="precio_lanzamiento" type="number" inputmode="decimal" min="0" step="0.01" value="%2$s" placeholder="%3$s" aria-describedby="constructor-precio-lanzamiento-ayuda constructor-precio-lanzamiento-error">',
                esc_attr($campo),
                esc_attr((string) ($curso['precio_lanzamiento'] ?? '')),
                esc_attr__('Ej. 67.00', 'angelitozzz')
            ), __('Menor que el precio. Déjalo vacío si no hay precio de lanzamiento.', 'angelitozzz'));
            ?>
        </div>

        <?php
        // Duración del acceso en la fila completa.
        $opciones = '';
        foreach ($duraciones as $valor => $texto) {
            $opciones .= sprintf('<option value="%1$s"%2$s>%3$s</option>', esc_attr((string) $valor), selected($duracion, $valor, false), esc_html($texto));
        }
        $campo_html('duracion', __('Duración del acceso', 'angelitozzz'), $con_flecha(sprintf(
            '<select class="%1$s" id="constructor-duracion" name="duracion" aria-describedby="constructor-duracion-error">%2$s</select>',
            esc_attr($select),
            $opciones
        )));
        ?>
    </section>

    <?php
    // "Lo que incluye la primera lección": tres interruptores independientes entre sí y de Suscripción. Al apagar uno,
    // sus campos se ocultan sin borrarse (se guardan igual). Interruptor (role="switch"): el input real queda accesible.
    $interruptor_html = static function (string $nombre, string $texto, bool $activo, string $texto_ayuda, string $avisos) use ($ayuda): void {
        $id = 'constructor-' . str_replace('_', '-', $nombre);
        ?>
        <div class="flex flex-col gap-2">
            <label class="flex cursor-pointer items-center gap-4 self-start" for="<?= esc_attr($id) ?>">
                <span class="relative inline-flex shrink-0">
                    <input class="peer sr-only" id="<?= esc_attr($id) ?>" name="<?= esc_attr($nombre) ?>" type="checkbox" role="switch" value="1" aria-describedby="<?= esc_attr($id . '-ayuda ' . $id . '-aviso') ?>"<?= checked($activo, true, false) ?>>
                    <span class="h-7 w-12 rounded-full bg-neutro transition-colors peer-checked:bg-marca peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-marca motion-reduce:transition-none" aria-hidden="true"></span>
                    <span class="absolute left-1 top-1 size-5 rounded-full bg-blanco shadow transition-transform peer-checked:translate-x-5 motion-reduce:transition-none" aria-hidden="true"></span>
                </span>
                <span class="text-cuerpo text-tinta"><?= esc_html($texto) ?></span>
            </label>
            <p id="<?= esc_attr($id . '-ayuda') ?>" class="<?= esc_attr($ayuda) ?>"><?= esc_html($texto_ayuda) ?></p>
            <div id="<?= esc_attr($id . '-aviso') ?>" role="status"><?= $avisos // Armado con $aviso_html (escapado). ?></div>
        </div>
        <?php
    };

    // Pasos del preámbulo: se ordenan arrastrando el asa, como en el paso Contenido; Subir/Bajar quedan para el
    // teclado (se ven al recibir el foco) y para el celular (constructor-basico.js). El servidor guarda hasta 6.
    $pasos       = array_values(array_filter(array_map('strval', (array) ($preambulo['pasos'] ?? [])), 'strlen'));
    $max_pasos   = 6;
    $boton_ico   = 'flex size-9 shrink-0 cursor-pointer items-center justify-center rounded-full text-tinta-suave hover:bg-fondo hover:text-marca focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-marca disabled:cursor-default disabled:opacity-40';
    $boton_mover = $boton_ico . ' md:sr-only md:focus:not-sr-only';
    $paso_html   = static function (string $texto) use ($campo, $boton_ico, $boton_mover): void {
        ?>
        <li class="flex items-center gap-3 rounded-[12px] data-[arrastrando]:opacity-50" data-preambulo-paso>
            <span class="flex size-6 shrink-0 cursor-grab items-center justify-center text-tinta-suave active:cursor-grabbing max-md:hidden" data-asa-paso title="<?= esc_attr__('Arrastra para ordenar', 'angelitozzz') ?>" aria-hidden="true">
                <?= angelitozzz_svg('administrador/arrastrar', 'size-4') // SVG fijo del tema. ?>
            </span>
            <span class="flex size-7 shrink-0 items-center justify-center rounded-full bg-marca text-rotulo text-fondo" aria-hidden="true" data-paso-numero></span>
            <input class="<?= esc_attr($campo) ?>" type="text" maxlength="120" autocomplete="off" value="<?= esc_attr($texto) ?>" data-paso-texto>
            <button class="<?= esc_attr($boton_mover) ?>" type="button" data-paso-mover="arriba"><?= angelitozzz_svg('administrador/mover-arriba', 'size-5') // SVG fijo del tema. ?></button>
            <button class="<?= esc_attr($boton_mover) ?>" type="button" data-paso-mover="abajo"><?= angelitozzz_svg('administrador/mover-abajo', 'size-5') // SVG fijo del tema. ?></button>
            <button class="<?= esc_attr($boton_ico) ?>" type="button" data-paso-quitar><?= angelitozzz_svg('administrador/eliminar', 'size-5') // SVG fijo del tema. ?></button>
        </li>
        <?php
    };
    $panel = 'flex flex-col gap-6 rounded-[16px] border border-neutro/60 p-6 max-md:p-4';
    ?>
    <section class="<?= esc_attr($tarjeta) ?>" aria-labelledby="constructor-incluye-titulo">
        <div class="flex flex-col gap-2">
            <h2 id="constructor-incluye-titulo" class="<?= esc_attr($titulo_t) ?>"><?= esc_html__('Lo que incluye la primera lección', 'angelitozzz') ?></h2>
            <p class="<?= esc_attr($ayuda) ?>"><?= esc_html__('Enciende lo que quieras mostrar en la primera lección del curso. Al apagar uno, lo escrito no se borra.', 'angelitozzz') ?></p>
        </div>

        <?php
        // 1. Mes gratis en Mundo: enlace y textos de este curso (plugin 0.17.0; antes, Ajustes del sitio para todos).
        $interruptor_html('mes_mundo', __('Incluye mes gratis en Mundo Angelitozzz', 'angelitozzz'), $mundo_activo,
            __('Muestra el banner del mes gratis en la primera lección del curso y el bloque en la página de gracias y en el correo de la compra.', 'angelitozzz'),
            $aviso_html('mundo-suscripcion', $suscripcion && $mundo_activo, __('Este curso es de suscripción. Las suscripciones normalmente no incluyen el mes gratis en Mundo: te recomendamos no activarlo.', 'angelitozzz'))
            . $aviso_html('mundo-enlace', $mundo_activo && trim((string) ($mundo['enlace'] ?? '')) === '', __('Sin enlace, el banner no se mostrará.', 'angelitozzz'))
        );
        ?>
        <div class="<?= esc_attr($panel . ($mundo_activo ? '' : ' hidden')) ?>" data-panel="mes_mundo">
            <?php
            $campo_html('mundo_enlace', __('Enlace del mes gratis', 'angelitozzz'), sprintf(
                '<input class="%1$s" id="constructor-mundo-enlace" name="mundo_enlace" type="url" inputmode="url" autocomplete="off" value="%2$s" placeholder="%3$s" aria-describedby="constructor-mundo-enlace-ayuda constructor-mundo-enlace-error">',
                esc_attr($campo),
                esc_attr((string) ($mundo['enlace'] ?? '')),
                esc_attr__('https://nas.io/…', 'angelitozzz')
            ), __('La prueba gratuita de Mundo Angelitozzz. Tiene que empezar con https://', 'angelitozzz'));
            $campo_html('mundo_titulo', __('Título', 'angelitozzz'), sprintf(
                '<input class="%1$s" id="constructor-mundo-titulo" name="mundo_titulo" type="text" maxlength="200" autocomplete="off" value="%2$s" aria-describedby="constructor-mundo-titulo-error">',
                esc_attr($campo),
                esc_attr((string) ($mundo['titulo'] ?? ''))
            ));
            $campo_html('mundo_texto', __('Texto', 'angelitozzz'), sprintf(
                '<textarea class="%1$s min-h-[88px] resize-y" id="constructor-mundo-texto" name="mundo_texto" rows="3" aria-describedby="constructor-mundo-texto-error">%2$s</textarea>',
                esc_attr($campo),
                esc_textarea((string) ($mundo['texto'] ?? ''))
            ));
            ?>
            <div class="grid grid-cols-1 gap-x-5 gap-y-6 md:grid-cols-2">
                <?php
                $campo_html('mundo_pie', __('Pie (en cursiva)', 'angelitozzz'), sprintf(
                    '<input class="%1$s" id="constructor-mundo-pie" name="mundo_pie" type="text" maxlength="200" autocomplete="off" value="%2$s" aria-describedby="constructor-mundo-pie-error">',
                    esc_attr($campo),
                    esc_attr((string) ($mundo['pie'] ?? ''))
                ));
                $campo_html('mundo_boton', __('Texto del botón', 'angelitozzz'), sprintf(
                    '<input class="%1$s" id="constructor-mundo-boton" name="mundo_boton" type="text" maxlength="80" autocomplete="off" value="%2$s" aria-describedby="constructor-mundo-boton-error">',
                    esc_attr($campo),
                    esc_attr((string) ($mundo['boton'] ?? ''))
                ));
                ?>
            </div>
        </div>

        <?php

        // 2. "Activa a Angelita": título, texto, botón y enlace del WhatsApp del chatbot.
        $interruptor_html('con_activacion', __('Incluye el bloque "Activa a Angelita"', 'angelitozzz'), $con_activacion,
            __('Botón al WhatsApp del chatbot, en la primera lección, debajo del resumen y los materiales.', 'angelitozzz'),
            $aviso_html('activacion-enlace', $con_activacion && trim((string) ($activacion['enlace'] ?? '')) === '', __('Sin enlace, el bloque no se mostrará.', 'angelitozzz'))
        );
        ?>
        <div class="<?= esc_attr($panel . ($con_activacion ? '' : ' hidden')) ?>" data-panel="con_activacion">
            <?php
            $campo_html('activacion_titulo', __('Título', 'angelitozzz'), sprintf(
                '<input class="%1$s" id="constructor-activacion-titulo" name="activacion_titulo" type="text" maxlength="200" autocomplete="off" value="%2$s" aria-describedby="constructor-activacion-titulo-error">',
                esc_attr($campo),
                esc_attr((string) ($activacion['titulo'] ?? ''))
            ));
            $campo_html('activacion_texto', __('Texto', 'angelitozzz'), sprintf(
                '<textarea class="%1$s min-h-[88px] resize-y" id="constructor-activacion-texto" name="activacion_texto" rows="3" aria-describedby="constructor-activacion-texto-error">%2$s</textarea>',
                esc_attr($campo),
                esc_textarea((string) ($activacion['texto'] ?? ''))
            ));
            ?>
            <div class="grid grid-cols-1 gap-x-5 gap-y-6 md:grid-cols-2">
                <?php
                $campo_html('activacion_boton', __('Texto del botón', 'angelitozzz'), sprintf(
                    '<input class="%1$s" id="constructor-activacion-boton" name="activacion_boton" type="text" maxlength="80" autocomplete="off" value="%2$s" aria-describedby="constructor-activacion-boton-error">',
                    esc_attr($campo),
                    esc_attr((string) ($activacion['boton'] ?? ''))
                ));
                $campo_html('activacion_enlace', __('Enlace de WhatsApp', 'angelitozzz'), sprintf(
                    '<input class="%1$s" id="constructor-activacion-enlace" name="activacion_enlace" type="url" inputmode="url" autocomplete="off" value="%2$s" placeholder="%3$s" aria-describedby="constructor-activacion-enlace-ayuda constructor-activacion-enlace-error">',
                    esc_attr($campo),
                    esc_attr((string) ($activacion['enlace'] ?? '')),
                    esc_attr__('https://wa.me/…', 'angelitozzz')
                ), __('El del chatbot de Angelita. Tiene que empezar con https://', 'angelitozzz'));
                ?>
            </div>
        </div>

        <?php
        // 3. Preámbulo: el mensaje de arriba del video.
        $interruptor_html('con_preambulo', __('Incluye preámbulo', 'angelitozzz'), $con_preambulo,
            __('Mensaje que la alumna ve arriba del video, en la primera lección del curso.', 'angelitozzz'),
            $aviso_html('preambulo-titulo', $con_preambulo && trim((string) ($preambulo['titulo'] ?? '')) === '', __('Sin título, el preámbulo no se mostrará.', 'angelitozzz'))
        );
        ?>
        <div class="<?= esc_attr($panel . ($con_preambulo ? '' : ' hidden')) ?>" data-panel="con_preambulo" data-preambulo
            data-max-pasos="<?= esc_attr((string) $max_pasos) ?>"
            data-texto-paso="<?= esc_attr__('Paso %d', 'angelitozzz') ?>"
            data-texto-subir="<?= esc_attr__('Subir el paso %d', 'angelitozzz') ?>"
            data-texto-bajar="<?= esc_attr__('Bajar el paso %d', 'angelitozzz') ?>"
            data-texto-quitar="<?= esc_attr__('Quitar el paso %d', 'angelitozzz') ?>">
            <?php
            $campo_html('preambulo_titulo', __('Título', 'angelitozzz'), sprintf(
                '<input class="%1$s" id="constructor-preambulo-titulo" name="preambulo_titulo" type="text" maxlength="200" autocomplete="off" value="%2$s" placeholder="%3$s" aria-describedby="constructor-preambulo-titulo-error">',
                esc_attr($campo),
                esc_attr((string) ($preambulo['titulo'] ?? '')),
                esc_attr__('Ej. Bienvenida a Angelita Pro.', 'angelitozzz')
            ));
            $campo_html('preambulo_descripcion', __('Descripción', 'angelitozzz'), sprintf(
                '<textarea class="%1$s min-h-[120px] resize-y" id="constructor-preambulo-descripcion" name="preambulo_descripcion" rows="4" aria-describedby="constructor-preambulo-descripcion-ayuda constructor-preambulo-descripcion-error">%2$s</textarea>',
                esc_attr($campo),
                esc_textarea((string) ($preambulo['descripcion'] ?? ''))
            ), __('Usa Enter para pasar a otra línea.', 'angelitozzz'));
            ?>

            <fieldset class="flex flex-col gap-3">
                <legend class="<?= esc_attr($etiqueta) ?> mb-2"><?= esc_html__('Pasos', 'angelitozzz') ?></legend>
                <ol class="flex flex-col gap-3" data-pasos>
                    <?php foreach ($pasos as $paso) {
                        $paso_html($paso);
                    } ?>
                </ol>
                <template data-paso-plantilla><?php $paso_html(''); ?></template>
                <button class="inline-flex cursor-pointer items-center gap-2 self-start rounded-full border-[1.5px] border-marca px-5 py-[9px] text-rotulo text-marca focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-marca disabled:cursor-default disabled:opacity-50" type="button" data-paso-agregar>
                    <?= angelitozzz_svg('administrador/mas', 'size-4') // SVG fijo del tema. ?>
                    <?= esc_html__('Agregar paso', 'angelitozzz') ?>
                </button>
                <p class="<?= esc_attr($ayuda) ?>"><?= esc_html(sprintf(/* translators: %d: máximo de pasos. */ __('Hasta %d pasos. Arrástralos para ordenarlos.', 'angelitozzz'), $max_pasos)) ?></p>
            </fieldset>

            <?php
            $campo_html('preambulo_nota', __('Nota final', 'angelitozzz'), sprintf(
                '<input class="%1$s" id="constructor-preambulo-nota" name="preambulo_nota" type="text" maxlength="200" autocomplete="off" value="%2$s" placeholder="%3$s" aria-describedby="constructor-preambulo-nota-error">',
                esc_attr($campo),
                esc_attr((string) ($preambulo['nota'] ?? '')),
                esc_attr__('Ej. Tus 2 semanas con Angelita empiezan cuando tú la actives, no hoy.', 'angelitozzz')
            ));
            ?>
        </div>
    </section>

    <section class="<?= esc_attr($tarjeta) ?>" aria-labelledby="constructor-portada-titulo" data-portada data-portada-url="<?= esc_url($portada_url) ?>">
        <h2 id="constructor-portada-titulo" class="<?= esc_attr($titulo_t) ?>"><?= esc_html__('Imagen de portada', 'angelitozzz') ?></h2>

        <?php // Zona para soltar o elegir: es la etiqueta del <input type="file"> real (usable con teclado). ?>
        <div class="<?= esc_attr($portada_url !== '' ? 'hidden' : '') ?>" data-portada-zona>
            <input class="peer sr-only" id="constructor-portada" name="portada" type="file" accept="image/jpeg,image/png,image/webp" aria-describedby="constructor-portada-ayuda constructor-portada-error" data-portada-input>
            <label class="flex cursor-pointer flex-col items-center justify-center gap-3 rounded-[16px] border-2 border-dashed border-terracota px-6 py-10 text-center hover:bg-fondo peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-marca data-[arrastrando]:bg-fondo"
                for="constructor-portada" data-portada-soltar>
                <?= angelitozzz_svg('administrador/subir', 'size-7 text-terracota') // SVG fijo del tema. ?>
                <span class="text-h5 text-marca"><?= esc_html__('Arrastra una imagen o haz clic para subirla', 'angelitozzz') ?></span>
                <span class="text-caption text-tinta-suave" id="constructor-portada-ayuda"><?= esc_html__('JPG, PNG o WebP · Recomendado: hasta 2000 px en el lado más largo, horizontal.', 'angelitozzz') ?></span>
            </label>
        </div>

        <div class="<?= esc_attr('flex flex-col gap-4 sm:flex-row sm:items-end ' . ($portada_url === '' ? 'hidden' : '')) ?>" data-portada-vista>
            <img class="aspect-[3/2] w-full max-w-[420px] rounded-[16px] bg-fondo object-cover" src="<?= esc_url($portada_url) ?>" alt="<?= esc_attr__('Vista previa de la portada', 'angelitozzz') ?>" data-portada-imagen>
            <div class="flex flex-wrap gap-3">
                <button class="inline-flex cursor-pointer items-center rounded-full border-[1.5px] border-marca px-6 py-[10px] text-rotulo text-marca focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-marca disabled:cursor-default disabled:opacity-50" type="button" data-portada-cambiar><?= esc_html__('Cambiar', 'angelitozzz') ?></button>
                <button class="inline-flex cursor-pointer items-center rounded-full border-[1.5px] border-acento px-6 py-[10px] text-rotulo text-acento focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-marca disabled:cursor-default disabled:opacity-50" type="button" data-portada-quitar><?= esc_html__('Quitar', 'angelitozzz') ?></button>
            </div>
        </div>

        <p class="<?= esc_attr($error) ?>" id="constructor-portada-error" data-error-de="portada"></p>
    </section>

    <div class="flex flex-wrap items-center justify-end gap-4 max-md:flex-col-reverse max-md:[&>*]:w-full max-md:[&>*]:justify-center">
        <?php // "Guardado": visible junto a los botones y anunciado (role="status"). ?>
        <p class="mr-auto flex items-center text-cuerpo text-marca empty:hidden max-md:mr-0 max-md:text-center" role="status" data-estado></p>
        <button class="inline-flex cursor-pointer items-center gap-[10px] whitespace-nowrap rounded-full border-[1.5px] border-marca py-[14px] pl-[28px] pr-[28px] text-rotulo text-marca focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-marca disabled:cursor-default disabled:opacity-50"
            type="submit" value="borrador" data-accion="borrador"><?= esc_html__('Guardar borrador', 'angelitozzz') ?></button>
        <?php get_template_part('template-parts/components/boton', null, [
            'texto'  => __('Continuar: agregar contenido', 'angelitozzz'),
            'enviar' => true,
            'datos'  => ['data-accion' => 'continuar'],
        ]); ?>
    </div>
</form>
