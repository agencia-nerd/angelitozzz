<?php

defined('ABSPATH') || exit;

/*
 * Foto de perfil propia: se elige de Medios en Usuarios → Perfil y get_avatar() la usa en lugar de
 * Gravatar. Sin foto, WordPress sigue igual (Gravatar o el avatar por defecto de Ajustes → Comentarios).
 */

const ANGELITOZZZ_AVATAR_META = 'angelitozzz_avatar_id';

add_action('show_user_profile', 'angelitozzz_avatar_campo');
add_action('edit_user_profile', 'angelitozzz_avatar_campo');
add_action('admin_enqueue_scripts', 'angelitozzz_avatar_scripts');
add_action('personal_options_update', 'angelitozzz_avatar_guardar');
add_action('edit_user_profile_update', 'angelitozzz_avatar_guardar');
add_filter('pre_get_avatar_data', 'angelitozzz_avatar_datos', 10, 2);

/**
 * Fila "Foto de perfil" en el perfil del usuario.
 */
function angelitozzz_avatar_campo(WP_User $usuario): void
{
    if (!current_user_can('edit_user', $usuario->ID)) {
        return;
    }

    $id      = (int) get_user_meta($usuario->ID, ANGELITOZZZ_AVATAR_META, true);
    $vista   = $id ? wp_get_attachment_image_url($id, 'thumbnail') : '';
    ?>
    <h2><?= esc_html__('Foto de perfil', 'angelitozzz') ?></h2>
    <table class="form-table" role="presentation">
        <tr>
            <th scope="row"><?= esc_html__('Foto', 'angelitozzz') ?></th>
            <td class="angelitozzz-avatar">
                <?php wp_nonce_field('angelitozzz_avatar_' . $usuario->ID, 'angelitozzz_avatar_nonce'); ?>
                <input type="hidden" name="angelitozzz_avatar_id" value="<?= esc_attr($id ?: '') ?>">
                <img src="<?= esc_url($vista ?: '') ?>" alt="" width="96" height="96" style="border-radius:50%;object-fit:cover;<?= $vista ? '' : 'display:none;' ?>">
                <p>
                    <button type="button" class="button angelitozzz-avatar-elegir"><?= esc_html__('Elegir foto', 'angelitozzz') ?></button>
                    <button type="button" class="button-link angelitozzz-avatar-quitar"<?= $vista ? '' : ' hidden' ?>><?= esc_html__('Quitar', 'angelitozzz') ?></button>
                </p>
                <p class="description"><?= esc_html__('Se usa como avatar en el sitio en lugar de Gravatar. Recomendado: imagen cuadrada.', 'angelitozzz') ?></p>
            </td>
        </tr>
    </table>
    <?php
}

/**
 * Biblioteca de Medios y el JS del botón, solo en las pantallas de perfil.
 */
function angelitozzz_avatar_scripts(string $pantalla): void
{
    if ($pantalla !== 'profile.php' && $pantalla !== 'user-edit.php') {
        return;
    }

    wp_enqueue_media();

    $textos = wp_json_encode([
        'titulo' => __('Elegir foto de perfil', 'angelitozzz'),
        'boton'  => __('Usar esta foto', 'angelitozzz'),
    ]);

    wp_add_inline_script('media-editor', <<<JS
(function () {
    var t = {$textos};
    document.addEventListener('click', function (e) {
        var celda = e.target.closest('.angelitozzz-avatar');
        if (!celda) return;
        var input = celda.querySelector('input[name="angelitozzz_avatar_id"]');
        var img = celda.querySelector('img');
        var quitar = celda.querySelector('.angelitozzz-avatar-quitar');

        if (e.target.closest('.angelitozzz-avatar-quitar')) {
            input.value = '';
            img.style.display = 'none';
            img.removeAttribute('src');
            quitar.hidden = true;
            return;
        }
        if (!e.target.closest('.angelitozzz-avatar-elegir')) return;

        var marco = wp.media({ title: t.titulo, button: { text: t.boton }, library: { type: 'image' }, multiple: false });
        marco.on('select', function () {
            var foto = marco.state().get('selection').first().toJSON();
            var tam = foto.sizes && (foto.sizes.thumbnail || foto.sizes.medium);
            input.value = foto.id;
            img.src = tam ? tam.url : foto.url;
            img.style.display = '';
            quitar.hidden = false;
        });
        marco.open();
    });
})();
JS);
}

/**
 * Guarda el ID de la foto o lo borra si se quitó.
 */
function angelitozzz_avatar_guardar(int $usuario_id): void
{
    if (
        !isset($_POST['angelitozzz_avatar_nonce'])
        || !wp_verify_nonce(sanitize_key(wp_unslash($_POST['angelitozzz_avatar_nonce'])), 'angelitozzz_avatar_' . $usuario_id)
        || !current_user_can('edit_user', $usuario_id)
    ) {
        return;
    }

    $id = isset($_POST['angelitozzz_avatar_id']) ? absint($_POST['angelitozzz_avatar_id']) : 0;

    if ($id && wp_attachment_is_image($id)) {
        update_user_meta($usuario_id, ANGELITOZZZ_AVATAR_META, $id);
    } else {
        delete_user_meta($usuario_id, ANGELITOZZZ_AVATAR_META);
    }
}

/**
 * get_avatar() usa la foto propia si la hay; así WordPress no consulta Gravatar.
 *
 * @param array $datos
 * @param mixed $quien ID, correo, WP_User, WP_Post o WP_Comment.
 */
function angelitozzz_avatar_datos(array $datos, $quien): array
{
    $usuario_id = angelitozzz_avatar_usuario_id($quien);
    if (!$usuario_id) {
        return $datos;
    }

    $id = (int) get_user_meta($usuario_id, ANGELITOZZZ_AVATAR_META, true);
    if (!$id) {
        return $datos;
    }

    $lado = max(1, (int) ($datos['size'] ?? 96)) * 2;
    $url  = wp_get_attachment_image_url($id, [$lado, $lado]);
    if (!$url) {
        return $datos;
    }

    $datos['url']           = $url;
    $datos['found_avatar']  = true;
    return $datos;
}

/**
 * ID de usuario a partir de lo que recibe get_avatar().
 *
 * @param mixed $quien
 */
function angelitozzz_avatar_usuario_id($quien): int
{
    if (is_numeric($quien)) {
        return (int) $quien;
    }
    if ($quien instanceof WP_User) {
        return $quien->ID;
    }
    if ($quien instanceof WP_Post) {
        return (int) $quien->post_author;
    }
    if ($quien instanceof WP_Comment) {
        return (int) $quien->user_id;
    }
    if (is_string($quien) && is_email($quien)) {
        $usuario = get_user_by('email', $quien);
        return $usuario ? $usuario->ID : 0;
    }
    return 0;
}
