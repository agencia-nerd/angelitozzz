<?php

/**
 * Caja de los correos con la marca (specs/correos.md → "Estructura común").
 *
 * Todo correo que sale por WooCommerce (los suyos, los del plugin angelitozzz-cursos y las respuestas de los
 * formularios del tema) usa woocommerce/emails/email-header.php y email-footer.php del tema. Este archivo:
 * - recuerda qué correo se está armando, para que la cabecera elija la banda y el pie su última línea;
 * - suma los estilos de la marca a los de Woo (filtro woocommerce_email_styles; Woo los pasa a línea);
 * - arma y manda los correos propios del tema (respuestas de los formularios).
 *
 * Los clientes de correo no muestran SVG ni (Outlook) WebP: las imágenes son PNG de assets/img/correos/.
 */

defined('ABSPATH') || exit;

add_action('woocommerce_email_header', 'angelitozzz_correo_recordar', 1, 2);
add_filter('woocommerce_email_styles', 'angelitozzz_correo_estilos', 20);
add_filter('woocommerce_email_order_item_quantity', 'angelitozzz_correo_sin_cantidad_uno', 10, 2);
add_filter('angelitozzz_cursos_correo_firma', 'angelitozzz_correo_foto_firma');
add_filter('woocommerce_email_heading_customer_new_account', 'angelitozzz_correo_titulo_cuenta', 10, 3);
add_filter('woocommerce_email_subject_customer_new_account', 'angelitozzz_correo_asunto_cuenta', 10, 3);
foreach (['customer_processing_order', 'customer_completed_order', 'customer_new_account'] as $angelitozzz_correo_id) {
    add_filter('woocommerce_email_additional_content_' . $angelitozzz_correo_id, 'angelitozzz_correo_sin_contenido_de_fabrica', 10, 3);
}
unset($angelitozzz_correo_id);

/**
 * Foto de Bárbara en la firma de los correos de cursos del plugin (bienvenida).
 *
 * @param array<string, string> $firma foto, nombre y cargo.
 * @return array<string, string>
 */
function angelitozzz_correo_foto_firma($firma): array
{
    $firma         = is_array($firma) ? $firma : [];
    $firma['foto'] = angelitozzz_correo_imagen('correo-foto-barbara.png');
    return $firma;
}

/**
 * Si un ajuste de un correo de Woo sigue con el valor de fábrica (nadie lo guardó en WooCommerce → Ajustes →
 * Correos).
 */
function angelitozzz_correo_ajuste_de_fabrica(WC_Email $email, string $campo): bool
{
    $ajustes = get_option($email->get_option_key());
    return !is_array($ajustes) || !isset($ajustes[$campo]) || trim((string) $ajustes[$campo]) === '';
}

/**
 * Título de Figma para la cuenta nueva, mientras no se cambie en los ajustes de Woo.
 *
 * @param string   $titulo Título.
 * @param mixed    $objeto Usuaria.
 * @param WC_Email $email  Correo.
 */
function angelitozzz_correo_titulo_cuenta($titulo, $objeto = null, $email = null): string
{
    return $email instanceof WC_Email && angelitozzz_correo_ajuste_de_fabrica($email, 'heading')
        ? __('¡Tu cuenta está lista!', 'angelitozzz')
        : (string) $titulo;
}

/**
 * Asunto de la cuenta nueva, mientras no se cambie en los ajustes de Woo.
 *
 * @param string   $asunto Asunto.
 * @param mixed    $objeto Usuaria.
 * @param WC_Email $email  Correo.
 */
function angelitozzz_correo_asunto_cuenta($asunto, $objeto = null, $email = null): string
{
    return $email instanceof WC_Email && angelitozzz_correo_ajuste_de_fabrica($email, 'subject')
        /* translators: %s: nombre del sitio */
        ? sprintf(__('Tu cuenta en %s está lista', 'angelitozzz'), wp_specialchars_decode(get_bloginfo('name'), ENT_QUOTES))
        : (string) $asunto;
}

