<?php

/**
 * Formulario "contacto" de la página Contacto (definición: inc/forms/contacto.php).
 * Campos en caja, como el checkout (src/css/checkout-campos.css) y el modal del coach: fondo blanco, borde suave,
 * radio 15, foco con borde y anillo de la marca y error en frambuesa (aria-invalid lo pone wp-form). El prefijo del
 * celular va dentro de la misma caja que el número (2026-11-30).
 */

defined('ABSPATH') || exit;

$form_id        = 'contacto';
$privacy_url    = get_privacy_policy_url();
$fallback_email = angelitozzz_form_recipients('contacto')[0] ?? '';

$label_class = 'text-rotulo text-marca';
$asterisco   = '<span class="text-acento" aria-hidden="true">*</span>';
// Caja de un campo: la misma del checkout. El celular la arma en su envoltorio (prefijo y número en una caja).
$caja_borde  = 'rounded-[15px] border border-[#dfdfdf] bg-blanco transition-[border-color,box-shadow] duration-150 hover:border-neutro';
$caja_foco   = 'focus:outline-none focus-visible:border-marca focus-visible:shadow-[0_0_0_3px_color-mix(in_srgb,var(--color-marca)_12%,transparent)]';
$caja_error  = 'aria-invalid:border-acento aria-invalid:shadow-[0_0_0_3px_color-mix(in_srgb,var(--color-acento)_12%,transparent)]';
$caja_class  = 'h-[50px] w-full px-4 text-cuerpo-s text-tinta placeholder:text-tinta-suave ' . $caja_borde . ' ' . $caja_foco . ' ' . $caja_error;
// Error bajo el campo, con un círculo frambuesa con "!" delante (wp-form escribe el texto).
$error_class = "flex items-center gap-1.5 text-caption text-acento empty:hidden before:flex before:size-4 before:shrink-0 before:items-center before:justify-center before:rounded-full before:bg-acento before:text-[11px] before:font-semibold before:leading-none before:text-blanco before:content-['!']";
?>
<form class="relative flex w-full flex-col items-center gap-6" <?php angelitozzz_form_attrs($form_id); ?>>
    <noscript>
        <p class="text-caption">Para enviar este formulario necesitas activar JavaScript. También puedes escribirnos a <a class="underline" href="mailto:<?php echo esc_attr(antispambot($fallback_email)); ?>"><?php echo esc_html(antispambot($fallback_email)); ?></a>.</p>
    </noscript>
    <p class="sr-only">Los campos con * son obligatorios.</p>

    <div class="flex w-full flex-col gap-2.25">
        <label class="<?php echo esc_attr($label_class); ?>" for="<?php echo esc_attr(angelitozzz_field_id($form_id, 'nombre')); ?>">Nombres y apellidos <?php echo $asterisco; // HTML fijo. ?></label>
        <input class="<?php echo esc_attr($caja_class); ?>" placeholder="Tu nombre completo" <?php angelitozzz_field_attrs($form_id, 'nombre'); ?>>
        <p class="<?php echo esc_attr($error_class); ?>" <?php angelitozzz_error_attrs($form_id, 'nombre'); ?>></p>
    </div>

    <div class="flex w-full flex-col gap-6 md:flex-row md:justify-between">
        <div class="flex flex-col gap-2.25 md:w-[283px]">
            <label class="<?php echo esc_attr($label_class); ?>" for="<?php echo esc_attr(angelitozzz_field_id($form_id, 'email')); ?>">Email <?php echo $asterisco; // HTML fijo. ?></label>
            <input class="<?php echo esc_attr($caja_class); ?>" placeholder="tu@correo.com" <?php angelitozzz_field_attrs($form_id, 'email'); ?>>
            <p class="<?php echo esc_attr($error_class); ?>" <?php angelitozzz_error_attrs($form_id, 'email'); ?>></p>
        </div>

        <fieldset class="flex flex-col gap-2.25 md:w-[283px]">
            <legend class="<?php echo esc_attr($label_class . ' mb-2.25'); ?>">Celular (con código de país) <?php echo $asterisco; // HTML fijo. ?></legend>
            <?php // Una sola caja: el prefijo a la izquierda, separado del número por una línea (como el checkout). El foco y el error de cualquiera de los dos pintan la caja. ?>
            <div class="<?php echo esc_attr('flex h-[50px] items-center ' . $caja_borde . ' focus-within:border-marca focus-within:shadow-[0_0_0_3px_color-mix(in_srgb,var(--color-marca)_12%,transparent)] has-[[aria-invalid=true]]:border-acento has-[[aria-invalid=true]]:shadow-[0_0_0_3px_color-mix(in_srgb,var(--color-acento)_12%,transparent)]'); ?>">
                <div class="relative flex h-full shrink-0 items-center border-r border-[#dfdfdf]">
                    <label class="sr-only" for="<?php echo esc_attr(angelitozzz_field_id($form_id, 'celular_pais')); ?>">Código de país</label>
                    <select class="h-full w-[100px] cursor-pointer appearance-none rounded-l-[15px] bg-transparent pl-4 pr-7 text-cuerpo-s text-tinta focus:outline-none" <?php angelitozzz_field_attrs($form_id, 'celular_pais'); ?>>
                        <?php foreach (angelitozzz_field_options($form_id, 'celular_pais') as $value => $label) : ?>
                            <option value="<?php echo esc_attr($value); ?>" <?php selected($value, 'pe'); ?>><?php echo esc_html($label); ?></option>
                        <?php endforeach; ?>
                    </select>
                    <svg class="pointer-events-none absolute right-3 size-[7px] text-marca" viewBox="0 0 8 5" fill="currentColor" aria-hidden="true" focusable="false"><path d="M0 0h8L4 5z" /></svg>
                </div>
                <div class="h-full min-w-0 flex-1">
                    <label class="sr-only" for="<?php echo esc_attr(angelitozzz_field_id($form_id, 'celular')); ?>">Número de celular</label>
                    <input class="h-full w-full rounded-r-[15px] bg-transparent px-3 text-cuerpo-s text-tinta placeholder:text-tinta-suave focus:outline-none" placeholder="999 999 999" <?php angelitozzz_field_attrs($form_id, 'celular'); ?>>
                </div>
            </div>
            <p class="<?php echo esc_attr($error_class); ?>" <?php angelitozzz_error_attrs($form_id, 'celular_pais'); ?>></p>
            <p class="<?php echo esc_attr($error_class); ?>" <?php angelitozzz_error_attrs($form_id, 'celular'); ?>></p>
        </fieldset>
    </div>

    <div class="flex w-full flex-col gap-2.25">
        <label class="<?php echo esc_attr($label_class); ?>" for="<?php echo esc_attr(angelitozzz_field_id($form_id, 'curso')); ?>">Seleccione curso <?php echo $asterisco; // HTML fijo. ?></label>
        <div class="relative">
            <select class="<?php echo esc_attr($caja_class . ' cursor-pointer appearance-none pr-12'); ?>" <?php angelitozzz_field_attrs($form_id, 'curso'); ?>>
                <option value="">Seleccione curso</option>
                <?php foreach (angelitozzz_field_options($form_id, 'curso') as $value => $label) : ?>
                    <option value="<?php echo esc_attr($value); ?>"><?php echo esc_html($label); ?></option>
                <?php endforeach; ?>
            </select>
            <img class="pointer-events-none absolute right-4 top-1/2 size-5 -translate-y-1/2 rotate-180" src="<?php echo esc_url(get_theme_file_uri('assets/img/contacto-icono-desplegable.svg')); ?>" alt="" aria-hidden="true" width="20" height="20">
        </div>
        <p class="<?php echo esc_attr($error_class); ?>" <?php angelitozzz_error_attrs($form_id, 'curso'); ?>></p>
    </div>

    <div class="flex w-full flex-col gap-2.25">
        <label class="<?php echo esc_attr($label_class); ?>" for="<?php echo esc_attr(angelitozzz_field_id($form_id, 'mensaje')); ?>">Mensaje <?php echo $asterisco; // HTML fijo. ?></label>
        <textarea class="<?php echo esc_attr($caja_class . ' h-auto min-h-[140px] resize-y py-3'); ?>" rows="4" placeholder="Cuéntanos en qué te podemos ayudar" <?php angelitozzz_field_attrs($form_id, 'mensaje'); ?>></textarea>
        <p class="<?php echo esc_attr($error_class); ?>" <?php angelitozzz_error_attrs($form_id, 'mensaje'); ?>></p>
    </div>

    <div class="flex w-full flex-col gap-2">
        <div class="flex items-center gap-3.75">
            <?php // Casilla propia: borde suave; al marcarla se llena con la marca y muestra el check (fondo SVG). ?>
            <input class="size-[18px] shrink-0 cursor-pointer appearance-none rounded-[4px] border border-[#bdbdbd] bg-blanco bg-center bg-no-repeat transition-colors hover:border-marca checked:border-marca checked:bg-marca checked:bg-[url('data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20viewBox=%220%200%2012%2012%22%20fill=%22none%22%20stroke=%22white%22%20stroke-width=%221.8%22%20stroke-linecap=%22round%22%20stroke-linejoin=%22round%22%3E%3Cpath%20d=%22M2.5%206.2%205%208.5%209.5%203.5%22/%3E%3C/svg%3E')] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-marca aria-invalid:border-acento" <?php angelitozzz_field_attrs($form_id, 'privacidad'); ?>>
            <label class="text-cuerpo-s text-tinta" for="<?php echo esc_attr(angelitozzz_field_id($form_id, 'privacidad')); ?>">
                He leído y acepto las
                <a class="text-marca underline underline-offset-2 hover:text-marca-suave" href="<?php echo esc_url($privacy_url ?: '#'); ?>">políticas de privacidad</a>
                <?php echo $asterisco; // HTML fijo. ?>
            </label>
        </div>
        <p class="<?php echo esc_attr($error_class); ?>" <?php angelitozzz_error_attrs($form_id, 'privacidad'); ?>></p>
    </div>

    <?php angelitozzz_form_honeypot(); ?>

    <button type="submit" class="inline-flex min-h-11 items-center gap-[10px] cursor-pointer rounded-full bg-acento py-[14px] pl-[28px] pr-[24px] text-rotulo text-blanco transition-colors hover:bg-[color-mix(in_srgb,var(--color-acento)_85%,black)] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-marca data-loading:cursor-wait data-loading:opacity-70" data-loading-label="Enviando...">
        <span data-submit-label>Enviar mensaje</span>
        <svg class="size-[18px] shrink-0" viewBox="0 0 18 18" fill="none" stroke="currentColor" stroke-width="1.35" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M3.75 9h10.5M9 3.75 14.25 9 9 14.25" /></svg>
    </button>
    <p class="w-full rounded-[15px] border px-5 py-4 text-center text-cuerpo-s empty:hidden data-[state=error]:border-acento data-[state=error]:bg-[color-mix(in_srgb,var(--color-acento)_6%,white)] data-[state=error]:text-acento data-[state=success]:border-marca data-[state=success]:bg-[color-mix(in_srgb,var(--color-marca)_6%,white)] data-[state=success]:text-marca" data-form-status role="status" aria-live="polite"></p>
</form>
