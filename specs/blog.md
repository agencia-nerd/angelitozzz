# Página: Blog

- **Resumen:** Portada del blog: presenta los consejos de Bárbara y lista todos los artículos, del más reciente al más antiguo, con buscador, pastillas de categoría y filtro de edad. Junto al listado (al final en móvil) invita a leer las series en orden. El visitante busca un tema, elige una categoría o una edad, abre una serie o entra a un artículo.
- **Fuente:** `figma:blog` (hero) y propuesta de la fase D del blog nuevo (`specs/plan/blog-mapa.md`, 2026-12-03)
- **Plantilla:** `home.php`
- **Tipo:** listado
- **Contenido:** post
- **Secciones (en orden):** hero-blog, categorias, listado-del-blog
- **Skills usadas:** ninguna en el maquetado. Después: wp-acf (campos de la página), wp-query (listado, filtros de categoría, edad y búsqueda, paginación)
- **Grupo ACF:** Blog
- **Ubicación:** página de entradas (posts page)
- **Padre:** ninguno
- **SEO:**
  - H1: «Blog de sueño infantil» (título de la página Blog)
  - Tipo de página: `CollectionPage`
- **Notas de página:**
    - Reorganización aprobada por la clienta el 2026-12-02 ("Nueva organización del Blog.pdf"): 10 categorías por tema (una por artículo), la edad como filtro aparte, series y etiquetas de tema. Mapa de los 92 artículos en `specs/plan/blog-mapa.md`. Del diseño anterior se conserva el hero con buscador y pastillas; lo demás es propuesta (decisión del usuario, 2026-12-03).
    - `h1`: el título de la página Blog (el nombre que se le pone en Páginas, hoy "Blog"), en el hero; no es un campo. Los títulos de sección son `h2` y los de las tarjetas `h3`.
    - Título SEO y meta descripción: `specs/seo/palabras-clave.md`. Al cambiar el listado sin recargar, wp-query (1.2.5) actualiza también la canonical, la descripción y los datos para compartir.
    - Las entradas son las nativas de WordPress (`post`): título, extracto, fecha, autor e imagen destacada no son campos. El tiempo de lectura se calcula del contenido (palabras / 200, redondeado hacia arriba, mínimo 1), sin campo.
    - Las mismas piezas (hero + listado) arman los archivos: `category.php` (h1 = nombre de la categoría, su pastilla activa, bajada = su descripción), `tag.php` (h1 "Tema: <nombre>", sin pastilla activa) y `taxonomy-serie.php` (antetítulo "Serie · N artículos", h1 = nombre de la serie, sin fila de edad, la misma grilla de `blog-listado` con `numerado`: cada tarjeta lleva su número de orden de lectura, todas en una página). Ninguno necesita spec propio.
    - `/edad/<slug>/` no tiene plantilla: redirige con 301 a la página Blog con `?edades=<slug>` (el filtro), y la taxonomía `edad` sale del sitemap de Yoast (`inc/blog-taxonomias.php`).
    - El buscador general de WordPress (`/?s=palabra`) no tiene plantilla propia: redirige con 301 a la página Blog con `?q=` (`inc/busqueda.php`, decisión del usuario, 2026-11-25). Sin texto, va al Blog sin `q`.
    - Los datos de cada tarjeta salen de `angelitozzz_post_card_args()` (`inc/helpers/entradas.php`): la etiqueta de esquina es la categoría de la entrada y el resumen es el extracto limpio y corto (unas 22 palabras, sin "[…]"; punto 8 del PDF).
- **Al filtrar:** botón aplicar
- **Paginación:** números
- **Por página:** 12
- **Filtros en móvil:** igual
- **Estado:** aplicado

`Al filtrar`: las pastillas de categoría son enlaces (cada una abre el archivo de su categoría), las de edad son enlaces que agregan o quitan `?edades=` y la búsqueda se envía con el botón "Buscar": nada cambia sin una acción, y todo cambia sin recargar (wp-query). `Paginación` y `Por página` valen para el Blog y para los archivos de categoría y etiqueta (grilla de 3 columnas, 4 filas); la serie no pagina.

**Filtros**

| Filtro      | Tipo      | Fuente                                     | Varios | Conteo   | Vista                                                                                                   |
| ----------- | --------- | ------------------------------------------ | ------ | -------- | ------------------------------------------------------------------------------------------------------- |
| `categoria` | taxonomía | `category`                                 | no     | ninguno  | pastillas (enlaces al archivo de cada categoría; "Todos" lleva a la página Blog), en el orden de `blog_categorias_orden` |
| `edades`    | taxonomía | `edad`                                     | no     | dinámico | fila "Edad" de pastillas chicas con el conteo; "Todas" quita el filtro; se combina con categoría y búsqueda |
| `q`         | búsqueda  | título y contenido (búsqueda de WordPress) | —      | —        | campo con lupa y botón "Buscar"                                                                         |

