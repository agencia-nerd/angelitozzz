<?php

/**
 * Checkout: capa "Procesando tu pago…" (specs/checkout.md → hero, "Pagando").
 *
 * Sale oculta; src/js/modules/checkout-procesando.js la muestra mientras form.checkout tiene la clase
 * `processing` (la pone y la quita checkout.js de WooCommerce durante el cobro) y bloquea el scroll.
 * Estilos en src/css/checkout-procesando.css.
 *
 * @package Angelitozzz
 */

defined('ABSPATH') || exit;
?>
<div class="checkout-procesando" data-checkout-procesando role="status" aria-live="polite" hidden>
    <div class="checkout-procesando__caja flex max-w-[320px] flex-col items-center gap-3 px-6 text-center">
        <span class="checkout-procesando__spinner" aria-hidden="true"></span>
        <p class="text-h5 text-marca"><?= esc_html__('Procesando tu pago…', 'angelitozzz') ?></p>
        <p class="text-caption text-tinta/70"><?= esc_html__('No cierres ni recargues esta página. Puede tardar unos segundos.', 'angelitozzz') ?></p>
    </div>
</div>
