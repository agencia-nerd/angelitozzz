<?php
defined('ABSPATH') || exit;

/**
 * reCAPTCHA v3 en los formularios de wp-form (contacto, coach, newsletter).
 *
 * Las claves y la verificación son del plugin angelitozzz-cursos (includes/recaptcha.php), que
 * también protege iniciar sesión, crear cuenta y recuperar la contraseña. El tema:
 * - deja la clave del sitio en un <meta> para src/js/modules/recaptcha.js;
 * - verifica los envíos de wp-form antes que su motor, sin editarlo (inc/forms.php y form.js se
 *   actualizan desde la skill). Como form.js arma el envío campo por campo, el JS deja el token
 *   en la cookie `angelitozzz_recaptcha` (2 minutos) y aquí se lee y se borra.
 *
 * Sin las claves en wp-config.php, o sin el plugin, no se carga ni se verifica nada.
 */

const ANGELITOZZZ_RECAPTCHA_COOKIE = 'angelitozzz_recaptcha';

function angelitozzz_recaptcha_activo()
{
    return function_exists('angelitozzz_cursos_recaptcha_activo') && angelitozzz_cursos_recaptcha_activo();
}

function angelitozzz_recaptcha_meta()
{
    if (!angelitozzz_recaptcha_activo()) {
        return;
    }
    printf('<meta name="angelitozzz-recaptcha" content="%s">' . "\n", esc_attr(angelitozzz_cursos_recaptcha_clave_sitio()));
}
add_action('wp_head', 'angelitozzz_recaptcha_meta', 1);

// Acción de reCAPTCHA de un form de wp-form: su id (solo letras, números, "/" y "_").
function angelitozzz_recaptcha_accion_form($form_id)
{
    return str_replace('-', '_', $form_id);
}

// Va con prioridad 1: el motor de wp-form atiende el mismo envío en la 10.
function angelitozzz_recaptcha_form_submit()
{
    if (!angelitozzz_recaptcha_activo()) {
        return;
    }

    $form_id = isset($_POST['form']) ? sanitize_key(wp_unslash($_POST['form'])) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing -- el nonce lo revisa el motor después.
    if (!function_exists('angelitozzz_get_form') || !angelitozzz_get_form($form_id)) {
        return; // El motor responde el error.
    }

    $token = isset($_COOKIE[ANGELITOZZZ_RECAPTCHA_COOKIE]) && is_string($_COOKIE[ANGELITOZZZ_RECAPTCHA_COOKIE])
        ? sanitize_text_field(wp_unslash($_COOKIE[ANGELITOZZZ_RECAPTCHA_COOKIE]))
        : '';

    // Cada token sirve una sola vez: se borra la cookie pase o no.
    if (!headers_sent()) {
        setcookie(ANGELITOZZZ_RECAPTCHA_COOKIE, '', [
            'expires'  => time() - HOUR_IN_SECONDS,
            'path'     => '/',
            'secure'   => is_ssl(),
            'samesite' => 'Strict',
        ]);
    }

    if (angelitozzz_cursos_recaptcha_verificar($token, angelitozzz_recaptcha_accion_form($form_id)) === false) {
        nocache_headers();
        wp_send_json_error([
            'message' => 'No pudimos comprobar el envío. Vuelve a intentarlo.',
            'code'    => 'recaptcha',
        ], 403);
    }
}
add_action('wp_ajax_angelitozzz_form_submit', 'angelitozzz_recaptcha_form_submit', 1);
add_action('wp_ajax_nopriv_angelitozzz_form_submit', 'angelitozzz_recaptcha_form_submit', 1);
