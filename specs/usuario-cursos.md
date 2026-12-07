# Página: Cuenta: cursos inscritos

- **Resumen:** La alumna ve todos sus cursos, los que lleva en curso y los que terminó, con su avance, y entra a seguir aprendiendo.
- **Fuente:** `figma:usuario-cursos`
- **Plantilla:** `pages/template-cuenta.php`
- **Tipo:** estática
- **Contenido:** ninguno
- **Secciones (en orden):** seccion-entera
- **Skills usadas:** wp-helper (imágenes). Los datos son del plugin `angelitozzz-cursos`
- **Grupo ACF:** ninguno
- **Ubicación:** ninguna
- **Padre:** ninguno
- **Página WP:** ninguna
- **Notas de página:**
    - Cuenta propia (sin Tutor LMS desde 2026-11-13): página `/cuenta/` con la plantilla `pages/template-cuenta.php`, que comparte el marco y el menú lateral `cuenta-menu` (`_shared.md`) y carga la vista de la URL (`/cuenta/`, `/cuenta/perfil/`, `/cuenta/cursos/`, `/cuenta/pedidos/`, endpoints que registra el plugin `angelitozzz-cursos`). Sin sesión, redirige a `/iniciar-sesion/` con `redirect_to`. "Mi cuenta" de Woo (`/mi-cuenta/`) redirige aquí. Los datos los da el plugin con sus funciones públicas `angelitozzz_cursos_*`, siempre de la usuaria con sesión (nunca de un ID recibido en la URL).
    - Vista `/cuenta/cursos/` con 3 pestañas: Inscritos (todos), Activos y Completados (`?pestana=inscritos|activos|completados`, valor de una lista permitida).
    - Decisión del usuario (2026-11-13): las vistas "Cursos inscritos" y "Completados" que faltan en el diseño son propuesta con la misma tarjeta; cambia el pie (ver `Comportamiento`). Cada pestaña muestra su número.
    - El ítem del menú "Cursos inscritos" abre la pestaña "Cursos activos", como en el diseño.
    - Sin campos ACF. `h1`: el nombre de la alumna en el menú. Título SEO "Mis cursos | Angelitozzz", con `noindex`.
    - Cintillo, header y footer salen de `header.php` y `footer.php`. Sin frame móvil: el móvil es una propuesta.
    - Aplicado en la F4, bloque 5 (2026-11-14): sin `?pestana=` (o con un valor que no está en la lista) se abre Cursos activos, como en el diseño; la página del listado va en `?pagina=` (`paginate_links()` con `.paginacion`); la vista lleva un `h2` "Mis cursos" solo para lectores, porque los títulos de las tarjetas son `h3`.
- **Estado:** aplicado

## Sección: seccion-entera

