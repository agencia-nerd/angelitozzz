<?php
defined('ABSPATH') || exit;

/*
 * Códigos de país para los campos de teléfono de los formularios (bandera y código).
 * Lo comparten los formularios con selector de país (coach, contacto). La primera clave, 'pe', es el valor por defecto;
 * después Latinoamérica en orden alfabético y al final Estados Unidos y España (sin títulos de grupo).
 * El checkout usa la misma lista, en el mismo orden, desde el plugin (angelitozzz_cursos_prefijos_telefono(), que la
 * valida en el servidor): si se cambia una, se cambia la otra.
 */
function angelitozzz_phone_countries(): array
{
    return [
        'pe' => '🇵🇪 +51',
        // Latinoamérica.
        'ar' => '🇦🇷 +54',
        'bo' => '🇧🇴 +591',
        'br' => '🇧🇷 +55',
        'cl' => '🇨🇱 +56',
        'co' => '🇨🇴 +57',
        'cr' => '🇨🇷 +506',
        'cu' => '🇨🇺 +53',
        'ec' => '🇪🇨 +593',
        'sv' => '🇸🇻 +503',
        'gt' => '🇬🇹 +502',
        'hn' => '🇭🇳 +504',
        'mx' => '🇲🇽 +52',
        'ni' => '🇳🇮 +505',
        'pa' => '🇵🇦 +507',
        'py' => '🇵🇾 +595',
        'pr' => '🇵🇷 +1',
        'do' => '🇩🇴 +1',
        'uy' => '🇺🇾 +598',
        've' => '🇻🇪 +58',
        // Fuera de Latinoamérica.
        'us' => '🇺🇸 +1',
        'es' => '🇪🇸 +34',
    ];
}
