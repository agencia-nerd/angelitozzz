# Página: Solución (landing)

- **Resumen:** Landing de venta de una solución de sueño (tipo de contenido `solucion`): presenta el curso o servicio, resuelve dudas y lleva a comprarlo, regalarlo o canjear un código. Una sola plantilla sirve a las 4 soluciones (Angelita Pro, A Dormir Por Fin, Horarios Ideales, Recién Nacidos Go); cada una arma su página con los bloques de la biblioteca de layouts.
- **Fuente:** `figma:curso-a-dormir-por-fin`
- **Plantilla:** `single-solucion.php`
- **Tipo:** detalle
- **Contenido:** solucion
- **Secciones (en orden):** hero, tarjeta, compra, secciones, relacionados, modal-selecciona-edad, modal-etapa, drawer-carrito
- **Skills usadas:** wp-helper (imágenes, enlaces y textos), wp-accordion (preguntas frecuentes), wp-modal (selector de edad, etapa y drawer del carrito). Después: wp-acf (campos y contenido inicial), wp-woocommerce (precio, carrito y drawer), lógica propia en el plugin `angelitozzz-cursos` (curso, acceso, inscripción) e `inc/woocommerce/` (carrito, etapas, descuento)
- **Grupo ACF:** Solución (landing)
- **Ubicación:** tipo de contenido = solucion
- **Padre:** ninguno
- **SEO:**
  - H1: el titular del hero (`solucion_hero_titular`)
  - Tipo de página: `WebPage`
  - Entidad: `Service` (serviceType = `Sueño infantil`)
  - Descripción: `solucion_hero_descripcion`
- **URL:** /soluciones-de-sueno/<slug>/
- **Notas de página:**
    - Fuentes: las 4 landings de Figma (`specs/figma/enlaces/curso-angelita-pro.md`, `curso-a-dormir-por-fin.md`, `curso-horarios-ideales.md`, `curso-recien-nacidos-go.md`). `Fuente` nombra la más completa; cada sección dice de qué landing sale su `Origen`.
    - Para todo los cursos, al momento de guardar en el carrito sale este tipo drawer: https://www.figma.com/design/FumWuCPT1PPDg5vBTYoufA/Benchmark-Angelitozzz?node-id=3752-5054&t=C9Q9IWqYULHocJi2-4
    - En este curso conlleva mas cursos por dentro, por ejemplo, en este caso se rige segun las edades del bebe y cada uno tiene un precio
    - al momento de comprar ahora sale este modal : https://www.figma.com/design/FumWuCPT1PPDg5vBTYoufA/Benchmark-Angelitozzz?node-id=3653-2355&t=C9Q9IWqYULHocJi2-4
    - En el apartado de etapas el boton que dice mas informacion tambien sale un modal : https://www.figma.com/design/FumWuCPT1PPDg5vBTYoufA/Benchmark-Angelitozzz?node-id=3752-5964&t=C9Q9IWqYULHocJi2-4
    - En ese figma del modal de etapas sale un video de preview, con los precios de cada uno.
    - (Las cuatro notas anteriores son de Horarios Ideales; la del drawer, de A Dormir Por Fin.)
    - URL: `/soluciones-de-sueno/<slug>/` (archivo `/soluciones-de-sueno/`, ver `soluciones-de-sueno.md`). `h1`: el título del hero. Título SEO y meta descripción: `specs/seo/palabras-clave.md`; una solución nueva sin ellos usa su nombre y la descripción del hero.
    - Estructura: el hero, la tarjeta y la compra son fijos de cada solución; el cuerpo es el contenido flexible `solucion_secciones_bloques` (la clienta agrega, quita y ordena bloques); los relacionados van siempre al final y son automáticos. Ver la tabla "Orden de cada landing" al final.
    - Precio: en Curso único y Etapas nunca es un campo. Sale del producto de WooCommerce del curso (precio rebajado = precio de lanzamiento; si hay rebaja se imprime "antes $<precio normal>"). Solo en Venta por WhatsApp se escribe a mano (`solucion_compra_precio` y `solucion_compra_precio_antes`), porque no hay curso ni producto. Los precios del diseño ("$67 USD (antes $97)" en tres heros, "$97" en relacionados y en el drawer) son de ejemplo. A Dormir Por Fin cuesta $399 (decisión de la F0; su bloque "Además, incluye" ya lo dice).
    - **Una sola fuente de verdad (decisión del usuario, 2026-11-29):** el curso (constructor) tiene el nombre, la portada, la edad, el precio, la duración y si es suscripción; la landing tiene cómo se vende; Inicio y el listado no tienen datos propios. Cada landing elige su **Tipo de landing** (`solucion_compra_tipo`):
        - **Curso único** (`unico`): vende 1 curso (`solucion_compra_cursos`). En las tarjetas (Inicio, listado, relacionados, drawer), el nombre es el "Título del curso", la imagen su "Imagen de portada" y la edad su "Categoría (edad)" entre paréntesis, con `angelitozzz_cursos_datos_curso()` del plugin (0.14.2). Los campos `solucion_hero_imagen` y `solucion_tarjeta_edad` se ocultan. El botón de compra agrega el curso al carrito.
        - **Etapas** (`etapas`): vende varios cursos, uno por etapa del bloque `etapas` (Horarios Ideales). El nombre es el título de la landing, y la imagen y la edad son `solucion_hero_imagen` y `solucion_tarjeta_edad`. Se muestran los descuentos por cantidad. `solucion_compra_cursos` se oculta y se llena solo al guardar con los cursos de las etapas (el plugin busca la solución de un curso en ese campo). El botón de compra abre `modal-selecciona-edad`.
        - **Venta por WhatsApp** (`whatsapp`, decisión del usuario, 2026-12-01): no vende ningún curso ni pasa por el carrito (A Dormir Por Fin: asesoría personalizada). Nombre, imagen y edad como en Etapas (título de la landing, `solucion_hero_imagen`, `solucion_tarjeta_edad`). El precio se escribe a mano (`solucion_compra_precio`, y `solucion_compra_precio_antes` si hay precio de lanzamiento) y sale con el mismo formato que el de los cursos (hero, tarjetas y `{precio}`). El único botón de compra (el del hero y el de `galeria`) es un enlace a WhatsApp con el número de Ajustes del sitio y el mensaje `solucion_compra_whatsapp_mensaje` (vacío: "Hola, quiero adquirir <nombre>"). Sin "Regalar este curso", sin el enlace de canje y sin cupón. Sin precio o sin número de WhatsApp: "Próximamente". `solucion_compra_cursos` y `solucion_compra_descuentos` se ocultan, y `solucion_compra_cursos` se vacía al guardar (así ningún curso queda ligado a esta landing).
        - Los campos se muestran u ocultan en vivo con la lógica condicional de ACF, que agrega `inc/soluciones-admin.php` (wp-acf no la genera); el llenado de `solucion_compra_cursos` también va ahí. Las funciones de lectura están en `inc/soluciones-curso.php`.
        - El titular del hero (`h1`) es opcional en los tres tipos: vacío, se usa el nombre. La etiqueta y su ícono son solo los del hero (`solucion_hero_etiqueta`, `solucion_hero_etiqueta_icono`): las tarjetas usan esos mismos, y se quitaron los de la tarjeta.
        - Sin imagen, la tarjeta y el hero usan la imagen destacada de la landing y, sin ella, la imagen "not found". Una landing sin tipo guardado (anterior a este cambio) se toma como `etapas` si tiene un bloque `etapas` con cursos, y si no como `unico`.
        - Lo de la suscripción no es de la landing: lo decide el interruptor "Suscripción" del curso en el constructor (`admin-constructor.md`).
    - Horarios Ideales (tipo de compra etapas): la tarjeta del hero muestra solo "Desde $37 USD" (el precio más bajo de sus etapas), sin escala de descuento ni "antes"; la escala va en los modales (decisión del usuario, 2026-11-13).
    - Textos corregidos en el contenido inicial (decisión del usuario, 2026-11-13): subtítulo del hero de Horarios Ideales "Curso Online · 4 a 36 meses" (el diseño dice "Asesoría Personalizada · 4 meses a 4 años", copiado de A Dormir Por Fin) y etiqueta del hero de Recién Nacidos Go "Curso Online" (el diseño dice "Asesoría personalizada").
    - Preguntas frecuentes: el diseño solo trae la respuesta de la primera pregunta de cada landing. Las demás se cargan con la respuesta vacía y la clienta las completa; una pregunta sin respuesta no se muestra. A Dormir Por Fin no trae ninguna: sus 7 respuestas son de muestra, armadas con lo que dice la propia landing, para que la sección se vea (decisión del usuario, 2026-11-14); la clienta las confirma antes de publicar.
    - Testimonios: cada landing trae uno solo en el diseño; en la muestra, después del propio van los de las otras 3 landings para que el slider se vea (decisión del usuario, 2026-11-14).
    - Fondo de página: crema `--color-fondo` con las nubes de `pagina-fondo-nubes.svg` (igual que Inicio y Soluciones de sueño); cada bloque elige su color de fondo (`fondo`).
    - Sin frames móviles en Figma: el comportamiento en móvil de cada sección es una propuesta en su `Comportamiento`.
    - Cintillo, header y footer salen de `header.php` y `footer.php`; la plantilla no los repite.
    - **Videos de venta (decisión del usuario, 2026-11-25):** los videos de la galería y del modal de etapa dejan de ser enlaces de Vimeo (campos oEmbed). Son archivos MP4 o WebM de la Biblioteca de medios (campos `file` de ACF), públicos porque son de venta, y se reproducen con el reproductor del navegador (`video-portada`). Hoy esos campos están vacíos en el contenido inicial, así que no se pierde nada al cambiar el tipo.
    - **Vimeo vuelve (decisión de la clienta y del usuario, 2026-11-27, F5-e):** la clienta tiene sus videos en Vimeo (plan Plus), así que los videos de la galería y del modal de etapa vuelven a ser enlaces de Vimeo (campos `oembed`). `video-portada` arma el iframe con `angelitozzz_cursos_video_url()` del plugin al pulsar play. Los campos siguen vacíos en el contenido inicial: no hay nada que migrar.
