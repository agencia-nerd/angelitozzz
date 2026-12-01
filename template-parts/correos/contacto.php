<?php

/**
 * Cuerpo de la respuesta "¡Gracias por escribirnos!" (specs/correos.md → 9). Sin el mensaje escrito: va a un
 * correo que nadie verificó.
 *
 * @var array{nombre?: string} $args
 */

defined('ABSPATH') || exit;

$nombre = trim((string) ($args['nombre'] ?? ''));
?>
<p class="az-saludo">
    <?php
    echo esc_html($nombre !== ''
        /* translators: %s: nombre */
        ? sprintf(__('Hola, %s:', 'angelitozzz'), $nombre)
        : __('Hola:', 'angelitozzz'));
    ?>
</p>
<p><?= esc_html__('Recibimos tu mensaje y te responderemos en un plazo de 24 a 48 horas hábiles.', 'angelitozzz') ?></p>
<p class="az-nota"><?= esc_html__('Si es urgente, escríbenos por WhatsApp.', 'angelitozzz') ?></p>
