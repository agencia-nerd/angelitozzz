<?php
/**
 * Customer new account email
 *
 * Cuenta creada (specs/correos.md → 4): "¡Tu cuenta está lista!" con el usuario (su correo) y la contraseña
 * "la que elegiste al crearla". Nunca se envía la contraseña. Sale al crear la cuenta desde Crear cuenta, el
 * checkout o el canje de un regalo. Conserva los do_action() de la plantilla original de WooCommerce.
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates\Emails
 * @version 10.9.0
 */

defined('ABSPATH') || exit;

$usuaria = isset($email->object) && $email->object instanceof WP_User ? $email->object : null;
$nombre  = $usuaria && $usuaria->first_name !== '' ? $usuaria->first_name : $user_display_name;
$correo  = $usuaria ? $usuaria->user_email : $user_login;
$cuenta  = function_exists('angelitozzz_cursos_url_pagina') ? angelitozzz_cursos_url_pagina('cuenta') : wc_get_page_permalink('myaccount');

/**
 * Fires to output the email header.
 *
 * @hooked WC_Emails::email_header()
 *
 * @since 3.7.0
 */
do_action('woocommerce_email_header', $email_heading, $email);
?>
<p class="az-saludo">
    <?php
    /* translators: %s: nombre de la clienta */
    echo esc_html(sprintf(__('Hola, %s:', 'angelitozzz'), $nombre));
    ?>
</p>
<p>
    <?php
    /* translators: %s: nombre del sitio */
    echo esc_html(sprintf(__('Creamos tu cuenta en %s para que puedas entrar a tus cursos desde cualquier dispositivo.', 'angelitozzz'), $blogname));
    ?>
</p>
<div class="az-tarjeta">
    <p class="az-tarjeta-titulo"><?= esc_html__('Tus datos de acceso', 'angelitozzz') ?></p>
    <p>
        <?php
        /* translators: %s: correo de la cuenta */
        echo esc_html(sprintf(__('Usuario: %s', 'angelitozzz'), $correo));
        ?>
    </p>
    <?php if ($password_generated && $set_password_url) : ?>
        <p><a href="<?= esc_url($set_password_url) ?>"><?= esc_html__('Crea tu contraseña', 'angelitozzz') ?></a></p>
    <?php else : ?>
        <p><?= esc_html__('Contraseña: la que elegiste al crearla', 'angelitozzz') ?></p>
    <?php endif; ?>
</div>
<div class="az-boton-fila">
    <a class="az-boton" href="<?= esc_url($cuenta) ?>"><?= esc_html__('Entrar a mi cuenta', 'angelitozzz') ?></a>
</div>
<p class="az-nota"><?= esc_html__('Si no reconoces esta cuenta, escríbenos por WhatsApp.', 'angelitozzz') ?></p>
<?php
/**
 * Show user-defined additional content - this is set in each email's settings.
 */
if ($additional_content) {
    echo '<table border="0" cellpadding="0" cellspacing="0" width="100%" role="presentation"><tr><td class="email-additional-content">';
    echo wp_kses_post(wpautop(wptexturize($additional_content)));
    echo '</td></tr></table>';
}

/**
 * Fires to output the email footer.
 *
 * @hooked WC_Emails::email_footer()
 *
 * @since 3.7.0
 */
do_action('woocommerce_email_footer', $email);