- **Estado:** aplicado

## Sección: hero

- **Origen:** `specs/figma/lectura/curso-a-dormir-por-fin/hero.ref.txt` (nodo 4013:15172); variantes en `curso-angelita-pro/hero.ref.txt` (4012:13687), `curso-horarios-ideales/hero.ref.txt` (4013:19109) y `curso-recien-nacidos-go/hero.ref.txt` (4013:17861)
- **Destino:** `template-parts/pages/solucion/hero.php`, `single-solucion.php`, `inc/soluciones.php`
- **Grupo:** `solucion_hero`
- **Skill:** wp-helper
- **Aviso sin acceso (F5-c):** si la página llega con `?aviso=sin-acceso` (desde una lección o un curso que la usuaria no tiene), arriba del hero, en el mismo ancho (1150 px), va el componente `aviso-formulario` (`tipo` `aviso`, `role="status"`) con "Este curso no está en tu cuenta. Puedes comprarlo aquí o canjear un código de regalo." (`angelitozzz_cursos_aviso_acceso()`).
- **Comportamiento:** dos columnas: a la izquierda etiqueta (componente `etiqueta`: estilo `hero`, blanca, sin ícono; con `etiqueta_icono` estilo `tarjeta`, salvia, con su ícono, como Angelita Pro), título `h1`, subtítulo subrayado, descripción, datos (cajas con borde: ícono + texto), enlace "¿Te regalaron este curso? Canjea tu código" (con ícono de regalo; lleva a `/canjear-regalo/`, `canjear-regalo.md`) y el enlace opcional de WhatsApp. A la derecha, la tarjeta de compra: imagen, precio (de Woo, ver notas), botón principal (`boton` frambuesa: con tipo de compra directa agrega al carrito y abre el drawer; con etapas abre `modal-selecciona-edad`), botón "Regalar este curso" (`boton` secundario; agrega el curso al carrito marcado como regalo, `cursos-datos.md` → `regalo`, y abre el drawer; con etapas abre `modal-selecciona-edad` en modo regalo: las etapas marcadas van como regalo y el total no lleva el descuento por cantidad, F5-c), la nota y el campo de cupón (un `<form>` con `<label>` "Código de cupón de descuento" visualmente oculto y botón circular de enviar; se conecta en la F5). Fondo: la misma imagen al 45 % de opacidad a la izquierda con el degradado beige encima (decorativa, `alt=""`). Parte del título en itálica (A Dormir Por Fin: "*para ti*") con el estilo `italica` de wp-helper; en el `h1` la parte en itálica va en peso normal, como en Figma (clase del `h1`, sin tocar el estilo). En móvil (propuesta): una columna, la tarjeta de compra bajo el texto, la imagen de fondo se oculta y queda el degradado. **Sin curso a la venta** (decisión del usuario, 2026-11-20; `angelitozzz_solucion_a_la_venta()`, `inc/woocommerce/precios.php`): una solución está a la venta si al menos uno de sus cursos tiene un producto de Woo que se puede comprar. Si no, la tarjeta de compra muestra `boton` frambuesa "Próximamente" desactivado y sin flecha, sin precio, sin "Regalar este curso", sin el enlace de canje y sin cupón; la nota de la prueba se mantiene. **Nota bajo los botones** (plugin 0.22.0, decisión del usuario, 2026-12-07): no es un campo de la landing. Es el texto de "7 días de prueba" del primer curso de la solución que lo tenga encendido en el constructor (`angelitozzz_solucion_nota_prueba()`, con `angelitozzz_cursos_datos_curso()` → `prueba`); si ninguno lo tiene, o es Venta por WhatsApp, no hay nota. Con precio rebajado, delante va "Precio de lanzamiento (antes $…) ·". Texto fijo del tema. **Venta por WhatsApp** (2026-12-01; notas de página): precio manual, el botón principal es un enlace a WhatsApp (pestaña nueva, con el mensaje de `solucion_compra_whatsapp_mensaje`), sin "Regalar este curso", sin el enlace de canje y sin cupón aunque `solucion_hero_regalo` esté encendido; sin precio o sin número de WhatsApp, "Próximamente" como arriba.
- **Indicaciones del diseño:**
    - nota: tiene 7 dias de prueba gratuita completa. (Desde el 2026-12-07 sale del curso: interruptor "7 días de prueba" del constructor.)
    - (Nota de A Dormir Por Fin.)
- **Estado:** aplicado
- **ACF:** conectado

**Campos ACF**

| Campo                        | Tipo     | Descripción                                                                                                                                                                                                | Valor actual                                                                                                                                                         | Requerido |
| ---------------------------- | -------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------------------------- | --------- |
| `solucion_hero_etiqueta`     | text     | Etiqueta blanca sobre el título (tipo de solución). Es también la etiqueta de la esquina de la tarjeta en Inicio, el listado y los relacionados. | Asesoría personalizada                                                                                                                                               | no        |
| `solucion_hero_etiqueta_icono` | select | Ícono de la etiqueta (en el hero y en las tarjetas). Con ícono, la etiqueta pasa a fondo salvia, como "Nuevo" de Angelita Pro. Opciones: ninguno, destellos, estrella | ninguno | no |
| `solucion_hero_titular`      | textarea | Frase principal del hero (`h1`). Si la dejas vacía, se usa el nombre (el del curso en Curso único, el de la landing en Etapas). Para poner una parte en itálica, enciérrala con el marcador del estilo itálica.                                                                                                | A Dormir Por Fin.<br>Tu bebé durmiendo 10 a 12 horas de corrido — con un plan diseñado por Bárbara, para ti.                                                       | no        |
| `solucion_hero_subtitulo`    | text     | Línea subrayada bajo el título: formato y edades.                                                                                                                                                       | Asesoría Personalizada · 4 meses a 4 años                                                                                                                            | no        |
| `solucion_hero_descripcion`  | textarea | Texto bajo el subtítulo.                                                                                                                                                                                  | Tres semanas de acompañamiento directo conmigo por WhatsApp. Cada duda, cada pregunta, cada noche difícil — respondida por Bárbara personalmente.                  | sí        |
| `solucion_hero_datos`        | repeater | Cajas con un dato corto (duración, con quién, canal). El diseño tiene 2.                                                                                                                                 | —                                                                                                                                                                    | no        |
| `solucion_hero_datos.icono`  | select   | Ícono de la caja. Opciones: reloj, barbara, whatsapp                                                                                                                                                      | reloj                                                                                                                                                                | sí        |
| `solucion_hero_datos.texto`  | text     | Texto de la caja.                                                                                                                                                                                         | 3 semanas                                                                                                                                                            | sí        |
| `solucion_hero_imagen`       | image    | Solo en Etapas y Venta por WhatsApp: foto de la tarjeta de compra, de las tarjetas y, suave, del fondo del hero. En Curso único se usa la "Imagen de portada" del curso. Recomendado: hasta 2000 px en el lado más largo, horizontal. | —                                                                                                                                                                    | no        |
| `solucion_hero_boton`        | text     | Texto del botón de compra (agrega al carrito, abre el selector de edad en Horarios Ideales o abre WhatsApp en Venta por WhatsApp).                                                                                                          | Adquirir ahora                                                                                                                                                       | sí        |
| `solucion_hero_regalo`       | true_false | Muestra el botón "Regalar este curso" y el enlace "¿Te regalaron este curso? Canjea tu código".                                                                                                       | no                                                                                                                                                                   | no        |
| `solucion_hero_whatsapp`     | true_false | Muestra el enlace de WhatsApp bajo el canje. El número y el mensaje salen de Ajustes del sitio (`opciones_contacto`); sin número no se muestra. | no | no |
| `solucion_hero_whatsapp_texto` | text   | Texto del enlace de WhatsApp. | ¿Tienes preguntas? Escríbeme por WhatsApp | no |

