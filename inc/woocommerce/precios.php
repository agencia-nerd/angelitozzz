<?php
defined('ABSPATH') || exit;

/*
 * Precios de las soluciones (specs/solucion.md: el precio sale del producto de Woo del curso; solo en Venta por
 * WhatsApp, que no tiene curso, es un campo de la landing).
 * Precio rebajado = precio de lanzamiento; si hay rebaja, el normal es el "antes". Con etapas, "Desde" el más bajo.
 * El tema solo lee: el producto de cada curso lo da el plugin (angelitozzz_cursos_producto_de()).
 */

// Los precios del diseño no llevan ".00" ("$97"): Woo quita los decimales en cero en todo su HTML de precios
// (carrito, checkout, gracias, correos), igual que angelitozzz_precio_texto().
add_filter('woocommerce_price_trim_zeros', '__return_true');

/**
 * Monto como texto plano con la moneda de Woo: "$67" o "$67.50" (sin decimales si es entero).
 */
function angelitozzz_precio_texto(float $monto): string
{
    if (!function_exists('wc_price')) {
        return '';
    }
    $decimales = floor($monto) == $monto ? 0 : wc_get_price_decimals();
    return html_entity_decode(wp_strip_all_tags(wc_price($monto, ['decimals' => $decimales])), ENT_QUOTES, 'UTF-8');
}

/**
 * Producto de Woo de un curso que se puede comprar (publicado y con precio), o null.
 */
function angelitozzz_curso_producto(int $curso_id): ?WC_Product
{
    if (!$curso_id || !function_exists('angelitozzz_cursos_producto_de') || !function_exists('wc_get_product')) {
        return null;
    }
    $producto = wc_get_product(angelitozzz_cursos_producto_de($curso_id));
    return $producto instanceof WC_Product && $producto->is_purchasable() ? $producto : null;
}

/**
 * Precio de un curso: `actual` y `antes` (null sin rebaja) como números, y el ID de su producto.
 *
 * @return array{actual: ?float, antes: ?float, producto_id: int}
 */
function angelitozzz_curso_precio(int $curso_id): array
{
    $producto = angelitozzz_curso_producto($curso_id);
    if (!$producto || $producto->get_price() === '') {
        return ['actual' => null, 'antes' => null, 'producto_id' => 0];
    }
    $normal = (float) $producto->get_regular_price();
    $actual = (float) $producto->get_price();
    return [
        'actual'      => $actual,
        'antes'       => $producto->is_on_sale() && $normal > $actual ? $normal : null,
        'producto_id' => $producto->get_id(),
    ];
}

/**
 * Cursos de las etapas de una solución (bloque flexible `etapas`, campo `curso` de cada ítem), en orden.
 *
 * @return int[]
 */
function angelitozzz_solucion_cursos_etapas(int $post_id): array
{
    $bloques = (array) ((get_field('solucion_secciones', $post_id) ?: [])['bloques'] ?? []);
    foreach ($bloques as $fila) {
        if (is_array($fila) && ($fila['acf_fc_layout'] ?? '') === 'etapas') {
            return array_values(array_filter(array_map(
                static fn($item) => (int) (is_array($item) ? ($item['curso'] ?? 0) : 0),
                (array) ($fila['items'] ?? [])
            )));
        }
    }
    return [];
}

/**
 * Cursos que vende una solución: los de sus etapas (Tipo de landing `etapas`), el de
 * solucion_compra.cursos (`unico`) o ninguno (`whatsapp`: se vende por WhatsApp).
 *
 * @return int[]
 */
function angelitozzz_solucion_cursos(int $post_id): array
{
    $tipo = angelitozzz_solucion_tipo_compra($post_id);
    if ($tipo === 'whatsapp') {
        return [];
    }
    if ($tipo === 'etapas') {
        return angelitozzz_solucion_cursos_etapas($post_id);
    }
    $compra = get_field('solucion_compra', $post_id) ?: [];
    return array_values(array_filter(array_map('intval', (array) ($compra['cursos'] ?? []))));
}

