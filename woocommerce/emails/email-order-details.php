<?php
/**
 * Order details table shown in emails.
 *
 * Resumen del pedido con el diseño de la boleta (specs/correos.md → 1): una tarjeta crema con los cursos, el
 * subtotal, el descuento (solo si hay), el total y el método de pago al final, en filas separadas por una
 * línea. Lo usan todos los correos de pedido (también los del equipo, que conservan el título con el número de
 * pedido y el enlace al pedido). Conserva todos los do_action() y apply_filters() de la plantilla original.
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates\Emails
 * @version 11.2.0
 */

defined('ABSPATH') || exit;

/**
 * Filter whether to display the section divider in the email body.
 *
 * @since 10.6.0
 * @param bool $display_section_divider Whether to display the section divider. Default true.
 */
$display_section_divider = (bool) apply_filters('woocommerce_email_body_display_section_divider', true);

add_filter('woocommerce_order_shipping_to_display_shipped_via', '__return_false');

$es_boleta = angelitozzz_correo_es_boleta($order, $email, (bool) $sent_to_admin);

/**
 * Action hook to add custom content before order details in email.
 *
 * @param WC_Order $order Order object.
 * @param bool     $sent_to_admin Whether it's sent to admin or customer.
 * @param bool     $plain_text Whether it's a plain text email.
 * @param WC_Email $email Email object.
 * @since 2.5.0
 */
do_action('woocommerce_email_before_order_table', $order, $sent_to_admin, $plain_text, $email);

/**
 * Filter the heading text shown in the order details section of emails.
 *
 * @since 10.8.0
 * @param string   $heading The heading text.
 * @param WC_Order $order   Order object.
 * @param WC_Email $email   Email object.
 */
$order_details_heading = apply_filters('woocommerce_email_order_details_heading', $es_boleta ? '' : __('Order summary', 'woocommerce'), $order, $email);

/**
 * Filter whether to display the order number in the order details heading of emails.
 *
 * @since 10.8.0
 * @param bool     $display Whether to display the order number. Default true.
 * @param WC_Order $order   Order object.
 * @param WC_Email $email   Email object.
 */
$display_order_number = (bool) apply_filters('woocommerce_email_display_order_number', !$es_boleta, $order, $email);

if ($order_details_heading || $display_order_number) :
    ?>
    <h2 class="email-order-detail-heading">
        <?php
        if ($order_details_heading) {
            echo wp_kses_post($order_details_heading);
        }
        if ($display_order_number) {
            $before = $sent_to_admin ? '<a class="link" href="' . esc_url($order->get_edit_order_url()) . '">' : '';
            $after  = $sent_to_admin ? '</a>' : '';
            if ($order_details_heading) {
                echo '<br>';
            }
            echo '<span>';
            /* translators: %s: Order ID. */
            echo wp_kses_post($before . sprintf(__('Order #%s', 'woocommerce') . $after . ' (<time datetime="%s">%s</time>)', $order->get_order_number(), $order->get_date_created()->format('c'), wc_format_datetime($order->get_date_created())));
            echo '</span>';
        }
        ?>
    </h2>
    <?php
endif;

// Totales de Woo con el método de pago al final y, para la clienta, "Total pagado".
$item_totals = $order->get_order_item_totals();
if (isset($item_totals['payment_method'])) {
    $metodo = $item_totals['payment_method'];
    unset($item_totals['payment_method']);
    $item_totals['payment_method'] = $metodo;
}
if (isset($item_totals['order_total']) && !$sent_to_admin && $order->is_paid()) {
    $item_totals['order_total']['label'] = __('Total pagado', 'angelitozzz');
}
?>
<table class="az-resumen" border="0" cellpadding="0" cellspacing="0" width="100%" role="presentation">
    <tr>
        <td class="az-resumen-caja">
            <table class="az-filas font-family" border="0" cellpadding="0" cellspacing="0" width="100%">
                <tbody>
                    <?php
                    echo wc_get_email_order_items( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                        $order,
                        [
                            'show_sku'      => $sent_to_admin,
                            'show_image'    => false,
                            'image_size'    => [48, 48],
                            'plain_text'    => $plain_text,
                            'sent_to_admin' => $sent_to_admin,
                        ]
                    );

                    foreach ($item_totals as $clave => $total) {
                        if ('shipping' === ($total['type'] ?? '') && isset($total['meta']) && $total['value'] === $total['meta']) {
                            /**
                             * Filters whether a zero cost shipping row shows 'Free!' in place of the repeated method name.
                             *
                             * @since 11.2.0
                             *
                             * @param bool     $show_free_label Whether to replace the value with 'Free!'.
                             * @param WC_Order $order           The order being emailed.
                             */
                            if ((bool) apply_filters('woocommerce_email_order_shipping_show_free_label', $order->has_shipping_method('free_shipping'), $order)) {
                                $total['value'] = __('Free!', 'woocommerce');
                            }
                        }
                        $etiqueta = rtrim(trim(wp_strip_all_tags((string) $total['label'])), ':');
                        ?>
                        <tr class="<?= esc_attr('order-totals order-totals-' . ($total['type'] ?? (string) $clave) . ($clave === 'order_total' ? ' az-fuerte' : '')) ?>">
                            <th class="text-align-left" scope="row" colspan="2">
                                <?php
                                echo esc_html($etiqueta) . ' ';
                                echo isset($total['meta']) ? wp_kses_post($total['meta']) : '';
                                ?>
                            </th>
                            <td class="az-valor text-align-right"><?= wp_kses_post($total['value']) ?></td>
                        </tr>
                        <?php
                    }

                    if ($order->get_customer_note()) {
                        ?>
                        <tr class="order-customer-note">
                            <td colspan="3">
                                <b><?php esc_html_e('Customer note', 'woocommerce'); ?></b><br>
                                <?= wp_kses(nl2br(wc_wptexturize_order_note($order->get_customer_note())), ['br' => []]) ?>
                            </td>
                        </tr>
                        <?php
                    }
                    ?>
                </tbody>
            </table>
        </td>
    </tr>
</table>
<?php
// La tarjeta ya separa el resumen del resto: $display_section_divider no dibuja líneas aquí.
remove_filter('woocommerce_order_shipping_to_display_shipped_via', '__return_false');

/**
 * Action hook to add custom content after order details in email.
 *
 * @param WC_Order $order Order object.
 * @param bool     $sent_to_admin Whether it's sent to admin or customer.
 * @param bool     $plain_text Whether it's a plain text email.
 * @param WC_Email $email Email object.
 * @since 2.5.0
 */
do_action('woocommerce_email_after_order_table', $order, $sent_to_admin, $plain_text, $email);
