<?php
defined('ABSPATH') || exit;

/*
 * Contenido inicial del Blog (specs/blog.md, "valor actual" de cada campo).
 * Lo carga inc/acf/runner.php una sola vez por grupo: lo que se edite en el admin no se pisa.
 * El orden de las pastillas es el del PDF de la clienta (specs/plan/blog-mapa.md); las categorías se
 * crean si no existen (en el sitio real ya las creó la importación de la fase C con su slug).
 */
return [
    'page'   => 'blog',
    'fields' => [
        'blog_hero' => [
            'antetitulo' => 'Recursos gratuitos',
            'bajada'     => 'Consejos de Bárbara para que tu bebé duerma mejor, en cada etapa.',
        ],
        'blog_categorias' => [
            'orden' => [
                ['categoria' => ['_term' => 'fundamentos-del-sueno', 'taxonomy' => 'category', 'nombre' => 'Fundamentos del sueño']],
                ['categoria' => ['_term' => 'horarios-y-rutinas', 'taxonomy' => 'category', 'nombre' => 'Horarios y rutinas']],
                ['categoria' => ['_term' => 'siestas', 'taxonomy' => 'category', 'nombre' => 'Siestas']],
                ['categoria' => ['_term' => 'noches', 'taxonomy' => 'category', 'nombre' => 'Noches: despertares, madrugadas y tomas']],
                ['categoria' => ['_term' => 'ensenar-a-dormir', 'taxonomy' => 'category', 'nombre' => 'Enseñar a dormir']],
                ['categoria' => ['_term' => 'crisis-y-regresiones', 'taxonomy' => 'category', 'nombre' => 'Crisis y regresiones']],
                ['categoria' => ['_term' => 'recien-nacidos', 'taxonomy' => 'category', 'nombre' => 'Recién nacidos (0–4 meses)']],
                ['categoria' => ['_term' => 'sueno-seguro', 'taxonomy' => 'category', 'nombre' => 'Sueño seguro']],
                ['categoria' => ['_term' => 'mama-y-bienestar', 'taxonomy' => 'category', 'nombre' => 'Mamá y bienestar']],
                ['categoria' => ['_term' => 'vida-real', 'taxonomy' => 'category', 'nombre' => 'Vida real']],
            ],
        ],
    ],
];
