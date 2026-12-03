# Angelitozzz — tema WordPress

Stack: WordPress (Local WP) + Vite + Tailwind + pnpm.

## Flujo de trabajo
- Las ramas, los commits y los PR los hago yo. No hagas commit ni push: al terminar cada tarea, dame la rama y el mensaje de commit listos.
- En las tareas grandes, primero el plan y espera mi aprobación antes de cambiar nada.

## Paquetes (pnpm)
- Usa solo `pnpm`. Nunca `npm`, `yarn` ni `npx`; para ejecutar un paquete usa `pnpm dlx`.
- No bajes `minimumReleaseAge` en `pnpm-workspace.yaml`.
- No apruebes `allowBuilds` sin revisar antes el paquete y avisarme.

## PHP
- Empieza el nombre de toda función, hook y constante con el prefijo `angelitozzz_`. El text domain es `angelitozzz`.
- En `functions.php` solo escribe `require_once` de archivos de `inc/`.
- Pon el código nuevo en un archivo nuevo de `inc/`, y agrégalo a `functions.php`.
- Empieza todo archivo de `inc/` con `defined('ABSPATH') || exit;`.
- Escapa toda salida con `esc_html`, `esc_url` o `esc_attr`.
- No crees `acf.php`, `acf-json/` ni field groups por iniciativa propia. Cómo se crean (admin, ACF JSON o código) lo define el pedido o la skill que lo haga; si no está definido, pregúntame.

## Páginas
- La portada es `front-page.php`: WordPress la usa sola para la página "Inicio" (fijada en Ajustes → Lectura). No tiene `Template Name` ni se elige en el admin. El tema crea "Inicio" al activarse (`inc/crear-inicio.php`).
- Crea cada otra página con diseño propio como `pages/template-<nombre>.php`, con `Template Name:` en la cabecera.
- Llama una sola vez a `get_header()` y a `get_footer()` en cada plantilla, y pon el contenido dentro de `<main id="main-content">`.
- Pon cada sección de una sola página en `template-parts/pages/<página>/<sección>.php` (la portada usa `home/`).
- Pon las piezas que se repiten en 2 o más páginas, o los bloques chicos (card, botón), en `template-parts/components/<nombre>.php`. Si una sección de página pasa a usarse en una segunda, muévela a `components/`.
- Incluye cada pieza con `get_template_part('template-parts/...', null, $args)` y lee `$args` dentro, escapando la salida. Los forms y modals tienen sus propias carpetas (`forms/`, `modals/`).

## Tailwind
- No agregues `@source`: Tailwind detecta las clases solo. Agrégalo únicamente si una ruta no se detecta.

## Comandos
- `pnpm dev`: inicia Vite con HMR (crea `hot` y lo borra al detenerse).
- `pnpm build`: genera `dist/` y `manifest.json`.

## Deploy
- No commitees `dist/` (está en `.gitignore`).
- Para publicar, detén el dev server, corre `pnpm build` y sube el tema completo (con `dist/`). No hagas listas de archivos sueltos para subir.
- No subas al servidor `hot`, `node_modules/`, `src/`, `specs/` ni archivos de config (`package.json`, `pnpm-*`, `vite.config.ts`, `CLAUDE.md`).