/**
 * La boleta y la cuenta nueva no llevan el "contenido adicional" de fábrica de Woo ("Gracias por usar…"): el
 * diseño no lo tiene. Si se escribe uno en los ajustes de Woo, sí sale.
 *
 * @param string   $contenido Contenido.
 * @param mixed    $objeto    Objeto.
 * @param WC_Email $email     Correo.
 */
function angelitozzz_correo_sin_contenido_de_fabrica($contenido, $objeto = null, $email = null): string
{
    return $email instanceof WC_Email && angelitozzz_correo_ajuste_de_fabrica($email, 'additional_content') ? '' : (string) $contenido;
}

/**
 * Correo que se está armando: el objeto WC_Email o, para los correos del tema, su id.
 *
 * @param WC_Email|string|null|false $nuevo false para solo leer.
 * @return WC_Email|string|null
 */
function angelitozzz_correo_actual($nuevo = false)
{
    static $actual = null;
    if ($nuevo !== false) {
        $actual = $nuevo;
    }
    return $actual;
}

/**
 * Id que usará el próximo correo armado sin objeto WC_Email (los del tema). Se consume en la cabecera.
 *
 * @param string|null|false $id false para tomarlo (y vaciarlo).
 */
function angelitozzz_correo_pendiente($id = false): ?string
{
    static $pendiente = null;
    if ($id !== false) {
        $pendiente = $id;
        return null;
    }
    $valor     = $pendiente;
    $pendiente = null;
    return $valor;
}

/**
 * Al empezar cada correo, guarda cuál es.
 *
 * @param string        $heading Encabezado.
 * @param WC_Email|null $email   Correo (null en wrap_message y en los del tema).
 */
function angelitozzz_correo_recordar($heading, $email = null): void
{
    angelitozzz_correo_actual($email instanceof WC_Email ? $email : angelitozzz_correo_pendiente());
}

/**
 * Id del correo actual ('' si no se sabe).
 */
function angelitozzz_correo_id(): string
{
    $actual = angelitozzz_correo_actual();
    if ($actual instanceof WC_Email) {
        return (string) $actual->id;
    }
    return is_string($actual) ? $actual : '';
}

/**
 * Banda del título de cada correo (colores y decoraciones de Figma), o null si el correo no lleva banda (la
 * boleta pone el título dentro del cuerpo).
 *
 * @return array{fondo: string, decoracion: string, bajada: string}|null
 */
function angelitozzz_correo_banda(string $id): ?array
{
    $beige = '#d7d0b5';
    $rosa  = '#f1dbd5';

    $bandas = [
        'customer_processing_order'           => null,
        'customer_completed_order'            => null,
        'customer_new_account'                => [$beige, 'luna', __('Tus cursos te esperan.', 'angelitozzz')],
        'angelitozzz_bienvenida'              => [$beige, 'luna-estrella',__('Qué bueno que estás acá. Empezar temprano lo cambia todo.', 'angelitozzz')],
        'angelitozzz_curso_completado'        => [$beige, 'luna', __('¡Lo lograste! Estoy muy orgullosa de ti.', 'angelitozzz')],
        'angelitozzz_regalo'                  => [$rosa, 'regalo', ''],
        'angelitozzz_restablecer'             => [$rosa, 'luna', ''],
        'angelitozzz_contrasena_actualizada'  => [$rosa, 'luna', ''],
        'angelitozzz_confirmar_correo'        => [$rosa, 'luna', ''],
        'angelitozzz_acceso_vencer'           => [$rosa, 'luna', ''],
        'angelitozzz_acceso_vencido'          => [$rosa, 'luna', ''],
        'contacto'                            => [$beige, 'luna', ''],
        'newsletter'                          => [$rosa, 'luna', ''],
    ];

    if (array_key_exists($id, $bandas)) {
        $banda = $bandas[$id];
    } else {
        $banda = [$beige, 'luna', ''];
    }

    if ($banda === null) {
        return null;
    }

    /**
     * Banda de un correo: fondo, decoración (luna | luna-estrella | regalo) y bajada en cursiva bajo el título.
     *
     * @param array{fondo: string, decoracion: string, bajada: string} $banda Banda.
     * @param string                                                   $id    Id del correo.
     */
    return apply_filters('angelitozzz_correo_banda', [
        'fondo'      => $banda[0],
        'decoracion' => $banda[1],
        'bajada'     => $banda[2],
    ], $id);
}

