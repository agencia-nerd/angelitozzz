<?php
defined('ABSPATH') || exit;

/*
 * Carga solo contenido nuevo (decisión del usuario, 2026-12-03). El motor (inc/acf/runner.php) volvía a crear lo que
 * se había borrado (categorías, soluciones, testimonios, páginas, menús). Aquí se reemplaza su carga completa:
 * - al activar el tema solo se sincronizan las definiciones de ACF (acf-json/), nunca contenido;
 * - Herramientas > Cargar contenido nuevo carga lo que aún no se cargó nunca. Lo ya hecho no vuelve, aunque se borre.
 *
 * Lo hecho es la lista de inc/acf/carga-hecha.php (todo lo anterior al 2026-12-03) más la opción
 * angelitozzz_carga_hecha (lo que se carga después). Los menús y el logo se manejan desde el admin.
 */
remove_action('after_switch_theme', 'angelitozzz_acf_run');
remove_action('admin_menu', 'angelitozzz_acf_admin_menu');
add_action('after_switch_theme', 'angelitozzz_acf_sync');

// Páginas de inc/acf/paginas.php: devuelve las que existen y crea solo las nuevas. No toca las existentes.
function angelitozzz_carga_paginas(array $hecho, array &$nuevo): array
{
    $ids = [];

    foreach ((array) require get_theme_file_path('inc/acf/paginas.php') as $clave => $pagina) {
        $padre = (string) ($pagina['padre'] ?? '');
        if ($padre !== '' && empty($ids[$padre])) {
            continue;
        }

        $padre_id = $padre === '' ? 0 : $ids[$padre];
        $slug     = (string) ($pagina['slug'] ?? $clave);
        $opcion   = !empty($pagina['frente']) ? 'page_on_front' : (!empty($pagina['entradas']) ? 'page_for_posts' : '');
        $id       = $opcion !== '' ? (int) get_option($opcion) : 0;
        if (!$id) {
            $existe = get_page_by_path($padre_id ? get_page_uri($padre_id) . '/' . $slug : $slug);
            $id     = $existe ? (int) $existe->ID : 0;
        }

        if (!$id && !isset($hecho['pagina:' . $clave])) {
            $id = wp_insert_post([
                'post_type'   => 'page',
                'post_status' => 'publish',
                'post_title'  => (string) ($pagina['titulo'] ?? $slug),
                'post_name'   => $slug,
                'post_parent' => $padre_id,
            ]);
            if ($id && !empty($pagina['plantilla'])) {
                update_post_meta($id, '_wp_page_template', (string) $pagina['plantilla']);
            }
        }

        if ($id) {
            $ids[$clave] = (int) $id;
            $nuevo[]     = 'pagina:' . $clave;
        }
    }

    return $ids;
}

// Deja en una carga de inc/acf/seed/ solo lo que nunca se cargó, y anota en $nuevo lo que queda.
function angelitozzz_carga_filtrar(array $seed, array $hecho, array $paginas, array &$nuevo): array
{
    foreach ((array) ($seed['terms'] ?? []) as $taxonomia => $nombres) {
        $seed['terms'][$taxonomia] = array_filter((array) $nombres, static fn($nombre) => !isset($hecho["termino:$taxonomia:$nombre"]));
        foreach ($seed['terms'][$taxonomia] as $nombre) {
            $nuevo[] = "termino:$taxonomia:$nombre";
        }
    }

    // Los campos de una página que no existe no se cargan ni se anotan.
    $con_destino    = empty($seed['page']) || !empty($paginas[(string) $seed['page']]);
    $seed['fields'] = $con_destino
        ? array_filter((array) ($seed['fields'] ?? []), static fn($grupo) => !isset($hecho['grupo:' . $grupo]), ARRAY_FILTER_USE_KEY)
        : [];
    foreach (array_keys($seed['fields']) as $grupo) {
        $nuevo[] = 'grupo:' . $grupo;
    }

    $items = [];
    foreach ((array) ($seed['items'] ?? []) as $item) {
        $item_id = (string) ($item['id'] ?? '');
        if ($item_id === '') {
            continue;
        }
        $post_id = angelitozzz_carga_item($item_id, (string) ($seed['post_type'] ?? 'post'));

        if ($post_id) {
            // Ya existe: solo los grupos de campos que se agregaron después.
            $item['fields'] = array_filter(
                (array) ($item['fields'] ?? []),
                static fn($grupo) => !get_post_meta($post_id, '_angelitozzz_seed_' . $grupo, true),
                ARRAY_FILTER_USE_KEY
            );
            unset($item['imagen']);
            if (!$item['fields']) {
                continue;
            }
        } elseif (isset($hecho['item:' . $item_id])) {
            continue; // Se borró: no vuelve.
        }

        $items[] = $item;
        $nuevo[] = 'item:' . $item_id;
    }
    $seed['items'] = $items;

    return $seed;
}