<!-- wp-helper:start -->
## Helpers (wp-helper 1.3.1)
- Los helpers viven en `inc/helpers/` y se cargan con `require_once` desde `functions.php`. No edites los archivos del motor: se actualizan desde la skill wp-helper.
- Un helper propio de este proyecto va en `inc/helpers/<nombre>.php` con el prefijo `angelitozzz_`, y también se carga desde `functions.php`.
- Toda imagen de un campo ACF pasa por `angelitozzz_image($campo, [...])` (devuelve el `<img>` o `''`) o por `angelitozzz_image_data($campo)` (`url`, `alt`, `width`, `height` o `null`). No uses `$campo['url']` ni `wp_get_attachment_image_url()` directo en las vistas. Usa `'loading' => 'eager'` en la imagen principal de la página. Si el cliente no escribe el alt, pasa `'alt_fallback'` con el título de la sección (o el de su tarjeta); `'alt' => ''` solo para imágenes decorativas.
- Un texto con partes de otro color, y todo campo textarea, se imprime con `angelitozzz_highlight($texto)`; ya sale escapado y respeta los saltos de línea. Los marcadores y sus clases están en `inc/helpers/text-styles.php`: para sumar un estilo corre `install.mjs --add-style` de la skill wp-helper, no lo edites a mano.
- Todo enlace de un campo ACF (Link o URL) pasa por `angelitozzz_link($campo, [...])` (el `<a>` completo) o por `<a<?= angelitozzz_link_attrs($campo, [...]) ?>>` cuando el diseño lleva íconos u otros hijos. No escribas `target="_blank"`, `rel` ni `$campo['url']` a mano: el helper pone `rel`, descarta enlaces vacíos o inseguros y avisa de la pestaña nueva (clase `sr-only`).
<!-- wp-helper:end -->

<!-- design-import:start -->
## Specs de diseño (design-import 1.19.0)
- Los specs viven en `specs/` (`_index.md`, `_shared.md` y un archivo por página). Son documentación del tema: no se suben al servidor.
- Aplica solo las páginas con estado `aprobado` en `specs/_index.md` y deja el estado en `aplicado` al terminar.
- Cada página es un grupo de campos ACF (`Grupo ACF` y `Ubicación` en su spec) y cada sección es un campo `group` (`home_hero`). Blog, catálogo y WooCommerce se describen en la tabla "Contenido dinámico" de `_shared.md`: no escribas consultas, filtros ni lógica de Woo hasta ese paso.
- Lo que se repite en todo el sitio (contacto, redes, textos del pie) está en `specs/opciones.md` y va en una página de opciones de ACF; el logo y el ícono son de Personalizar y los menús son menús de WordPress.
- Los campos ACF se nombran `<página>_<sección>_<campo>` en snake_case y en español. No pongas límites de caracteres ni de tamaño de imagen. La descripción no recomienda cantidad de caracteres; una imagen solo dice "Recomendado: hasta 2000 px en el lado más largo, horizontal." (o vertical, o cuadrada), sin medidas fijas.
- El texto del diseño queda fijo en la plantilla y su campo está en el spec ("valor actual"): al pasarlo a ACF se reemplaza uno a uno.
- **El spec se corrige junto con el código.** Si una corrección o un cambio toca algo que el spec describe (campos y su tipo, "valor actual", `Destino` de una sección, componentes de `_shared.md` y sus argumentos, `Comportamiento`, tokens), actualiza el spec en el mismo paso; si es un campo, primero el spec y después se genera el JSON. Un ajuste visual o interno que el spec no describe no lo toca. Al terminar, di qué líneas del spec cambiaron. `check.mjs` de design-import avisa si un componente no coincide con `_shared.md`.
<!-- design-import:end -->

<!-- wp-form:start -->
## Formularios (wp-form 1.7.0)
- Cada form son dos archivos: la definición `inc/forms/<id>.php` y la vista `template-parts/forms/<id>.php`. Muéstralo con `get_template_part('template-parts/forms/<id>')`.
- No edites el motor (`inc/forms.php`, `inc/forms-entries.php`, `src/js/modules/form.js`): se actualiza desde la skill wp-form.
- Define los campos, las reglas y los mensajes solo en la definición.
- No escribas a mano `name`, `id`, `required`, `maxlength` ni `aria-*` en los campos: los imprimen los helpers `angelitozzz_*`.
- Instala Zod con `pnpm add zod@latest`.
- El límite de envíos usa la IP real de la visitante detrás de Cloudflare o de un proxy del hosting (IP privadas): no hace falta filtro. Un proxy propio con IP públicas se agrega con el filtro `angelitozzz_form_trusted_proxies` en `inc/forms/<id>.php`. Los rangos de Cloudflare están escritos en `inc/forms.php` y se revisan al actualizar la skill.
<!-- wp-form:end -->

