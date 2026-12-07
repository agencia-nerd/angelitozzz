<?php

/**
 * Una sola fuente de verdad para las soluciones (specs/solucion.md, notas de página).
 *
 * Cada landing tiene su Tipo de landing (solucion_compra_tipo):
 * - `unico` (Curso único): vende un curso. Nombre, portada y edad salen del curso del administrador.
 * - `etapas`: vende un curso por etapa (bloque `etapas`). Nombre, imagen y edad son de la landing.
 * - `whatsapp` (Venta por WhatsApp): sin curso ni carrito. Nombre, imagen y edad de la landing, como en Etapas;
 *   precio manual (inc/woocommerce/precios.php) y botón a WhatsApp (inc/solucion.php).
 * Inicio, el listado, los relacionados y el drawer leen estas funciones; nunca tienen datos propios.
 *
 * El curso se lee solo con angelitozzz_cursos_datos_curso() del plugin angelitozzz-cursos (0.14.2).
 * Lo del admin (campos que se ocultan y "Cursos" que se llena solo) está en inc/soluciones-admin.php.
 */

defined('ABSPATH') || exit;

/**
 * Tipo de landing: `etapas`, `unico` o `whatsapp`. Una landing sin tipo guardado (anterior al campo) es `etapas` si
 * tiene un bloque `etapas` con cursos.
 */
function angelitozzz_solucion_tipo_compra(int $post_id): string
{
    $tipo = (string) ((get_field('solucion_compra', $post_id) ?: [])['tipo'] ?? '');
    if (in_array($tipo, ['etapas', 'unico', 'whatsapp'], true)) {
        return $tipo;
    }
    return angelitozzz_solucion_cursos_etapas($post_id) ? 'etapas' : 'unico';
}

/**
 * Curso de una landing de Curso único (el de solucion_compra_cursos). Con etapas, sin plugin o sin
 * curso, curso_id 0 y lo demás vacío.
 *
 * @return array{curso_id: int, titulo: string, edad: string, imagen_id: int}
 */
function angelitozzz_solucion_curso_principal(int $post_id): array
{
    static $cache = [];
    if (isset($cache[$post_id])) {
        return $cache[$post_id];
    }

    $vacio = ['curso_id' => 0, 'titulo' => '', 'edad' => '', 'imagen_id' => 0];
    if (angelitozzz_solucion_tipo_compra($post_id) !== 'unico' || !function_exists('angelitozzz_cursos_datos_curso')) {
        return $cache[$post_id] = $vacio;
    }
    $cursos = function_exists('angelitozzz_solucion_cursos') ? angelitozzz_solucion_cursos($post_id) : [];
    if (!$cursos) {
        return $cache[$post_id] = $vacio;
    }

    $datos = angelitozzz_cursos_datos_curso((int) $cursos[0]);
    return $cache[$post_id] = [
        'curso_id'  => (int) ($datos['curso_id'] ?? 0),
        'titulo'    => trim((string) ($datos['titulo'] ?? '')),
        'edad'      => trim((string) ($datos['edad'] ?? '')),
        'imagen_id' => (int) ($datos['imagen_id'] ?? 0),
    ];
}

/**
 * Nombre de la solución en las tarjetas: el "Título del curso" en Curso único; el de la landing en Etapas y
 * Venta por WhatsApp (o si el curso no está).
 */
function angelitozzz_solucion_nombre(int $post_id): string
{
    $titulo = angelitozzz_solucion_curso_principal($post_id)['titulo'];
    return $titulo !== '' ? $titulo : (string) get_the_title($post_id);
}

/**
 * Imagen de la solución (tarjetas y hero). Curso único: portada del curso. Etapas: solucion_hero_imagen.
 * Después, el campo de la landing que haya quedado guardado, la imagen destacada y 0 (los componentes
 * ponen la imagen "not found"). Devuelve el valor del campo de ACF o un ID.
 *
 * @return mixed
 */
function angelitozzz_solucion_imagen(int $post_id)
{
    $portada = angelitozzz_solucion_curso_principal($post_id)['imagen_id'];
    if ($portada) {
        return $portada;
    }
    $imagen = (get_field('solucion_hero', $post_id) ?: [])['imagen'] ?? '';
    return !empty($imagen) ? $imagen : (int) get_post_thumbnail_id($post_id);
}

/**
 * Edad de las tarjetas, entre paréntesis como en el diseño. Curso único: la "Categoría (edad)" del curso.
 * Etapas (o un curso sin edad): solucion_tarjeta_edad.
 */
function angelitozzz_solucion_edad(int $post_id): string
{
    $edad = angelitozzz_solucion_curso_principal($post_id)['edad'];
    if ($edad === '') {
        $edad = trim((string) ((get_field('solucion_tarjeta', $post_id) ?: [])['edad'] ?? ''));
    }
    if ($edad === '') {
        return '';
    }
    return str_starts_with($edad, '(') ? $edad : '(' . $edad . ')';
}

/**
 * Titular del hero (h1): solucion_hero_titular o, vacío, el nombre.
 */
function angelitozzz_solucion_titular(int $post_id): string
{
    $titular = trim((string) ((get_field('solucion_hero', $post_id) ?: [])['titular'] ?? ''));
    return $titular !== '' ? $titular : angelitozzz_solucion_nombre($post_id);
}

/**
 * Nota bajo los botones de compra del hero (specs/solucion.md → hero): el texto de "7 días de prueba" del primer curso
 * de la landing que lo tenga encendido en el constructor (angelitozzz_cursos_datos_curso() → prueba, plugin 0.22.0).
 * Venta por WhatsApp, sin plugin o sin ningún curso con prueba: vacío.
 */
function angelitozzz_solucion_nota_prueba(int $post_id): string
{
    if (!function_exists('angelitozzz_cursos_datos_curso') || !function_exists('angelitozzz_solucion_cursos')) {
        return '';
    }
    foreach (angelitozzz_solucion_cursos($post_id) as $curso_id) {
        $prueba = trim((string) (angelitozzz_cursos_datos_curso((int) $curso_id)['prueba'] ?? ''));
        if ($prueba !== '') {
            return $prueba;
        }
    }
    return '';
}