Valores de las otras landings (para el contenido inicial): ver "Orden de cada landing".

**Criterios de aceptación**

- [x] Cumple los criterios comunes de `_shared.md`
- [x] El título es el único `h1` de la página
- [x] El precio no está escrito en la plantilla: sale del producto de Woo (`inc/woocommerce/precios.php`, F5-b)
- [x] En Curso único el hero usa la portada del curso; sin titular, el `h1` es el nombre del curso (2026-11-29, probado por CLI)
- [x] Con etapas el botón abre `modal-selecciona-edad` y el precio dice "Desde $<mínimo> USD" sin "antes"
- [x] El campo de cupón tiene `<label>` accesible y el botón de enviar tiene nombre accesible
- [x] Sin `solucion_hero_regalo` no se imprimen ni el botón de regalo ni el enlace de canje
- [x] Con etapas, "Regalar este curso" abre el selector de edad en modo regalo y las etapas llegan al carrito como regalo, sin descuento por cantidad (F5-c, probado en Chrome el 2026-11-19)
- [x] La imagen de la tarjeta usa `loading="eager"` (es la imagen principal)
- [x] En móvil la tarjeta de compra queda bajo el texto, sin scroll horizontal
- [x] Sin ningún curso a la venta, el hero y la galería muestran "Próximamente" desactivado, sin precio, regalo, canje ni cupón (probado en el Local el 2026-11-24)
- [x] En Venta por WhatsApp, el precio es el manual y el único botón abre WhatsApp con el mensaje de la landing; no hay regalo, canje ni cupón (probado por CLI y curl el 2026-12-01)

## Sección: tarjeta

- **Origen:** `specs/figma/lectura/soluciones-de-sueno/shop.ref.txt` (tarjetas del listado, nodo 4011:11093)
- **Destino:** `template-parts/components/producto-card.php`, `inc/soluciones.php`
- **Grupo:** `solucion_tarjeta`
- **Skill:** ninguna
- **Comportamiento:** la llaman `archive-solucion.php`, la sección `relacionados`, el bloque "¿Cómo puedo ayudarte?" de Inicio (`home.md`, variante `inicio`: sin viñetas y sin precio en la etiqueta, como en su diseño) y el drawer; los datos salen de `angelitozzz_solucion_tarjeta_args()` (`inc/soluciones.php`) y el precio, del producto de Woo (`inc/woocommerce/precios.php`): en el listado se suma a la etiqueta ("Nuevo · $67", "Curso Online · Desde $37"; sin "antes") y en los relacionados, a la edad. La etiqueta nunca lleva precio en el campo (2026-11-24). No se imprime en la landing. Nombre, foto y edad según el Tipo de landing (notas de página, "Una sola fuente de verdad"); etiqueta e ícono = los del hero (`solucion_hero_etiqueta`, `solucion_hero_etiqueta_icono`); descripción, viñetas y texto del botón, de estos campos. El botón lleva a la landing de la solución. **Sin curso a la venta** (decisión del usuario, 2026-11-20; `angelitozzz_solucion_a_la_venta()`, `inc/woocommerce/precios.php`): la etiqueta de la esquina dice "En preparación", sin ícono (en el listado, los relacionados e Inicio); el botón sigue llevando a la landing. Texto fijo del tema.
- **Estado:** aplicado
- **ACF:** conectado

**Campos ACF**

| Campo                               | Tipo     | Descripción                                                                                                    | Valor actual                                                                                       | Requerido |
| ----------------------------------- | -------- | -------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------- | --------- |
| `solucion_tarjeta_edad`             | text     | Solo en Etapas y Venta por WhatsApp: edades, bajo el nombre. En Curso único se usa la "Categoría (edad)" del curso.               | (4 meses a 4 años)                                                                                 | no        |
| `solucion_tarjeta_descripcion`      | textarea | Descripción corta de la tarjeta.                                                                               | Bárbara diseña el plan específico para tu bebé y te acompaña de cerca durante 3 semanas.          | sí        |
| `solucion_tarjeta_beneficios`       | repeater | Viñetas de la tarjeta. El diseño tiene 4.                                                                      | —                                                                                                  | no        |
| `solucion_tarjeta_beneficios.texto` | text     | Una viñeta.                                                                                                    | Plan personalizado para noches y/o siestas                                                         | sí        |
| `solucion_tarjeta_boton`            | text     | Texto del botón de la tarjeta (el destino es siempre esta landing).                                           | Quiero mi asesoría personal                                                                        | sí        |

**Criterios de aceptación**

- [x] Cumple los criterios comunes de `_shared.md`
- [x] El listado y los relacionados leen la tarjeta de estos campos con el mismo componente `producto-card`; la sugerida del drawer usa los mismos datos en su versión chica del diseño (miniatura, nombre y detalle)
- [x] En Curso único, Inicio, el listado, los relacionados y la sugerida del drawer usan el nombre, la portada y la edad del curso; en Etapas, los de la landing; en los dos, la etiqueta y el ícono del hero (2026-11-29, probado por CLI)
- [x] En Venta por WhatsApp, la tarjeta usa el nombre, la imagen y la edad de la landing y el precio manual, sin "En preparación"; la sugerida del drawer nunca es una de este tipo (no tiene productos) (probado por CLI y curl el 2026-12-01)

## Sección: compra

- **Origen:** notas de Horarios Ideales y `specs/figma/lectura/curso-horarios-ideales/modal-etapas.ref.txt` (escala "2 cursos $67 · 3 cursos $97")
- **Destino:** `single-solucion.php`
- **Grupo:** `solucion_compra`
- **Skill:** ninguna
- **Comportamiento:** la lógica va en `inc/woocommerce/` del tema (`precios.php`: precio de cada curso desde su producto; `carrito.php`: drawer y agregar; `descuentos.php`: la escala de descuento por cantidad de cada solución) y en el plugin `angelitozzz-cursos` (curso ↔ producto, marca de regalo y, desde la 0.20.0, el descuento por cantidad con `woocommerce_cart_calculate_fees`, que recibe la escala del tema por el filtro `angelitozzz_cursos_descuentos_cantidad`: `cursos-datos.md` → funciones públicas), sin marcado propio. El descuento se aplica cuando el carrito tiene N cursos (no regalo) de las etapas de la solución y `descuentos` tiene una fila con esa `cantidad`: una línea "Descuento <solución>" igual a `total` menos la suma de sus precios (solo si es menor). Define qué vende la solución y cómo, con el Tipo de landing (`angelitozzz_solucion_tipo_compra()`; notas de página, "Una sola fuente de verdad"). `unico` (Curso único): el botón del hero agrega el producto de Woo de su curso. `etapas`: abre `modal-selecciona-edad` con los cursos del bloque `etapas` y aplica el descuento por cantidad. `whatsapp` (Venta por WhatsApp): el botón es un enlace a WhatsApp, con precio manual y sin carrito. Angelita Pro es `unico`: su curso tiene el interruptor "Suscripción" del constructor, así que se renueva a mano con el botón "Renovar" de la cuenta o del correo de aviso al terminar su "Duración del acceso", y la compra nueva empieza cuando vence el acceso actual (F6, decisión del usuario, 2026-11-26: `cursos-datos.md` → `renovacion`). Los "7 días" son la garantía de devolución, no una prueba gratis: se encienden por curso en el constructor ("7 días de prueba", con su texto), que pone la nota del hero y el botón "Solicitar reembolso" de "Mis cursos" (plugin 0.22.0, `cursos-datos.md` → `reembolsos`). El precio de cada curso es el de su producto de Woo.
- **Estado:** aplicado
- **ACF:** conectado