<!-- wp-modal:start -->
## Modales (wp-modal 1.0.3)
- Cada modal es una vista en `template-parts/modals/<id>.php` que se muestra con `get_template_part('template-parts/modals/<id>')`. Ábrelo con `angelitozzz_modal_start($id, [...])` y ciérralo con `angelitozzz_modal_end()`; el contenido entre las dos llamadas es libre.
- El diseño sale de Figma: `width` exacto, `mobile` según el frame móvil y las clases por parte (`class`, `header_class`, `title_class`, `close_class`, `body_class`). Lo que se repite en varios modales va una vez como variable `--modal-*` en el CSS del proyecto.
- Pon siempre `title` (es el nombre accesible; `title_hidden => true` si no debe verse). Abre con `<button>` o `<a href>` que lleve `<?php angelitozzz_modal_trigger_attrs($id); ?>`. Nunca agregues `open` al `<dialog>`.
- No edites el motor (`inc/modals.php`, `src/js/modules/modal.js`, `src/css/modal.css`): se actualiza desde la skill wp-modal.
- No abras un modal al cargar la página salvo que el proyecto lo pida (opción `auto`). Un form dentro de un modal usa wp-form o el que el proyecto haya elegido.
<!-- wp-modal:end -->

<!-- wp-acf:start -->
## ACF administrable (wp-acf 1.13.0)
- Los campos, tipos de contenido, taxonomías y páginas de opciones viven en `acf-json/` y los genera `wp-acf` desde los specs (`generate.mjs`); no los edites a mano. Si algo se cambia desde el admin de ACF, el JSON queda distinto y se avisa como conflicto al regenerar.
- `inc/acf/runner.php` es el motor: no lo edites (se actualiza desde la skill). Sincroniza el JSON con la base, crea las páginas, carga el contenido inicial, los menús y el logo, al activar el tema y desde Herramientas > Cargar contenido inicial. Nunca pisa lo que ya se cargó.
- Los datos del proyecto son `inc/acf/paginas.php` (lo genera la skill), `inc/acf/sitio.php` (menús y logo) y `inc/acf/seed/<página>.php` (el texto, las imágenes y los enlaces que salieron de cada plantilla).
- Una plantilla conectada lee su grupo con `get_field('<página>_<sección>')` y los helpers de `wp-helper`; no deja el texto fijo ni textos de respaldo en el código. Un textarea es un solo campo aunque tenga varias líneas (el cliente pasa de línea con Enter) y se imprime con el helper de texto de `wp-helper`, que muestra los saltos y los colores; nunca un campo por línea. Las opciones del sitio se leen con `get_field('opciones_<área>', 'option')`.
- El puntero del mouse, la precarga y las animaciones no son campos: se quedan como JS.
- La lógica de los listados (consultas, filtros, buscador, paginación) es de `wp-query`, y WooCommerce de otra skill.
<!-- wp-acf:end -->
- **Solo se carga contenido nuevo** (`inc/acf/sin-carga-inicial.php`): activar el tema no crea contenido, y Herramientas > Cargar contenido nuevo carga solo lo que nunca se cargó. Lo ya cargado no vuelve aunque se borre. No corras `angelitozzz_acf_run()` ni agregues contenido nuevo a `inc/acf/carga-hecha.php`. Los menús y el logo se manejan desde el admin.