/**
 * Si el pie lleva "Recibiste este correo porque realizaste una compra…": correos de pedido a la clienta,
 * la bienvenida y el código de regalo.
 */
function angelitozzz_correo_es_de_compra(): bool
{
    $actual = angelitozzz_correo_actual();
    if (!$actual instanceof WC_Email) {
        return false;
    }
    if (in_array($actual->id, ['angelitozzz_bienvenida', 'angelitozzz_regalo'], true)) {
        return true;
    }
    return $actual->is_customer_email() && $actual->object instanceof WC_Order;
}

/**
 * URL absoluta de una imagen de los correos (assets/img/correos/<archivo>).
 */
function angelitozzz_correo_imagen(string $archivo): string
{
    return get_theme_file_uri('/assets/img/correos/' . $archivo);
}

/**
 * Logo de la cabecera: el de los ajustes de correo de Woo; si no hay, el de Personalizar cuando es PNG o JPG;
 * si no, el PNG del tema.
 *
 * @param string $de_woo Imagen de cabecera de los ajustes de Woo.
 */
function angelitozzz_correo_logo(string $de_woo = ''): string
{
    if ($de_woo !== '') {
        return $de_woo;
    }

    $logo_id = (int) get_theme_mod('custom_logo');
    $url     = $logo_id ? (string) wp_get_attachment_image_url($logo_id, 'full') : '';
    if ($url !== '' && preg_match('/\.(png|jpe?g)$/i', (string) wp_parse_url($url, PHP_URL_PATH))) {
        return $url;
    }

    return angelitozzz_correo_imagen('correo-logo.png');
}

/**
 * WhatsApp del pie: número para leer (+51 999 999 999) y enlace, o null si no hay número en Ajustes del sitio.
 *
 * @return array{numero: string, url: string}|null
 */
function angelitozzz_correo_whatsapp(): ?array
{
    $enlace = function_exists('angelitozzz_whatsapp') ? angelitozzz_whatsapp('WhatsApp') : null;
    if (!$enlace) {
        return null;
    }

    $contacto = get_field('opciones_contacto', 'option') ?: [];
    $digitos  = preg_replace('/\D+/', '', (string) ($contacto['whatsapp'] ?? ''));

    // Perú (51 + 9 dígitos) en grupos de 3, como en Figma; otro país, tal cual con "+".
    if (strlen($digitos) === 11 && str_starts_with($digitos, '51')) {
        $numero = '+51 ' . implode(' ', str_split(substr($digitos, 2), 3));
    } else {
        $numero = '+' . $digitos;
    }

    return ['numero' => $numero, 'url' => $enlace['url']];
}

/**
 * En los correos no se muestra "×1": los cursos se compran de a uno. Una cantidad distinta sí se muestra.
 *
 * @param string                $cantidad Cantidad (HTML).
 * @param WC_Order_Item_Product $item     Línea.
 */
function angelitozzz_correo_sin_cantidad_uno($cantidad, $item): string
{
    return (string) $cantidad === '1' ? '' : (string) $cantidad;
}

/**
 * Estilos de la marca, después de los de Woo. Los colores son los tokens de specs/_shared.md; los selectores
 * llevan #body_content_inner para ganarle a los de Woo.
 *
 * @param string $css CSS de Woo.
 */