**Campos ACF**

| Campo                                  | Tipo         | Descripción                                                                                                         | Valor actual     | Requerido |
| -------------------------------------- | ------------ | ------------------------------------------------------------------------------------------------------------------- | ---------------- | --------- |
| `solucion_compra_tipo`                 | select       | Tipo de landing. Curso único: vende un curso y toma su nombre, portada y edad del administrador. Etapas: vende un curso por etapa (bloque Etapas) con nombre, imagen y edad propios. Venta por WhatsApp: sin curso ni carrito; el botón abre WhatsApp y el precio se escribe a mano. Opciones: unico, etapas, whatsapp | whatsapp            | sí        |
| `solucion_compra_cursos`               | relationship | Solo en Curso único: el curso que vende esta landing. En Etapas se llena solo al guardar con los cursos de las etapas. Contenido: curso. Máximo: 1 | —                | no        |
| `solucion_compra_precio`               | number       | Solo en Venta por WhatsApp: precio en USD (sin el signo). Se muestra en el hero y en las tarjetas, y reemplaza {precio} en los textos. Vacío: "Próximamente". | 399              | no        |
| `solucion_compra_precio_antes`         | number       | Solo en Venta por WhatsApp: precio normal en USD si el de arriba es de lanzamiento ("antes $…"). Vacío o menor: no se muestra. | —                | no        |
| `solucion_compra_whatsapp_numero`      | text         | Solo en Venta por WhatsApp: número de WhatsApp al que lleva el botón de compra, con código de país y sin espacios (p. ej. 51987654321). Vacío: el de Ajustes del sitio → Contacto → WhatsApp. | —                | no        |
| `solucion_compra_whatsapp_mensaje`     | text         | Solo en Venta por WhatsApp: mensaje con el que se abre WhatsApp al pulsar el botón de compra. Vacío: "Hola, quiero adquirir [nombre de la solución]". | Hola Bárbara, quiero adquirir la asesoría A Dormir Por Fin | no        |
| `solucion_compra_descuentos`           | repeater     | Solo en Etapas: precio total al comprar varios cursos juntos. El diseño tiene 2.                                  | —                | no        |
| `solucion_compra_descuentos.cantidad`  | number       | Cantidad de cursos.                                                                                                 | 2                | sí        |
| `solucion_compra_descuentos.total`     | number       | Precio total en USD por esa cantidad.                                                                               | 67               | sí        |

**Criterios de aceptación**

- [x] Cumple los criterios comunes de `_shared.md`
- [x] Ningún precio de curso es campo ACF: solo el total por cantidad, que es una regla de descuento

## Sección: secciones

- **Origen:** ver cada layout abajo
- **Destino:** `single-solucion.php`, `inc/solucion.php`, `inc/soluciones.php`, `template-parts/components/testimonio-destacado.php`, `template-parts/components/video-portada.php`, `template-parts/pages/solucion/comparacion.php`, `template-parts/pages/solucion/iconos.php`, `template-parts/pages/solucion/lista.php`, `template-parts/pages/solucion/beneficios.php`, `template-parts/pages/solucion/experiencia.php`, `template-parts/pages/solucion/pasos.php`, `template-parts/pages/solucion/galeria.php`, `template-parts/pages/solucion/etapas.php`, `template-parts/pages/solucion/testimonios.php`, `template-parts/pages/solucion/preguntas.php`, `template-parts/accordions/solucion-preguntas.php`, `src/js/modules/solucion-galeria.js`, `src/js/modules/ver-mas.js`
- **Grupo:** `solucion_secciones`
- **Skill:** wp-accordion (layout `preguntas`), wp-helper
- **Comportamiento:** contenido flexible: un archivo por layout, cada uno recibe su fila por `$args`. Todos tienen `fondo` (crema `--color-fondo`, rosa `--color-fondo-rosa`, beige `--color-neutro`, salvia `--color-etiqueta`, blanco) y su decoración fija (nubes, destellos, corazón, "Z"): no es campo. Títulos de bloque en `h2`. **Precio en los textos** (decisión del usuario, 2026-11-24): cualquier texto del hero o de las secciones puede llevar `{precio}`, que `single-solucion.php` cambia por el precio actual del producto (el de lanzamiento si lo hay; con etapas, el más bajo) con `angelitozzz_solucion_con_precio()` (`inc/woocommerce/precios.php`). Ningún precio de curso se escribe a mano en un campo. Sin curso a la venta, un texto con `{precio}` no se muestra (queda vacío), para que no salga "Todo por  USD".
    - `comparacion` (A Dormir Por Fin, `seccion-de-comparacion.ref.txt`, 4013:15285): caja clara con dos columnas y un divisor vertical (se estira con el contenido); cada columna con título `h2` (el bloque no tiene título propio: un `h3` saltaría de nivel) y texto (la izquierda en viñetas, puestas por CSS con `lista-puntos`). Móvil: una columna, el divisor pasa a horizontal.
    - `iconos` (para-ti de A. Pro 4013:13738, A Dormir 4013:15514, Horarios 4013:19266; porque-este-curso de Recién Nacidos 4013:17922): título, bajada opcional, grilla de 3 columnas de ítems centrados (ícono en mancha beige, título opcional `h3`, texto); la última fila incompleta se centra. Opcional: corazón decorativo detrás del título y el bloque "NO es para ti" (subtítulo `h3` + lista con ✕). Móvil: 1 columna (2 en tablet).
    - `lista` (qué incluye de A. Pro 4013:13796 y A Dormir 4013:15550; qué aprenderás de Horarios 4013:19268 y Recién Nacidos 4013:18034): título, foto a la izquierda (con estrellas y nubes decorativas) y lista con check y separadores a la derecha. Sin foto, la lista se centra (A. Pro no trae foto en el diseño). Con más de 5 ítems se muestran 5 y el botón "Ver más" / "Ver menos" despliega el resto (`ver-mas.js`, botón con `aria-expanded`, la lista completa está en el HTML). Móvil: foto arriba, lista debajo.
    - `beneficios` (cómo funciona de A. Pro 4013:13962; además incluye de A Dormir 4013:16796 y Horarios 4013:19363): caja redondeada (beige o crema) con título, bajada opcional y 2 o 3 columnas (ícono + texto) separadas por líneas verticales. Móvil: columnas apiladas con separador horizontal.
    - `experiencia` (A Dormir Por Fin, `experiencia-exclusiva.ref.txt`, 4013:15567): título, texto centrado (primer y último párrafo en negrita: el texto se escribe con el marcador de negrita de wp-helper), foto horizontal redondeada y botón. Móvil: igual, en una columna.
    - `pasos` (A Dormir Por Fin, `como-funciona.ref.txt`, 4013:15672): antetítulo, título, bajada, 3 tarjetas blancas (foto, "Paso n", título `h3`, texto, etiqueta crema) y botón verde. "Paso n" se numera solo. Móvil: tarjetas apiladas (2 en tablet).
    - `galeria` (conoce por dentro de A. Pro 4013:14037; resumen breve de Recién Nacidos 4013:18035): título, bajada, slider de diapositivas (una a la vez, flechas debajo; `solucion-galeria.js`), texto bajo las flechas y botón de compra opcional. Cada diapositiva es una imagen y, si tiene video (enlace de Vimeo; del 2026-11-25 al 2026-11-27 fue un archivo de Medios), muestra el botón play y reproduce en el mismo lugar (decisión del usuario, 2026-11-13), con el componente `video-portada` (`_shared.md`). Con una sola diapositiva no se muestran flechas. El botón hace lo mismo que el botón del hero y puede llevar el precio ("Comprar ahora — $97 USD"). Si la solución no está a la venta, el botón dice "Próximamente", desactivado y sin precio (como el del hero, 2026-11-20).
    - `etapas` (Horarios Ideales, `etapas.ref.txt`, 4013:19194): título y 3 tarjetas (foto, título `h3`, texto, botón "Más información" que abre `modal-etapa` con los datos de esa etapa). Cada etapa es un curso: la foto es su "Imagen de portada" y la edad del selector, su "Categoría (edad)", las dos del administrador (decisión del usuario, 2026-11-29; sin portada, la imagen "not found"). Móvil: tarjetas apiladas.
    - `testimonios` (componente Figma "Testimonio · Destacado": A. Pro 4013:14078, A Dormir 4013:15586, Horarios 4013:19383, Recién Nacidos 4013:18105): título, un testimonio a la vez (cita en itálica + autora), flechas a los lados y puntos; fila de "Z" y nubes decorativas. Usa el componente nuevo `testimonio-destacado` (`_shared.md`).
    - `preguntas` (A. Pro 4013:14164, A Dormir 4013:15724, Horarios 4013:19424, Recién Nacidos 4013:18192): título y acordeón (`<details>`, con wp-accordion) en tarjetas, con el mismo diseño de la página Preguntas frecuentes (`inc/preguntas.php`); la primera abierta; con más de 5 se muestran 5 y "Ver más" despliega el resto. Una pregunta sin respuesta no se imprime.