<!-- wp-query:start -->
## Listados y filtros (wp-query 1.2.5)
- `inc/query/motor.php` y `src/js/modules/query.js` son el motor: no los edites (se actualizan desde la skill). El JS cambia los resultados sin recargar reemplazando solo las zonas `data-query`; sin JS, el listado funciona igual recargando.
- El motor PHP trabaja sobre la consulta principal de cada listado con `pre_get_posts`: nunca `query_posts` ni un `new WP_Query` que la reemplace en un archivo.
- Cada listado se define en `inc/query/<contenido>.php`, generado por `wp-query` (`generate.mjs`) desde la tabla "Filtros" de su spec: no lo edites a mano; cambia el spec y vuelve a generar.
- La vista pinta los datos de `angelitozzz_query_filters()`, `angelitozzz_query_active()`, `angelitozzz_query_total()` y `angelitozzz_query_pagination()` con el HTML del diseño. Las zonas que cambian al filtrar llevan `data-query="filtros|resultados|paginacion|total"`.
- Los filtros son un `<form method="get">` normal: el `name` de cada control es el del spec (`categoria[]`, `precio_min`, `q`, `orden`).
- Relacionados: `angelitozzz_query_related()` devuelve un `WP_Query`; después del loop va `wp_reset_postdata()`.
- En una tienda de WooCommerce (definición con `woo`) el motor se engancha a la consulta que WooCommerce ya armó (precio contra su tabla de búsqueda y orden con sus funciones) y los conteos solo ven lo visible del catálogo; la plantilla de la tienda conserva los `do_action()` de WooCommerce.
- Las páginas filtradas salen con `noindex` y su canonical apunta al listado sin filtros.
- Filtrar sin recargar pide la URL del listado con el parámetro reservado `_wpq=1` (y el encabezado `X-WP-Query: 1`): así una caché de páginas nunca mezcla el JSON con el HTML. Solo `_wpq` dispara el JSON: la URL normal del listado responde HTML siempre, aunque traiga el encabezado. `_wpq` no es un filtro ni se usa en enlaces, formularios ni URLs propias; la respuesta parcial sale con `no-store` y `noindex`. Después de actualizar el motor: `pnpm build`, publicar y vaciar la caché. Prueba con curl en `wp-query/references/vista.md` ("Page caches").
<!-- wp-query:end -->

<!-- wp-accordion:start -->
## Acordeones (wp-accordion 1.1.0)
- Cada acordeón es una vista en `template-parts/accordions/<id>.php` que se muestra con `get_template_part('template-parts/accordions/<id>')`. Ábrelo con `angelitozzz_accordion_start($id, [...])`, un `angelitozzz_accordion_item_start($titulo)` / `_item_end()` por ítem y `angelitozzz_accordion_end()`; el contenido de cada ítem es libre. Con una lista (p. ej. un repeater de ACF) usa `angelitozzz_accordion($id, $items)`.
- El diseño sale de Figma: clases por parte (`class`, `item_class`, `summary_class`, `title_class`, `icon_class`, `panel_class`), `icon` e `icon_position`. Lo que se repite en varios acordeones va una vez como variable `--accordion-*` en el CSS del proyecto.
- Es un `<details>` nativo: no pongas enlaces ni botones dentro del título, no ocultes el panel con `display: none` ni armes uno con `div` y `aria-expanded`. Para enlazar un ítem, dale `id` y usa `<a href="#id">`.
- No edites el motor (`inc/accordions.php`, `src/js/modules/accordion.js`, `src/css/accordion.css`): se actualiza desde la skill wp-accordion.
<!-- wp-accordion:end -->
## Cursos (plugin angelitozzz-cursos)
- Los cursos son a medida, sin Tutor LMS. El plan, las decisiones y el avance están en `specs/plan/checklist-cursos.md`: empieza por su sección "Dónde vamos" (qué está hecho y qué sigue) y actualízala al cerrar cada fase.
- La lógica de negocio va en el plugin propio `angelitozzz-cursos` (`wp-content/plugins/angelitozzz-cursos/`, fuera del repo del tema, con su propio repo en GitHub, `agencia-nerd/angelitozzz-cursos`): tipos `curso` y `leccion`, inscripciones, avance, vencimiento, acceso, descargas protegidas, puente con WooCommerce, cuentas, roles y la API REST `angelitozzz/v1` del constructor. El tema solo pinta: plantillas, componentes, CSS y JS.
- El tema lee el plugin solo por sus funciones públicas `angelitozzz_cursos_*`. Nunca consulta sus tablas ni repite su lógica.
- El cobro es de WooCommerce + Openpay (plugin oficial "Openpay Cards"; antes Niubiz). El plugin no toca la tarjeta: solo inscribe cuando el pedido está pagado y quita el acceso si se reembolsa o se cancela.
- Seguridad en todo código a medida:
  - Sanea lo que entra y escapa lo que sale. SQL solo con `$wpdb->prepare`.
  - Nonce y capacidad en cada formulario, AJAX o REST (`permission_callback`).
  - Comprueba que cada lección, descarga o inscripción sea de la usuaria.
  - Límite de intentos en el login y mensajes que no revelan si un correo existe.
  - Las reglas de contraseña se validan en el servidor.
  - En las subidas, verifica el tipo real y el tamaño.
  - No guardes claves en el repo.
