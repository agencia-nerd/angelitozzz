# Pruebas del tema y del plugin (Local)

Herramientas para probar en el Local lo de la F4 (acceso, cuenta, lección, administrador y constructor). Son documentación del proyecto: `specs/` **no se sube al servidor**, y `datos-f5.php` nunca debe quedar en un servidor (crea usuarias y cursos).

Antes venían de `~/Local Sites/angelitozzz/wp-tests/f4-herramientas/` (fuera del repo). Desde el 2026-11-15 viven aquí para no perderlas al cambiar de PC.

## Requisitos

- Local con el sitio `angelitozzz` encendido y `pnpm dev` corriendo en el tema (o sin el archivo `hot`, con `pnpm build`).
- Node 24 (los `cdp-*.mjs` usan el `WebSocket` nativo) y Google Chrome.
- PHP de Local por línea de comandos: ver "Entorno en otra PC".
- Variables opcionales de los `cdp-*.mjs`: `SITIO` (por defecto `http://angelitozzz.local`) y `CHROME` (por defecto `C:/Program Files/Google/Chrome/Application/chrome.exe`).

## Datos de prueba: `datos-f5.php`

Crea con las funciones del plugin:

- **Alumna:** `prueba-f5@angelitozzz.local` / `Prueba123`.
- **Instructora:** `prueba-instructora@angelitozzz.local` / `Prueba123`.
- **Cursos y compras:** 3 cursos publicados con lecciones, un curso en borrador y un producto ligado al curso A, con 4 pedidos de la alumna: pagado, pendiente, pagado como regalo (el plugin genera su código) y cancelado.
- **Video de Vimeo (F5-e):** la lección 3 del curso A tiene el enlace público `https://vimeo.com/76979871`; al crearla, el plugin lee su duración y su miniatura por oEmbed (sin red quedan vacías).
- **Video y materiales (F5-d):** la lección 1 del curso A tiene video (también la 2, de vista previa) y 6 materiales (PDF, Word, Excel, PowerPoint, PNG y MP3), y el curso, un PDF. Son archivos privados del plugin, y `borrar` los quita del disco y de la base. El video es un MP4 real si existe `%TEMP%/angelitozzz-video-prueba.mp4`, con su portada `%TEMP%/angelitozzz-video-prueba.png`; los arma `node cdp-leccion-video.mjs video`. Si no existe, se usa un MP4 mínimo que no se reproduce.
- **Usuarias sin cursos:** `vacia-f5@angelitozzz.local` (estados vacíos de la cuenta) y `canje-f5@angelitozzz.local` (la que canjea el regalo), las dos con `Prueba123`.
- **Para las pruebas en Chrome:** deja las URL de gracias de cada pedido, el código del regalo y si el curso con el mes gratis tiene el enlace de Mundo (desde la 0.17.0 es de cada curso: `crear` le pone uno de prueba) en `%TEMP%/angelitozzz-datos-f5.json` (fuera del tema; `borrar` lo quita). `crear` y `borrar` vacían también los contadores del límite de intentos (`wp_angelitozzz_intentos`), para que las pruebas se puedan repetir.

Son usuarias que solo existen en el Local mientras dura la prueba; no son claves reales.

```powershell
cd "~/Local Sites/angelitozzz/app/public"
cp wp-content/themes/angelitozzz/specs/pruebas/datos-f5.php zz-datos-f5.php
php zz-datos-f5.php crear
# ... probar ...
php zz-datos-f5.php borrar
Remove-Item zz-datos-f5.php
```

- En el "Open site shell" de Local (cmd, no PowerShell) se usa `copy` y `del` en vez de `cp` y `Remove-Item`, y el `php` ya es el del sitio.
- El puerto de MySQL lo toma solo del `sites.json` de Local. Para forzarlo: `ANGELITOZZZ_DB_PUERTO=<puerto>` o `php -d mysqli.default_port=<puerto>`.

