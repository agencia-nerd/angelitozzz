<?php
/**
 * Email Addresses
 *
 * "Datos de facturación" de la boleta (specs/correos.md → 1): nombre, correo, documento y celular con su
 * código de país, uno por línea y todos iguales. Los cursos no se envían: la dirección de envío solo sale si
 * un pedido la necesita. Conserva los do_action() de la plantilla original de WooCommerce.
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates\Emails
 * @version 11.3.0
 */

defined('ABSPATH') || exit;

$shipping = $order->get_formatted_shipping_address();

/**
 * Filter whether to display the section divider in the email body.
 *
 * @since 10.6.0
 * @param bool $display_section_divider Whether to display the section divider. Default true.
 */
$display_section_divider = (bool) apply_filters('woocommerce_email_body_display_section_divider', true);
?>
<div id="addresses" class="az-datos">
    <h2><?= esc_html__('Datos de facturación', 'angelitozzz') ?></h2>
    <?php foreach (angelitozzz_correo_facturacion($order) as $dato) : ?>
        <p><?= esc_html($dato) ?></p>
    <?php endforeach; ?>
    <?php
    /**
     * Fires after the core address fields in emails.
     *
     * @since 8.6.0
     *
     * @param string $type Address type. Either 'billing' or 'shipping'.
     * @param WC_Order $order Order instance.
     * @param bool $sent_to_admin If this email is being sent to the admin or not.
     * @param bool $plain_text If this email is plain text or not.
     */
    do_action('woocommerce_email_customer_address_section', 'billing', $order, $sent_to_admin, false);
    ?>

    <?php if (!wc_ship_to_billing_address_only() && $order->needs_shipping_address() && $shipping) : ?>
        <h2><?php esc_html_e('Shipping address', 'woocommerce'); ?></h2>
        <p><?= wp_kses_post($shipping) ?></p>
        <?php if ($order->get_shipping_phone()) : ?>
            <p><?= esc_html($order->get_shipping_phone()) ?></p>
        <?php endif; ?>
        <?php
        /** This action is documented above. */
        do_action('woocommerce_email_customer_address_section', 'shipping', $order, $sent_to_admin, false);
        ?>
    <?php endif; ?>
</div>
<?php
// Los datos van en su propio bloque: $display_section_divider no dibuja líneas aquí.
