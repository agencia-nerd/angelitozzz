<?php
defined('ABSPATH') || exit;

/**
 * Números de WhatsApp de Ajustes del sitio para los botones del constructor de cursos ("Lleva a", plugin 0.18.0):
 * "Activa a Angelita" y el mes gratis en Mundo. El plugin arma el enlace (https://wa.me/…) y pide el número con el
 * filtro angelitozzz_cursos_numero_whatsapp; el tema se lo da desde opciones_contacto.
 */

/**
 * Número de WhatsApp de Ajustes del sitio de un destino del constructor, solo con dígitos ('' si falta).
 *
 * @param string $destino 'whatsapp' (opciones_contacto_whatsapp) o 'whatsapp_coach' (opciones_contacto_whatsapp_coach).
 */
function angelitozzz_whatsapp_numero(string $destino): string
{
    $campos = [
        'whatsapp'       => 'whatsapp',
        'whatsapp_coach' => 'whatsapp_coach',
    ];
    if (!isset($campos[$destino]) || !function_exists('get_field')) {
        return '';
    }
    $contacto = get_field('opciones_contacto', 'option') ?: [];
    return (string) preg_replace('/\D+/', '', (string) ($contacto[$campos[$destino]] ?? ''));
}

add_filter('angelitozzz_cursos_numero_whatsapp', 'angelitozzz_whatsapp_numero_para_cursos', 10, 2);

/**
 * Filtro del plugin: devuelve el número del destino pedido.
 *
 * @param string $numero  Número que trae el filtro (vacío).
 * @param string $destino Destino del botón.
 */
function angelitozzz_whatsapp_numero_para_cursos($numero, $destino): string
{
    $propio = angelitozzz_whatsapp_numero((string) $destino);
    return $propio !== '' ? $propio : (string) $numero;
}