- **Indicaciones del diseño:**
    - nota: consideraria que esto sea un campo ACF repetater en que caso se vaya a usar acf.
    - nota: Los testimonios de este curso son independientes.
    - nota: los testimonios de aca tambien son indepenientes
    - nota: las preguntas frecuentes tambien son independientes en este curso.
    - (La primera nota es de "Conoce Angelita Pro por dentro" → layout `galeria`, diapositivas en repetidor. Las de testimonios, de Angelita Pro y A Dormir Por Fin; la de preguntas, de las 4 landings.)
- **Estado:** aplicado
- **ACF:** conectado

**Campos ACF**

| Campo | Tipo | Descripción | Valor actual | Requerido |
| ----- | ---- | ----------- | ------------ | --------- |
| `solucion_secciones_bloques` | flexible_content | Bloques del cuerpo de la landing, en el orden en que se muestran. Botón "Añadir bloque". | — | no |
| `solucion_secciones_bloques.comparacion` | group | Dos columnas: el problema y el resultado. | — | no |
| `solucion_secciones_bloques.comparacion.fondo` | select | Color de fondo. Opciones: crema, rosa, beige, salvia, blanco | blanco | sí |
| `solucion_secciones_bloques.comparacion.titulo_izquierda` | text | Título de la columna izquierda. | ¿Te suena familiar? | sí |
| `solucion_secciones_bloques.comparacion.texto_izquierda` | textarea | Texto de la columna izquierda. Una línea por viñeta (el punto se pone solo). | Llevas meses sin dormir una noche completa<br>Tu bebé solo duerme en brazos, con pecho o contigo en la cama<br>Ya intentaste métodos, consejos, rutinas — nada funciona de forma consistente<br>Te sientes agotada, confundida y al límite<br>Quieres una solución real — no otro consejo genérico de internet | sí |
| `solucion_secciones_bloques.comparacion.titulo_derecha` | text | Título de la columna derecha. | Ahora imagina esto. | sí |
| `solucion_secciones_bloques.comparacion.texto_derecha` | textarea | Texto de la columna derecha. | Acuestas a tu bebé en su cuna — y se duerme solo.<br>Duerme 10 a 12 horas de corrido, sin despertarte.<br>Sus siestas son largas, predecibles y en los horarios correctos para su edad.<br>Las tomas nocturnas innecesarias — eliminadas, gradual y respetuosamente.<br>Y tú — descansada, con energía, disfrutando tu maternidad. | sí |
| `solucion_secciones_bloques.iconos` | group | Grilla de ítems con ícono ("es para ti si…", "por qué este curso"). | — | no |
| `solucion_secciones_bloques.iconos.fondo` | select | Color de fondo. Opciones: crema, rosa, beige, salvia, blanco | crema | sí |
| `solucion_secciones_bloques.iconos.corazon` | true_false | Muestra el corazón decorativo detrás del título. | sí | no |
| `solucion_secciones_bloques.iconos.titulo` | text | Título del bloque. | Esta asesoría es para ti si... | sí |
| `solucion_secciones_bloques.iconos.bajada` | textarea | Texto bajo el título. | — | no |
| `solucion_secciones_bloques.iconos.items` | repeater | Ítems de la grilla, de izquierda a derecha. El diseño tiene 7. | — | sí |
| `solucion_secciones_bloques.iconos.items.icono` | select | Ícono. Opciones: reloj-de-arena, bebe-luna, bebe-sol, cuna, bebe-envuelto, biberon, documento, reloj | bebe-luna | sí |
| `solucion_secciones_bloques.iconos.items.titulo` | text | Título del ítem (opcional). | — | no |
| `solucion_secciones_bloques.iconos.items.texto` | textarea | Texto del ítem. | Prefieres trabajar directamente con Bárbara — la persona detrás del método. | sí |
| `solucion_secciones_bloques.iconos.no_titulo` | text | Subtítulo del bloque "NO es para ti" (vacío: no se muestra). | Esta asesoría NO es para ti si... | no |
| `solucion_secciones_bloques.iconos.no_items` | textarea | Lista del bloque "NO es para ti", una línea por ítem (el ✕ se pone solo). | Tu bebé tiene menos de 4 meses o más de 4 años<br>Buscas una solución sin ningún compromiso de tu parte | no |
| `solucion_secciones_bloques.lista` | group | Lista con check y foto ("qué incluye", "qué aprenderás"). | — | no |
| `solucion_secciones_bloques.lista.fondo` | select | Color de fondo. Opciones: crema, rosa, beige, salvia, blanco | crema | sí |
| `solucion_secciones_bloques.lista.titulo` | text | Título del bloque. | ¿Qué incluye tu asesoría? | sí |
| `solucion_secciones_bloques.lista.imagen` | image | Foto a la izquierda (sin foto, la lista se centra). Recomendado: hasta 2000 px en el lado más largo, vertical. | — | no |
| `solucion_secciones_bloques.lista.items` | repeater | Ítems de la lista. Con más de 5 aparece "Ver más". El diseño tiene 5. | — | sí |
| `solucion_secciones_bloques.lista.items.texto` | textarea | Texto del ítem. | Videollamada inicial — una sesión de 1 hora para conocernos y crear el plan ideal para ti y tu bebé de acuerdo a tu estilo. | sí |
| `solucion_secciones_bloques.beneficios` | group | Caja con 2 o 3 columnas de ícono y texto ("además incluye", "cómo funciona"). | — | no |
| `solucion_secciones_bloques.beneficios.fondo` | select | Color de fondo de la sección (la caja es beige sobre crema y crema sobre rosa). Opciones: crema, rosa | crema | sí |
| `solucion_secciones_bloques.beneficios.titulo` | text | Título de la caja. | Además, incluye | sí |
| `solucion_secciones_bloques.beneficios.bajada` | textarea | Texto bajo el título. Escribe {precio} donde vaya el precio del curso: el sitio pone el precio actual. | Todo por {precio} USD · Cupos limitados — trabajo con un número reducido de familias a la vez. | no |
| `solucion_secciones_bloques.beneficios.items` | repeater | Columnas de la caja. El diseño tiene 2. Máximo: 3 | — | sí |
| `solucion_secciones_bloques.beneficios.items.icono` | select | Ícono. Opciones: libro, diamante, video | libro | sí |
| `solucion_secciones_bloques.beneficios.items.texto` | textarea | Texto de la columna. | E-book con guías de horarios — 4 meses a 3 años. Para navegar cada cambio con confianza. | sí |
| `solucion_secciones_bloques.experiencia` | group | Texto centrado con foto y botón. | — | no |
| `solucion_secciones_bloques.experiencia.fondo` | select | Color de fondo. Opciones: crema, rosa, beige, salvia, blanco | rosa | sí |
| `solucion_secciones_bloques.experiencia.titulo` | text | Título del bloque. | La experiencia más exclusiva de Angelitozzz. | sí |
| `solucion_secciones_bloques.experiencia.texto` | textarea | Texto. Para poner una parte en negrita, enciérrala con el marcador de negrita (`^`). Una línea en blanco separa párrafos. | ^Acceso directo a Bárbara. Sin intermediarios. Sin sistemas.^<br><br>Angelita fue entrenada con mi método y puede acompañar a miles de familias simultáneamente. Yo no puedo — y eso es exactamente lo que hace esta asesoría especial. Recibo una cantidad limitada de familias al mismo tiempo para garantizar mi total atención a cada caso.<br><br>Esta asesoría es para quien quiere trabajar con la persona detrás del método. Para casos complejos que necesitan una mirada experta. Para mamás que prefieren un ser humano de su lado. Y para bebés y niños de hasta 4 años — incluyendo mayores de 2 años y niños que duermen en su propia cama.<br><br>^El resultado: tu bebé durmiendo 10 a 12 horas de corrido por las noches, con siestas largas y sin batalla, en los horarios perfectos para su edad.^ | sí |
| `solucion_secciones_bloques.experiencia.imagen` | image | Foto bajo el texto. Recomendado: hasta 2000 px en el lado más largo, horizontal. | — | no |
| `solucion_secciones_bloques.experiencia.whatsapp` | true_false | Muestra el botón de WhatsApp bajo la foto. El número y el mensaje salen de Ajustes del sitio (`opciones_contacto`); sin número no se muestra. | sí | no |
| `solucion_secciones_bloques.experiencia.whatsapp_texto` | text | Texto del botón de WhatsApp. | Escríbeme por WhatsApp | no |
| `solucion_secciones_bloques.pasos` | group | Tarjetas numeradas del proceso. | — | no |
| `solucion_secciones_bloques.pasos.fondo` | select | Color de fondo. Opciones: crema, rosa, beige, salvia, blanco | salvia | sí |
| `solucion_secciones_bloques.pasos.antetitulo` | text | Texto chico sobre el título. | Cómo funciona la asesoría | no |
| `solucion_secciones_bloques.pasos.titulo` | text | Título del bloque. | Un proceso de tres pasos — simple, claro y completamente guiado. | sí |
| `solucion_secciones_bloques.pasos.bajada` | textarea | Texto bajo el título. | Cada semana te guiaremos con estrategias claras y prácticas adaptadas al crecimiento y desarrollo de tu bebé. | no |
| `solucion_secciones_bloques.pasos.items` | repeater | Tarjetas, en orden ("Paso 1", "Paso 2"… se numeran solos). El diseño tiene 3. | — | sí |
| `solucion_secciones_bloques.pasos.items.imagen` | image | Foto de la tarjeta. Recomendado: hasta 2000 px en el lado más largo, horizontal. | — | sí |
| `solucion_secciones_bloques.pasos.items.titulo` | text | Título de la tarjeta. | Videollamada inicial | sí |
| `solucion_secciones_bloques.pasos.items.texto` | textarea | Texto de la tarjeta. | Una sesión de 1 hora para conocernos y crear el plan de sueño ideal para ti y tu bebé, de acuerdo a tu estilo. | sí |
| `solucion_secciones_bloques.pasos.items.etiqueta` | text | Etiqueta crema al pie de la tarjeta. | 1 hora · por videollamada | no |
| `solucion_secciones_bloques.pasos.whatsapp` | true_false | Muestra el botón verde de WhatsApp bajo las tarjetas. El número y el mensaje salen de Ajustes del sitio (`opciones_contacto`); sin número no se muestra. | sí | no |
| `solucion_secciones_bloques.pasos.whatsapp_texto` | text | Texto del botón de WhatsApp. | Escríbeme por WhatsApp para empezar | no |
| `solucion_secciones_bloques.galeria` | group | Slider de imágenes o videos ("por dentro"). | — | no |
| `solucion_secciones_bloques.galeria.fondo` | select | Color de fondo. Opciones: crema, rosa, beige, salvia, blanco | rosa | sí |
| `solucion_secciones_bloques.galeria.titulo` | text | Título del bloque. | Así se ve el curso por dentro. | sí |
| `solucion_secciones_bloques.galeria.bajada` | textarea | Texto bajo el título. | Cada video es corto, claro y lleno de información práctica — para que puedas verlo cuando tu bebé te lo permita y aplicarlo ese mismo día. | no |
| `solucion_secciones_bloques.galeria.diapositivas` | repeater | Diapositivas del slider. El diseño tiene 1. | — | sí |
| `solucion_secciones_bloques.galeria.diapositivas.imagen` | image | Imagen o portada del video. Recomendado: hasta 2000 px en el lado más largo, horizontal. | — | sí |
| `solucion_secciones_bloques.galeria.diapositivas.video` | oembed | Video de Vimeo (opcional). Si lo tiene, la imagen muestra el botón play. Es público: no pongas aquí videos de los cursos. | — | no |
| `solucion_secciones_bloques.galeria.texto` | text | Línea bajo las flechas. | Desde tu compra tienes 4 meses para acceder y ver el curso las veces que quieras. | no |
| `solucion_secciones_bloques.galeria.boton` | text | Texto del botón de compra (vacío: sin botón). Hace lo mismo que el botón del hero. | Comprar ahora | no |
| `solucion_secciones_bloques.galeria.boton_precio` | true_false | Agrega el precio al botón ("— $97 USD"). | sí | no |
| `solucion_secciones_bloques.etapas` | group | Etapas por edad, cada una un curso (Horarios Ideales). | — | no |
| `solucion_secciones_bloques.etapas.fondo` | select | Color de fondo. Opciones: crema, rosa, beige, salvia, blanco | crema | sí |
| `solucion_secciones_bloques.etapas.titulo` | text | Título del bloque. | El sueño cambia con cada etapa. Los horarios también. Elige la tuya. | sí |
| `solucion_secciones_bloques.etapas.items` | repeater | Etapas, de menor a mayor edad. El diseño tiene 3. | — | sí |
| `solucion_secciones_bloques.etapas.items.curso` | post_object | Curso de esta etapa (de su producto de Woo sale el precio). Contenido: curso | — | sí |
| `solucion_secciones_bloques.etapas.items.titulo` | text | Título de la tarjeta. | Curso Para bebés de 4 a 9 meses | sí |
| `solucion_secciones_bloques.etapas.items.texto` | textarea | Texto de la tarjeta. | ¿Sientes que tu bebé parece tener sueño todo el día pero duerme poco? Esta etapa es un laberinto de señales confusas. Aprenderás a identificar las ventanas de vigilia correctas, evitar el círculo vicioso de siestas cortas y descubrir el secreto de la última ventana del día para que las tres siestas funcionen como relojito. Todo lo que necesitas para descifrar el horario ideal — sin adivinar. | sí |
| `solucion_secciones_bloques.etapas.items.modal_titulo` | text | Título del modal "Más información". | Para bebés de 4 a 9 meses | sí |
| `solucion_secciones_bloques.etapas.items.modal_texto` | textarea | Texto del modal. Si se deja vacío, el modal muestra solo el título y el video. | ¿Sientes que tu bebé parece tener sueño todo el día pero igual duerme poco? En este curso aprenderás a priorizar las ventanas de vigilia y a evitar el círculo de siestas cortas y horarios caóticos. Descubre cómo lograr que las tres siestas funcionen como un reloj. | no |
| `solucion_secciones_bloques.etapas.items.modal_video` | oembed | Video de presentación de Vimeo del modal. Es público: no pongas aquí videos de los cursos. | — | no |
| `solucion_secciones_bloques.etapas.modal_antetitulo` | text | Texto chico sobre el título de cada modal. | Introducción al curso de Horarios | no |
| `solucion_secciones_bloques.testimonios` | group | Slider de testimonios propios de esta solución. | — | no |
| `solucion_secciones_bloques.testimonios.fondo` | select | Color de fondo. Opciones: crema, rosa, beige, salvia, blanco | beige | sí |
| `solucion_secciones_bloques.testimonios.titulo` | text | Título del bloque. | Lo que dicen las mamás que trabajaron con Bárbara. | sí |
| `solucion_secciones_bloques.testimonios.items` | repeater | Testimonios, uno por diapositiva. El diseño tiene 4. | — | sí |
| `solucion_secciones_bloques.testimonios.items.texto` | textarea | Testimonio (sin comillas: se ponen solas). | Hay un antes y un después de la asesoría. La consistencia y la seguridad que nos dabas permitió que Lara aprenda a dormir sola. | sí |
| `solucion_secciones_bloques.testimonios.items.autora` | text | Quién lo dice. | Bernardita, mamá de Lara (7 meses) | sí |
| `solucion_secciones_bloques.preguntas` | group | Preguntas frecuentes propias de esta solución. | — | no |
| `solucion_secciones_bloques.preguntas.fondo` | select | Color de fondo. Opciones: crema, rosa, beige, salvia, blanco | crema | sí |
| `solucion_secciones_bloques.preguntas.titulo` | text | Título del bloque. | ¡Respondemos a tus preguntas! | sí |
| `solucion_secciones_bloques.preguntas.items` | repeater | Preguntas. Con más de 5 aparece "Ver más". El diseño tiene 7. | — | sí |
| `solucion_secciones_bloques.preguntas.items.pregunta` | text | Pregunta. | ¿Cómo funciona el proceso? | sí |
| `solucion_secciones_bloques.preguntas.items.respuesta` | textarea | Respuesta (vacía: la pregunta no se muestra). | — | no |