/**
 * Precio de una solución para la landing, los relacionados y el botón de la galería.
 * - unico (Curso único): el precio de su curso; `antes` solo si tiene rebaja.
 * - etapas: el más bajo de sus etapas, con `desde` y sin `antes`.
 * - whatsapp: el precio escrito a mano en la landing (solucion_compra.precio y .precio_antes), sin productos.
 * `productos`: los IDs a agregar al carrito con el botón de compra (vacío con etapas: se eligen en el selector).
 *
 * @return array{actual: string, antes: string, desde: bool, productos: int[]}
 */
function angelitozzz_solucion_precio(int $post_id): array
{
    $vacio = ['actual' => '', 'antes' => '', 'desde' => false, 'productos' => []];

    if (angelitozzz_solucion_tipo_compra($post_id) === 'whatsapp') {
        $compra = get_field('solucion_compra', $post_id) ?: [];
        $actual = is_numeric($compra['precio'] ?? null) ? (float) $compra['precio'] : 0.0;
        $antes  = is_numeric($compra['precio_antes'] ?? null) ? (float) $compra['precio_antes'] : 0.0;
        if ($actual <= 0) {
            return $vacio;
        }
        return [
            'actual'    => angelitozzz_precio_texto($actual),
            'antes'     => $antes > $actual ? angelitozzz_precio_texto($antes) : '',
            'desde'     => false,
            'productos' => [],
        ];
    }

    $cursos = angelitozzz_solucion_cursos($post_id);
    if (!$cursos) {
        return $vacio;
    }

    $precios = array_filter(array_map('angelitozzz_curso_precio', $cursos), static fn($p) => $p['actual'] !== null);
    if (!$precios) {
        return $vacio;
    }

    if (angelitozzz_solucion_tipo_compra($post_id) === 'etapas') {
        $minimo = min(array_column($precios, 'actual'));
        return ['actual' => angelitozzz_precio_texto($minimo), 'antes' => '', 'desde' => true, 'productos' => []];
    }

    $actual = array_sum(array_column($precios, 'actual'));
    $antes  = array_sum(array_map(static fn($p) => $p['antes'] ?? $p['actual'], $precios));
    return [
        'actual'    => angelitozzz_precio_texto($actual),
        'antes'     => $antes > $actual ? angelitozzz_precio_texto($antes) : '',
        'desde'     => false,
        'productos' => array_column($precios, 'producto_id'),
    ];
}

/**
 * Cambia el marcador {precio} de los textos de la landing (hero y secciones) por el precio del producto: el actual
 * (el de lanzamiento si lo hay; con etapas, el más bajo). Así ningún precio queda escrito a mano en un campo.
 * Recorre los arrays de ACF y solo toca los textos. Sin precio (curso aún no a la venta), un texto con el marcador
 * queda vacío y no se imprime: así no sale "Todo por  USD".
 *
 * @param mixed $valor Texto o grupo de campos de ACF.
 * @return mixed
 */
function angelitozzz_solucion_con_precio($valor, string $precio)
{
    if (is_string($valor)) {
        if (!str_contains($valor, '{precio}')) {
            return $valor;
        }
        return $precio !== '' ? str_replace('{precio}', $precio, $valor) : '';
    }
    if (is_array($valor)) {
        foreach ($valor as $clave => $item) {
            $valor[$clave] = angelitozzz_solucion_con_precio($item, $precio);
        }
    }
    return $valor;
}

/**
 * ¿La solución está a la venta? Sí, si al menos uno de sus cursos tiene un producto de Woo que se puede comprar
 * (el mismo criterio que el precio). Si no, la landing muestra "Próximamente" y las tarjetas "En preparación".
 * Acepta el resultado de angelitozzz_solucion_precio() para no calcularlo dos veces.
 */
function angelitozzz_solucion_a_la_venta(int $post_id, ?array $precio = null): bool
{
    $precio ??= angelitozzz_solucion_precio($post_id);
    return ($precio['actual'] ?? '') !== '';
}
