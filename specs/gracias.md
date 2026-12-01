# Página: Gracias por tu compra

- **Resumen:** Confirmación que WooCommerce muestra al terminar de pagar (`/finalizar-compra/order-received/<pedido>/`). La alumna ve qué cursos ya tiene y cómo empezar; si compró para regalar, recibe el código para compartir. Después, la invitación al mes gratis en Mundo Angelitozzz.
- **Fuente:** `figma:gracias`
- **Plantilla:** `woocommerce/checkout/thankyou.php`
- **Tipo:** estática
- **Contenido:** ninguno
- **Secciones (en orden):** confirmacion, regalo-listo, mes-gratis-mundo
- **Skills usadas:** wp-helper (enlaces del banner) y wp-woocommerce (funciones y hooks de Woo, F5-b)
- **Grupo ACF:** ninguno
- **Ubicación:** ninguna
- **Padre:** ninguno
- **Notas de página:**
    - Sobre lo de gracias tu me lo púedes proponer por favor.
    - Solo `regalo-listo` tiene diseño en Figma (nodo 3649:1702). `confirmacion` y los estados de pago son una propuesta que reutiliza la misma tarjeta (`confirmacion-tarjeta`); `mes-gratis-mundo` reutiliza `banner-mundo`.
    - No es una página de WordPress: es el endpoint `order-received` del checkout de Woo. Plantilla sobrescrita `woocommerce/checkout/thankyou.php` (anotada en `specs/plan/sobrescrituras.md`), que conserva `woocommerce_before_thankyou` y `woocommerce_thankyou` (este último imprime el detalle del pedido de Woo y lo que agregue la pasarela; el tema oculta el detalle con un filtro solo si la pasarela no lo necesita, a revisar con Openpay en la F5-b).
    - Qué secciones se ven según el pedido: solo cursos para ella → `confirmacion` y `mes-gratis-mundo`; solo regalos → `regalo-listo` (una tarjeta por regalo) sin `mes-gratis-mundo`; pedido mixto → las tres, en ese orden. Pago pendiente o fallido, o pedido cancelado o reembolsado → solo `confirmacion` en su estado.
    - El primer título visible es el `h1` de la página (el de `confirmacion` o, si no hay, el de la primera tarjeta de regalo); los siguientes son `h2`. Título SEO "Gracias por tu compra | Angelitozzz", con `noindex` (lo pone Woo).
    - Toda compra tiene cuenta (`checkout.md`), así que la alumna llega con su sesión iniciada; Woo además comprueba la clave del pedido en la URL.
    - Sin campos ACF propios: los textos son fijos del tema (text domain `angelitozzz`); el banner usa el mes gratis de cada curso (`cursos-datos.md` → `_angelitozzz_mundo`).
    - Fondo crema `--color-fondo`, tarjetas centradas con 32 px entre ellas. Cintillo, header y footer salen de `header.php` y `footer.php`. Sin frame móvil: el móvil es una propuesta.
- **Estado:** aplicado

## Sección: confirmacion