- **Origen:** `specs/figma/lectura/usuario-cursos/seccion-entera.ref.txt` (nodo 4164:25446: menú 4164:25448, cursos activos 4164:25480)
- **Destino:** `pages/template-cuenta.php`, `template-parts/pages/cuenta/cursos.php`, `template-parts/components/cuenta-menu.php`, `template-parts/components/cuenta-pestanas.php`, `template-parts/components/curso-progreso-card.php`
- **Grupo:** ninguno
- **Skill:** wp-helper
- **Comportamiento:** menú `cuenta-menu` con "Cursos inscritos" activo. Pestañas `cuenta-pestanas` "Cursos inscritos", "Cursos activos" y "Completados" (ícono arriba, número al lado del texto: propuesta), que son enlaces (`?pestana=`), no JS. Grilla de 3 columnas (separación 20) de `curso-progreso-card` variante `vertical` (355 px, borde beige, radio 20): foto 353 × 190, título (`h3`), ícono libro con "N de M lecciones" (`--text-caption`, `--color-tinta-suave`), extracto, "Progreso" con porcentaje, barra y botón al pie. **Pie por estado:** en progreso, `boton` "Continuar curso" (a la última lección vista); en 0 %, "Empezar curso" (a la primera lección); completado (propuesta), barra al 100 %, `etiqueta` "Completado" junto al título y `boton` secundario "Volver a ver". **Renovar (F6, propuesta sin Figma, 2026-11-26):** si la tarjeta trae `renovar_url` (curso de suscripción con el acceso a 15 días o menos de vencer, `cursos-datos.md` → `renovacion`), sobre el pie la línea "Tu acceso vence el <fecha>" (`--text-caption`, `--color-acento`) y, junto al botón del avance, `boton` secundario "Renovar" sin flecha, que lleva al checkout con el producto. También en la tarjeta horizontal del escritorio. **Inscritos** muestra todos con su pie; **Activos**, los que están entre 1 % y 99 % (y los en 0 %); **Completados**, los terminados. Sin cursos en una pestaña (propuesta): "Aún no tienes cursos aquí" y, en Inscritos, `boton` "Ver soluciones de sueño". Paginación (números) solo con más de 9 cursos. La grilla del diseño desborda 14 px: la altura la da el contenido. Móvil (propuesta): menú arriba, pestañas en fila con scroll propio, tarjetas en 1 columna (2 en tablet). **Reembolso (plugin 0.22.0, propuesta sin Figma, 2026-12-07):** si la tarjeta trae `reembolso` con estado `disponible` (curso con 7 días de prueba, primera compra, `cursos-datos.md` → `reembolsos`), bajo los botones va el enlace discreto "Solicitar reembolso (hasta el <fecha>)", que abre el modal `template-parts/modals/solicitar-reembolso.php` (wp-modal, 560 px: plazo, aviso de que se pierde el acceso, "¿Nos cuentas por qué? (opcional)", "Cancelar" y "Enviar solicitud"); es un formulario POST sin JS. Con `solicitado`, el texto "Solicitud de reembolso enviada: te escribiremos por correo." La vuelta muestra el mensaje del plugin arriba de las pestañas (`aviso-formulario`).
- **Indicaciones del diseño:**
    - nota: drawer https://www.figma.com/design/FumWuCPT1PPDg5vBTYoufA/Benchmark-Angelitozzz?node-id=4164-25448&t=lySNWh2dFHTQgiTC-4
    - cursos activos es : https://www.figma.com/design/FumWuCPT1PPDg5vBTYoufA/Benchmark-Angelitozzz?node-id=4164-25480&t=lySNWh2dFHTQgiTC-4
    - nota: falta vista para Cursos inscritos y Completados, tu diseñalo y proponmelo
- **Estado:** aplicado

**Campos ACF**

| Campo | Tipo | Descripción | Valor actual | Requerido |
| ----- | ---- | ----------- | ------------ | --------- |

Contenido del diseño (del plugin, no campos): 5 cursos (Horarios 9 a 15 meses 10/12 80 %, Recién Nacidos Go 1/11 10 %, Angelita Pro 13/14 90 %, Horarios 4 a 9 meses 7/14 50 %, Horarios 15 a 36 meses 3/13 20 %).

**Criterios de aceptación**

- [x] Cumple los criterios comunes de `_shared.md`
- [x] Solo se listan los cursos de la usuaria con sesión; una pestaña desconocida en la URL vuelve a la de por defecto (Cursos activos, como en el diseño)
- [x] Las 3 pestañas muestran su número y la activa lleva `aria-current="page"`
- [x] El botón de cada tarjeta cambia según el avance (Empezar, Continuar, Volver a ver)
- [x] La barra es accesible (`<progress>` nativo, rol progressbar implícito) y su ancho es el porcentaje real
- [x] Cada pestaña sin cursos muestra su estado vacío
- [x] En móvil las tarjetas van en 1 columna, sin scroll horizontal
- [x] Un curso de suscripción por vencer muestra "Tu acceso vence el <fecha>" y "Renovar", que lleva al checkout con el producto; los demás cursos no (F6; PHPUnit y `cdp-renovar.mjs` a 1440 y 390 px, 2026-11-26)
