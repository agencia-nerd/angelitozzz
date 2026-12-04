<?php

/**
 * Listado del blog (specs/blog.md, sección listado-del-blog): total visible, grilla de entradas de la
 * consulta principal, paginación por números y la columna de series. 12 por página (wp-query).
 * Lo usan home.php, category.php, tag.php y taxonomy-serie.php. Las zonas data-query (total, resultados,
 * paginacion, series) las reemplaza el JS de wp-query al filtrar.
 *
 * Ancho como el header (1364 px). Desde xl: 3 tarjetas + columna de series de 300 px; en lg, 2 + la
 * columna; debajo de lg las series van al final, después de la paginación (orden del HTML).
 *
 * $args:
 * - titulo       (string, opcional: h2 solo para lectores de pantalla)
 * - numerado     (bool, opcional: cada tarjeta lleva su número de orden; lo usa la serie, que no pagina)
 * - serie_actual (string, opcional: slug de la serie que se está viendo; se marca en la columna)
 * - tema_actual  (string, opcional: slug del tema que se está viendo; se marca en la columna)
 */

defined('ABSPATH') || exit;

$titulo   = trim((string) ($args['titulo'] ?? ''));
$numerado = !empty($args['numerado']);
$numero   = 0;
$total    = angelitozzz_query_total();
$blog_id  = (int) get_option('page_for_posts');
?>
<div class="bg-fondo px-4 pt-14 pb-26 max-md:pt-10 max-md:pb-16">
    <div class="mx-auto grid max-w-[1364px] gap-x-10 lg:grid-cols-[minmax(0,1fr)_300px]">
        <?php if ($titulo !== '') : ?>
            <h2 class="sr-only"><?= esc_html($titulo) ?></h2>
        <?php endif; ?>

        <p class="text-rotulo-s text-marca-suave lg:col-start-1" data-query="total" aria-live="polite">
            <?= esc_html($total['numero']
                ? sprintf(_n('%s artículo', '%s artículos', $total['numero'], 'angelitozzz'), number_format_i18n($total['numero']))
                : __('Sin artículos', 'angelitozzz')) ?>
        </p>

        <div class="pt-6 lg:col-start-1" data-query="resultados">
            <?php if (have_posts()) : ?>
                <?php $lista = $numerado ? 'ol' : 'ul'; // En la serie, lista ordenada: el lector de pantalla anuncia el orden. ?>
                <<?= $lista ?> class="grid gap-7.5 md:grid-cols-2 xl:grid-cols-3" data-query-items>
                    <?php while (have_posts()) : the_post(); ?>
                        <?php $numero++; ?>
                        <li><?php get_template_part('template-parts/components/post-card', null, angelitozzz_post_card_args(get_the_ID()) + ['principal' => $numero === 1] + ($numerado ? ['numero' => $numero] : [])); ?></li>
                    <?php endwhile; ?>
                </<?= $lista ?>>
            <?php else : ?>
                <p class="text-center text-cuerpo text-marca">
                    <?= esc_html(angelitozzz_query_is_filtered()
                        ? __('No encontramos artículos con esa búsqueda.', 'angelitozzz')
                        : __('Todavía no hay artículos aquí.', 'angelitozzz')) ?>
                    <a class="text-acento underline underline-offset-2" href="<?= esc_url($blog_id ? get_permalink($blog_id) : home_url('/')) ?>" data-query-ignorar><?= esc_html__('Ver todos los artículos', 'angelitozzz') ?></a>
                </p>
            <?php endif; ?>
        </div>

        <div class="pt-12 max-md:pt-8 lg:col-start-1" data-query="paginacion">
            <?php angelitozzz_query_pagination([
                'prev_text' => '←',
                'next_text' => '→',
                'class'     => 'paginacion',
            ]); ?>
        </div>

        <?php // Después de la paginación en el HTML (en móvil va al final); desde lg sube a la columna derecha.
        // Zona propia: al filtrar sin recargar, wp-query la reemplaza y la serie marcada queda al día. ?>
        <div class="pt-14 max-md:pt-12 lg:col-start-2 lg:row-start-1 lg:row-span-4 lg:pt-0" data-query="series">
            <?php get_template_part('template-parts/components/series-lista', null, [
                'actual' => (string) ($args['serie_actual'] ?? ''),
            ]); ?>
            <?php get_template_part('template-parts/components/temas-lista', null, [
                'actual' => (string) ($args['tema_actual'] ?? ''),
            ]); ?>
        </div>
    </div>
</div>
