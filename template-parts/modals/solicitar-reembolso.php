<?php

/**
 * Modal "Solicitar reembolso" de un curso con 7 días de prueba (specs/usuario-cursos.md → reembolso; plugin 0.22.0).
 * Lo imprime la tarjeta del curso (components/curso-progreso-card.php) solo mientras la solicitud está disponible:
 * uno por curso, id `solicitar-reembolso-<curso_id>`.
 *
 * Es un formulario POST normal a admin-post.php con nonce (acción angelitozzz_solicitar_reembolso del plugin): el
 * plugin vuelve a comprobar todo, guarda la solicitud, avisa por correo y vuelve a "Mis cursos" con un mensaje.
 *
 * $args: curso_id (int), titulo (string), hasta (string, fecha límite ya formateada).
 */

defined('ABSPATH') || exit;

$curso_id = (int) ($args['curso_id'] ?? 0);
$titulo   = trim((string) ($args['titulo'] ?? ''));
$hasta    = trim((string) ($args['hasta'] ?? ''));

if (!$curso_id || $titulo === '' || !function_exists('angelitozzz_cursos_campos_ocultos')) {
    return;
}

$id     = 'solicitar-reembolso-' . $curso_id;
$motivo = $id . '-motivo';

angelitozzz_modal_start($id, [
    'title'             => __('Solicitar reembolso', 'angelitozzz'),
    /* translators: 1: curso, 2: fecha límite. */
    'description'       => sprintf(__('Tienes hasta el %2$s para solicitar el reembolso de %1$s. Lo revisamos y te avisamos por correo cuando hagamos la devolución a tu tarjeta. Al hacerla, dejas de tener acceso al curso.', 'angelitozzz'), $titulo, $hasta),
    'placement'         => 'center',
    'width'             => '560px',
    'mobile'            => 'center',
    'motion'            => 'scale',
    'class'             => 'gap-4 rounded-tarjeta p-10 max-sm:p-5',
    'header_class'      => 'items-start p-0',
    'title_class'       => 'text-h3 text-marca',
    'close_class'       => 'm-0 text-marca',
    'description_class' => 'm-0 p-0 text-cuerpo text-tinta',
    'body_class'        => 'p-0',
]);
?>
<form class="flex flex-col gap-6" method="post" action="<?= esc_url(angelitozzz_cursos_url_envio()) ?>">
    <?php angelitozzz_cursos_campos_ocultos('angelitozzz_solicitar_reembolso'); ?>
    <input type="hidden" name="curso_id" value="<?= esc_attr((string) $curso_id) ?>">

    <div class="flex flex-col gap-[10px]">
        <label class="text-cuerpo-l text-tinta" for="<?= esc_attr($motivo) ?>"><?= esc_html__('¿Nos cuentas por qué? (opcional)', 'angelitozzz') ?></label>
        <textarea class="min-h-[110px] w-full resize-y rounded-[15px] border-[0.5px] border-[#dfdfdf] bg-blanco px-5 py-4 text-cuerpo-s text-tinta focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-marca" id="<?= esc_attr($motivo) ?>" name="motivo" rows="4" maxlength="1000"></textarea>
    </div>

    <div class="flex flex-wrap justify-end gap-4 max-sm:flex-col-reverse">
        <?php // "Cancelar" cierra el modal sin enviar (formmethod="dialog"), con el aspecto del botón secundario. ?>
        <button class="inline-flex cursor-pointer items-center justify-center gap-[10px] whitespace-nowrap rounded-full border-[1.5px] border-marca py-[14px] pl-[28px] pr-[24px] text-rotulo text-marca boton-hover-borde focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-marca max-sm:w-full" type="submit" formmethod="dialog" formnovalidate><?= esc_html__('Cancelar', 'angelitozzz') ?></button>
        <?php
        get_template_part('template-parts/components/boton', null, [
            'texto'  => __('Enviar solicitud', 'angelitozzz'),
            'flecha' => false,
            'enviar' => true,
            'clase'  => 'justify-center max-sm:w-full',
        ]);
        ?>
    </div>
</form>
<?php
angelitozzz_modal_end();
