<?php
defined('ABSPATH') || exit;

/*
 * Formulario "newsletter" del footer (specs/opciones.md, sección footer).
 * Un solo campo email; envía un correo y guarda cada suscripción en Envíos.
 */
add_filter('angelitozzz_forms', function ($forms) {
    $forms['newsletter'] = [
        'title'    => 'Newsletter',
        'subject'  => 'Nueva suscripción al blog desde la web',
        'to'       => angelitozzz_form_recipients('newsletter'),
        'reply_to' => 'email',
        'store'    => 'all',
        'redirect' => '',
        'success'  => '¡Gracias! Ya estás suscrita a nuestro blog.',

        'fields' => [
            'email' => [
                'type'         => 'email',
                'label'        => 'Correo electrónico',
                'required'     => true,
                'autocomplete' => 'email',
            ],
        ],
    ];

    return $forms;
});

/*
 * Respuesta automática "¡Ya eres parte del blog!" (specs/correos.md → 10), una vez por dirección cada 12 horas.
 * Sin nota de baja: el email marketing lo implementa otro equipo y este correo no promete envíos.
 */
add_action('angelitozzz_form_submitted', function ($form_id, $data, $sent) {
    if ($form_id !== 'newsletter' || !$sent) {
        return;
    }
    $correo = (string) ($data['email'] ?? '');
    if (!is_email($correo) || !angelitozzz_correo_respuesta_permitida('newsletter', $correo)) {
        return;
    }

    $ultimas = get_posts(['post_type' => 'post', 'post_status' => 'publish', 'numberposts' => 1, 'fields' => 'ids']);
    $pagina  = (int) get_option('page_for_posts');
    $url     = $ultimas ? (string) get_permalink((int) $ultimas[0]) : ($pagina ? (string) get_permalink($pagina) : home_url('/'));

    angelitozzz_correo_enviar(
        'newsletter',
        $correo,
        sprintf('¡Ya eres parte del blog de %s!', wp_specialchars_decode(get_bloginfo('name'), ENT_QUOTES)),
        '¡Ya eres parte del blog!',
        'newsletter',
        ['url' => $url]
    );
}, 10, 3);
