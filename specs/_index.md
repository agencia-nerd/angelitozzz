# Specs de Angelitozzz

Generado con design-import 1.14.0 el 2026-11-05.

Estados: `pendiente` (por revisar), `aprobado` (se puede aplicar), `descartado` (no se aplica), `aplicado` (ya está en el tema).

Antes de las páginas, revisa y aprueba [\_shared.md](_shared.md): tokens, componentes compartidos y nomenclatura.

| Página                               | Spec                                                       | Plantilla                                 | Estado   |
| ------------------------------------ | ---------------------------------------------------------- | ----------------------------------------- | -------- |
| Inicio                               | [home.md](home.md)                                         | `front-page.php`                          | aplicado |
| Conoce a Bárbara                     | [conoce-a-barbara.md](conoce-a-barbara.md)                 | `pages/template-conoce-a-barbara.php`     | aplicado |
| Contacto                             | [contacto.md](contacto.md)                                 | `pages/template-contacto.php`             | aplicado |
| Mundo Angelitozzz                    | [mundo-angelitozzz.md](mundo-angelitozzz.md)               | `pages/template-mundo-angelitozzz.php`    | aplicado |
| Preguntas frecuentes                 | [preguntas-frecuentes.md](preguntas-frecuentes.md)         | `pages/template-preguntas-frecuentes.php` | aplicado |
| Blog                                 | [blog.md](blog.md)                                         | `home.php`                                | aplicado |
| Artículo del blog                    | [articulo-blog.md](articulo-blog.md)                       | `single.php`                              | aplicado |
| Entrada del blog                     | [entrada.md](entrada.md)                                   | ninguna                                   | aplicado |
| Soluciones de sueño                  | [soluciones-de-sueno.md](soluciones-de-sueno.md)           | `archive-solucion.php`                    | aplicado |
| Solución (landing)                   | [solucion.md](solucion.md)                                 | `single-solucion.php`                     | aplicado |
| Testimonios                          | [testimonios.md](testimonios.md)                           | `archive-testimonio.php`                  | aplicado |
| Testimonio                           | [testimonio.md](testimonio.md)                             | ninguna                                   | aplicado |
| Ajustes del sitio                    | [opciones.md](opciones.md)                                 | `header.php`                              | aplicado |
| Carrito                              | [carrito.md](carrito.md)                                   | `woocommerce/cart/cart.php`               | aplicado |
| Checkout                             | [checkout.md](checkout.md)                                 | `woocommerce/checkout/form-checkout.php`  | aplicado |
| Iniciar sesión                       | [iniciar-sesion.md](iniciar-sesion.md)                     | `pages/template-iniciar-sesion.php`       | aplicado |
| Crear cuenta                         | [crear-cuenta.md](crear-cuenta.md)                         | `pages/template-crear-cuenta.php`         | aplicado |
| Recuperar contraseña                 | [recuperar-contrasena.md](recuperar-contrasena.md)         | `pages/template-recuperar-contrasena.php` | aplicado |
| Mi cuenta                            | [usuario-escritorio.md](usuario-escritorio.md)             | `pages/template-cuenta.php`               | aplicado |
| Cuenta: mi perfil                    | [usuario-mi-perfil.md](usuario-mi-perfil.md)               | `pages/template-cuenta.php`               | aplicado |
| Cuenta: cursos inscritos             | [usuario-cursos.md](usuario-cursos.md)                     | `pages/template-cuenta.php`               | aplicado |
| Cuenta: historial de pedidos         | [usuario-historial-pedido.md](usuario-historial-pedido.md) | `pages/template-cuenta.php`               | aplicado |
| Cursos: modelo de datos              | [cursos-datos.md](cursos-datos.md)                         | ninguna                                   | aprobado |
| Lección                              | [leccion.md](leccion.md)                                   | `single-leccion.php`                      | aplicado |
| Administrador                        | [admin-escritorio.md](admin-escritorio.md)                 | `pages/template-administrador.php`        | aplicado |
| Administrador: cursos                | [admin-cursos.md](admin-cursos.md)                         | `pages/template-administrador.php`        | aplicado |
| Administrador: constructor de cursos | [admin-constructor.md](admin-constructor.md)               | `pages/template-administrador.php`        | aplicado |
| Canjear regalo                       | [canjear-regalo.md](canjear-regalo.md)                     | `pages/template-canjear-regalo.php`       | aplicado |
| Gracias por tu compra                | [gracias.md](gracias.md)                                   | `woocommerce/checkout/thankyou.php`       | aplicado |
| Página no encontrada (404)           | [error-404.md](error-404.md)                               | `404.php`                                 | aplicado |
| Archivos privados (wp-admin)         | [archivos-privados.md](archivos-privados.md)               | ninguna                                   | aprobado |
| Correos (10)                         | [correos.md](correos.md)                                   | `woocommerce/emails/`                     | aplicado |