- **Origen:** propuesta sin Figma, con la tarjeta de `specs/figma/lectura/gracias/regalo-listo.ref.txt` (nodo 3649:1702) y la de `specs/figma/lectura/canjear-regalo/canjeado.ref.txt` (nodo 3677:1971)
- **Destino:** `woocommerce/checkout/thankyou.php`, `template-parts/pages/gracias/confirmacion.php`, `template-parts/components/confirmacion-tarjeta.php`
- **Grupo:** ninguno
- **Skill:** ninguna
- **Comportamiento:** componente `confirmacion-tarjeta`, con los cursos del pedido que no son regalo (líneas con `_angelitozzz_curso_id`, datos del plugin):
    - **Pagado** (`processing` o `completed`): ícono check, pastilla verde "✓ Compra exitosa", `h1` "¡Gracias por tu compra, <nombre>!" (nombre de la facturación), texto "Ya tienes acceso a tu curso. Te enviamos el detalle de tu pedido por correo." (en plural si son varios: "a tus cursos"). Una caja crema por curso (igual a la caja de acceso de `canjeado`): "<curso> · Acceso por <duración>" (o "Acceso ilimitado"). Con un curso, `boton` frambuesa "Empezar el curso" a su primera lección; con varios, "Ir a Mis cursos" (`/cuenta/cursos/`). Debajo, el enlace subrayado "Ver mi pedido" al historial de la cuenta (`/cuenta/pedidos/`).
    - **Pago pendiente** (`pending` u `on-hold`, por ejemplo mientras Openpay confirma un pago con 3D Secure): sin ícono, pastilla neutra "Pago en revisión" (fondo `--color-neutro`, texto `--color-marca`), `h1` "Estamos confirmando tu pago", texto "Te avisaremos por correo apenas se confirme y tu curso aparecerá en tu cuenta." y el enlace "Ver mi pedido".
    - **Pago fallido** (`failed`): sin ícono, pastilla neutra "Pago no realizado", `h1` "No pudimos procesar tu pago", texto "No se hizo ningún cobro. Puedes intentarlo de nuevo con otra tarjeta." y `boton` frambuesa "Intentar de nuevo" (`$order->get_checkout_payment_url()`).
    - **Pedido sin efecto** (`cancelled` o `refunded`; decisión del usuario, 2026-11-18): por ejemplo, alguien vuelve a abrir este enlace después de una devolución por la garantía de 7 días. Sin ícono, pastilla neutra "Pedido cancelado" o "Pedido reembolsado", `h1` "Este pedido fue cancelado" o "Este pedido fue reembolsado", texto "El acceso a sus cursos ya no está activo. Si tienes dudas, escríbenos.", enlace "Ver mi pedido" y el botón de WhatsApp de Ajustes del sitio (`angelitozzz_whatsapp()`, sin número no se muestra). Sin banner de Mundo ni códigos de regalo.
    - El acceso real lo da el plugin con el pedido pagado (`cursos-datos.md` → `puente-woo`); la página solo lo muestra. Si la inscripción aún no existe al cargar (la pasarela avisa unos segundos después), se muestra igual el estado pagado: el botón lleva a la lección y la lección comprueba el acceso.
    - Los hooks de Woo están en su lugar (`woocommerce_before_thankyou`, `woocommerce_thankyou_<método>`, `woocommerce_thankyou`); el tema quita de `woocommerce_thankyou` la tabla de detalle de Woo (`inc/woocommerce/plantillas.php`) y deja lo que agregue la pasarela (F5-b).
    - Valores sueltos: tarjeta de 720 px, padding 56/64, radio 24, 24 px entre bloques. Móvil (propuesta): la tarjeta ocupa el ancho con 16 px de margen y padding 32/24; el título baja a `--text-h3`.
- **Estado:** aplicado

**Campos ACF**

| Campo | Tipo | Descripción | Valor actual | Requerido |
| ----- | ---- | ----------- | ------------ | --------- |

**Criterios de aceptación**

- [x] Cumple los criterios comunes de `_shared.md`
- [x] Con un pedido pagado de un curso, muestra el curso, su duración y "Empezar el curso" a la primera lección
- [x] Con varios cursos, una caja por curso y el botón "Ir a Mis cursos"
- [x] Con pago pendiente o fallido no dice "Compra exitosa"; el fallido ofrece "Intentar de nuevo"
- [x] La plantilla conserva `woocommerce_before_thankyou`, `woocommerce_thankyou` y los demás hooks del original (F5-b)

Se verifica en la F5, con WooCommerce conectado:

- Un pedido de otra persona no se puede ver cambiando el número en la URL (lo controla la clave del pedido de Woo)

## Sección: regalo-listo

