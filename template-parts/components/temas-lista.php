<?php

/**
 * Temas del blog (etiquetas, post_tag) en pastillas, debajo de las series en la columna del listado
 * (specs/blog.md, listado-del-blog). Ordenados por cantidad de artículos y después por nombre. Lista
 * secundaria (get_terms): no toca la consulta principal.
 * Va dentro de la zona data-query="series" de blog-listado: los enlaces navegan con wp-query sin recargar
 * (como las pastillas de categoría; /tag/ tiene todas las zonas) y la marca del tema actual se actualiza sola.
 *
 * $args:
 * - actual (string, opcional: slug del tema que se está viendo; se marca con aria-current)
 */

defined('ABSPATH') || exit;

$actual = (string) ($args['actual'] ?? '');
$temas  = get_terms([
    'taxonomy'   => 'post_tag',
    'hide_empty' => true,
]);
if (!is_array($temas) || !$temas) {
    return;
}
usort($temas, static fn(WP_Term $a, WP_Term $b): int => [$b->count, $a->name] <=> [$a->count, $b->name]);

$base = 'block rounded-full border px-3.5 py-1.5 text-caption text-marca transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-marca';
?>
<nav class="mt-8" aria-labelledby="blog-temas-titulo">
    <h2 id="blog-temas-titulo" class="text-h5 text-marca"><?= esc_html__('Temas', 'angelitozzz') ?></h2>
    <ul class="mt-4 flex flex-wrap gap-2">
        <?php foreach ($temas as $tema) : ?>
            <?php $es_actual = $tema->slug === $actual; ?>
            <li>
                <a class="<?= esc_attr($base . ($es_actual ? ' border-fondo-rosa bg-[#fff4f4]' : ' border-neutro bg-blanco hover:border-marca/40')) ?>" href="<?= esc_url(get_term_link($tema)) ?>"<?php if ($es_actual) : ?> aria-current="page"<?php endif; ?>>
                    <?= esc_html($tema->name) ?> <span class="opacity-70">(<?= esc_html(number_format_i18n($tema->count)) ?>)</span>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</nav>