**Criterios de aceptación**

- [x] Cumple los criterios comunes de `_shared.md`
- [x] `single-solucion.php` recorre los bloques con un `get_template_part('template-parts/pages/solucion/<layout>', null, $fila)` por bloque; un layout desconocido no rompe la página
- [x] Cada layout se ve igual al frame de su `Origen` con el contenido de esa landing
- [x] `lista` y `preguntas` con más de 5 ítems muestran 5 y el resto con "Ver más"; el botón tiene `aria-expanded` y sin JS se ve la lista completa
- [x] `galeria`: una diapositiva sin video es solo imagen; con video, el play tiene nombre accesible
- [x] `galeria` y `modal-etapa`: con un archivo MP4 en el campo, el play reproduce el `<video>` en el mismo lugar; el video no se pide hasta pulsar play y se detiene al cambiar de diapositiva o al cerrar el modal (F5-d; reemplazado por el siguiente)
- [x] (F5-e, `cdp-landing-video.mjs`) `galeria` y `modal-etapa`: con un enlace de Vimeo en el campo, el iframe de `player.vimeo.com` no se carga hasta pulsar play, reproduce en el mismo lugar y se quita al cambiar de diapositiva o al cerrar el modal
- [x] `preguntas` es un acordeón de wp-accordion (`<details>`), la primera abierta, sin enlaces dentro del título
- [x] `etapas`: cada "Más información" es un `<button>` que abre `modal-etapa` con los datos de su etapa
- [x] Los íconos de `iconos` y `beneficios` son SVG del tema con `aria-hidden="true"`; la decoración (nubes, destellos, corazón, "Z") no es campo y tiene `alt=""` o `aria-hidden`
- [x] En móvil ningún bloque tiene scroll horizontal y las grillas pasan a 1 columna