- **Origen:** `specs/figma/lectura/gracias/regalo-listo.ref.txt` (nodo 3649:1702)
- **Destino:** `template-parts/pages/gracias/regalo-listo.php`, `template-parts/components/confirmacion-tarjeta.php`, `src/js/modules/copiar-codigo.js`
- **Grupo:** ninguno
- **Skill:** ninguna
- **Comportamiento:** una tarjeta `confirmacion-tarjeta` por cada curso comprado como regalo en un pedido pagado (el código lo genera el plugin al pagarse el pedido, `cursos-datos.md` → `regalo`):
    - Ícono de regalo (56 px, decorativo), pastilla verde "✓ Compra exitosa", título "¡Tu regalo está listo!" (`h1` si es la primera tarjeta de la página, `h2` si va después de `confirmacion`).
    - Texto: "Regalaste <curso>. Te enviamos este código por correo: compártelo con quien quieras y podrá entrar al curso con él.".
    - Caja del código: fondo `--color-fondo`, borde punteado de 2 px `--color-terracota`, radio 12, padding 18/24; el código centrado en `2026/Code` (Barlow Condensed 600, 34 px, interlineado 1.2, espaciado 2.72 px; valor suelto de esta sección), `--color-marca`, seleccionable.
    - `boton` frambuesa con flecha "Copiar código" (`<button type="button">`): copia el código al portapapeles y avisa "Código copiado" en una región `aria-live="polite"`; el texto del botón vuelve a "Copiar código" a los 2 segundos. Sin la API del portapapeles (sitio sin https, como el Local) copia con el método clásico del navegador (F5-c); sin JavaScript, el código se puede seleccionar a mano.
    - Nota (`--text-nota`, `--color-tinta-suave`): "El código es válido por 6 meses desde la compra. El acceso al curso empieza el día del canje.".
    - Pago pendiente o fallido: no se muestra (el código aún no existe).
    - El mismo código llega a quien compra en un correo aparte, "Código de regalo", uno por regalo (plugin 0.19.0, `correos.md` → 3; antes iba dentro del correo del pedido).
    - Móvil (propuesta): como `confirmacion`; el código va siempre en una línea, sin partirse: con el formato `ANGZ-XXXX-XXXX-XXXX` (plugin 0.7.4) la letra baja con el ancho de la pantalla (`min(28px, 5,2vw)`, unos 20 px a 390 px de ancho) y el padding lateral pasa a 16 px (2026-11-24).
- **Indicaciones del diseño:**
    - nota: cuando alguien regala el curso.
- **Estado:** aplicado

**Campos ACF**

| Campo | Tipo | Descripción | Valor actual | Requerido |
| ----- | ---- | ----------- | ------------ | --------- |

**Criterios de aceptación**

- [x] Cumple los criterios comunes de `_shared.md`
- [x] Un pedido pagado con un regalo muestra su código; con dos regalos, dos tarjetas con códigos distintos
- [x] "Copiar código" copia el código y lo anuncia a lectores de pantalla
- [x] Un pedido solo de regalos no muestra el bloque de Mundo

Verificado en la F5-c (2026-11-19, en el Local):

- [x] El código de la página es el mismo del correo

## Sección: mes-gratis-mundo

- **Origen:** componente `banner-mundo` de `_shared.md` (nodo 3586:1518, en `specs/figma/lectura/leccion/`); propuesta sin Figma para esta página
- **Destino:** `template-parts/components/banner-mundo.php`
- **Grupo:** ninguno
- **Skill:** wp-helper
- **Comportamiento:** componente `banner-mundo` con `variante` `confirmacion` y el título "Espera — hay algo más esperándote" (`h2`); el texto, el pie, el botón y el enlace salen del curso (`_angelitozzz_mundo`, desde el 2026-11-30), y el enlace abre en pestaña nueva con `angelitozzz_link`. Se muestra solo si el pedido está pagado y tiene al menos un curso que no es regalo y que incluye el mes gratis con enlace (el interruptor `mes_mundo` del constructor, que decide Bárbara; decisión del usuario, 2026-11-19). Un bloque por cada enlace distinto con `angelitozzz_cursos_mundo_de_pedido()`: si varios cursos comparten el enlace, un solo bloque con los textos del primero (decisión del usuario, 2026-11-30). Quien recibe un regalo ve el banner en su primera lección (`leccion.md`). El correo del pedido (la boleta, `correos.md` → 1) lleva el mismo bloque con la misma regla, después del botón "Ver mi pedido" (`inc/woocommerce/correos.php`). Un curso sin enlace no da bloque. Ancho igual al de las tarjetas (720 px). Móvil: el del componente.
- **Estado:** aplicado

**Campos ACF**

| Campo | Tipo | Descripción | Valor actual | Requerido |
| ----- | ---- | ----------- | ------------ | --------- |

**Criterios de aceptación**

- [x] Cumple los criterios comunes de `_shared.md`
- [x] Aparece con un curso propio pagado y no aparece con un pedido solo de regalos ni con pago pendiente
- [x] No aparece si ningún curso propio del pedido tiene el mes gratis marcado (F5-c)
- [x] Sin enlace en Ajustes del sitio no se imprime nada