- Guarda los IDs en la opción `angelitozzz_prueba_f5`; `borrar` solo borra lo que creó `crear` (también el cupón del regalo y la inscripción que deja el canje).
- Los avisos `material: No tienes permiso…` son normales: el script corre sin usuaria y no puede subir los PDF. Los materiales se prueban desde el constructor.
- Los cursos que se creen a mano en el constructor **no** los borra `borrar`: se borran desde el administrador (`/administrador/cursos/` → Eliminar) o desde `/wp-admin/` → Cursos, junto con su producto en WooCommerce.
- **Tienda (F5-b):** `php zz-datos-f5.php tienda` crea un curso con su producto (por el constructor del plugin: virtual y vender individualmente) para A Dormir Por Fin ($399), Recién Nacidos Go y Angelita Pro ($97, lanzamiento $67) y uno de $37 por etapa de Horarios Ideales, y los liga a las soluciones. Guarda en `angelitozzz_prueba_tienda` los metadatos que tenían las soluciones; `tienda-borrar` los devuelve y borra esos cursos, lecciones, productos e inscripciones, y los pedidos que tengan esos productos (lista los IDs antes). Independiente de `crear`/`borrar`.
- **Renovación de Angelita Pro (F6):**
    - `php zz-datos-f5.php renovar [días]` necesita `tienda`. Crea la alumna `renovar-f5@angelitozzz.local` / `Prueba123` con una compra pagada de "Angelita Pro (prueba)" (tipo `suscripcion`) que vence en esos días (5 por defecto; con un número negativo, ya venció). Imprime la URL de "Renovar".
    - `renovar-avisar` corre la tarea de los correos de aviso. **Desde la consola, el PHP de Local no manda correos** ("No se ha podido establecer la función de correo"): hay que pasarle el SMTP de Mailpit, `php -d SMTP=127.0.0.1 -d smtp_port=<puerto SMTP de Mailpit en sites.json> zz-datos-f5.php renovar-avisar`. Cada aviso sale una sola vez por fecha; para repetirlo, borra el meta `_angelitozzz_renovar_aviso` de la alumna.
    - `renovar-borrar` lista y borra sus pedidos y a ella (el plugin borra sus inscripciones y su avance).
- **Archivos privados (F5-d):** `php zz-datos-f5.php archivos` crea la administradora `prueba-admin-f5@angelitozzz.local` / `Prueba123` para `cdp-archivos-admin.mjs`; `archivos-borrar` lista y borra los archivos privados que ella subió y a ella.
- **Video de las landings (F5-e; antes F5-d, bloque 5):** `php zz-datos-f5.php video-landing` pone el enlace público `https://vimeo.com/76979871` (campos `oembed` de ACF) en la primera diapositiva de la galería de Angelita Pro (y le suma una segunda, sin video) y en el modal de la primera etapa de Horarios Ideales, guardando los valores que tenían; `video-landing-borrar` los devuelve y quita la diapositiva agregada (lista lo que hace). Toca contenido real de las landings del Local: correr siempre el `-borrar` al terminar.
- **Limpiezas sueltas:** `limpiar-f4` borra las usuarias `prueba-f4*@angelitozzz.local` que crea `cdp-bloque4.mjs` y vacía los contadores de intentos; `limpiar-formularios` borra los envíos guardados por `cdp-formularios.mjs` (solo los de `prueba-formularios@angelitozzz.local`; los correos quedan en Mailpit).
- **Nunca** borrar adjuntos con una consulta por "padre" que pueda quedar vacía: `post_parent__in` con `0` devuelve todas las imágenes sin padre de la biblioteca (pasó el 2026-11-15 y hubo que recuperarlas del respaldo). Listar primero los IDs y borrar solo esos.

## Pruebas en Chrome (CDP)

