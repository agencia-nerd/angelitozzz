<?php

/**
 * Edición de una solución en wp-admin, según su Tipo de landing (specs/solucion.md, notas de página).
 *
 * - Muestra u oculta en vivo los campos de cada tipo con la lógica condicional de ACF (wp-acf no la genera,
 *   así que se agrega al cargar cada campo; las claves salen del nombre y no cambian al regenerar).
 * - Pone nombres legibles a las opciones del Tipo de landing.
 * - En Etapas llena solo `solucion_compra_cursos` con los cursos de las etapas al guardar: el plugin
 *   angelitozzz-cursos busca la solución de un curso en ese campo. En Venta por WhatsApp lo vacía.
 */

defined('ABSPATH') || exit;

const ANGELITOZZZ_SOLUCION_CAMPO_TIPO = 'field_ffef02b7bb3ae'; // solucion_compra_tipo

/**
 * Campos que dependen del Tipo de landing: clave => tipos con los que se muestran.
 *
 * @return array<string, string[]>
 */
function angelitozzz_solucion_campos_por_tipo(): array
{
    return [
        'field_5a5dd910d4e1a' => ['etapas', 'whatsapp'], // solucion_hero_imagen
        'field_1235f29206bf7' => ['etapas', 'whatsapp'], // solucion_tarjeta_edad
        'field_ecac409c4bb75' => ['etapas'],             // solucion_compra_descuentos
        'field_32eaf715576b2' => ['unico'],              // solucion_compra_cursos
        'field_576265f299e08' => ['whatsapp'],           // solucion_compra_precio
        'field_d20bf59c9bc63' => ['whatsapp'],           // solucion_compra_precio_antes
        'field_b0259a142569a' => ['whatsapp'],           // solucion_compra_whatsapp_numero
        'field_18d5130c7aeb0' => ['whatsapp'],           // solucion_compra_whatsapp_mensaje
    ];
}

/**
 * Agrega la condición "se muestra con este Tipo de landing" a cada campo de la lista (un grupo OR por tipo).
 *
 * @param array<string, mixed> $field
 * @return array<string, mixed>
 */
function angelitozzz_solucion_condicion_tipo(array $field): array
{
    $tipos = angelitozzz_solucion_campos_por_tipo()[$field['key'] ?? ''] ?? [];
    if ($tipos) {
        $field['conditional_logic'] = array_map(static fn(string $tipo): array => [[
            'field'    => ANGELITOZZZ_SOLUCION_CAMPO_TIPO,
            'operator' => '==',
            'value'    => $tipo,
        ]], $tipos);
    }
    return $field;
}
foreach (array_keys(angelitozzz_solucion_campos_por_tipo()) as $angelitozzz_clave) {
    add_filter('acf/load_field/key=' . $angelitozzz_clave, 'angelitozzz_solucion_condicion_tipo');
}
unset($angelitozzz_clave);

/**
 * Nombres legibles de las opciones del Tipo de landing (los valores siguen siendo `unico` y `etapas`).
 *
 * @param array<string, mixed> $field
 * @return array<string, mixed>
 */
function angelitozzz_solucion_opciones_tipo(array $field): array
{
    $field['choices'] = [
        'unico'  => __('Curso único', 'angelitozzz'),
        'etapas'   => __('Etapas (varios cursos)', 'angelitozzz'),
        'whatsapp' => __('Venta por WhatsApp (sin carrito)', 'angelitozzz'),
    ];
    $field['default_value'] = 'unico';
    return $field;
}
add_filter('acf/load_field/key=' . ANGELITOZZZ_SOLUCION_CAMPO_TIPO, 'angelitozzz_solucion_opciones_tipo');

/**
 * En Etapas, guarda en `solucion_compra_cursos` los cursos de las etapas, en orden. En Venta por WhatsApp lo vacía:
 * un curso que quedó de cuando era Curso único seguiría ligado a esta landing en el plugin.
 *
 * @param int|string $post_id
 */
function angelitozzz_solucion_sincronizar_cursos($post_id): void
{
    if (!is_numeric($post_id) || get_post_type((int) $post_id) !== 'solucion') {
        return;
    }
    $post_id = (int) $post_id;
    $tipo    = angelitozzz_solucion_tipo_compra($post_id);
    if ($tipo !== 'etapas' && $tipo !== 'whatsapp') {
        return;
    }

    // Mismo formato que ACF: lista de IDs en texto (el plugin la busca con LIKE '"<id>"').
    $cursos = $tipo === 'etapas' ? array_map('strval', angelitozzz_solucion_cursos_etapas($post_id)) : [];
    update_post_meta($post_id, 'solucion_compra_cursos', $cursos);
    update_post_meta($post_id, '_solucion_compra_cursos', 'field_32eaf715576b2');
}
add_action('acf/save_post', 'angelitozzz_solucion_sincronizar_cursos', 20);