## Sección: hero-blog

- **Origen:** `figma:blog` nodo 3751:4324 (`specs/figma/lectura/blog/hero-blog.ref.txt`); la fila de edad es propuesta (2026-12-03)
- **Destino:** `template-parts/components/hero-blog.php`, `home.php`, `category.php`, `tag.php`, `taxonomy-serie.php`
- **Grupo:** `blog_hero`
- **Skill:** ninguna
- **Comportamiento:** Fondo `--color-fondo-rosa`, contenido centrado en `--container-sitio`, `py-24` (96) y `gap-4` (16). Antetítulo `--text-eyebrow` en `--color-marca-suave`; `h1` en `--text-display` y `--color-marca`; bajada `--text-cuerpo-xl` en `--color-marca`, centrada. Buscador, pastillas y edad son un solo `<form method="get" role="search" data-query="filtros">` con `action` = URL de la página Blog: `<label>` "Buscar en el blog" (`sr-only`) unido al `<input type="search" name="q">` con el placeholder fijo "Busca un tema: siestas, regresión, horarios…", la lupa (`hero-buscador-icono.svg`, `alt=""`, `aria-hidden`) y un `<button type="submit">` "Buscar" frambuesa (`--color-acento`, texto `--color-blanco`, `--text-rotulo-s`, `rounded-full`, `px-5 py-2.5`). La caja del buscador: fondo `--color-blanco`, borde `--color-neutro`, `rounded-full`, `pl-5.5 pr-2 py-2`, `gap-3`, ancho `w-full max-w-[620px]`. Bajo el buscador (`pt-3`), un `<nav aria-label="Categorías del blog">` con enlaces-pastilla (`--text-rotulo-s`, `rounded-full`, `px-4.5 py-2`, `gap-2.5`): "Todos" (texto fijo) lleva a la página Blog y cada categoría a su archivo (`get_category_link`). Las categorías salen en el orden de `blog_categorias_orden` (sección categorias); las que tienen entradas y no están en esa lista van al final, en orden alfabético. Todas las categorías con entradas tienen pastilla (también la categoría por defecto). La pastilla de la página actual va con fondo `--color-marca`, texto `--color-fondo` y `aria-current="page"` ("Todos" en el Blog, la categoría en su archivo; ninguna en etiqueta y serie); las demás fondo `--color-blanco` y texto `--color-marca`. Debajo (`pt-2`), la fila de edad: un `<nav aria-label="Filtrar por edad">` con el rótulo "Edad:" (`--text-rotulo-s`, `--color-marca-suave`) y pastillas chicas (`--text-caption`, `rounded-full`, `px-3.5 py-1.5`, borde `--color-marca` al 30 %): "Todas" (quita `edades`) y una por término de `edad` con su conteo dinámico entre paréntesis (las que darían 0 resultados no se imprimen, salvo la activa); la activa va con fondo `--color-marca-suave`, texto `--color-blanco` y `aria-current="true"`. Cada pastilla de edad es un enlace de `angelitozzz_query_toggle_url('edades', <slug>)` y conserva la categoría o el término del archivo y la búsqueda. No se imprime en la serie (no tiene sentido filtrar 3 a 6 partes). Pastillas y edad cambian sin recargar: wp-query trae la página y reemplaza la cabecera, los filtros y los resultados; la dirección cambia y "atrás" funciona. Antetítulo, `h1` y bajada van en una zona `data-query="cabecera"`. Con `q` en la URL, el input muestra el texto buscado. Es componente porque lo usan `home.php`, `category.php`, `tag.php` y `taxonomy-serie.php`: recibe `antetitulo`, `titulo`, `bajada`, `activa` (slug de la categoría actual o vacío) y `edad` (bool, por defecto true: imprime la fila de edad); el placeholder, "Buscar", "Todos", "Edad:" y "Todas" son textos fijos del componente (traducibles con el text domain). En `home.php` el `titulo` es el título de la página Blog; en los archivos el `titulo` es el nombre del término (en etiqueta, "Tema: <nombre>"), la `bajada` su descripción (o la del Blog si está vacía) y el resto se lee de los campos de la página Blog. Decoración (SVG, `alt=""`, `aria-hidden`, posición absoluta sin tapar el contenido): estrella blanca grande arriba a la izquierda (`hero-estrella-grande.svg`, 60 × 61) y destello dorado abajo a la derecha (`hero-destello.svg`, 21 × 21 dentro de una caja de 40). Valores sueltos: sombra del buscador `shadow-[0_6px_20px_0_rgba(36,69,74,0.08)]`, ancho del buscador `max-w-[620px]`. Móvil (sin frame): `px-4 py-16`; el buscador ocupa todo el ancho con el botón dentro; pastillas y edad quedan cada una en una fila con desplazamiento horizontal (`overflow-x-auto`, sin salto de línea) y desde `md` se centran y saltan de línea si no caben; la estrella grande se reduce a la mitad y el destello se oculta bajo `md`. Antetítulo y bajada son opcionales: si el campo está vacío la plantilla no imprime esa línea.
- **Estado:** aplicado
- **ACF:** conectado
- **Query:** conectado

