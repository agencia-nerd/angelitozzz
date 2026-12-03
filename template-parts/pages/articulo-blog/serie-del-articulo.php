<?php

/**
 * Artículo del blog · índice de la serie (specs/articulo-blog.md, serie-del-articulo).
 * Solo si la entrada tiene serie: todas las partes en orden de lectura, la actual marcada, y anterior/siguiente.
 */

defined('ABSPATH') || exit;

$post_id = get_the_ID();
$serie   = angelitozzz_blog_serie($post_id);
if (!$serie || !$serie['posicion']) {
    return;
}

$entradas  = $serie['entradas'];
$indice    = $serie['posicion'] - 1;
$anterior  = $entradas[$indice - 1] ?? 0;
$siguiente = $entradas[$indice + 1] ?? 0;
$nombre    = $serie['termino']->name;
$enlace    = 'focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-marca';
?>
<div class="px-4 pb-12 max-md:pb-8">
    <nav class="mx-auto flex max-w-[1040px] flex-col gap-4 rounded-media border border-neutro bg-blanco p-6 max-md:p-5" aria-label="<?= esc_attr(sprintf(__('Serie %s', 'angelitozzz'), $nombre)) ?>">
        <div class="flex flex-col gap-1">
            <p class="text-caption text-marca-suave"><?= esc_html__('Serie', 'angelitozzz') ?></p>
            <h2 class="text-h5 text-marca">
                <a class="hover:underline underline-offset-2 <?= esc_attr($enlace) ?>" href="<?= esc_url(get_term_link($serie['termino'])) ?>"><?= esc_html($nombre) ?></a>
            </h2>
        </div>

        <ol class="flex flex-col gap-2.5">
            <?php foreach ($entradas as $i => $id) : ?>
                <?php $es_actual = $id === $post_id; ?>
                <li class="flex items-start gap-3">
                    <span class="flex size-7 shrink-0 items-center justify-center rounded-full text-caption <?= esc_attr($es_actual ? 'bg-marca text-fondo' : 'bg-fondo text-marca') ?>" aria-hidden="true"><?= esc_html((string) ($i + 1)) ?></span>
                    <?php if ($es_actual) : ?>
                        <span class="pt-0.5 text-cuerpo-s font-semibold text-marca" aria-current="page">
                            <?= esc_html(get_the_title($id)) ?>
                            <span class="ml-1 text-caption font-normal text-tinta-suave"><?= esc_html__('Estás aquí', 'angelitozzz') ?></span>
                        </span>
                    <?php else : ?>
                        <a class="pt-0.5 text-cuerpo-s text-marca hover:underline underline-offset-2 <?= esc_attr($enlace) ?>" href="<?= esc_url(get_permalink($id)) ?>"><?= esc_html(get_the_title($id)) ?></a>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ol>

        <?php if ($anterior || $siguiente) : ?>
            <div class="flex flex-wrap justify-between gap-3 border-t border-neutro pt-4">
                <?php if ($anterior) : ?>
                    <a class="text-rotulo-s text-acento <?= esc_attr($enlace) ?>" href="<?= esc_url(get_permalink($anterior)) ?>">← <?= esc_html__('Anterior', 'angelitozzz') ?><span class="sr-only">: <?= esc_html(get_the_title($anterior)) ?></span></a>
                <?php else : ?>
                    <span></span>
                <?php endif; ?>
                <?php if ($siguiente) : ?>
                    <a class="text-rotulo-s text-acento <?= esc_attr($enlace) ?>" href="<?= esc_url(get_permalink($siguiente)) ?>"><?= esc_html__('Siguiente', 'angelitozzz') ?> →<span class="sr-only">: <?= esc_html(get_the_title($siguiente)) ?></span></a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </nav>
</div>
