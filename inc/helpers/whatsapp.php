<?php
defined('ABSPATH') || exit;

/**
 * Enlace de WhatsApp del sitio con el número y el mensaje de Ajustes del sitio (opciones_contacto),
 * listo para el helper de enlaces o el componente boton. Sin número o sin texto: null (no se muestra).
 * $mensaje reemplaza al mensaje de Ajustes del sitio (p. ej. el de compra de una landing de Venta por WhatsApp).
 * Es el único lugar del tema donde se arma el enlace de WhatsApp de las páginas. Los botones del constructor de
 * cursos los arma el plugin, con los números que le da inc/cursos-whatsapp.php.
 */
function angelitozzz_whatsapp(string $texto, ?string $mensaje = null): ?array
{
    $contacto = get_field('opciones_contacto', 'option') ?: [];
    $numero   = preg_replace('/\D+/', '', (string) ($contacto['whatsapp'] ?? ''));
    $mensaje  = trim($mensaje ?? (string) ($contacto['whatsapp_mensaje'] ?? ''));
    $texto    = trim($texto);

    if ($numero === '' || $texto === '') {
        return null;
    }

    return [
        'url'    => 'https://wa.me/' . $numero . ($mensaje !== '' ? '?text=' . rawurlencode($mensaje) : ''),
        'title'  => $texto,
        'target' => '_blank',
    ];
}