<!-- design-import:paginas:fin -->

**Nota (2026-11-18).** `aplicado` quiere decir que el diseño ya está en el tema. No quiere decir que la página funcione de punta a punta.

Desde la F5-c (2026-11-19) ninguna página aplicada espera lógica pendiente del plugin: gracias muestra los códigos de regalo y canjear regalo tiene su acción.

**Archivos privados (2026-11-25).** Solución, Cursos: modelo de datos, Lección y Administrador: constructor vuelven a `aprobado` por el cambio de los videos (de Vimeo a archivos privados del sitio) y de los materiales (más tipos que PDF). Lo ya hecho de esas páginas sigue funcionando; solo las secciones en `aprobado` dentro de cada spec cambian. Se aplican en los bloques 2 a 5 de `plan/checklist-cursos.md` → "F5-d". Al cerrar el bloque 4 (4c, 2026-11-25) pasan a `aplicado` Lección y Administrador: constructor. Siguen en `aprobado` las secciones con criterios que solo se comprueban en producción o con un video real (Safari de iPhone, un video de 1 GB, la duración de un MP4 de HandBrake, borrar un archivo grande): `cursos-datos.md` → `leccion`, `acceso` y `archivos-privados`, y `archivos-privados.md`. Con el bloque 5 (2026-11-26, plugin 0.11.0, sin Vimeo) pasan a `aplicado` Solución y `cursos-datos.md` → `funciones-publicas`.

**Vimeo vuelve (2026-11-27, F5-e).** La clienta tiene sus videos en Vimeo (plan Plus) y no quiere pagar otro servicio: el video de una lección puede ser un enlace de Vimeo (por defecto) o un archivo privado, y los videos de venta de las landings vuelven a ser enlaces de Vimeo. Solución, Lección, Administrador: constructor y Cursos: modelo de datos quedaron en `aprobado` mientras duró la F5-e. Al cerrarla (2026-11-27; plugin 0.14.1, auditoría dirigida sin hallazgos) pasan a `aplicado` Solución, Lección y Administrador: constructor. Cursos: modelo de datos sigue en `aprobado` por las secciones que solo se comprueban en producción (nota "Archivos privados"). El detalle está en `plan/checklist-cursos.md` → "F5-e".

**Entradas del blog viejo (2026-12-01).** Se importaron al Local las 24 entradas del listado de `angelitozzz.com/blog-y-noticias/`: solo el texto (párrafos, subtítulos, listas y negritas), la cita final "¡SUSCRIBETE A «MUNDO ANGELITOZZZ»…" como `blockquote`, las categorías Bebés 0 – 4 meses, Bebés 4 – 24 meses, Bebés 24 meses – 4 años y Especiales, y su imagen destacada en WebP. Conservan el slug y la fecha del sitio viejo. Desde el 2026-12-02 (blog nuevo, fase B) las entradas viven en `/<entrada>/`, la misma URL del sitio viejo, y las categorías en `/category/<slug>/` (`inc/enlaces-permanentes.php`, versión 8). La reorganización completa del blog está en `specs/plan/blog-mapa.md`.

**Blog completo (2026-12-02, fase C).** Se importaron las 68 entradas que faltaban con el mismo criterio (solo texto; se quitaron los GIF de Giphy) y su imagen destacada en WebP; quedan las 92 del mapa, cada una con una sola de las 10 categorías nuevas, y sus edades, series y etiquetas de tema. Los títulos son los del PDF. Las 4 categorías viejas y "Sin categoría" se borraron; la categoría por defecto es "Fundamentos del sueño". Tres entradas de sueño seguro no tienen imagen destacada (tampoco en producción). La importación se hizo con una herramienta temporal ya borrada.

- [x] **Enlaces dentro del texto** (resuelto en la fase C): los 111 enlaces al sitio viejo de las 92 entradas apuntan a la URL nueva (artículos a su misma URL; cursos y productos a su solución; `?s=` al buscador del blog; etiquetas viejas a su equivalente). Los de `nas.io/mundo-angelitozzz` se quedan como en producción (decisión del usuario, 2026-12-02).

El avance real está en `plan/checklist-cursos.md`. La línea "Generado con design-import 1.14.0" es la versión con la que se crearon los specs; hoy el proyecto usa design-import 1.19.0 (`CLAUDE.md`).
