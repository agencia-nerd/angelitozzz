<?php
/*
 * Pasa al Local las clientas de la web anterior: su cuenta, sus cursos vigentes con su pedido y su avance.
 * Lee el JSON de extraer.py (fuera del repo: tiene datos personales). Se puede repetir sin duplicar.
 *
 * Uso: php importar.php <clientas.json>            simula: muestra lo que haría
 *      php importar.php <clientas.json> aplicar
 *
 * Las contraseñas no se pasan (pudieron filtrarse): cada clienta crea la suya en "Recuperar contraseña".
 * No manda correos, no llama a Openpay y exige que Fluent SMTP esté en simulación, porque después la tarea diaria del
 * Local mandaría avisos de vencimiento reales.
 */
if (PHP_SAPI !== 'cli') {
    exit(1);
}

// Curso anterior => curso nuevo, y sus lecciones (mismo video de Vimeo, en el mismo orden).
const CURSOS    = [1393 => 1420];
const LECCIONES = [
    1401 => 1532, 1680 => 1533, 1682 => 1534, 1685 => 1535, 1687 => 1536, 1689 => 1537,
    1692 => 1538, 1694 => 1539, 1696 => 1540, 1698 => 1541, 1700 => 1542,
];
const META_ANTERIOR = '_angelitozzz_pedido_anterior';

$publico = dirname(__DIR__, 5);

// DB_HOST es "localhost": el puerto de MySQL sale del sites.json de Local.
$sitio = strtolower(str_replace('\\', '/', dirname($publico, 2)));
$casa  = (string) (getenv('USERPROFILE') ?: getenv('HOME'));
foreach (json_decode((string) @file_get_contents(getenv('APPDATA') . '/Local/sites.json'), true) ?: [] as $local) {
    $ruta = (string) ($local['path'] ?? '');
    $ruta = strtolower(rtrim(str_replace('\\', '/', str_starts_with($ruta, '~') ? $casa . substr($ruta, 1) : $ruta), '/'));
    if ($ruta === $sitio && !empty($local['services']['mysql']['ports']['MYSQL'][0])) {
        ini_set('mysqli.default_port', (string) $local['services']['mysql']['ports']['MYSQL'][0]);
    }
}

$_SERVER['HTTP_HOST'] = 'angelitozzz.local';
define('WP_USE_THEMES', false);
define('DISABLE_WP_CRON', true);
require $publico . '/wp-load.php';

$aplicar  = 'aplicar' === ($argv[2] ?? '');
$clientas = json_decode((string) @file_get_contents($argv[1] ?? ''), true);
if (!is_array($clientas) || !$clientas) {
    exit("Falta el JSON de extraer.py.\n");
}
if ('angelitozzz.local' !== wp_parse_url(home_url(), PHP_URL_HOST)) {
    exit("Esto solo corre en el Local.\n");
}
$fluent = get_option('fluentmail-settings');
if ('yes' !== ($fluent['misc']['simulate_emails'] ?? '')) {
    exit("Activa la simulación de correos en Fluent SMTP.\n");
}

// Sin correos, sin Openpay y sin inscripciones con fecha de hoy.
add_filter('pre_wp_mail', '__return_true', PHP_INT_MAX);
foreach ([
    'woocommerce_order_status_changed', 'woocommerce_order_status_completed', 'woocommerce_order_status_pending_to_completed',
    'woocommerce_order_payment_status_changed', 'angelitozzz_cursos_inscrita', 'angelitozzz_cursos_leccion_completada',
] as $gancho) {
    remove_all_actions($gancho);
}

// Comprueba todo antes de escribir nada.
foreach (CURSOS as $viejo => $nuevo) {
    if ('curso' !== get_post_type($nuevo) || !angelitozzz_cursos_duracion_curso($nuevo) || !wc_get_product((int) get_post_meta($nuevo, '_angelitozzz_producto_id', true))) {
        exit("El curso $nuevo no existe o le falta duración o producto.\n");
    }
}
foreach (LECCIONES as $leccion) {
    if ('leccion' !== get_post_type($leccion) || 'publish' !== get_post_status($leccion) || !in_array((int) wp_get_post_parent_id($leccion), CURSOS, true)) {
        exit("La lección $leccion no está publicada en su curso.\n");
    }
}
foreach ($clientas as $c) {
    if (!is_email($c['correo'])) {
        exit("Hay un correo inválido.\n");
    }
    foreach ($c['compras'] as $compra) {
        if (!isset(CURSOS[$compra['curso']])) {
            exit("El pedido {$compra['pedido']} es de un curso sin equivalente ({$compra['curso']}).\n");
        }
    }
}

global $wpdb;
$total = ['cuentas' => 0, 'pedidos' => 0, 'inscripciones' => 0, 'lecciones' => 0];
$ahora = angelitozzz_cursos_ahora();