function angelitozzz_correo_estilos($css): string
{
    $marca   = '#234549';
    $acento  = '#a8566a';
    $crema   = '#f8f6f1';
    $rosa    = '#f1dbd5';
    $suave   = '#6b6b6b';
    $linea   = '#ede8de';
    $fuente  = 'Arial, Helvetica, sans-serif';

    $propio = <<<CSS

body, #outer_wrapper { background-color: #f3f1ec; }
#wrapper { padding: 24px 0; }
#inner_wrapper { background-color: #ffffff; border-radius: 16px; overflow: hidden; }
#template_footer #credit { border: 0; padding: 0; }
#body_content_inner { color: #000000; font-family: {$fuente}; font-size: 15px; line-height: 150%; }
#body_content_inner p { margin: 0 0 16px; }
#body_content_inner a { color: {$acento}; }
#body_content_inner h2 { color: {$marca}; font-family: {$fuente}; font-size: 16px; font-weight: bold; line-height: 150%; margin: 0 0 12px; }
#body_content_inner .az-titulo { color: {$marca}; font-family: {$fuente}; font-size: 24px; font-weight: bold; letter-spacing: 0; line-height: 125%; margin: 0 0 14px; text-align: left; }
#body_content_inner .az-meta { color: {$suave}; font-size: 14px; margin: 0 0 14px; }
#body_content_inner .az-saludo { color: {$marca}; font-size: 16px; font-weight: bold; margin: 0 0 16px; }
#body_content_inner .az-subtitulo { color: {$marca}; font-size: 16px; font-weight: bold; margin: 0 0 16px; }
#body_content_inner .az-nota { color: {$suave}; font-size: 13px; }
#body_content_inner .az-centro { text-align: center; }
#body_content_inner .az-tarjeta { background-color: {$crema}; border-radius: 12px; margin: 0 0 16px; padding: 18px 20px; }
#body_content_inner .az-tarjeta p { font-size: 14px; margin: 0; }
#body_content_inner .az-tarjeta .az-tarjeta-titulo { color: {$marca}; font-size: 15px; font-weight: bold; margin: 0 0 6px; }
#body_content_inner .az-boton-fila { margin: 0 0 16px; padding: 8px 0; text-align: center; }
#body_content_inner .az-boton-fila.az-izquierda { text-align: left; }
#body_content_inner a.az-boton { background-color: {$acento}; border-radius: 100px; color: #ffffff; display: inline-block; font-family: {$fuente}; font-size: 16px; font-weight: bold; line-height: 120%; padding: 16px 32px; text-decoration: none; }
#body_content_inner a.az-boton.az-boton-claro { background-color: {$crema}; color: {$marca}; }
#body_content_inner .az-codigo { background-color: {$crema}; border: 2px dashed {$acento}; border-radius: 12px; color: {$marca}; font-size: 28px; font-weight: bold; letter-spacing: 1px; line-height: 150%; margin: 0 0 16px; padding: 16px 24px; text-align: center; }
#body_content_inner table.az-pasos { margin: 0 0 16px; width: 100%; }
#body_content_inner table.az-pasos td { font-size: 14px; padding: 0 0 16px; vertical-align: top; }
#body_content_inner table.az-pasos td.az-paso-numero { padding: 0 12px 16px 0; width: 26px; }
#body_content_inner .az-paso-circulo { background-color: {$acento}; border-radius: 100px; color: #ffffff; display: block; font-size: 13px; font-weight: bold; height: 26px; line-height: 26px; text-align: center; width: 26px; }
#body_content_inner table.az-firma { margin: 0 0 8px; }
#body_content_inner table.az-firma td { padding: 8px 14px 8px 0; vertical-align: middle; }
#body_content_inner table.az-firma img { border-radius: 28px; display: block; margin: 0; }
#body_content_inner .az-firma-nombre { color: {$marca}; font-size: 15px; font-weight: bold; margin: 0; }
#body_content_inner .az-firma-cargo { color: {$suave}; font-size: 13px; margin: 0; }
#body_content_inner table.az-resumen { background-color: {$crema}; border-radius: 12px; margin: 0 0 16px; width: 100%; }
#body_content_inner table.az-resumen td.az-resumen-caja { padding: 6px 20px; }
#body_content_inner table.az-filas { width: 100%; }
#body_content_inner table.az-filas td, #body_content_inner table.az-filas th { border: 0; border-bottom: 1px solid {$linea}; color: {$marca}; float: none; font-size: 14px; font-weight: normal; padding: 10px 0; text-align: left; vertical-align: top; }
#body_content_inner table.az-filas td.az-valor, #body_content_inner table.az-filas th.az-valor { padding-left: 12px; text-align: right; }
#body_content_inner table.az-filas table.order-item-data { border-collapse: collapse; border-spacing: 0; }
#body_content_inner table.az-filas tr.order_item td:last-child { padding-left: 12px; text-align: right; white-space: nowrap; }#body_content_inner table.az-filas tr.az-fuerte td, #body_content_inner table.az-filas tr.az-fuerte th { font-weight: bold; }
#body_content_inner table.az-filas .order-item-data td { border: 0; padding: 0; }
#body_content_inner table.az-filas .wc-product-name { color: {$marca}; font-size: 14px; font-weight: normal; margin: 0; }
#body_content_inner table.az-filas .email-order-item-meta { color: {$suave}; font-size: 13px; }
#body_content_inner .az-datos p { font-size: 14px; margin: 0 0 4px; }
#body_content_inner .az-datos { margin: 0 0 16px; }
#body_content_inner .az-mundo { background-color: {$marca}; border-radius: 12px; margin: 0 0 16px; padding: 24px; }
#body_content_inner .az-mundo p { color: #ffffff; margin: 0 0 10px; }
#body_content_inner .az-mundo .az-mundo-etiqueta { color: {$rosa}; font-size: 12px; font-weight: bold; letter-spacing: 0.72px; line-height: 145%; text-transform: uppercase; }
#body_content_inner .az-mundo .az-mundo-titulo { font-size: 20px; font-weight: bold; line-height: 145%; }
#body_content_inner .az-mundo .az-mundo-texto { color: #f3f3f3; font-size: 15px; line-height: 145%; }
#body_content_inner .az-mundo .az-mundo-pie { color: #e6e6e6; font-size: 14px; font-style: italic; line-height: 145%; margin: 10px 0 0; }
#body_content_inner .az-mundo .az-boton-fila { margin: 4px 0 0; padding: 0; text-align: left; }
#body_content_inner td.email-additional-content { padding: 0; }
#body_content_inner .email-additional-content p { color: #000000; font-size: 15px; text-align: left; }
@media screen and (max-width: 600px) {
    #body_content { padding: 28px 24px !important; }
    #body_content_inner .az-codigo { font-size: 22px !important; }
}

CSS;

    return (string) $css . $propio;
}