## Sección: relacionados

- **Origen:** `specs/figma/lectura/curso-angelita-pro/contenido-relacionado.ref.txt` (nodo 4013:14319; igual en A Dormir 4013:16012, Horarios 4013:19577 y Recién Nacidos 4013:18237)
- **Destino:** `template-parts/pages/solucion/relacionados.php`, `template-parts/components/producto-card.php`
- **Grupo:** ninguno
- **Skill:** wp-helper
- **Comportamiento:** siempre al final de la landing, sin campos: 3 soluciones distintas de la actual, automáticas (decisión de la F0), cada una en el componente `producto-card` en versión corta: la imagen de la tarjeta (`angelitozzz_solucion_imagen()`, ver la sección `tarjeta`), etiqueta = `solucion_hero_etiqueta` ("Curso Online", "Asesoría personalizada", "Nuevo" con destellos), nombre, edad = `solucion_tarjeta_edad` + " · $<precio de Woo>" ("Desde" con etapas), sin descripción ni beneficios, y botón fijo "Más información" a su landing. Título `h2` "También podría interesarte..." y bajada fijos del tema. Fondo rosa con lunas decorativas (`.fondo-lunas-rosa`, `src/img/relacionado-fondo-lunas.webp`). Con menos de 3 soluciones publicadas muestra las que haya; sin ninguna, la sección no se imprime. En F2 lleva las tarjetas del diseño fijas; la consulta es de wp-query (`angelitozzz_query_related()`). Móvil: 1 columna (2 en tablet).
- **Indicaciones del diseño:**
    - nota: Que rija 3 card de contenido relacionado.
    - (Nota de las 4 landings. En A Dormir Por Fin y Recién Nacidos Go el frame dibuja 2 tarjetas visibles y una tercera oculta; se siguen las 3 de la nota.)
- **Estado:** aplicado

**Campos ACF**

| Campo | Tipo | Descripción | Valor actual | Requerido |
| ----- | ---- | ----------- | ------------ | --------- |

**Criterios de aceptación**

- [x] Cumple los criterios comunes de `_shared.md`
- [x] Nunca aparece la solución actual entre las relacionadas
- [x] Las tarjetas usan `producto-card`, sin marcado propio de tarjeta
- [x] Una solución sin curso a la venta lleva la etiqueta "En preparación" (probado en el Local el 2026-11-24)

## Sección: modal-selecciona-edad

- **Origen:** `specs/figma/lectura/curso-horarios-ideales/modal-selecciona-edad.ref.txt` (nodo 3653:2355)
- **Destino:** `template-parts/modals/selecciona-edad.php`
- **Grupo:** ninguno
- **Skill:** wp-modal
- **Comportamiento:** solo con tipo de compra etapas (la solución tiene un bloque `etapas` con cursos); lo abre el botón de compra del hero y el de `galeria`. Modal de 568 px: título "Selecciona la edad de tu bebé", bajada "Por la compra de dos o tres cursos, consigue un precio especial." (textos fijos del tema), una casilla por etapa del bloque `etapas` (portada y "Categoría (edad)" del curso de esa etapa), y al pie "Total:" con el precio calculado (precio de Woo de cada curso, o el total de `solucion_compra_descuentos` si coincide la cantidad) y la franja "Estás ahorrando $…" (solo si hay ahorro). Empieza sin casillas marcadas (total $0, botón desactivado). "Agregar al carrito" es un `<button>` propio (no `boton` con `modal`, porque wp-modal no apila modales): agrega los cursos marcados, cierra el modal y abre el drawer (`src/js/modules/solucion-compra.js`). Las casillas son `<input type="checkbox">` reales con `<label>`, con el ID del producto de Woo de cada etapa como `value` (F5-b) (no un formulario de wp-form: no envía correo). En móvil (propuesta): ocupa el ancho con 16 px de margen. **Etapa sin curso a la venta** (decisión del usuario, 2026-11-20; `angelitozzz_solucion_a_la_venta()`, `inc/woocommerce/precios.php`): su casilla queda desactivada, con la fila al 50 % y "En preparación" bajo la edad, y no entra en el total. Si ninguna etapa se vende, el modal no se imprime (el hero muestra "Próximamente").
- **Estado:** aplicado

**Campos ACF**

| Campo | Tipo | Descripción | Valor actual | Requerido |
| ----- | ---- | ----------- | ------------ | --------- |

**Criterios de aceptación**

