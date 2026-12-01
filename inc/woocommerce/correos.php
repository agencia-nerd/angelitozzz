<?php

/**
 * Boleta: el correo del pedido pagado ("Procesando" y "Completado") con el diseño de Figma (specs/correos.md → 1).
 *
 * - El título, el número, la fecha y el texto los pinta template-parts/correos/boleta-intro.php, que llaman
 *   woocommerce/emails/customer-processing-order.php y customer-completed-order.php.
 * - El resumen es woocommerce/emails/email-order-details.php; los datos de facturación, email-addresses.php.
 * - Aquí: el botón "Ver mi pedido" y el bloque del mes gratis en Mundo, después de los datos de facturación.
 *
 * El código de cada regalo ya no va en la boleta: tiene su propio correo (plugin angelitozzz-cursos, desde la
 * 0.19.0). Los datos de Mundo salen del plugin (angelitozzz_cursos_mundo_de_pedido: solo por cursos propios que
 * lo incluyen con enlace, nunca por un regalo; un bloque por enlace distinto, con los textos de cada curso).
 */

defined('ABSPATH') || exit;

add_action('woocommerce_email_customer_details', 'angelitozzz_correo_cierre_pedido', 30, 4);

/**
 * Si el correo es la boleta (pedido pagado, a la clienta).
 *
 * @param mixed $order Pedido.
 * @param mixed $email Correo.
 */
function angelitozzz_correo_es_boleta($order, $email, bool $sent_to_admin = false): bool
{
    return !$sent_to_admin
        && $order instanceof WC_Order
        && $email instanceof WC_Email
        && $order->is_paid()
        && in_array($email->id, ['customer_processing_order', 'customer_completed_order'], true);
}

/**
 * Cuántas líneas del pedido son cursos para ella y cuántas son regalos.
 *
 * @return array{cursos: int, regalos: int}
 */
function angelitozzz_correo_pedido_lineas(WC_Order $order): array
{
    $cuenta = ['cursos' => 0, 'regalos' => 0];
    foreach ($order->get_items('line_item') as $item) {
        if (!$item instanceof WC_Order_Item_Product) {
            continue;
        }
        if (function_exists('angelitozzz_cursos_linea_es_regalo') && angelitozzz_cursos_linea_es_regalo($item)) {
            ++$cuenta['regalos'];
        } else {
            ++$cuenta['cursos'];
        }
    }
    return $cuenta;
}

/**
 * Texto bajo el número de pedido, según lo que se compró.
 */
function angelitozzz_correo_pedido_texto(WC_Order $order): string
{
    $lineas = angelitozzz_correo_pedido_lineas($order);

    if ($lineas['cursos'] === 0 && $lineas['regalos'] > 0) {
        return $lineas['regalos'] > 1
            ? __('Tus regalos están listos. En unos minutos recibirás un correo con el código de cada uno para compartir.', 'angelitozzz')
            : __('Tu regalo está listo. En unos minutos recibirás otro correo con el código para compartir.', 'angelitozzz');
    }

    $texto = $lineas['cursos'] > 1
        ? __('Ya tienes acceso a tus cursos. En unos minutos recibirás otro correo con tus datos para entrar.', 'angelitozzz')
        : __('Ya tienes acceso a tu curso. En unos minutos recibirás otro correo con tus datos para entrar.', 'angelitozzz');

    if ($lineas['regalos'] > 0) {
        $texto .= ' ' . __('El código de tu regalo te llega en un correo aparte.', 'angelitozzz');
    }

    return $texto;
}

/**
 * Página de la cuenta con los pedidos.
 */
function angelitozzz_correo_url_pedidos(): string
{
    return function_exists('angelitozzz_cursos_url_pagina')
        ? angelitozzz_cursos_url_pagina('cuenta', 'pedidos')
        : wc_get_account_endpoint_url('orders');
}

/**
 * Botón "Ver mi pedido" y bloques de Mundo, después de los datos de facturación de la boleta.
 *
 * @param WC_Order $order         Pedido.
 * @param bool     $sent_to_admin Si va al equipo.
 * @param bool     $plain_text    Texto plano.
 * @param WC_Email $email         Correo.
 */
