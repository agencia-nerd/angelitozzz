<?php

/**
 * Administrador · escritorio (specs/admin-escritorio.md, Figma 4184:29180): "Resumen" con estudiantes,
 * cursos y ganancias, y la tabla "Cursos" con las inscritas de cada curso publicado. Datos del plugin
 * angelitozzz-cursos (exigen la capacidad angelitozzz_gestionar_cursos).
 *
 * Arriba, solo si hay alguna, "Reembolsos por aprobar" (plugin 0.22.0): las solicitudes de los 7 días de prueba.
 * Aprobar o descartar va por la API del plugin desde src/js/modules/admin-reembolsos.js; la lista solo la ve quien
 * además puede gestionar WooCommerce (angelitozzz_cursos_reembolsos_pendientes()).
 */

defined('ABSPATH') || exit;

$resumen = angelitozzz_cursos_admin_resumen();
$lista   = angelitozzz_cursos_admin_lista(['estado' => 'publicados', 'orden' => 'titulo']);
$cursos  = (array) ($lista['cursos'] ?? []);

$reembolsos = function_exists('angelitozzz_cursos_reembolsos_pendientes') ? angelitozzz_cursos_reembolsos_pendientes() : [];
// Fechas en UTC del plugin, mostradas en la fecha del sitio.
$fecha = static fn(string $utc): string => $utc !== '' ? (string) wp_date('j M Y', (int) strtotime($utc . ' UTC')) : '';
$celda = 'border-b-[1.5px] border-[#c1c1c1] bg-blanco px-[20px] py-4 align-top text-cuerpo text-tinta max-md:border-0 max-md:p-0';
$cabeza = 'h-[60px] border-b-[1.5px] border-[#c1c1c1] bg-blanco px-[20px] text-cuerpo-l font-medium text-marca';