**Campos ACF**

| Campo                            | Tipo     | Descripción                                                                                                            | Valor actual                                                      | Requerido |
| -------------------------------- | -------- | ---------------------------------------------------------------------------------------------------------------------- | ----------------------------------------------------------------- | --------- |
| `blog_hero_antetitulo`           | text     | Texto chico sobre el título del blog.                                                      | Recursos gratuitos                                                | no        |
| `blog_hero_bajada`               | textarea | Frase bajo el título. También se usa en el archivo de una categoría, etiqueta o serie sin descripción.      | Consejos de Bárbara para que tu bebé duerma mejor, en cada etapa. | no        |

**Criterios de aceptación**

- [x] Cumple los criterios comunes de `_shared.md`
- [x] Buscador, pastillas y edad están en un `<form method="get" role="search" data-query="filtros">`; el campo es `name="q"` con su `<label>` (`sr-only`) y no se usa `wp-form` ni `WP_Query`
- [x] Las pastillas son `<a href>` dentro de `<nav aria-label="Categorías del blog">`, en el orden de `blog_categorias_orden`; la actual lleva `aria-current="page"` y el estilo activo; "Fundamentos del sueño" (la categoría por defecto) también tiene pastilla
- [x] La fila de edad filtra sin recargar, conserva la categoría y la búsqueda, y "Todas" quita el filtro
- [x] En móvil (375 px) el buscador ocupa el ancho sin desbordar y las pastillas se desplazan en horizontal sin crear scroll en la página

## Sección: categorias

- **Origen:** propuesta (2026-12-03): el orden de las categorías del PDF ("primero entender, luego resolver")
- **Destino:** `template-parts/components/hero-blog.php`, `inc/blog-taxonomias.php`
- **Grupo:** `blog_categorias`
- **Skill:** ninguna
- **Comportamiento:** No es una sección visible: es el orden de las pastillas de categoría del hero, que la clienta cambia desde la página Blog. `hero-blog` lee `get_field('blog_categorias', <página Blog>)['orden']` y ordena las pastillas por esa lista; una categoría repetida se muestra una vez; las que no están van al final, en orden alfabético. Si la lista queda vacía, todas van en orden alfabético.
- **Estado:** aplicado
- **ACF:** conectado
- **Query:** conectado

**Campos ACF**

| Campo                             | Tipo     | Descripción                                                                                                                                                  | Valor actual            | Requerido |
| --------------------------------- | -------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------ | ----------------------- | --------- |
| `blog_categorias_orden`           | repeater | Orden de las pastillas de categoría bajo el buscador del blog. Las categorías que no estén en la lista se muestran al final, en orden alfabético.              | Fundamentos del sueño   | no        |
| `blog_categorias_orden.categoria` | taxonomy | Categoría de entradas. Taxonomía: category                                                                                                                    | Fundamentos del sueño   | sí        |

**Criterios de aceptación**

- [x] Cumple los criterios comunes de `_shared.md`
- [x] Cambiar el orden de las filas en la página Blog cambia el orden de las pastillas en el blog y en los archivos

## Sección: listado-del-blog