/**
 * Manda un correo del tema con la caja de la marca (respuestas de los formularios).
 *
 * @param string               $id     Id del correo (elige la banda: ver angelitozzz_correo_banda()).
 * @param string               $para   Destinataria.
 * @param string               $asunto Asunto.
 * @param string               $titulo Título de la banda.
 * @param string               $vista  Vista en template-parts/correos/<vista>.php.
 * @param array<string, mixed> $args   Datos para la vista.
 */
function angelitozzz_correo_enviar(string $id, string $para, string $asunto, string $titulo, string $vista, array $args = []): bool
{
    if (!is_email($para) || !function_exists('WC')) {
        return false;
    }

    $mailer = WC()->mailer();

    ob_start();
    angelitozzz_correo_pendiente($id);
    do_action('woocommerce_email_header', $titulo, null);
    get_template_part('template-parts/correos/' . $vista, null, $args);
    do_action('woocommerce_email_footer', null);
    $html = (string) ob_get_clean();

    return (bool) $mailer->send($para, $asunto, $html);
}

/**
 * Una sola respuesta por dirección cada 12 horas (los formularios mandan a un correo que nadie verificó).
 * true si se puede mandar ahora (y lo anota).
 */
function angelitozzz_correo_respuesta_permitida(string $form_id, string $correo): bool
{
    $clave = 'angelitozzz_ar_' . md5($form_id . '|' . strtolower(trim($correo)));
    if (get_transient($clave)) {
        return false;
    }
    set_transient($clave, 1, 12 * HOUR_IN_SECONDS);
    return true;
}