Chrome sin ventana, por el protocolo de depuración. Se corren desde esta carpeta (`node <script>`) con los datos que pide cada uno. Cada script usa su propio puerto, así que se pueden correr a la vez. Los nuevos (desde el 2026-11-24) usan la base común `lib/cdp.mjs` (abrir Chrome, navegar, teclas y clics reales, avisos de PHP, iniciar sesión, comprobaciones) y terminan con código 1 si algo falla; los anteriores llevan su propia copia de ese código y solo imprimen lo que vieron. **Ancho de móvil:** Chrome sin ventana no baja de 500 px aunque se pida `--window-size=390,…`; para medir un móvil real hay que emular el dispositivo (`Emulation.setDeviceMetricsOverride`). `lib/cdp.mjs` lo hace solo con `abrir({ ancho })` por debajo de 768.

| Script                                         | Qué prueba                                                                                                                                                                                                                                                                         | Ojo                                                                                                                                                                                                                                                                                                                    |
| ---------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `cdp-bloque4.mjs` | Acceso: crear cuenta, iniciar sesión, recuperar contraseña, enlace vencido y bloqueo por intentos | Crea `prueba-f4@angelitozzz.local` y **bloquea la IP a propósito** (6 intentos fallidos). Al terminar: `php zz-datos-f5.php limpiar-f4`. Puerto 9337 |
| `cdp-bloque5.mjs` | Cuenta de la alumna (4 vistas) y lecciones | Necesita `datos-f5.php crear`. Puerto 9338 |
| `cdp-vacios.mjs` | La cuenta sin cursos ni pedidos | Necesita `datos-f5.php crear` (usuaria `vacia-f5`). Puerto 9340 |
| `cdp-bloque6.mjs [lista]` | Administrador: acceso, escritorio y lista; con `lista`, el menú y las acciones publicar, borrador y eliminar. La alumna no puede usar la API del constructor: con su nonce y un cuerpo válido recibe 403 (sin ellos WordPress responde 400 por los parámetros, que no prueba el permiso) | Necesita `datos-f5.php crear`. Con `lista` cambia los datos de prueba. Puerto 9339 |
| `cdp-compra.mjs <carpeta para capturas>`       | Compra sin pagar (F5-b): precio de Woo en la landing, agregar y abrir el drawer, contador del header, selector de etapas con el descuento, regalo, quitar desde el drawer, cupón del hero, carrito y checkout (campos, prefijo, flecha de "Pagar ahora", pasarela) y avisos de PHP | Necesita `datos-f5.php tienda`. Sin sesión: deja un carrito en la sesión de Woo de ese Chrome. Puerto 9341                                                                                                                                                                                                             |
| `cdp-pago.mjs <carpeta> [aprobada\|rechazada]` | Checkout lleno sin sesión y pago con Openpay; registra las peticiones a Openpay                                                                                                                                                                                                    | **No llega a pagar**: el sandbox de Openpay responde 403 al Chrome sin ventana. El pago se prueba a mano en una ventana de incógnito: landing de Recién Nacidos Go → Ir a pagar → datos de prueba → tarjeta `4111 1111 1111 1111`, `12/30`, CVV `123` (aprobada en el sandbox de Perú, 2026-11-18). Más tarjetas abajo |
| `cdp-constructor.mjs <carpeta temporal>`       | Constructor de punta a punta: paso 1 con error del servidor y portada, módulo, lección con enlace de Vimeo (F5-e: abre marcado "Enlace de Vimeo", un enlace que no es de Vimeo da error y no se guarda, uno válido muestra la miniatura y la duración, cambiar a "Archivo privado" y volver no lo pierde, se guarda con "Video · m:ss" y vuelve a abrir marcado), lecciones con video y descargables de "Archivos privados" (F5-d, 4c: subir el MP4 real por partes con "Guardar" desactivado, "Elegir de mis archivos" y Escape, SVG y video como descargable con error, PDF de 21 MB con advertencia, cancelar una subida, "+ Agregar descargable" con su modal de 720 px y buscador, quitar sin borrar, modal a 390 px), texto, enlace del editor (inválido, válido, quitar, Escape), "¿Descartar los cambios?", orden, eliminar y publicar. Si aparece una ventana nativa del navegador, queda en `dialogosNativos` (falla)                                                                                                                               | Crea un curso de cero (escribe un PNG, dos PDF y un SVG en la carpeta temporal): borrarlo aparte, junto con los archivos privados que subió la instructora. Necesita `%TEMP%/angelitozzz-video-prueba.mp4` (`node cdp-leccion-video.mjs video`) y `datos-f5.php crear`. Termina con código 1 si algo falla. Puerto 9342 |
| `cdp-landing-video.mjs` | Videos de las landings (F5-e): en la galería de Angelita Pro y en el modal de la primera etapa de Horarios Ideales, antes de play no hay iframe ni se pide nada a `player.vimeo.com`; play (clic real del mouse) crea el iframe de Vimeo con `dnt=1` y `autoplay=1`, con el foco y su título; cambiar de diapositiva o cerrar el modal lo quita y vuelve la portada; sin avisos de PHP; a 390 px entra sin desborde | Necesita `datos-f5.php video-landing` (después, `video-landing-borrar`). Termina con código 1 si algo falla. Puerto 9353 |
| `cdp-gracias.mjs` | Gracias por tu compra: pagado (con el banner de Mundo: el curso A tiene el mes gratis y su enlace de prueba; si faltara el enlace, comprueba que no salga y lo avisa), pendiente, regalo (código y "Copiar código" con un clic real) y cancelado ("Pedido sin efecto"). Canje: sin sesión lleva a crear la cuenta; con `canje-f5`, un código inválido da error, el del regalo lleva a "Regalo canjeado" y el curso aparece en Mis cursos, y el mismo código otra vez da error | Necesita `datos-f5.php crear`. **Gasta el código del regalo:** para repetir, `borrar` y `crear`. Puerto 9344 |
| `cdp-formularios.mjs` | Contacto, newsletter del pie y coach del modal: enviado vacío marca los obligatorios (`aria-invalid`) y pone el foco en el primero; bien lleno muestra el éxito, el coach pasa a "gracias" con el nombre y el correo llega a Mailpit (por su API, con el puerto del `sites.json`) | Sin datos de prueba. Espera los 3 s mínimos del anti-spam; wp-form deja 10 envíos por hora por IP y formulario. Al terminar: `php zz-datos-f5.php limpiar-formularios`. Puerto 9345 |
| `cdp-modales.mjs` | Coach y drawer del carrito vacío: se abren como modal, el foco entra, Esc los cierra, el foco vuelve al botón y el clic en el fondo los cierra. Acordeón de Preguntas frecuentes: la primera abierta, Enter y Espacio abren y cierran, y sin JS sigue andando. Con `datos-f5.php tienda`, también el modal de una etapa y el selector de edad (sin esos datos lo salta y lo dice) | Puerto 9346 |
| `cdp-filtros.mjs` | Blog: la pastilla lleva al archivo de su categoría y queda marcada; la búsqueda `q` no recarga, lleva `noindex` y canonical al blog, y sin JS da lo mismo. Testimonios: los radios filtran sin recargar, "Todos" vuelve al total y sin JS el filtro por URL da lo mismo, con `noindex`. Paginación del blog y "Ver más" de soluciones solo si el contenido pasa de 12 (si no, los salta y lo dice) | Sin datos de prueba. Puerto 9347 |
| `cdp-blog.mjs` | Blog nuevo (`blog.md`): la tarjeta de una serie abre la serie (no se queda solo en la URL), con las partes numeradas en orden; desde la serie, pastilla de categoría y búsqueda sin recargar; la serie actual marcada (#fff4f4) y desmarcada al ir a "Todos" sin recargar; columna sin posición fija; series de 3 en 3 con "Ver más"/"Ver menos" y la actual siempre visible; filtro de edad sin recargar y "Todas"; temas debajo de las series, un tema lleva a `/tag/` sin recargar y queda marcado | Sin datos de prueba; usa el contenido del blog (92 artículos, series y temas del mapa). Puerto 9348 |
| `cdp-renovar.mjs [carpeta para capturas]` | Renovación de Angelita Pro (F6). Con la alumna `renovar-f5`, a 1440 y 390 px: la tarjeta de "Mis cursos" dice "Tu acceso vence el …" y tiene "Renovar"; el historial tiene "Renovar" (con el nombre del curso para lectores) en la línea "Por expirar"; sin desborde ni avisos de PHP. "Renovar" lleva a `/finalizar-compra/` sin parámetros, con el curso y sin avisos de Woo, y la segunda vez (ya en el carrito) también | Necesita `datos-f5.php tienda` y `renovar`. Deja el curso en el carrito de esa alumna. Termina con código 1 si algo falla. Puerto 9354 |
| `cdp-archivos-admin.mjs` | "Archivos privados" de wp-admin (F5-d, bloque 3): sube un PDF de 21 MB (3 trozos, advertencia de peso en rojo) y un MP4, la barra de avance se mueve y la lista se recarga; "Ver" entrega con la firma y sin ella da 403; no aparece en Medios; renombrar con Enter; eliminar con la fila de confirmación (foco en Cancelar); el JS no usa ventanas nativas | Antes: `php zz-datos-f5.php archivos` (administradora de prueba). Después: `archivos-borrar`. En el Local de Windows, eliminar el PDF grande a veces tarda hasta 20 s (la respuesta no llega y la pantalla recarga sola): la prueba espera hasta 40 s. Puerto 9350 |
| `cdp-leccion-video.mjs [carpeta para capturas]` | Video y materiales de la lección (F5-d, bloque 4b). Comprueba que:<br>- al abrir solo se pide la portada;<br>- play reproduce en pedazos de hasta 4 MB (206) y se puede adelantar;<br>- no hay descarga ni menú del clic derecho;<br>- la marca de agua con el correo cambia de esquina a los 30 s;<br>- "Pantalla completa" y el doble clic piden la pantalla completa del marco, no del `<video>`;<br>- con la firma alterada, el JS pide una dirección nueva y sigue en la misma posición;<br>- la dirección copiada da 403 sin la sesión y después de cerrarla;<br>- cada material tiene el ícono de su tipo y se descarga con su nombre, también el MP3 (`d=1`);<br>- el `<audio>` carga;<br>- la vista previa sin sesión tiene video sin marca y sin materiales;<br>- (F5-e) la lección 3, con Vimeo: antes de play solo la miniatura de Vimeo y ningún pedido a `player.vimeo.com`; al pulsar, el iframe con `dnt=1` y `autoplay=1`, sin `allowfullscreen`, con la marca y la pantalla completa del marco; sin sesión, sin el enlace en el HTML.<br>Con carpeta, toma capturas a 1440 y 390 px. | Antes: `node cdp-leccion-video.mjs video` (MP4 real de 20 s en `%TEMP%`, unos 10 MB) y después `datos-f5.php borrar` y `crear`. Chrome sin ventana no deja entrar en pantalla completa: el resultado visual se revisa en un navegador con ventana. Tarda unos 70 s, porque espera el cambio de esquina. Puerto 9351 |

### Tarjetas de prueba de Openpay Perú (sandbox)

Fuente: https://documents.openpay.pe/documentacion/pruebas/ (solo con las llaves de prueba). Vencimiento: cualquier fecha futura (`12/30`). CVV: 3 dígitos en Visa y Mastercard (`123`), **4 en Amex** (`1234`). Cada intento con el checkout recién cargado.

| Número                                 | Marca       | Resultado                                             |
| -------------------------------------- | ----------- | ----------------------------------------------------- |
| `4111111111111111`, `4242424242424242` | Visa        | Aprobada                                              |
| `5555555555554444`, `5105105105105100` | Mastercard  | Aprobada                                              |
| `345678000000007`, `341111111111111`   | Amex        | Aprobada                                              |
| `4444444444444448` / `370000000000002` | Visa / Amex | 3003 fondos insuficientes (probada 2026-11-18)        |
| `4222222222222220` / `340000000000009` | Visa / Amex | 3001 rechazada por el banco (Visa probada 2026-11-18) |
| `4000000000000069` / `373737373737374` | Visa / Amex | 3002 tarjeta expirada                                 |
| `4000000000000119`                     | Visa        | 3004 tarjeta robada                                   |
| `4000000000000044`                     | Visa        | 3005 antifraude                                       |

Con un rechazo, Woo se queda en el checkout con el aviso de error y el pedido queda "Fallido", sin inscripción. Se puede reintentar con otra tarjeta sin recargar: desde el plugin 0.11.1 el pedido fallido sale de la sesión y el reintento crea un pedido nuevo (Openpay no acepta un `order_id` repetido, error 1006).

Errores de datos o de integración vistos:

| HTTP | error_code | Descripción                        | Causa                                                                                     |
| ---- | ---------- | ---------------------------------- | ----------------------------------------------------------------------------------------- |
| 400  | 1001       | cvv2 length must be 4 digits       | Amex con CVV de 3 dígitos                                                                 |
| 422  | 2004       | Dígito verificador inválido (Luhn) | Número mal escrito (un dígito de más)                                                     |
| 422  | 1003       | This source_id was already used    | Botón fuera del form → se reenviaba el token. Corregido en `checkout-boton.js` (18/11/26) |

- **Entrar siempre con la contraseña correcta:** con 5 fallos en 15 minutos el plugin bloquea la IP (también a la administradora).
- **Para desbloquear:** vaciar la tabla de contadores, `DELETE FROM wp_angelitozzz_intentos;` (desde el plugin 0.6.1 los intentos viven ahí, no en transitorios). Los contadores vencen solos: 15 minutos el login, 1 hora crear cuenta y 15 minutos el canje.
- **Un navegador tiene una sola sesión.** Para probar dos cuentas a la vez, una ventana normal y otra privada.

## Base de datos del Local

MySQL de Local: `127.0.0.1:<puerto>`, `root` / `root`, base `local`, prefijo `wp_`. El puerto y la versión de MySQL cambian en cada PC: están en Local → el sitio → Database (por ejemplo, `10090` con `mysql-8.4.0+2` o `10222` con `mysql-8.0.35+4`); `mysql.exe` está en `%APPDATA%/Local/lightning-services/mysql-<versión>/bin/win64/bin/`. `DB_HOST` es `localhost` sin puerto: los scripts y las pruebas leen el puerto del `sites.json` de Local (`%APPDATA%/Local/sites.json`).

## Entorno en otra PC

All-in-One WP Migration solo lleva `app/public/` y la base: **no** lleva `.git`, `~/bin`, `~/Local Sites/angelitozzz/wp-tests/` ni `conf/nginx/`. Por eso:

1. **Base y subidas:** importar el sitio con All-in-One WP Migration en Local, y encender el sitio.
2. **Código, siempre por git**, porque la copia importada no trae `.git`:
    - **Tema:** `git clone` de `agencia-nerd/angelitozzz` en `wp-content/themes/angelitozzz`. Si ya había una copia, se aparta antes.
    - **Plugin:** `git clone` de `agencia-nerd/angelitozzz-cursos` en `wp-content/plugins/angelitozzz-cursos`.
    - En una PC que ya los tiene clonados, basta con `git pull` en los dos.
3. **Entorno**, desde el tema:

    ```bash
    node specs/pruebas/entorno/instalar.mjs             # revisa (no cambia nada)
    node specs/pruebas/entorno/instalar.mjs --instalar  # arma lo que falte
    ```

    El script lee de Local el usuario, la versión de PHP y de MySQL y el puerto, y arma:
    - `~/bin`: `php`, `php.bat`, `composer`, `composer.bat` y `composer.phar` con su SHA-256 verificado. Los `.bat` quedan con CRLF.
    - `wp-tests/php-cli.ini`.
    - La suite de WordPress en el tag del sitio.
    - El núcleo de pruebas.
    - La base `local_tests`.
    - La regla de Nginx de los PDF privados.
    - `vendor/` del plugin.

    Lo que reemplaza lo deja al lado como `.viejo-<fecha>`: nunca borra. Solo avisa si `~/bin` no está en el `PATH`, y de paso te da el comando para agregarlo. Si agregó la regla de Nginx, reinicia el sitio en Local y vuelve a correrlo para comprobar el 403.

    - **El sitio de Local tiene que estar en PHP 8.4.** Con 8.2, `composer install` del plugin falla, porque el lock pide `php ^8.4`.
    - **Si cambias la versión de PHP en Local** (el sitio → PHP):
        - Local regenera la config de Nginx y **borra la regla** de la carpeta privada.
        - Hay que volver a correr `instalar.mjs --instalar`, que también actualiza los lanzadores de `~/bin` a la versión nueva.
        - Después, reiniciar el sitio **otra vez** y comprobar el 403 con `instalar.mjs`.
        - Así quedó el 2026-11-26, al pasar de 8.2.29 a 8.4.28.
    - **Scripts propios de PHP en consola** (fuera de `datos-f5.php`): pásale el puerto de MySQL de Local, por ejemplo `php -d mysqli.default_port=<puerto de sites.json> script.php`. Si no, WordPress responde "Error establishing a database connection". `datos-f5.php` lo toma solo.

4. **Comprobar:** `composer test` y `composer lint` desde la carpeta del plugin.
5. **Revisor de specs:** `node ~/.claude/plugins/cache/carlitos-skills/carlitos-skills/<versión>/skills/design-import/scripts/check.mjs` desde el tema, con la `<versión>` **instalada** (`installPath` de `carlitos-skills` en `~/.claude/plugins/installed_plugins.json`; en la caché pueden quedar carpetas de versiones viejas que dan errores falsos) (necesita las skills de carlitos-skills instaladas).

**Lo que vive solo en la base o en `app/public/` (no viaja por git, sí con All-in-One):** por eso la exportación de All-in-One se hace **después** del último cambio en el admin.

- Plugin "Openpay Cards" 3.2.0 y sus llaves de sandbox (WooCommerce → Ajustes → Pagos → Openpay). El archivo `.wpress` lleva esas llaves: no se comparte. En un sitio nuevo, el plugin se instala y las llaves las carga el usuario (nunca en el repo ni en el chat).
- Ajustes de Woo: moneda USD con el símbolo a la izquierda, "próximamente" apagado, Carrito y Finalizar compra con shortcode (opción `angelitozzz_woo_paginas`), página de términos.
- Páginas `/terminos-y-condiciones/` y `/politicas-de-privacidad/` (texto de relleno) y la página de privacidad en Ajustes → Privacidad.
- Contenido de ACF (soluciones, Ajustes del sitio) y las páginas del tema.
- Datos de prueba: ninguno (borrados el 2026-11-27; ver `plan/checklist-cursos.md` → "Dónde vamos"). Para probar, `datos-f5.php crear` y `tienda`.

Si algo falla después de una importación (por ejemplo, el puerto de MySQL cambió), basta con volver a correr el script sin `--instalar`: dice qué está mal.

Las plantillas de `entorno/` (`php`, `php.bat`, `composer`, `composer.bat`, `php-cli.ini` y `nginx-angelitozzz-privado.conf`) las usa el script. No hace falta copiarlas a mano.
