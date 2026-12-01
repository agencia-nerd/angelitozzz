<?php
/**
 * Email Footer
 *
 * Pie de los correos con la marca (specs/correos.md → "Estructura común"): fondo verde, el texto del pie de los
 * ajustes de correo de Woo (si sigue el de fábrica, el de Figma), el WhatsApp de Ajustes del sitio y, en los
 * correos de compra, por qué le llegó. Conserva el filtro de la plantilla original de WooCommerce.
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates\Emails
 * @version 10.4.0
 */

defined('ABSPATH') || exit;

$email = $email ?? null;

$email_footer_text = (string) get_option('woocommerce_email_footer_text');
/**
 * This filter is documented in templates/emails/email-styles.php
 *
 * @since 9.6.0
 */
if (apply_filters('woocommerce_is_email_preview', false)) {
    $text_transient    = get_transient('woocommerce_email_footer_text');
    $email_footer_text = false !== $text_transient ? (string) $text_transient : $email_footer_text;
}

// El texto de fábrica de Woo ("{site_title}<br />{store_address}") o vacío: la línea de Figma.
if (trim($email_footer_text) === '' || str_contains($email_footer_text, '{store_address}')) {
    $email_footer_text = __('Angelitozzz · Soluciones de sueño infantil', 'angelitozzz');
}

/**
 * Provides control over the email footer text used for most order emails.
 *
 * @since 4.0.0
 *
 * @param string $email_footer_text
 */
$email_footer_text = apply_filters('woocommerce_email_footer_text', $email_footer_text, $email);

$whatsapp = angelitozzz_correo_whatsapp();
$dominio  = (string) wp_parse_url(home_url(), PHP_URL_HOST);
$fuente   = 'Arial, Helvetica, sans-serif';
?>
                                                </div>
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                            <tr>
                                <td align="center" valign="top" id="template_footer" style="background-color: #234549; padding: 28px 40px;">
                                    <div id="credit" style="color: #f8f6f1; font-family: <?= esc_attr($fuente) ?>; font-size: 13px; line-height: 150%; text-align: center;">
                                        <div style="color: #f8f6f1; font-weight: bold; margin: 0;"><?= wp_kses_post(wptexturize($email_footer_text)) ?></div>
                                        <?php if ($whatsapp) : ?>
                                            <p style="color: #d7d0b5; margin: 6px 0 0;">
                                                <?= esc_html__('¿Dudas? Escríbenos por WhatsApp:', 'angelitozzz') ?>
                                                <a href="<?= esc_url($whatsapp['url']) ?>" style="color: #d7d0b5; text-decoration: none;" target="_blank"><?= esc_html($whatsapp['numero']) ?></a>
                                            </p>
                                        <?php endif; ?>
                                        <?php if (angelitozzz_correo_es_de_compra()) : ?>
                                            <p style="color: #9cb0b0; font-size: 11px; margin: 6px 0 0;">
                                                <?php
                                                /* translators: %s: dominio del sitio */
                                                echo esc_html(sprintf(__('Recibiste este correo porque realizaste una compra en %s', 'angelitozzz'), $dominio));
                                                ?>
                                            </p>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        </table>
                    </div>
                </td>
                <td><!-- Vacía a propósito: mantiene el ancho en todos los clientes de correo. --></td>
            </tr>
        </table>
    </body>
</html>