// ID del elemento que creó una carga (0 si no existe).
function angelitozzz_carga_item(string $item_id, string $post_type): int
{
    $ids = get_posts([
        'post_type'      => $post_type,
        'post_status'    => 'any',
        'posts_per_page' => 1,
        'fields'         => 'ids',
        'meta_key'       => '_angelitozzz_seed_id',
        'meta_value'     => $item_id,
    ]);

    return $ids ? (int) $ids[0] : 0;
}

// Carga lo que nunca se cargó. Devuelve la lista de lo nuevo (vacía si no había nada).
function angelitozzz_carga_nueva(): array
{
    $sync = angelitozzz_acf_sync();
    if (isset($sync['error']) || !function_exists('update_field')) {
        return ['error' => __('ACF Pro no está activo: activa el plugin y vuelve a cargar.', 'angelitozzz')];
    }

    $guardado = (array) get_option('angelitozzz_carga_hecha', []);
    $hecho    = array_flip(array_merge((array) require get_theme_file_path('inc/acf/carga-hecha.php'), $guardado));
    $nuevo    = [];
    $paginas  = angelitozzz_carga_paginas($hecho, $nuevo);

    $seeds = [];
    foreach (glob(get_theme_file_path('inc/acf/seed/*.php')) ?: [] as $archivo) {
        $seed = require $archivo;
        if (is_array($seed)) {
            $seeds[] = $seed;
        }
    }
    // Primero las que tienen elementos, como en el motor: así un relationship ('_item') ya los encuentra.
    usort($seeds, static fn($a, $b) => empty($a['items']) <=> empty($b['items']));

    foreach ($seeds as $seed) {
        $seed = angelitozzz_carga_filtrar($seed, $hecho, $paginas, $nuevo);
        angelitozzz_acf_seed($seed, $paginas);

        // El motor no carga la imagen destacada de los elementos nuevos.
        foreach ($seed['items'] as $item) {
            $post_id = empty($item['imagen']['_file']) ? 0 : angelitozzz_carga_item((string) $item['id'], (string) ($seed['post_type'] ?? 'post'));
            $foto    = $post_id ? (int) angelitozzz_acf_resolve($item['imagen'], $paginas) : 0;
            if ($foto) {
                set_post_thumbnail($post_id, $foto);
            }
        }
    }

    $nuevo = array_values(array_filter(array_unique($nuevo), static fn($clave) => !isset($hecho[$clave])));
    if ($nuevo) {
        update_option('angelitozzz_carga_hecha', array_merge($guardado, $nuevo), false);
    }

    return $nuevo;
}

// ---------- Herramientas > Cargar contenido nuevo ----------

function angelitozzz_carga_menu(): void
{
    $titulo = __('Cargar contenido nuevo', 'angelitozzz');
    add_management_page($titulo, $titulo, 'manage_options', 'angelitozzz-carga', 'angelitozzz_carga_pantalla');
}
add_action('admin_menu', 'angelitozzz_carga_menu');

function angelitozzz_carga_pantalla(): void
{
    if (!current_user_can('manage_options')) {
        return;
    }

    $nuevo = null;
    if (isset($_POST['angelitozzz_carga_nueva'])) {
        check_admin_referer('angelitozzz_carga_nueva');
        $nuevo = angelitozzz_carga_nueva();
    }
    ?>
    <div class="wrap">
        <h1><?= esc_html__('Cargar contenido nuevo', 'angelitozzz') ?></h1>
        <p><?= esc_html__('Carga solo las páginas, los textos y las imágenes que se agregaron al tema y nunca se cargaron. Lo que ya se cargó no cambia ni vuelve a aparecer si se borró.', 'angelitozzz') ?></p>
        <form method="post">
            <?php wp_nonce_field('angelitozzz_carga_nueva'); ?>
            <?php submit_button(__('Cargar contenido nuevo', 'angelitozzz'), 'primary', 'angelitozzz_carga_nueva'); ?>
        </form>
        <?php if ($nuevo !== null) : ?>
            <h2><?= esc_html__('Resultado', 'angelitozzz') ?></h2>
            <?php if (!$nuevo) : ?>
                <p><?= esc_html__('No hay contenido nuevo para cargar.', 'angelitozzz') ?></p>
            <?php else : ?>
                <ul>
                    <?php foreach ($nuevo as $linea) : ?>
                        <li><?= esc_html($linea) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        <?php endif; ?>
    </div>
    <?php
}
