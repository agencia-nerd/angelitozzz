<?php
defined('ABSPATH') || exit;

/*
 * Listado "blog" (contenido post). Lo genera wp-query (generate.mjs) desde
 * specs/blog.md, su spec de detalle y _shared.md: no se edita a mano. Cambia el spec y vuelve a generar.
 */
return [
    'contenido' => 'post',
    'listado' => 'blog',
    'post_type' => 'post',
    'taxonomias' => [
        'category',
        'post_tag',
        'edad',
        'serie',
    ],
    'por_pagina' => 12,
    'paginacion' => 'numeros',
    'al_filtrar' => 'boton',
    'movil' => 'igual',
    'relacionadas' => 'category',
    'filtros' => [
        'categoria' => [
            'tipo' => 'taxonomia',
            'vista' => 'pastillas (enlaces al archivo de cada categoría; "Todos" lleva a la página Blog), en el orden de `blog_categorias_orden',
            'fuente' => 'category',
            'etiqueta' => '',
            'varios' => 'no',
            'conteo' => 'ninguno',
        ],
        'edades' => [
            'tipo' => 'taxonomia',
            'vista' => 'fila "Edad" de pastillas chicas con el conteo; "Todas" quita el filtro; se combina con categoría y búsqueda',
            'fuente' => 'edad',
            'etiqueta' => '',
            'varios' => 'no',
            'conteo' => 'dinamico',
        ],
        'q' => [
            'tipo' => 'busqueda',
            'vista' => 'campo con lupa y botón "Buscar"',
            'etiqueta' => '',
        ],
    ],
];