- **Origen:** propuesta (2026-12-03), con la tarjeta del diseño (`post-card`)
- **Destino:** `template-parts/components/blog-listado.php`, `template-parts/components/series-lista.php`, `template-parts/components/temas-lista.php`, `home.php`, `category.php`, `tag.php`, `taxonomy-serie.php`
- **Grupo:** ninguno
- **Skill:** ninguna
- **Comportamiento:** La consulta principal (wp-query: 12 por página, del más reciente al más antiguo). Fondo `--color-fondo`, `pt-14 pb-26` (`pt-10 pb-16` en móvil), contenedor de `max-w-[1364px]` como el header (decisión del usuario, 2026-12-03). Desde `lg` es una grilla de dos columnas: a la izquierda el listado y a la derecha (300 px, `gap-x-10`) la columna de series. El listado: el total visible ("92 artículos", `--text-rotulo-s`, `--color-marca-suave`) en la zona `data-query="total"`, que también avisa a los lectores de pantalla (`aria-live="polite"`) al filtrar; la grilla de `post-card` (`gap-7.5`; 1 columna, 2 desde `md`, 3 desde `xl`, así en escritorio quedan 3 tarjetas junto a la columna y en `lg` 2) en la zona `data-query="resultados"`; y la paginación por números en `data-query="paginacion"`. La columna de series (`series-lista`) está en todas las páginas del listado (Blog, categoría, etiqueta, serie, búsqueda, edad y página 2 en adelante), en su propia zona `data-query="series"`: al filtrar sin recargar wp-query la reemplaza, así la serie marcada no queda vieja (bug del 2026-12-03: desde una serie, "Todos" dejaba marcada la serie anterior). No es fija (`sticky` quitado a pedido del usuario). Debajo de `lg` va al final, después de la paginación (es el orden del HTML; desde `lg` se ubica en la columna derecha con `col-start-2 row-start-1 row-span-4`). `series-lista`: `h2` "Series para leer en orden" (`--text-h5`, `--color-marca`) y la bajada "Artículos que se entienden mejor juntos, de la primera parte a la última." (`--text-caption`, `--color-tinta-suave`), textos fijos; debajo (`mt-4`, `gap-3`; 2 columnas en `md`, 1 en el resto) una tarjeta compacta por serie con entradas, de la más larga a la más corta y después por nombre; se ven las 3 primeras y, al final de la lista, el botón "Ver N series más" (`--text-rotulo-s`, `--color-marca-suave`, con flecha) muestra 3 más en cada clic (o las que queden); cuando están todas pasa a "Ver menos" y vuelve a 3 (pedido del usuario, 2026-12-03). Mejora progresiva con el módulo existente `src/js/modules/ver-mas.js` (modo de a N: `data-ver-mas-lote`, `data-ver-mas-item`): sin JS se ven todas y el botón no aparece. La serie actual siempre queda a la vista (se arranca mostrando hasta su lote). Cada tarjeta: enlace a `/serie/<slug>/` con `data-query-ignorar`, borde `--color-neutro`, fondo `--color-blanco`, `--radius-media`, `p-4`, "N artículos" (`--text-caption`, `--color-marca-suave`), el nombre (`--text-rotulo`, `--color-marca`) y la descripción del término en 2 líneas (`--text-caption`, `line-clamp-2`); al pasar el mouse el borde pasa a `--color-marca`. En la página de una serie, su tarjeta va marcada con fondo `#fff4f4` (valor suelto elegido por el usuario) y borde `--color-fondo-rosa`, "· Estás aquí" y `aria-current="page"`. Los datos salen de `get_terms()` de `serie` (lista secundaria, no toca la consulta principal). Debajo de las series, en la misma columna (`mt-8`), `temas-lista` (pedido del usuario, 2026-12-03): `<nav>` con `h2` "Temas" (`--text-h5`, `--color-marca`) y las etiquetas (`post_tag`) con entradas como pastillas en `flex-wrap` (`gap-2`, `rounded-full`, `px-3.5 py-1.5`, `--text-caption`, borde `--color-neutro`, fondo `--color-blanco`), con el conteo "(19)" en `opacity-70`, ordenadas por cantidad de artículos y después por nombre; cada una enlaza a `/tag/<slug>/` y navega sin recargar (wp-query, como las pastillas de categoría). En la página de un tema, el suyo va con fondo `#fff4f4`, borde `--color-fondo-rosa` y `aria-current="page"`. Sin resultados: "No encontramos artículos con esa búsqueda." (con filtros) o "Todavía no hay artículos aquí." y el enlace "Ver todos los artículos" a la página Blog. Una entrada sin imagen destacada muestra en la tarjeta el fondo de la marca (`--color-fondo-rosa` con la estrella del hero), sin imagen rota.
- **Estado:** aplicado
- **ACF:** conectado
- **Query:** conectado

**Campos ACF**

| Campo | Tipo | Descripción | Valor actual | Requerido |
| ----- | ---- | ----------- | ------------ | --------- |

**Criterios de aceptación**

- [x] Cumple los criterios comunes de `_shared.md`
- [x] El total cambia al filtrar y se anuncia a lectores de pantalla
- [x] Las 3 entradas sin imagen destacada se ven con el fondo de la marca
- [x] Página 2 en adelante, categoría, etiqueta y búsqueda paginan de 12 en 12
- [x] En escritorio (1440 px) hay 3 tarjetas por fila y la columna de series a la derecha; en 1100 px, 2 y la columna; en tablet vertical y móvil las series van después de la paginación
- [x] Cada tarjeta de serie abre su serie; en la página de una serie, la suya está marcada, y al ir a "Todos" sin recargar deja de estarlo
- [x] Debajo de las series se ven los temas en pastillas; un tema lleva a su página sin recargar y queda marcado
- [x] Se ven 3 series; el botón al final muestra 3 más en cada clic y "Ver menos" vuelve a 3
- [x] Mientras el listado carga sin recargar, resultados y series se atenúan (`data-query-cargando`, `src/css/input.css`)
