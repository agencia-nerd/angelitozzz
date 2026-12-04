<?php
defined('ABSPATH') || exit;

/**
 * Diseño del acordeón de preguntas (wp-accordion): una tarjeta por pregunta con un círculo + / −.
 * Lo usan la página Preguntas frecuentes y el layout `preguntas` de las soluciones.
 */
function angelitozzz_preguntas_diseno(): array
{
    return [
        'icon'          => 'plus',
        'class'         => 'flex w-full max-w-[774px] flex-col gap-4 py-5',
        'item_class'    => 'group rounded-media border border-neutro bg-[#ffffff85] transition-colors hover:border-etiqueta open:border-etiqueta',
        'summary_class' => 'rounded-media px-6 py-5 text-marca max-md:px-5 max-md:py-4',
        'title_class'   => 'text-cuerpo-l font-medium max-md:text-cuerpo',
        'icon_class'    => 'size-9 rounded-full bg-fondo p-2 text-marca transition-colors group-open:bg-marca group-open:text-blanco',
        'panel_class'   => 'px-6 pb-6 text-cuerpo-s text-tinta max-md:px-5 max-md:pb-5',
    ];
}