// El diseño solo trae el ícono de estudiantes; las otras dos tarjetas quedan sin ícono (spec).
$tarjetas = [
    ['numero' => number_format_i18n((int) ($resumen['estudiantes'] ?? 0)), 'texto' => __('Estudiantes en total', 'angelitozzz'), 'icono' => 'administrador/resumen-estudiantes'],
    ['numero' => number_format_i18n((int) ($resumen['cursos'] ?? 0)), 'texto' => __('Total de cursos', 'angelitozzz'), 'icono' => ''],
    ['numero' => (string) ($resumen['ganancias_texto'] ?? ''), 'texto' => __('Ganancias totales', 'angelitozzz'), 'icono' => ''],
];
?>
<div class="flex max-w-[1108px] flex-col gap-[49px] max-md:gap-10">
    <?php if ($reembolsos) : ?>
        <section class="flex flex-col gap-[28px]" aria-labelledby="admin-reembolsos-titulo"
            data-admin-reembolsos
            data-api="<?= esc_url(rest_url('angelitozzz/v1/')) ?>"
            data-nonce="<?= esc_attr(wp_create_nonce('wp_rest')) ?>"
            data-error-generico="<?= esc_attr__('No se pudo completar. Revisa tu conexión y vuelve a intentarlo.', 'angelitozzz') ?>"
            data-confirmar-aprobar="<?= esc_attr__('¿Aprobar el reembolso de %1$s a %2$s? La devolución va a su tarjeta por Openpay y deja de tener acceso al curso.', 'angelitozzz') ?>"
            data-confirmar-descartar="<?= esc_attr__('¿Descartar la solicitud de %2$s? No se devuelve dinero ni se le avisa: escríbele tú si hace falta.', 'angelitozzz') ?>">
            <div class="flex flex-col gap-2">
                <h2 id="admin-reembolsos-titulo" class="text-cuerpo-xl text-marca"><?= esc_html__('Reembolsos por aprobar', 'angelitozzz') ?></h2>
                <p class="text-cuerpo text-tinta-suave"><?= esc_html__('Solicitudes de los 7 días de prueba. Al aprobar, la devolución va a la tarjeta por Openpay y la alumna pierde el acceso al curso.', 'angelitozzz') ?></p>
            </div>
            <div class="rounded-xl border border-acento bg-fondo-rosa px-5 py-[14px] text-cuerpo-s text-tinta" role="alert" hidden data-admin-error></div>
            <p class="sr-only" role="status" data-reembolso-aviso></p>

            <table class="w-full border-separate border-spacing-0 text-left max-md:block md:[&_tbody_tr:last-child_td:first-child]:rounded-bl-[15px] md:[&_tbody_tr:last-child_td:last-child]:rounded-br-[15px]">
                <caption class="sr-only"><?= esc_html__('Solicitudes de reembolso pendientes', 'angelitozzz') ?></caption>
                <thead class="max-md:sr-only">
                    <tr>
                        <th scope="col" class="<?= esc_attr($cabeza . ' rounded-tl-[15px]') ?>"><?= esc_html__('Alumna y curso', 'angelitozzz') ?></th>
                        <th scope="col" class="<?= esc_attr($cabeza) ?>"><?= esc_html__('Fechas', 'angelitozzz') ?></th>
                        <th scope="col" class="<?= esc_attr($cabeza) ?>"><?= esc_html__('Motivo', 'angelitozzz') ?></th>
                        <th scope="col" class="<?= esc_attr($cabeza . ' rounded-tr-[15px]') ?>"><span class="sr-only"><?= esc_html__('Acciones', 'angelitozzz') ?></span></th>
                    </tr>
                </thead>
                <tbody class="max-md:block">
                    <?php foreach ($reembolsos as $solicitud) :
                        $monto = function_exists('wc_price') ? wp_strip_all_tags(wc_price((float) $solicitud['monto'], ['currency' => (string) $solicitud['moneda']])) : (string) $solicitud['monto'];
                        $ruta  = 'reembolsos/' . (int) $solicitud['pedido_id'] . '/' . (int) $solicitud['item_id'] . '/';
                        ?>
                        <tr class="max-md:mb-3 max-md:flex max-md:flex-col max-md:gap-3 max-md:rounded-[15px] max-md:bg-blanco max-md:p-5"
                            data-reembolso
                            data-alumna="<?= esc_attr((string) $solicitud['alumna']) ?>"
                            data-monto="<?= esc_attr(html_entity_decode($monto, ENT_QUOTES, 'UTF-8')) ?>">
                            <td class="<?= esc_attr($celda) ?>">
                                <span class="block text-cuerpo-l"><?= esc_html((string) $solicitud['alumna']) ?></span>
                                <span class="block text-caption text-tinta-suave"><?= esc_html((string) $solicitud['correo']) ?></span>
                                <span class="mt-1 block"><?= esc_html((string) $solicitud['curso']) ?> · <?= esc_html(html_entity_decode($monto, ENT_QUOTES, 'UTF-8')) ?></span>
                                <a class="text-caption text-marca underline underline-offset-2 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-marca" href="<?= esc_url((string) $solicitud['url_pedido']) ?>">
                                    <?= esc_html(sprintf(/* translators: %s: número del pedido */ __('Ver pedido #%s', 'angelitozzz'), (string) $solicitud['numero'])) ?>
                                </a>
                            </td>
                            <td class="<?= esc_attr($celda . ' text-cuerpo-s') ?>">
                                <span class="block"><?= esc_html(sprintf(/* translators: %s: fecha */ __('Pagó: %s', 'angelitozzz'), $fecha((string) $solicitud['pagado']))) ?></span>
                                <span class="block"><?= esc_html(sprintf(/* translators: %s: fecha */ __('Solicitó: %s', 'angelitozzz'), $fecha((string) $solicitud['solicitado']))) ?></span>
                            </td>
                            <td class="<?= esc_attr($celda . ' text-cuerpo-s') ?>">
                                <?= (string) $solicitud['motivo'] !== '' ? esc_html((string) $solicitud['motivo']) : '<span class="text-tinta-suave">' . esc_html__('Sin motivo', 'angelitozzz') . '</span>' ?>
                            </td>
                            <td class="<?= esc_attr($celda) ?>">
                                <span class="flex flex-wrap gap-3 md:flex-col md:items-stretch">
                                    <?php get_template_part('template-parts/components/boton', null, [
                                        'texto'  => __('Aprobar reembolso', 'angelitozzz'),
                                        'flecha' => false,
                                        'enviar' => true,
                                        'clase'  => 'justify-center',
                                        'datos'  => ['data-reembolso-accion' => 'aprobar', 'data-ruta' => $ruta . 'aprobar'],
                                    ]); ?>
                                    <?php get_template_part('template-parts/components/boton', null, [
                                        'texto'    => __('Descartar', 'angelitozzz'),
                                        'variante' => 'secundario',
                                        'flecha'   => false,
                                        'enviar'   => true,
                                        'clase'    => 'justify-center',
                                        'datos'    => ['data-reembolso-accion' => 'descartar', 'data-ruta' => $ruta . 'descartar'],
                                    ]); ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>
    <?php endif; ?>

    <section class="flex flex-col gap-[28px]" aria-labelledby="admin-resumen-titulo">
        <h2 id="admin-resumen-titulo" class="text-cuerpo-xl text-marca"><?= esc_html__('Resumen', 'angelitozzz') ?></h2>
        <ul class="grid grid-cols-1 gap-5 md:grid-cols-3 lg:grid-cols-[repeat(3,minmax(0,355px))]">
            <?php foreach ($tarjetas as $tarjeta) : ?>
                <li class="flex min-h-[147px] items-center justify-between gap-4 rounded-[15px] bg-blanco py-5 pl-5 pr-[30px]">
                    <span class="flex min-w-0 flex-col gap-[5px]">
                        <span class="text-h1 break-words text-marca max-xl:text-h3"><?= esc_html($tarjeta['numero']) ?></span>
                        <span class="text-cuerpo-l text-tinta"><?= esc_html($tarjeta['texto']) ?></span>
                    </span>
                    <?php if ($tarjeta['icono'] !== '') : ?>
                        <?= angelitozzz_svg($tarjeta['icono'], 'h-[40px] w-[49px] shrink-0 text-contorno') // SVG fijo del tema. ?>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>
    </section>

    <section class="flex flex-col gap-[28px]" aria-labelledby="admin-cursos-titulo">
        <h2 id="admin-cursos-titulo" class="text-cuerpo-xl text-marca"><?= esc_html__('Cursos', 'angelitozzz') ?></h2>

        <?php if ($cursos) : ?>
            <table class="w-full border-separate border-spacing-0 text-left max-md:block md:[&_tbody_tr:last-child_td:first-child]:rounded-bl-[15px] md:[&_tbody_tr:last-child_td:last-child]:rounded-br-[15px]">
                <caption class="sr-only"><?= esc_html__('Cursos publicados y sus estudiantes inscritos', 'angelitozzz') ?></caption>
                <thead class="max-md:sr-only">
                    <tr>
                        <th scope="col" class="h-[60px] w-[45%] rounded-tl-[15px] border-b-[1.5px] border-[#c1c1c1] bg-blanco px-[26px] text-h5 font-medium text-marca"><?= esc_html__('Curso', 'angelitozzz') ?></th>
                        <th scope="col" class="h-[60px] rounded-tr-[15px] border-b-[1.5px] border-[#c1c1c1] bg-blanco px-[26px] text-h5 font-medium text-marca"><?= esc_html__('Estudiantes inscritos', 'angelitozzz') ?></th>
                    </tr>
                </thead>
                <tbody class="max-md:block">
                    <?php foreach ($cursos as $curso) : ?>
                        <tr class="max-md:mb-3 max-md:flex max-md:flex-col max-md:gap-1 max-md:rounded-[15px] max-md:bg-blanco max-md:p-5">
                            <td class="h-[60px] border-b-[1.5px] border-[#c1c1c1] bg-blanco px-[26px] text-cuerpo-l text-tinta max-md:h-auto max-md:border-0 max-md:p-0">
                                <a class="underline-offset-4 hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-marca" href="<?= esc_url((string) $curso['url_editar']) ?>">
                                    <?= esc_html((string) $curso['titulo']) ?>
                                </a>
                            </td>
                            <td class="h-[60px] border-b-[1.5px] border-[#c1c1c1] bg-blanco px-[26px] text-cuerpo-l text-tinta max-md:h-auto max-md:border-0 max-md:p-0 max-md:text-cuerpo max-md:text-tinta-suave">
                                <span class="md:sr-only"><?= esc_html__('Estudiantes inscritos:', 'angelitozzz') ?> </span><?= esc_html(number_format_i18n((int) $curso['estudiantes'])) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else : ?>
            <div class="flex flex-col items-start gap-5 rounded-[15px] bg-blanco p-8">
                <p class="text-cuerpo-l text-tinta"><?= esc_html__('Aún no tienes cursos', 'angelitozzz') ?></p>
                <?php get_template_part('template-parts/components/boton', null, [
                    'enlace' => ['url' => angelitozzz_cursos_url_admin('nuevo'), 'title' => __('Crear un curso', 'angelitozzz')],
                ]); ?>
            </div>
        <?php endif; ?>
    </section>
</div>