foreach ($clientas as $n => $c) {
    $etiqueta = sprintf('C%02d', $n + 1);
    $correo   = sanitize_email($c['correo']);
    $usuaria  = get_user_by('email', $correo);
    $id       = $usuaria ? (int) $usuaria->ID : 0;

    if (!$id) {
        ++$total['cuentas'];
        if ($aplicar) {
            $login = sanitize_user($c['usuario'], true);
            if ('' === $login || username_exists($login)) {
                $login = wc_create_new_customer_username($correo);
            }
            $nombre = sanitize_text_field($c['nombre']);
            $id     = wp_insert_user([
                'user_login'      => $login,
                'user_email'      => $correo,
                'user_pass'       => wp_generate_password(32),
                'first_name'      => $nombre,
                'last_name'       => sanitize_text_field($c['apellido']),
                'display_name'    => trim($nombre . ' ' . sanitize_text_field($c['apellido'])) ?: $login,
                'user_registered' => $c['registrada'],
                'role'            => 'customer',
            ]);
            if (is_wp_error($id)) {
                exit("$etiqueta: " . $id->get_error_message() . "\n");
            }
        }
    }
    echo $etiqueta, $usuaria ? ' cuenta existente' : ' cuenta nueva', "\n";

    $vigentes = [];
    foreach ($c['compras'] as $compra) {
        $curso = CURSOS[$compra['curso']];
        $meses = angelitozzz_cursos_duracion_curso($curso);
        $vence = angelitozzz_cursos_calcular_vencimiento($compra['inicio'], $meses);
        if (null !== $vence && $vence <= $ahora) {
            echo "   pedido {$compra['pedido']}: ya venció, no se pasa\n";
            continue;
        }
        $vigentes[$curso] = true;

        $previos = wc_get_orders(['limit' => 1, 'return' => 'ids', 'meta_key' => META_ANTERIOR, 'meta_value' => (string) $compra['pedido']]);
        echo "   pedido {$compra['pedido']}: \${$compra['total']}, vence ", get_date_from_gmt($vence, 'Y-m-d H:i'), $previos ? ' (ya estaba)' : '', "\n";
        if ($previos) {
            continue;
        }
        ++$total['pedidos'];
        ++$total['inscripciones'];
        if (!$aplicar) {
            continue;
        }

        $producto = wc_get_product((int) get_post_meta($curso, '_angelitozzz_producto_id', true));
        $pedido   = new WC_Order();
        $pedido->set_customer_id($id);
        $pedido->set_created_via('migracion');
        $pedido->set_currency('USD');
        $pedido->set_billing_first_name(sanitize_text_field($compra['nombre']));
        $pedido->set_billing_last_name(sanitize_text_field($compra['apellido']));
        $pedido->set_billing_email($correo);
        $pedido->set_billing_phone(sanitize_text_field($compra['telefono']));
        if (preg_match('/^\d{8}$/', $compra['dni'])) {
            $pedido->update_meta_data('_billing_tipo_documento', 'dni');
            $pedido->update_meta_data('_billing_numero_documento', $compra['dni']);
        }
        if ('openpay_cards' === $compra['metodo']) {
            $pedido->set_payment_method(ANGELITOZZZ_CURSOS_PASARELA);
            $pedido->set_payment_method_title('Tarjeta de crédito o débito');
            $pedido->set_transaction_id(sanitize_text_field($compra['transaccion']));
            $pedido->update_meta_data('_openpay_customer_id', sanitize_text_field($compra['cliente_openpay']));
        }

        // El total anterior incluye el IGV; la tienda nueva no lo separa.
        $linea = new WC_Order_Item_Product();
        $linea->set_product($producto);
        $linea->set_quantity(1);
        $linea->set_subtotal((string) ($compra['total'] + $compra['descuento']));
        $linea->set_total((string) $compra['total']);
        $pedido->add_item($linea);
        $pedido->set_discount_total((string) $compra['descuento']);
        $pedido->set_total((string) $compra['total']);

        $pagado = $compra['pagado'] ?: strtotime($compra['inicio'] . ' UTC');
        $pedido->set_date_created($pagado);
        $pedido->set_status('completed');
        $pedido->set_date_paid($pagado);
        $pedido->set_date_completed($pagado);
        $pedido->update_meta_data(META_ANTERIOR, (string) $compra['pedido']);
        $pedido->save();
        $pedido->add_order_note(sprintf(
            'Pedido %d de la web anterior.%s',
            $compra['pedido'],
            $compra['cupones'] ? ' Cupón: ' . sanitize_text_field(implode(', ', $compra['cupones'])) . '.' : ''
        ));

        $item        = (int) array_key_first($pedido->get_items('line_item'));
        $inscripcion = angelitozzz_cursos_inscribir($id, $curso, 'compra', ['pedido_id' => $pedido->get_id(), 'item_id' => $item, 'meses' => $meses]);
        if (is_wp_error($inscripcion)) {
            exit("$etiqueta: " . $inscripcion->get_error_message() . "\n");
        }
        $wpdb->update(
            angelitozzz_cursos_tabla_inscripciones(),
            ['inicio' => $compra['inicio'], 'vence' => $vence, 'creado' => $compra['inicio']],
            ['id' => $inscripcion],
            ['%s', '%s', '%s'],
            ['%d']
        );
        foreach (['first_name' => $compra['nombre'], 'last_name' => $compra['apellido'], 'phone' => $compra['telefono'], 'email' => $correo] as $campo => $valor) {
            update_user_meta($id, 'billing_' . $campo, sanitize_text_field($valor));
        }
    }

    foreach ($c['lecciones'] as $vieja => $cuando) {
        $leccion = LECCIONES[$vieja] ?? 0;
        $curso   = $leccion ? (int) wp_get_post_parent_id($leccion) : 0;
        if (!$leccion || !isset($vigentes[$curso]) || ($id && angelitozzz_cursos_esta_completada($id, $leccion))) {
            continue;
        }
        ++$total['lecciones'];
        if ($aplicar) {
            $fecha = gmdate('Y-m-d H:i:s', (int) $cuando);
            $wpdb->query($wpdb->prepare(
                'INSERT INTO %i (usuario_id, leccion_id, curso_id, completada, vista) VALUES (%d, %d, %d, %s, %s) ON DUPLICATE KEY UPDATE completada = COALESCE(completada, VALUES(completada))',
                angelitozzz_cursos_tabla_progreso(), $id, $leccion, $curso, $fecha, $fecha
            ));
        }
    }
}

echo $aplicar ? 'APLICADO: ' : 'SIMULACIÓN: ', wp_json_encode($total), "\n";
