<?php

/**
 * Landing de una solución (specs/solucion.md): datos que comparten sus plantillas.
 * Solo presentación: no consulta ni registra nada.
 */

defined('ABSPATH') || exit;

/**
 * Layouts del contenido flexible `solucion_secciones_bloques`, cada uno con su vista en
 * template-parts/pages/solucion/<layout>.php. Un layout que no está aquí no se imprime.
 */
function angelitozzz_solucion_layouts(): array
{
    return ['comparacion', 'iconos', 'lista', 'beneficios', 'experiencia', 'pasos', 'galeria', 'etapas', 'testimonios', 'preguntas'];
}

/**
 * Clase de fondo de un bloque según su campo `fondo`; un valor desconocido cae en crema.
 */
function angelitozzz_solucion_fondo(string $fondo): string
{
    $fondos = [
        'crema'  => 'bg-fondo',
        'rosa'   => 'bg-fondo-rosa',
        'beige'  => 'bg-neutro',
        'salvia' => 'bg-etiqueta',
        'blanco' => 'bg-blanco',
    ];

    return $fondos[$fondo] ?? $fondos['crema'];
}

/**
 * Modal que abre el botón de compra de la landing: con etapas, el selector de edad;
 * si no, el drawer del carrito (en la F5, después de agregar el curso al carrito).
 */
function angelitozzz_solucion_modal_compra(string $tipo): string
{
    return $tipo === 'etapas' ? 'selecciona-edad' : 'carrito';
}

/**
 * Enlace de compra de una landing de Venta por WhatsApp (botón del hero y de la galería): el número de
 * solucion_compra.whatsapp_numero (vacío: el de Ajustes del sitio) con el mensaje de solucion_compra.whatsapp_mensaje
 * (vacío: "Hola, quiero adquirir <nombre>").
 * Sin número o sin texto de botón: null (la landing muestra "Próximamente").
 */
function angelitozzz_solucion_whatsapp_compra(int $post_id, string $texto): ?array
{
    $compra  = get_field('solucion_compra', $post_id) ?: [];
    $mensaje = trim((string) ($compra['whatsapp_mensaje'] ?? ''));
    if ($mensaje === '') {
        /* translators: %s: nombre de la solución, p. ej. "A Dormir Por Fin". */
        $mensaje = sprintf(__('Hola, quiero adquirir %s', 'angelitozzz'), angelitozzz_solucion_nombre($post_id));
    }
    return angelitozzz_whatsapp($texto, $mensaje, (string) ($compra['whatsapp_numero'] ?? ''));
}
