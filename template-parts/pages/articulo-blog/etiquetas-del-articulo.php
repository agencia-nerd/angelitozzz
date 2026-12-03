<?php

/**
 * Artículo del blog · edades y temas (specs/articulo-blog.md, etiquetas-del-articulo).
 * Cada edad lleva al Blog filtrado por esa edad (?edades=) y cada tema a su archivo (/tag/<slug>/).
 */

defined('ABSPATH') || exit;

$post_id = get_the_ID();
$edades  = get_the_terms($post_id, 'edad');
$temas   = get_the_terms($post_id, 'post_tag');
$edades  = is_array($edades) ? $edades : [];
$temas   = is_array($temas) ? $temas : [];
if (!$edades && !$temas) {
    return;
}

// Edades en el orden en que se crearon (0–4, 4–12, 12–24 meses, 2–4 años), no por nombre.
usort($edades, static fn(WP_Term $a, WP_Term $b): int => $a->term_id <=> $b->term_id);

$blog_id  = (int) get_option('page_for_posts');
$blog_url = $blog_id ? get_permalink($blog_id) : home_url('/');
$pastilla = 'block rounded-full border border-neutro bg-blanco px-3.5 py-1.5 text-caption text-marca transition-colors hover:border-marca focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-marca';

$filas = array_filter([
    [__('Para:', 'angelitozzz'), array_map(static fn(WP_Term $t): array => [$t->name, add_query_arg('edades', $t->slug, $blog_url)], $edades)],
    [__('Temas:', 'angelitozzz'), array_map(static fn(WP_Term $t): array => [$t->name, get_term_link($t)], $temas)],
], static fn(array $fila): bool => (bool) $fila[1]);
?>
<div class="px-4 pb-12 max-md:pb-8">
    <div class="mx-auto flex max-w-[1040px] flex-col gap-3">
        <?php foreach ($filas as [$rotulo, $items]) : ?>
            <div class="flex flex-wrap items-center gap-2">
                <span class="pr-1 text-rotulo-s text-marca-suave"><?= esc_html($rotulo) ?></span>
                <ul class="flex flex-wrap gap-2">
                    <?php foreach ($items as [$texto, $url]) : ?>
                        <li><a class="<?= esc_attr($pastilla) ?>" href="<?= esc_url($url) ?>"><?= esc_html($texto) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endforeach; ?>
    </div>
</div>
