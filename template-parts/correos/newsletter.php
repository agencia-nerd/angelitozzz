<?php

/**
 * Cuerpo de la respuesta "¡Ya eres parte del blog!" (specs/correos.md → 10). Sin nota de baja (decisión del
 * 2026-11-30: el email marketing es de otro equipo).
 *
 * @var array{url?: string} $args
 */

defined('ABSPATH') || exit;

$url = (string) ($args['url'] ?? home_url('/'));
?>
<p><?= esc_html__('Te enviaremos consejos gratuitos para que tu Angelito aprenda a dormir. ¡Bienvenida!', 'angelitozzz') ?></p>
<div class="az-boton-fila">
    <a class="az-boton" href="<?= esc_url($url) ?>"><?= esc_html__('Leer el último artículo', 'angelitozzz') ?></a>
</div>