- El plugin usa el prefijo `angelitozzz_` (funciones, hooks, opciones, tablas) y el text domain `angelitozzz-cursos`. Versiona su esquema con migraciones y borra lo suyo en `uninstall.php`. Pasa `php -l`, PHPCS (WordPress Coding Standards) y PHPUnit.
- Solo plugins oficiales y con actualizaciones. No uses plugins de GPLVault para pagos, cuentas ni seguridad.

<!-- wp-woocommerce:start -->
## WooCommerce (1.1.0)
- `inc/woocommerce/base.php` (y `fragments.php` si hay mini-carrito clásico) declara el soporte de WooCommerce: no lo edites, se actualiza desde la skill `wp-woocommerce`. Pedidos, pagos, envíos y campos de negocio van en un plugin, nunca en el tema.
- Las plantillas de `woocommerce/` conservan **todos** los `do_action()` y `apply_filters()` de la plantilla original de WooCommerce: solo cambia el marcado alrededor. Cada una lleva el `@version` de la original (se copia después de comparar el código, nunca se edita solo para quitar el aviso de WooCommerce → Estado).
- La base quita lo que WooCommerce imprime por defecto en esos ganchos (título, precio, botón, imagen…): la plantilla del tema imprime cada pieza una sola vez, donde el diseño la pone. Si algo no aparece, falta su llamada en la plantilla; para recuperar uno por defecto, usa el filtro `angelitozzz_woo_default_callbacks`.
- La tabla "WooCommerce" de `specs/_shared.md` dice si carrito, checkout, mini-carrito y cuenta son `clásico` (plantilla PHP) o `bloques` (sin plantilla: solo CSS en `src/css/woocommerce.css`, sin `@layer` y acotado al bloque).
- Si el plugin de WooCommerce se actualiza, mira WooCommerce → Estado → plantillas desactualizadas y pide `check.mjs` de `wp-woocommerce`.
<!-- wp-woocommerce:end -->

<!-- wp-seo:start -->
## SEO (wp-seo 1.0.0)
- `inc/seo/{motor,schema,pieza,descripcion,admin}.php` son el motor: no los edites (se actualizan desde la skill). `inc/seo/config.php` lo genera `wp-seo` (`generate.mjs`) desde la línea **SEO** de cada spec, la sección **SEO** de `specs/_shared.md`, `acf-json/` y las filas aprobadas de `specs/seo/palabras-clave.md`: cambia eso y vuelve a generar.
- El schema se suma al de Yoast (o Rank Math), nunca lo reemplaza: tipo de negocio y datos de las opciones del sitio, tipo de cada página y su entidad (`Person` para personas: `Physician` es un consultorio). FAQPage solo con preguntas y respuestas visibles en esa página.
- Los ajustes de Yoast y las frases clave se aplican en Herramientas › SEO del tema: muestra el cambio antes y no pisa lo editado a mano.
- Cada plantilla tiene un solo `h1` que nombra el tema de la página; si el diseño pone una frase, un texto ya visible pasa a ser el `h1` sin cambiar el diseño. Las fotos de personas llevan `alt` "Foto de {nombre}".
- Antes de entregar o cerrar una fase: `audit.mjs <url>` (local y producción).
<!-- wp-seo:end -->