- [x] Cumple los criterios comunes de `_shared.md`
- [x] Es un modal de wp-modal con `title`, sin `open` en el `<dialog>`
- [x] El total y el ahorro se recalculan al marcar o desmarcar, y se anuncian (`aria-live="polite"`)
- [x] Con 2 etapas marcadas el total es $67 y el ahorro $7; con 3, $97 y $14 (con los precios de prueba)
- [x] Una etapa sin curso queda desactivada con "En preparación" y no suma al total; su modal dice "En preparación" (probado en el Local el 2026-11-24)

## Sección: modal-etapa

- **Origen:** `specs/figma/lectura/curso-horarios-ideales/modal-etapas.ref.txt` (nodo 3752:5964)
- **Destino:** `template-parts/modals/etapa.php`
- **Grupo:** ninguno
- **Skill:** wp-modal
- **Comportamiento:** uno por etapa (id `etapa-<n>`), lo abre su "Más información". Modal de 620 px: arriba, si la etapa tiene video (`modal_video`), la portada del video (componente `video-portada`) con botón play y botón cerrar circular flotando encima; al pulsar play se carga el video de Vimeo en el mismo lugar (del 2026-11-25 al 2026-11-27 fue un archivo MP4 o WebM). Desde el 2026-11-29 (decisión del usuario) no hay campo de portada: es la "Imagen de portada" del curso de la etapa (sin ella, la imagen "not found"). Sin video, el modal empieza en el antetítulo. Figma no tiene encabezado: el `title` del modal va oculto (`title_hidden`) y el título se repite visible debajo de la portada. Debajo: antetítulo (`modal_antetitulo` del bloque), título, texto, precio de Woo del curso ("$37 USD") con la escala de `solucion_compra_descuentos` debajo ("2 cursos $67 · 3 cursos $97") y "Agregar al carrito" (agrega ese curso y abre el drawer). Al cerrar, el video se detiene. En móvil (propuesta): ocupa el ancho con 16 px de margen. **Etapa sin curso a la venta** (decisión del usuario, 2026-11-20; `angelitozzz_solucion_a_la_venta()`, `inc/woocommerce/precios.php`): el botón dice "En preparación", desactivado y sin flecha, sin precio ni escala de descuento. El modal y su "Más información" se mantienen.
- **Estado:** aplicado

**Campos ACF**

| Campo | Tipo | Descripción | Valor actual | Requerido |
| ----- | ---- | ----------- | ------------ | --------- |

**Criterios de aceptación**

- [x] Cumple los criterios comunes de `_shared.md`
- [x] Es un modal de wp-modal con `title`, sin `open` en el `<dialog>`
- [x] (F5-e, `cdp-landing-video.mjs`) El iframe de Vimeo (`modal_video`) no se carga hasta pulsar play y se quita al cerrar
- [x] La escala de descuento sale de `solucion_compra_descuentos`, no está escrita en la plantilla

## Sección: drawer-carrito

- **Origen:** `specs/figma/lectura/curso-a-dormir-por-fin/drawer-carrito.ref.txt` (nodo 3752:5054)
- **Destino:** `template-parts/modals/carrito.php`, `template-parts/components/carrito-contenido.php`, `inc/woocommerce/carrito.php`, `src/js/modules/carrito.js`, `footer.php`
- **Grupo:** ninguno
- **Skill:** wp-modal
- **Comportamiento:** se imprime una vez en `footer.php`, en todo el sitio. Panel lateral derecho de 480 px y alto completo (`drawer` de wp-modal). Se abre al agregar un curso al carrito (desde cualquier landing) y desde el ícono del carrito del header. Contenido: título "Resumen de compra", los cursos del carrito (miniatura, "Curso", nombre, duración del acceso, precio, botón eliminar con nombre accesible), "Te puede interesar también" con una solución sugerida (su tarjeta en versión chica, con "Agregar") y al pie, fijo, "Subtotal" con el monto, "Ir a pagar" (`boton` frambuesa, al checkout) y "Seguir comprando" (cierra el drawer). Carrito vacío: "Tu carrito está vacío." y "Seguir comprando". "Ir a pagar" lleva a `/finalizar-compra/`. Los textos son fijos del tema; los datos, del carrito de Woo. En la F4 se maqueta con los datos del diseño fijos; se conecta con wp-woocommerce (mini carrito que se actualiza solo). La sugerida se elige igual que los relacionados (una solución que no esté en el carrito). En móvil (propuesta): pantalla completa (`mobile` `fullscreen`).
- **Estado:** aplicado

**Campos ACF**

| Campo | Tipo | Descripción | Valor actual | Requerido |
| ----- | ---- | ----------- | ------------ | --------- |

**Criterios de aceptación**

- [x] Cumple los criterios comunes de `_shared.md`
- [x] Es un drawer de wp-modal con `title` "Resumen de compra", sin `open`, que devuelve el foco al botón que lo abrió
- [x] El pie (subtotal y botones) queda fijo abajo y la lista hace scroll si no entra
- [x] Con el carrito vacío muestra un mensaje y "Seguir comprando", sin subtotal

## Orden de cada landing

Contenido inicial de las 4 soluciones (F3). El "valor actual" de las tablas es el de A Dormir Por Fin; los textos de las demás están en `specs/figma/lectura/<landing>.json` (sección por sección) y se cargan tal cual, salvo las correcciones de las notas de página.

| Solución | Slug | `tipo` (Tipo de landing) | Hero | Bloques (en orden) |
| -------- | ---- | ------ | ---- | ------------------ |
| Angelita Pro | `angelita-pro` | unico (su curso es de suscripción) | etiqueta "Nuevo" (destellos), título "Angelita Pro", subtítulo "Coach de sueño con IA · 4 a 24 meses", datos: reloj "2 semanas 24/7", whatsapp "WhatsApp"; botón "Quiero a Angelita"; regalo sí; sin foto propia (usa la imagen "not found") | iconos (para-ti, corazón, 5 ítems) · lista (qué incluye, sin foto, 5 ítems) · beneficios (cómo funciona, fondo crema, caja beige, 3: libro, diamante, video) · galeria (conoce por dentro, 1 diapositiva, botón "Quiero a Angelita" sin precio) · testimonios ("¡Historias reales de mamás felices!") · preguntas (5) |
| A Dormir Por Fin | `a-dormir-por-fin` | whatsapp (asesoría, sin curso; precio 399) | valores de las tablas; datos: reloj "3 semanas", barbara "Con Bárbara"; botón de compra a WhatsApp, sin regalo ni cupón | comparacion · iconos (para-ti, corazón, 7 ítems + "NO es para ti") · lista (qué incluye, con foto, 5) · beneficios (además incluye, 2) · experiencia · pasos · testimonios · preguntas (7) |
| Horarios Ideales | `horarios-ideales` | etapas | etiqueta "Curso Online", subtítulo corregido "Curso Online · 4 a 36 meses", datos: reloj "3 semanas"; precio "Desde $37 USD"; regalo sí | etapas (3, con sus modales; solo el de 4 a 9 meses tiene texto y portada en el diseño) · iconos (para-ti, sin corazón, 6) · lista (qué aprenderás, fondo rosa, 6) · beneficios (además incluye, fondo rosa, caja crema, 3) · testimonios · preguntas (5); descuentos: 2 → 67, 3 → 97 |
| Recién Nacidos Go | `recien-nacidos-go` | unico | etiqueta corregida "Curso Online", subtítulo "Curso Online · 0 a 12 semanas", sin datos; WhatsApp "¿Tienes preguntas? Escríbeme por WhatsApp"; regalo sí | iconos (porque este curso, con bajada y títulos de ítem, 3) · lista (qué aprenderás, fondo blanco, 9) · galeria (así se ve por dentro, botón "Comprar ahora" con precio) · testimonios · preguntas (5) |

Pendiente para revisar (no bloquea la aprobación):

- La nota del hero de los heros de A. Pro, Horarios y Recién Nacidos dice "Precio de lanzamiento (antes $97) · 7 días de prueba completa": con el precio de Woo, la parte del precio se arma sola, y desde el 2026-12-07 "7 días de prueba completa" es el texto del interruptor "7 días de prueba" de cada curso (antes, el campo `solucion_hero_nota`, que se quitó).
- "Semanas adicionales a $27 USD cada una" (lista de Angelita Pro) es texto, no un producto: si se venden semanas extra, se define en la F5.
