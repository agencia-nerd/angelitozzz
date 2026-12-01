<?php
defined('ABSPATH') || exit;

// Preloader de marca: luna con carita dormida rodeada de ondas + "Angelitozzz", como el logo.
// Lo muestra inc/preloader.php solo si el script inline puso la clase en <html>.
?>
<div class="angelitozzz-preloader" aria-hidden="true">
    <div class="angelitozzz-preloader__contenido">
        <span class="angelitozzz-preloader__isotipo">
            <span class="angelitozzz-preloader__onda angelitozzz-preloader__onda--1"></span>
            <span class="angelitozzz-preloader__onda angelitozzz-preloader__onda--2"></span>
            <span class="angelitozzz-preloader__onda angelitozzz-preloader__onda--3"></span>
            <svg class="angelitozzz-preloader__luna" viewBox="0 0 100 100" width="96" height="96" focusable="false">
                <defs>
                    <mask id="angelitozzz-preloader-mascara">
                        <rect width="100" height="100" fill="#fff" />
                        <circle cx="64" cy="40" r="32" fill="#000" />
                    </mask>
                </defs>
                <circle cx="48" cy="52" r="44" fill="#9cb0b0" mask="url(#angelitozzz-preloader-mascara)" />
                <g fill="none" stroke="#9cb0b0" stroke-width="2.6" stroke-linecap="round">
                    <path d="M60 22c-3-1-4-5-1-7 3-2 7 0 7 4 0 5-6 7-10 5" />
                    <path d="M46 46q4 4 8 0" />
                    <path d="M64 46q4 4 8 0" />
                </g>
            </svg>
        </span>
        <span class="angelitozzz-preloader__marca">
            <span class="angelitozzz-preloader__palabra"><?php esc_html_e('Angelito', 'angelitozzz'); ?><span class="angelitozzz-preloader__z angelitozzz-preloader__z--1">z</span><span class="angelitozzz-preloader__z angelitozzz-preloader__z--2">z</span><span class="angelitozzz-preloader__z angelitozzz-preloader__z--3">z</span></span>
            <span class="angelitozzz-preloader__lema"><?php esc_html_e('Sleep coaching', 'angelitozzz'); ?></span>
        </span>
    </div>
</div>
