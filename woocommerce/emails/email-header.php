<?php
/**
 * Email Header
 *
 * Cabecera de los correos con la marca (specs/correos.md → "Estructura común"): logo sobre crema y, según el
 * correo, la banda del título (beige o rosa, con destello y luna; ver angelitozzz_correo_banda() en
 * inc/correos.php). Conserva los filtros de la plantilla original de WooCommerce.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates\Emails
 * @version 10.7.0
 */

defined('ABSPATH') || exit;

$store_name = $store_name ?? get_bloginfo('name', 'display');

/**
 * Filter the URL used for the email header image/logo link.
 *
 * @since 10.7.0
 * @param string $url The URL to link to. Defaults to the site home URL.
 */
$header_image_url = apply_filters('woocommerce_email_header_image_url', home_url());

$img = (string) get_option('woocommerce_email_header_image');
/**
 * This filter is documented in templates/emails/email-styles.php
 *
 * @since 9.6.0
 */
if (apply_filters('woocommerce_is_email_preview', false)) {
    $img_transient = get_transient('woocommerce_email_header_image');
    $img           = false !== $img_transient ? (string) $img_transient : $img;
}

$logo  = angelitozzz_correo_logo($img);
$banda = angelitozzz_correo_banda(angelitozzz_correo_id());
$fuente = 'Arial, Helvetica, sans-serif';

// Decoraciones de la banda (posiciones de Figma): una fila arriba, a los lados, y el título debajo a todo el
// ancho. Los clientes de correo no permiten superponerlas al título como en Figma.
$deco_abajo = null;
if ($banda && $banda['decoracion'] === 'regalo') {
    $deco_izquierda = ['archivo' => 'correo-estrella-dorada.png', 'ancho' => 14, 'alto' => 14, 'arriba' => 30, 'lado' => 66];
    $deco_derecha   = ['archivo' => 'correo-destello-blanco.png', 'ancho' => 32, 'alto' => 20, 'arriba' => 26, 'lado' => 68];
} elseif ($banda) {
    $deco_izquierda = ['archivo' => 'correo-destello-blanco.png', 'ancho' => 34, 'alto' => 21, 'arriba' => 20, 'lado' => 40];
    $deco_derecha   = ['archivo' => 'correo-luna.png', 'ancho' => 26, 'alto' => 26, 'arriba' => 4, 'lado' => 54];
    // La bienvenida (la banda con bajada larga) lleva además la estrella rosa abajo a la derecha.
    if ($banda['decoracion'] === 'luna-estrella') {
        $deco_abajo = ['archivo' => 'correo-estrella-rosa.png', 'ancho' => 22, 'alto' => 14, 'lado' => 78];
    }
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=<?php bloginfo('charset'); ?>" />
        <meta content="width=device-width, initial-scale=1.0" name="viewport">
        <title><?= esc_html($store_name) ?></title>
    </head>
    <body <?= is_rtl() ? 'rightmargin' : 'leftmargin' ?>="0" marginwidth="0" topmargin="0" marginheight="0" offset="0">
        <table width="100%" id="outer_wrapper" role="presentation">
            <tr>
                <td><!-- Vacía a propósito: mantiene el ancho en todos los clientes de correo. --></td>
                <td width="600">
                    <div id="wrapper" dir="<?= is_rtl() ? 'rtl' : 'ltr' ?>">
                        <table border="0" cellpadding="0" cellspacing="0" width="100%" id="inner_wrapper" role="presentation">
                            <tr>
                                <td id="template_header_image" align="center" valign="middle" style="background-color: #f8f6f1; padding: 28px 40px;">
                                    <?php if ($header_image_url) : ?>
                                        <a href="<?= esc_url($header_image_url) ?>" style="display: inline-block; text-decoration: none;" target="_blank">
                                    <?php endif; ?>
                                    <img src="<?= esc_url($logo) ?>" alt="<?= esc_attr($store_name) ?>" width="120" style="display: block; width: 120px; max-width: 120px; height: auto; margin: 0 auto;" />
                                    <?php if ($header_image_url) : ?>
                                        </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php if ($banda) : ?>
                                <tr>
                                    <td id="template_header" style="background-color: <?= esc_attr($banda['fondo']) ?>; padding: 0;">
                                        <table border="0" cellpadding="0" cellspacing="0" width="100%" role="presentation">
                                            <tr>
                                                <td align="left" valign="top" style="padding: <?= (int) $deco_izquierda['arriba'] ?>px 0 0 <?= (int) $deco_izquierda['lado'] ?>px;">
                                                    <img src="<?= esc_url(angelitozzz_correo_imagen($deco_izquierda['archivo'])) ?>" alt="" width="<?= (int) $deco_izquierda['ancho'] ?>" height="<?= (int) $deco_izquierda['alto'] ?>" style="display: block; margin: 0;" />
                                                </td>
                                                <td align="right" valign="top" style="padding: <?= (int) $deco_derecha['arriba'] ?>px <?= (int) $deco_derecha['lado'] ?>px 0 0;">
                                                    <img src="<?= esc_url(angelitozzz_correo_imagen($deco_derecha['archivo'])) ?>" alt="" width="<?= (int) $deco_derecha['ancho'] ?>" height="<?= (int) $deco_derecha['alto'] ?>" style="display: block; margin: 0 0 0 auto;" />
                                                </td>
                                            </tr>
                                            <tr>
                                                <td id="header_wrapper" colspan="2" align="center" valign="middle" style="display: table-cell; padding: 4px 40px <?= esc_attr($deco_abajo ? '0' : '36px') ?>;">
                                                    <h1 style="color: #234549; font-family: <?= esc_attr($fuente) ?>; font-size: 26px; font-weight: bold; letter-spacing: 0; line-height: 125%; margin: 0; text-align: center;"><?= esc_html($email_heading) ?></h1>
                                                    <?php if ($banda['bajada'] !== '') : ?>
                                                        <p style="color: #234549; font-family: <?= esc_attr($fuente) ?>; font-size: 15px; font-style: italic; font-weight: normal; line-height: 150%; margin: 10px 0 0; text-align: center;"><?= esc_html($banda['bajada']) ?></p>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                            <?php if ($deco_abajo) : ?>
                                                <tr>
                                                    <td colspan="2" align="right" valign="bottom" style="padding: 20px <?= (int) $deco_abajo['lado'] ?>px 3px 0;">
                                                        <img src="<?= esc_url(angelitozzz_correo_imagen($deco_abajo['archivo'])) ?>" alt="" width="<?= (int) $deco_abajo['ancho'] ?>" height="<?= (int) $deco_abajo['alto'] ?>" style="display: block; margin: 0 0 0 auto;" />
                                                    </td>
                                                </tr>
                                            <?php endif; ?>
                                        </table>
                                    </td>
                                </tr>
                            <?php endif; ?>
                            <tr>
                                <td align="center" valign="top">
                                    <table border="0" cellpadding="0" cellspacing="0" width="100%" id="template_body" role="presentation">
                                        <tr>
                                            <td valign="top" id="body_content" style="background-color: #ffffff; padding: 36px 40px;">
                                                <div id="body_content_inner">
