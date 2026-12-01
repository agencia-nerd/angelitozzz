<?php

/**
 * Inicio de la boleta (specs/correos.md → 1): título con el nombre, número y fecha del pedido y el texto según
 * lo que se compró. Lo usan woocommerce/emails/customer-processing-order.php y customer-completed-order.php.
 *
 * @var array{order: WC_Order} $args
 */

defined('ABSPATH') || exit;

$order = $args['order'] ?? null;
if (!$order instanceof WC_Order) {
    return;
}

$nombre = trim($order->get_billing_first_name());
$fecha  = $order->get_date_paid() ?: $order->get_date_created();
?>
<h1 class="az-titulo">
    <?php
    echo esc_html($nombre !== ''
        /* translators: %s: nombre de la clienta */
        ? sprintf(__('¡Gracias por tu compra, %s!', 'angelitozzz'), $nombre)
        : __('¡Gracias por tu compra!', 'angelitozzz'));
    ?>
</h1>
<p class="az-meta">
    <?php
    /* translators: 1: número de pedido, 2: fecha */
    echo esc_html(sprintf(__('Pedido #%1$s · %2$s', 'angelitozzz'), $order->get_order_number(), $fecha ? wp_date('j \d\e F \d\e Y', $fecha->getTimestamp()) : ''));
    ?>
</p>
<p><?= esc_html(angelitozzz_correo_pedido_texto($order)) ?></p>
