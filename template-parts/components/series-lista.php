<?php

/**
 * Series para leer en orden (specs/blog.md, listado-del-blog): una tarjeta compacta por serie con entradas,
 * de la más larga a la más corta. La usa blog-listado en todas las páginas del listado (columna derecha desde
 * lg, al final en móvil). Lista secundaria (get_terms): no toca la consulta principal.
 *
 * "Ver más" de 3 en 3 con mejora progresiva (src/js/modules/ver-mas.js, modo de a N): el servidor imprime
 * todas las tarjetas y el botón oculto; con JS se ven 3, el botón al final muestra 3 más (o las que queden)
 * y, cuando están todas, pasa a "Ver menos". La serie actual siempre queda a la vista.
 * Va dentro de la zona data-query="series" de blog-listado (wp-query la reemplaza al filtrar, así la marca de
 * la serie actual no queda vieja): por eso cada enlace lleva data-query-ignorar y abre la serie normal.
 *
 * $args:
 * - actual (string, opcional: slug de la serie que se está viendo; se marca con aria-current)
 */

defined('ABSPATH') || exit;

$lote   = 3; // series visibles y cuántas más muestra cada clic
$actual = (string) ($args['actual'] ?? '');
$series = get_terms([
    'taxonomy'   => 'serie',
    'hide_empty' => true,
]);
if (!is_array($series) || !$series) {
    return;
}
usort($series, static fn(WP_Term $a, WP_Term $b): int => [$b->count, $a->name] <=> [$a->count, $b->name]);

$base = 'flex h-full flex-col gap-1 rounded-media border p-4 transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-marca';
?>
<aside aria-labelledby="blog-series-titulo" data-ver-mas-root data-ver-mas-lote="<?= esc_attr((string) $lote) ?>">
    <div class="flex flex-col gap-1.5">
        <h2 id="blog-series-titulo" class="text-h5 text-marca"><?= esc_html__('Series para leer en orden', 'angelitozzz') ?></h2>
        <p class="text-caption text-tinta-suave"><?= esc_html__('Artículos que se entienden mejor juntos, de la primera parte a la última.', 'angelitozzz') ?></p>
    </div>

    <ul id="blog-series-lista" class="mt-4 grid gap-3 md:grid-cols-2 lg:grid-cols-1">
        <?php foreach ($series as $serie) : ?>
            <?php
            $es_actual   = $serie->slug === $actual;
            $descripcion = trim(wp_strip_all_tags($serie->description));
            // La actual: fondo rosado muy claro (#fff4f4, valor suelto pedido por el usuario) y borde rosa.
            $clases = $base . ($es_actual ? ' border-fondo-rosa bg-[#fff4f4]' : ' border-neutro bg-blanco hover:border-marca/40');
            ?>
            <li data-ver-mas-item>
                <a class="<?= esc_attr($clases) ?>" href="<?= esc_url(get_term_link($serie)) ?>" data-query-ignorar<?php if ($es_actual) : ?> aria-current="page"<?php endif; ?>>
                    <span class="text-caption text-marca-suave">
                        <?= esc_html(sprintf(_n('%s artículo', '%s artículos', $serie->count, 'angelitozzz'), number_format_i18n($serie->count))) ?><?php if ($es_actual) : ?> · <?= esc_html__('Estás aquí', 'angelitozzz') ?><?php endif; ?>
                    </span>
                    <span class="text-rotulo text-marca"><?= esc_html($serie->name) ?></span>
                    <?php if ($descripcion !== '') : ?>
                        <span class="line-clamp-2 text-caption text-tinta"><?= esc_html($descripcion) ?></span>
                    <?php endif; ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>

    <?php if (count($series) > $lote) : ?>
        <?php /* translators: %d: cuántas series más se van a mostrar */ ?>
        <button class="group mt-3 flex items-center gap-1.5 text-rotulo-s text-marca-suave hover:text-marca focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-marca" type="button" aria-controls="blog-series-lista" data-ver-mas data-ver-mas-mas="<?= esc_attr__('Ver %d series más', 'angelitozzz') ?>" data-ver-mas-menos="<?= esc_attr__('Ver menos', 'angelitozzz') ?>" hidden>
            <span data-ver-mas-texto></span>
            <svg class="size-4 shrink-0 transition-transform group-data-[ver-mas-estado=menos]:rotate-180" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="m4 6 4 4 4-4" /></svg>
        </button>
    <?php endif; ?>
</aside>