function angelitozzz_correo_cierre_pedido($order, $sent_to_admin, $plain_text, $email = null): void
{
    if (!angelitozzz_correo_es_boleta($order, $email, (bool) $sent_to_admin)) {
        return;
    }

    $mundo = function_exists('angelitozzz_cursos_mundo_de_pedido')
        ? array_values(array_filter(array_map('angelitozzz_correo_datos_mundo', angelitozzz_cursos_mundo_de_pedido($order))))
        : [];

    if ($plain_text) {
        echo "\n" . esc_html__('Ver mi pedido:', 'angelitozzz') . ' ' . esc_url_raw(angelitozzz_correo_url_pedidos()) . "\n\n";
        angelitozzz_correo_mundo_texto_plano($mundo);
        return;
    }

    ?>
    <div class="az-boton-fila az-izquierda">
        <a class="az-boton" href="<?= esc_url(angelitozzz_correo_url_pedidos()) ?>"><?= esc_html__('Ver mi pedido', 'angelitozzz') ?></a>
    </div>
    <?php
    foreach ($mundo as $bloque) {
        ?>
        <div class="az-mundo">
            <p class="az-mundo-etiqueta"><?= esc_html__('Incluido en tu compra', 'angelitozzz') ?></p>
            <?php if ($bloque['titulo'] !== '') : ?>
                <p class="az-mundo-titulo"><?= esc_html($bloque['titulo']) ?></p>
            <?php endif; ?>
            <?php if ($bloque['texto'] !== '') : ?>
                <p class="az-mundo-texto"><?= nl2br(esc_html($bloque['texto'])) ?></p>
            <?php endif; ?>
            <div class="az-boton-fila">
                <a class="az-boton az-boton-claro" href="<?= esc_url($bloque['enlace']) ?>"><?= esc_html($bloque['boton']) ?></a>
            </div>
            <?php if ($bloque['pie'] !== '') : ?>
                <p class="az-mundo-pie"><?= esc_html($bloque['pie']) ?></p>
            <?php endif; ?>
        </div>
        <?php
    }
}

/**
 * Textos de un bloque de Mundo (el mes gratis de un curso, del plugin) listos para el correo, o null si falta
 * el enlace o el botón.
 *
 * @param array<string, string> $opciones titulo, texto, pie, boton y enlace.
 * @return array{enlace: string, titulo: string, texto: string, pie: string, boton: string}|null
 */
function angelitozzz_correo_datos_mundo(array $opciones): ?array
{
    $enlace = trim((string) ($opciones['enlace'] ?? ''));
    $boton  = trim((string) ($opciones['boton'] ?? ''));

    if ($enlace === '' || $boton === '' || angelitozzz_link_attrs(['url' => $enlace]) === '') {
        return null;
    }

    // El texto puede traer marcadores de color: en el correo va sin colores y con sus saltos.
    $texto = (string) ($opciones['texto'] ?? '');
    $texto = trim(wp_strip_all_tags(preg_replace('#<br\s*/?>#i', "\n", angelitozzz_highlight($texto))));

    return [
        'enlace' => $enlace,
        'titulo' => trim((string) ($opciones['titulo'] ?? '')),
        'texto'  => html_entity_decode($texto, ENT_QUOTES, 'UTF-8'),
        'pie'    => trim((string) ($opciones['pie'] ?? '')),
        'boton'  => $boton,
    ];
}

/**
 * Bloques de Mundo en texto plano.
 *
 * @param array<int, array<string, string>> $bloques Bloques de Mundo.
 */
function angelitozzz_correo_mundo_texto_plano(array $bloques): void
{
    foreach ($bloques as $mundo) {
        echo esc_html(mb_strtoupper(__('Incluido en tu compra', 'angelitozzz'))) . "\n";
        if ($mundo['titulo'] !== '') {
            echo esc_html($mundo['titulo']) . "\n\n";
        }
        if ($mundo['texto'] !== '') {
            echo esc_html($mundo['texto']) . "\n\n";
        }
        echo esc_html($mundo['boton']) . ': ' . esc_url_raw($mundo['enlace']) . "\n\n";
        if ($mundo['pie'] !== '') {
            echo esc_html($mundo['pie']) . "\n\n";
        }
        echo "==========\n\n";
    }
}

/**
 * Datos de facturación de la boleta: nombre, correo, documento y celular (con su código de país).
 *
 * @return array<int, string>
 */
function angelitozzz_correo_facturacion(WC_Order $order): array
{
    $datos = [];

    $nombre = trim($order->get_formatted_billing_full_name());
    if ($nombre !== '') {
        $datos[] = $nombre;
    }
    if ($order->get_billing_email() !== '') {
        $datos[] = $order->get_billing_email();
    }

    $tipo   = (string) $order->get_meta('_billing_tipo_documento');
    $numero = trim((string) $order->get_meta('_billing_numero_documento'));
    if ($numero !== '') {
        $tipos   = function_exists('angelitozzz_cursos_tipos_documento') ? angelitozzz_cursos_tipos_documento() : [];
        $etiqueta = $tipos[$tipo] ?? strtoupper($tipo);
        $datos[]  = trim($etiqueta . ' ' . $numero);
    }

    $celular = preg_replace('/\D+/', '', $order->get_billing_phone());
    if ($celular !== '') {
        // El pedido guarda el país del celular ("pe"); el código (+51) sale de la lista del checkout.
        $pais    = (string) $order->get_meta('_billing_phone_prefijo');
        $paises  = function_exists('angelitozzz_phone_countries') ? angelitozzz_phone_countries() : [];
        $prefijo = preg_match('/\+\d+/', (string) ($paises[$pais] ?? ''), $codigo) ? $codigo[0] . ' ' : '';
        $grupos  = strlen($celular) === 9 ? implode(' ', str_split($celular, 3)) : $celular;
        /* translators: %s: celular con código de país */
        $datos[] = sprintf(__('Celular: %s', 'angelitozzz'), $prefijo . $grupos);
    }

    return $datos;
}
