# Correos del sitio

- **Resumen:** Los 10 correos que el sitio manda a la clienta (compra, cursos, cuenta y formularios), con el diseño de Figma. Este archivo mapea cada uno: qué lo dispara, quién lo envía hoy, qué falta y qué hay que decidir. No es una página: no tiene plantilla de página ni grupo ACF.
- **Fuente:** `figma:correos` (enlaces en `specs/figma/enlaces/correos.md`). Frames de 600 px de ancho, sin versión móvil (en el móvil el correo se encoge al ancho de la pantalla).
- **Analizado:** 2026-11-30, con capturas de los 10 frames y el código del tema y del plugin 0.18.0.
- **Aplicado:** 2026-12-01, tema y plugin 0.19.0. Lo que cambió respecto del análisis está en "Cómo quedó", al final.
- **Plantilla:** `woocommerce/emails/` (la caja y los correos de Woo que sobrescribe el tema); no es una página
- **Secciones (en orden):** correos
- **Skills usadas:** wp-woocommerce (plantillas de correo sobrescritas); los 8 correos de cursos y cuentas son del plugin `angelitozzz-cursos`
- **Notas de página:**
    - No es una página de WordPress ni tiene grupo ACF: los textos son fijos del tema y del plugin, y los asuntos y la casilla "Activar" se editan en WooCommerce → Ajustes → Correos.
    - Lo que falta probar (Gmail, Outlook y una compra real en el sandbox) está en `plan/checklist-cursos.md` → "Verificación".
- **Estado:** aplicado

## Checklist

| # | Correo | Nodo | Hoy | Quién lo dispara | Viable | Trabas |
| - | ------ | ---- | --- | ---------------- | ------ | ------ |
| 1 | [Boleta de compra](#1-boleta-de-compra) | 3745:3879 | existe, diseño de Woo + bloques del tema | WooCommerce (pedido pagado) | sí | la marca y los 4 dígitos de la tarjeta no se guardan; no es una boleta de SUNAT |
| 2 | [Bienvenida al curso](#2-bienvenida-al-curso) | 3745:3916 | no existe | plugin (`angelitozzz_cursos_inscrita`) | sí | falta decidir dónde lo edita Bárbara y cuándo no se manda (renovación) |
| 3 | [Código de regalo](#3-codigo-de-regalo) | 3745:3957 | existe dentro de la boleta | plugin (regalo pagado) | sí | decidir si sale aparte o sigue dentro de la boleta |
| 4 | [Cuenta creada](#4-cuenta-creada) | 3774:5202 | existe, diseño de Woo | WooCommerce (`customer_new_account`) | sí | el texto "la que elegiste al comprar" no sirve para todas las vías |
| 5 | [Restablecer contraseña](#5-restablecer-contrasena) | 3774:5224 | existe, texto plano | WordPress + filtro del plugin | sí | ninguna |
| 6 | [Contraseña actualizada](#6-contrasena-actualizada) | 3774:5242 | no existe | plugin (perfil y recuperar) | sí | ninguna |
| 7 | [Curso completado](#7-curso-completado) | 3774:5260 | no existe | plugin (al marcar la última lección) | sí | no hay evento "curso terminado": se agrega; mandar una sola vez |
| 8 | [Acceso por vencer](#8-acceso-por-vencer) | 3774:5281 | existe solo para Angelita Pro, sin diseño | plugin (tarea diaria) | sí | el diseño no tiene "Renovar"; hoy solo avisa a suscripciones |
| 9 | [Recibimos tu mensaje](#9-recibimos-tu-mensaje-contacto) | 3774:5300 | no existe | tema (`angelitozzz_form_submitted`) | sí, con un cambio | repetir el mensaje escrito abre la puerta al spam |
| 10 | [Suscripción al blog](#10-suscripcion-al-blog) | 3774:5318 | no existe | tema (`angelitozzz_form_submitted`) | a medias | no hay sistema que mande el blog ni enlace de baja |

Avance de cada correo:

- [x] 0. Estructura común (cabecera, pie, estilos) en `woocommerce/emails/`
- [x] 1. Boleta de compra
- [x] 2. Bienvenida al curso
- [x] 3. Código de regalo
- [x] 4. Cuenta creada
- [x] 5. Restablecer contraseña
- [x] 6. Contraseña actualizada
- [x] 7. Curso completado
- [x] 8. Acceso por vencer
- [x] 9. Recibimos tu mensaje (Contacto)
- [x] 10. Suscripción al blog
- Pendiente, en `plan/checklist-cursos.md` → "Verificación": revisarlos en Gmail y Outlook reales (en el Local solo se vieron en Mailpit y en Chrome) y una compra real en el sandbox (boleta, cuenta creada, bienvenida y, con regalo, el código).

## Estructura común

Todos los frames comparten la misma caja (600 px, radio 12 en las esquinas de afuera):

- **Cabecera:** fondo `--color-fondo` (`#f8f6f1`), 120 px de alto, logo centrado.
- **Banda del título** (todos menos la boleta): fondo `--color-neutro` (`#d7d0b5`) en bienvenida, cuenta, completado y contacto; `--color-fondo-rosa` (`#f1dbd5`) en regalo, restablecer, contraseña actualizada, por vencer y blog. Título en `--color-marca` (`#234549`), negrita, centrado; bajada opcional en cursiva. Decoraciones: destello blanco arriba a la izquierda y luna arriba a la derecha (en regalo, destello dorado y blanco).
- **Cuerpo:** fondo blanco, padding 40 px a los lados. Saludo "Hola, [Nombre]:" en negrita verde; texto en `--color-tinta`; notas pequeñas en `--color-tinta-suave` (`#6b6b6b`).
- **Tarjeta de datos:** fondo `#f6f4ef`/`--color-fondo`, radio 12, título en negrita verde.
- **Botón:** pastilla `--color-acento` (`#a8566a`), texto blanco en negrita, centrado (en la boleta, a la izquierda).
- **Pie:** fondo `--color-marca`, "Angelitozzz · Soluciones de sueño infantil" en blanco negrita, "¿Dudas? Escríbenos por WhatsApp: <número>" en beige y, solo en los correos de compra (boleta, bienvenida, regalo), "Recibiste este correo porque realizaste una compra en angelitozzz.com".
- **Tipografía:** sans de sistema (Arial/Helvetica en el correo).

Cómo se arma (propuesta):

- La caja es de WooCommerce: el tema sobrescribe `woocommerce/emails/email-header.php`, `email-footer.php` y `email-styles.php` (anotadas en `plan/sobrescrituras.md`). Así todo correo que pasa por `WC()->mailer()` sale con la marca, también los que Woo ya manda (pedido, cuenta nueva, reembolso) y el aviso de renovación del plugin. Esto cierra también la tarea "Color de los correos" del checklist.
- Los correos que hoy salen por `wp_mail()` en texto plano (recuperar contraseña, confirmar el correo nuevo, formularios) pasan a HTML con la misma caja (`$mailer->wrap_message()`, como ya hace `renovacion.php`).
- Los correos nuevos del plugin (2, 3, 6, 7, 8) se registran como correos de WooCommerce (clases `WC_Email` del plugin). Ventajas: aparecen en WooCommerce → Ajustes → Correos, donde Bárbara puede activarlos o apagarlos y cambiar el asunto, el encabezado y el "contenido adicional" sin tocar código; el diseño vive en plantillas que el tema sobrescribe en `woocommerce/emails/` (el plugin decide cuándo y con qué datos; el tema pinta).
- El número de WhatsApp del pie sale de las opciones del sitio (`opciones.md`), no queda fijo.
- **Imágenes:** los correos no muestran SVG (Gmail los bloquea) y Outlook de escritorio no muestra WebP. El logo, los destellos, la luna y la foto de Bárbara necesitan una versión PNG en el tema (`assets/img/correos/`), con dirección absoluta. El logo de Personalizar se usa solo si es PNG o JPG.
- HTML de tablas con estilos en línea (Woo los pasa a línea solo), versión de texto plano para cada correo y prueba en Mailpit, Gmail y Outlook.

## 1. Boleta de compra

- **Nodo:** 3745:3879
- **Hoy:** WooCommerce manda "Procesando" o "Completado" con su diseño (morado); el tema le agrega los regalos y el mes gratis de Mundo (`inc/woocommerce/correos.php`).
- **Disparador:** pedido pagado (`customer_processing_order` y `customer_completed_order`).
- **Contenido del diseño:** "¡Gracias por tu compra, [Nombre]!", "Pedido #00012 · 14 de octubre de 2026", texto "Ya tienes acceso a tu curso. En unos minutos recibirás otro correo con tus datos para entrar.", tabla (cursos, subtotal, descuento, total pagado, método de pago), "Datos de facturación" (nombre, correo, DNI, celular), botón "Ver mi pedido", bloque de Mundo ("Incluido en tu compra", el que ya existe, con estilo nuevo).
- **Cómo:** sobrescribir `woocommerce/emails/customer-processing-order.php`, `customer-completed-order.php`, `email-order-details.php` y `email-addresses.php`, conservando sus `do_action()`. El bloque de Mundo de `correos.php` se rediseña.
- **Trabas:**
    - **Tarjeta Visa ···· 4242:** el plugin de Openpay no guarda la marca ni los 4 últimos dígitos en el pedido (solo el ID de transacción en las notas), y su código no se edita. Propuesta: mostrar el nombre del método ("Tarjeta de crédito o débito").
    - **No es una boleta de SUNAT.** Si la clienta necesita boleta o factura electrónica, eso es otra integración (un emisor electrónico); este correo es solo el resumen de la compra. Conviene que el asunto no diga "boleta".
    - "Descuento - $0.00" sale solo si hay cupón.
    - "En unos minutos recibirás otro correo…" solo es cierto si se creó la cuenta en esa compra; en un pedido solo de regalos el texto cambia ("Tu regalo está listo").
    - El "Celular" con fondo rosa parece un resaltado de Figma, no del diseño: confirmar.

## 2. Bienvenida al curso

- **Nodo:** 3745:3916
- **Hoy:** no existe (la bienvenida está solo dentro de la primera lección).
- **Disparador:** el plugin ya avisa cada inscripción con `do_action('angelitozzz_cursos_inscrita', $id, $usuario_id, $curso_id)` (`inscripciones.php:245`): compra, canje de regalo y alta manual.
- **Contenido:** "¡Bienvenida a [Nombre del curso]!", bajada "Qué bueno que estás acá. Empezar temprano lo cambia todo.", saludo, texto, tarjeta "Tu acceso" (Usuario: [correo], Acceso disponible hasta: [fecha]), "Cómo empezar" con 3 pasos numerados, botón "Entrar a mi curso" (a la primera lección o al curso), firma con foto "Con cariño, Balli · Tu Coach de Sueño Pediátrico".
- **Trabas:**
    - "Plantilla para Bárbara": falta decidir qué edita ella y dónde (ver decisiones).
    - No debe salir en una **renovación** de Angelita Pro (la inscripción se encadena y también dispara el evento): se manda solo en la primera inscripción de esa alumna a ese curso.
    - Si el curso no vence, la línea "Acceso disponible hasta" no se muestra.
    - El paso 3 ("Tu Plan de Sueño") es de un curso en particular: los pasos tienen que ser por curso o genéricos.

## 3. Código de regalo

- **Nodo:** 3745:3957
- **Hoy:** el código va dentro del correo del pedido (`correos.php`, bloque "¡Tu regalo está listo!").
- **Disparador:** pedido pagado con líneas de regalo (`angelitozzz_cursos_regalos_de_pedido()`).
- **Contenido:** "¡Gracias por regalar descanso!", texto con [Nombre del curso], caja del código con borde punteado, "Válido por 6 meses desde la compra. El acceso al curso empieza el día del canje.", instrucciones ("toca '¿Te regalaron este curso? Canjea tu código'", el texto real del botón de la landing), botón "Canjear mi regalo" a `/canjear-regalo/`.
- **Trabas:** solo decidir si sale aparte (un correo por regalo, y se quita de la boleta) o si el diseño se aplica al bloque que ya va dentro de la boleta. El botón puede llevar el código en la URL para que llegue escrito, si la página de canje lo acepta.

## 4. Cuenta creada

- **Nodo:** 3774:5202
- **Hoy:** WooCommerce manda "Cuenta nueva" (`customer_new_account`) con su diseño cada vez que el plugin crea una cuenta con `wc_create_new_customer()`: crear cuenta, checkout y canje de regalo.
- **Contenido:** "¡Tu cuenta está lista!", "Tus cursos te esperan.", texto, tarjeta "Tus datos de acceso" (Usuario: [correo], Contraseña: la que elegiste al comprar), botón "Entrar a mi cuenta", nota "Si no reconoces esta cuenta, escríbenos por WhatsApp."
- **Cómo:** sobrescribir `woocommerce/emails/customer-new-account.php`. Nunca se envía la contraseña.
- **Trabas:** "la que elegiste al comprar" solo vale para el checkout. Propuesta: "la que elegiste al crearla". Con la compra, la alumna recibe 3 correos seguidos (boleta, cuenta, bienvenida): ver decisiones.

## 5. Restablecer contraseña

- **Nodo:** 3774:5224
- **Hoy:** existe en texto plano: el plugin cambia el texto y el asunto de WordPress (`cuentas-formularios.php:473-495`, asunto "[Angelitozzz] Crea una nueva contraseña").
- **Contenido:** "Restablece tu contraseña", texto "…El enlace vence en 24 horas." (WordPress lo vence a las 24 h: cierto), botón "Crear nueva contraseña", nota "Si no pediste este cambio, puedes ignorar este correo: tu contraseña seguirá igual."
- **Cómo:** pasarlo a HTML con la caja de Woo (filtro `retrieve_password_notification_email` para poner el tipo HTML). Sale igual desde `/recuperar-contrasena/` y desde `wp-login.php`.
- **Trabas:** ninguna.

## 6. Contraseña actualizada

- **Nodo:** 3774:5242
- **Hoy:** no existe. Al cambiarla en Mi perfil (`wp_set_password()`) o al recuperarla, WordPress no avisa a la alumna (solo avisa al administrador al recuperar).
- **Contenido:** "Tu contraseña fue actualizada", "Te confirmamos que la contraseña de tu cuenta se cambió correctamente.", nota "Si no hiciste este cambio, escríbenos por WhatsApp…", botón "Entrar a mi cuenta".
- **Cómo:** plugin, en `after_password_reset` y al guardar la contraseña del perfil. Propuesta: apagar el aviso al administrador de WordPress (no le sirve a Bárbara).
- **Trabas:** ninguna.

## 7. Curso completado

- **Nodo:** 3774:5260
- **Hoy:** no existe y no hay un evento "curso terminado": el avance se calcula al vuelo (`api.php`, estado `completado` al 100 %).
- **Contenido:** "¡Completaste [Nombre del curso]!", "¡Lo lograste! Estoy muy orgullosa de ti.", texto, tarjeta "Tu acceso sigue activo" (hasta [fecha de vencimiento]), botón "Ver mis cursos".
- **Cómo:** plugin: al marcar una lección, si el curso llega al 100 % y no se había avisado, manda el correo y guarda que ya se mandó (una sola vez por inscripción, aunque desmarque y vuelva a marcar).
- **Trabas:** si después se agregan lecciones, no se vuelve a mandar. Si el curso no vence, la tarjeta cambia ("Tu acceso no vence"). Decidir si aplica también a Angelita Pro y a asesorías.

## 8. Acceso por vencer

- **Nodo:** 3774:5281
- **Hoy:** existe solo para cursos de tipo suscripción (Angelita Pro): la tarea diaria manda "Renueva tu acceso" 7 días antes y "Vuelve cuando quieras" al vencer, con botón "Renovar" (`renovacion.php:286-340`), sin diseño de Figma. Los cursos online con vencimiento no reciben aviso.
- **Contenido:** "Tu acceso vence en 7 días", texto con [Nombre del curso] y [fecha] ("Aprovecha para repasar las lecciones y descargar tus materiales."), tarjeta "¿Quieres seguir acompañada? En Mundo Angelitozzz resuelves tus dudas en vivo conmigo cada semana." (sin enlace), botón "Ir a mi curso".
- **Cómo:** plugin: la misma tarea diaria suma los cursos online con vencimiento (una vez por fecha, como ya hace con Angelita Pro).
- **Trabas:** el diseño es para un curso que no se renueva. Para Angelita Pro hay que decidir si usa este diseño con el botón "Renovar" y su texto actual, y si el aviso "al vencer" (sin diseño) sigue. La tarjeta de Mundo podría llevar el enlace de Mundo.

## 9. Recibimos tu mensaje (Contacto)

- **Nodo:** 3774:5300
- **Hoy:** el formulario de contacto solo manda el correo al equipo y guarda el envío.
- **Disparador:** `do_action('angelitozzz_form_submitted', $form_id, $data, $sent, $form)` del motor de wp-form: la respuesta va en `inc/forms/contacto.php` (la definición), sin tocar el motor.
- **Contenido:** "¡Gracias por escribirnos!", saludo con el nombre, "Recibimos tu mensaje y te responderemos en un plazo de 24 a 48 horas hábiles.", ~~tarjeta "Tu mensaje" con [mensaje enviado]~~ (se quita, decisión 2026-11-30), nota "Si es urgente, escríbenos por WhatsApp."
- **Traba (seguridad):** el correo va a una dirección que nadie verificó. Si repite el mensaje escrito, cualquiera puede usar el formulario para mandar su texto (enlaces, estafas) desde el dominio de Angelitozzz a cualquier correo, y eso daña la reputación del dominio (los correos de compra terminan en spam). Propuesta: sin el mensaje (o solo el curso elegido), un correo por dirección cada cierto tiempo y el límite de envíos que ya tiene el motor.

## 10. Suscripción al blog

- **Nodo:** 3774:5318
- **Hoy:** el formulario del pie (`inc/forms/newsletter.php`) avisa al equipo y guarda el correo en Envíos. Nada más.
- **Contenido:** "¡Ya eres parte del blog!", "Te enviaremos consejos gratuitos para que tu Angelito aprenda a dormir. ¡Bienvenida!", botón "Leer el último artículo" (la entrada más reciente), ~~nota "Puedes darte de baja en cualquier momento desde el enlace al final de cada correo."~~ (se quita, decisión 2026-11-30: el email marketing es de otro equipo)
- **Traba (resuelta):** el correo de bienvenida se puede mandar igual que el 9, pero promete algo que el sitio no hace: no hay sistema que mande los artículos ni enlace de baja. Para cumplirlo hace falta un servicio de boletines (Mailchimp, Brevo, MailerLite o MailPoet); en ese caso la bienvenida (y la confirmación de doble opt-in) la manda ese servicio, no WordPress. Sin servicio, hay que cambiar el texto (sin "te enviaremos" ni "darte de baja").

## Correos por defecto de WooCommerce (11.3.0)

Ninguno se apaga. Todos toman la caja nueva (cabecera, pie, colores) porque sale de las plantillas comunes de Woo; solo cambia el cuerpo de los que tienen diseño en Figma.

| Correo de Woo | A quién | Qué pasa |
| ------------- | ------- | -------- |
| Pedido en proceso, Pedido completado | clienta | cuerpo nuevo: diseño de la boleta (1) |
| Cuenta nueva | clienta | cuerpo nuevo: diseño de cuenta creada (4) |
| Reembolso total o parcial, Pedido en espera, Pedido fallido, Pedido cancelado, Nota para la clienta, Factura o detalles del pedido (lo manda el equipo a mano) | clienta | caja nueva, texto de Woo; el detalle del pedido usa la misma tabla de la boleta |
| Pedido nuevo, Pedido cancelado, Pedido fallido, Pasarela activada | equipo | caja nueva, texto de Woo |
| Restablecer contraseña de Woo | clienta | no se usa: el sitio recupera por `/recuperar-contrasena/` con el correo de WordPress (5) |
| Envíos (fulfillment), punto de venta (POS), pedido de reseña, solicitud de desistimiento | — | no aplican a cursos; quedan como están |

## Decisiones

Tomadas (usuario, 2026-11-30):

- **Boleta:** se adapta el correo de pedido de Woo al diseño. Lo que Woo no tiene (marca y 4 dígitos de la tarjeta) no se muestra. No es boleta ni factura de SUNAT: solo el correo. El celular se muestra.
- **Código de regalo:** correo aparte, uno por regalo; se quita el bloque de la boleta.
- **Compra nueva:** se mandan los tres (boleta, cuenta creada y bienvenida).
- **Contacto:** sin la tarjeta "Tu mensaje" (por seguridad: la respuesta va a un correo sin verificar). Un solo aviso por dirección cada cierto tiempo, además del límite de envíos del motor.
- **Blog (newsletter del pie):** sin servicio de boletines; el email marketing lo implementa otro equipo. Se quita la nota "Puedes darte de baja…" y no se pone otra: el correo no promete envíos ni baja.
- **Correos por defecto de Woo:** ninguno se apaga (tabla de arriba).
- **Bienvenida:** opción (a). Bárbara edita el asunto, el encabezado y un texto adicional desde WooCommerce → Ajustes → Correos, iguales para todos los cursos. Los 3 pasos de "Cómo empezar" son genéricos (sin "Tu Plan de Sueño").
- **Angelita Pro:** la renovación es manual. El aviso de 7 días antes usa el diseño de "Acceso por vencer" con el botón "Renovar"; el aviso cuando ya venció ("Tu acceso venció", hasta 3 días después) usa la misma caja.
- **Boleta, fila del celular:** igual que las demás filas (sin fondo rosa ni negrita).
- **Reembolso por 7 días de prueba (2026-12-07, plugin 0.22.0, sin Figma):** dos correos nuevos del plugin con la caja común, "Recibimos tu solicitud de reembolso de {curso}" (alumna) y "Solicitud de reembolso: {curso} (pedido #{pedido})" (equipo, destinatario en WooCommerce → Ajustes → Correos). La devolución la avisa el correo "Pedido reembolsado" de Woo. Los correos de vencimiento ya no llevan "Tienes 7 días de garantía desde la compra…": la garantía ahora es de cada curso (`cursos-datos.md` → `reembolsos`).

- **Curso completado:** para todo curso con lecciones, sea del tipo que sea (todo genérico); un curso sin lecciones no lo manda.
- **Acceso por vencer:** genérico. Todo curso con fecha de vencimiento avisa 7 días antes. Si el curso se puede renovar, el botón es "Renovar" y también se avisa al vencer; si no, el botón es "Ir a mi curso", con la tarjeta de Mundo, y solo se avisa antes.

## Cómo se implementa (plan aprobado el 2026-11-30)

- **Plugin `angelitozzz-cursos` (0.19.0):** decide cuándo se manda cada correo y con qué datos. Bienvenida, código de regalo, contraseña actualizada, curso completado y acceso por vencer son correos de WooCommerce (clases `WC_Email`, `includes/correos/`), con plantillas en `templates/emails/` del plugin que usan clases de estilo (`az-*`) sin colores propios. Bárbara los ve en WooCommerce → Ajustes → Correos (asunto, encabezado y contenido adicional).
- **Tema:** la caja y los colores. `woocommerce/emails/` sobrescribe la cabecera, el pie, los estilos (que pintan las clases `az-*`), la boleta (pedido en proceso y completado) y la cuenta nueva. Las respuestas de contacto y newsletter salen de `inc/correos.php` con vistas en `template-parts/correos/`.
- **Regalo:** el botón "Canjear mi regalo" va a `/canjear-regalo/` sin el código en la URL: el plugin nunca pone el código en una URL (`regalos.php`), así que la persona lo copia del correo.

## Cómo quedó (2026-12-01)

Cambios respecto del análisis y del plan:

- **Estilos:** no se sobrescribe `email-styles.php`. Los estilos de la marca se suman a los de Woo con el filtro `woocommerce_email_styles` (`inc/correos.php`), que también pinta las plantillas del plugin.
- **Banda del título:** las decoraciones van en una fila arriba del título (destello a la izquierda y luna a la derecha; en el regalo, estrella dorada y destello). Los clientes de correo no permiten superponerlas al título como en Figma. La bienvenida suma la estrella rosa abajo a la derecha. Los PNG de `assets/img/correos/` tienen fondo transparente y van a 2x. No pasan por img-webp.
- **Logo:** el de los ajustes de correo de Woo; si no hay, el de Personalizar si es PNG o JPG (hoy lo es); si no, `assets/img/correos/correo-logo.png`.
- **Pie:** usa el "Texto del pie" de WooCommerce → Ajustes → Correos. Mientras siga el de fábrica, sale "Angelitozzz · Soluciones de sueño infantil". El WhatsApp sale de `opciones_contacto_whatsapp` como enlace. La línea "Recibiste este correo porque realizaste una compra en <dominio>" sale en los correos de pedido a la clienta, en la bienvenida y en el regalo.
- **Boleta:**
    - El título es "¡Gracias por tu compra, <nombre>!" dentro del cuerpo. El "Encabezado" de los ajustes de Woo no se usa.
    - El texto cambia si hay más de un curso, si el pedido es solo de regalos o si es mixto.
    - El método de pago es el título de la pasarela.
    - "Total" pasa a "Total pagado" para la clienta.
    - El "×1" de la cantidad no se muestra.
    - El "contenido adicional" de fábrica de Woo no sale (si se escribe uno, sí).
    - Las versiones de texto plano de Woo no se sobrescriben.
    - El resumen y la facturación son los mismos en todos los correos de pedido. Los del equipo conservan "Resumen del pedido" con el número y el enlace al pedido.
- **Cuenta creada:** el asunto es "Tu cuenta en Angelitozzz está lista" y el título "¡Tu cuenta está lista!", mientras no se cambien en los ajustes de Woo.
- **Correos del plugin:** son 8 en WooCommerce → Ajustes → Correos.
    - Los de las fichas 2, 3, 5, 6, 7 y 8; "Acceso vencido" es uno aparte de "Acceso por vencer", para que cada uno tenga su asunto.
    - Uno nuevo, "Confirmar el correo nuevo", que antes salía en texto plano.
    - Los 8 tienen la casilla "Activar", marcada por defecto, como los correos de Woo (decisión del usuario, 2026-12-01: si alguien del equipo desactiva uno, es su decisión). Si se desactiva "Restablecer contraseña", sale el texto plano de WordPress y recuperar la contraseña sigue funcionando. Si se desactiva "Código de regalo", el código solo se ve en la página de gracias. Si se desactiva "Confirmar el correo nuevo", el cambio de correo no se completa.
    - La vista previa de los ajustes de Woo usa datos de ejemplo.
- **Bienvenida:**
    - Espera a que termine el cambio de estado del pedido, así la boleta llega antes.
    - Sale solo en la primera inscripción de esa alumna en ese curso: no al renovar ni al volver a comprar después de vencer.
    - Al canjear un regalo, llega a quien lo canjea.
    - El paso 3 de "Cómo empezar" quedó genérico: "Avanza a tu ritmo: tu progreso se guarda en cada lección.".
    - La firma lleva la foto de Bárbara: la pone el tema con el filtro `angelitozzz_cursos_correo_firma`.
- **Código de regalo:** "Válido por N meses" sale de `ANGELITOZZZ_CURSOS_REGALO_MESES` (6).
- **Restablecer y confirmar el correo nuevo:** llevan además el enlace escrito debajo del botón ("Si el botón no funciona…"), por si el cliente de correo bloquea el botón.
- **Contraseña actualizada:** se quitó el aviso de WordPress al administrador por cada contraseña recuperada.
- **Curso completado:** sale una vez por curso (meta `_angelitozzz_completado_aviso`), aunque desmarque y vuelva a marcar. Si el curso no vence, la tarjeta dice "tu acceso no vence".
- **Contacto:** el saludo usa solo el primer nombre, sin puntos, para que no se pueda escribir un dominio. Cada dirección recibe una sola respuesta cada 12 horas (transitorio `angelitozzz_ar_<md5>`); lo mismo vale para el newsletter.
- **Newsletter:** "Leer el último artículo" lleva a la entrada más reciente; sin entradas, a la página del blog.

Verificación (2026-12-01, en el Local):

- Plugin: 286 pruebas (12 nuevas en `tests/test-correos.php`) y PHPCS en 0.
- Tema: `php -l` y `check.mjs` de wp-woocommerce sin errores ni avisos.
- Los 12 correos llegaron a Mailpit.
- `cdp-formularios.mjs` pasa y las dos respuestas llegan a Mailpit.
- Capturas en Chrome comparadas con Figma.

## Sección: correos

- **Origen:** los 10 frames de `figma:correos` (nodos en la tabla "Checklist", arriba)
- **Destino:** `woocommerce/emails/customer-completed-order.php`, `woocommerce/emails/customer-new-account.php`, `woocommerce/emails/customer-processing-order.php`, `woocommerce/emails/email-addresses.php`, `woocommerce/emails/email-footer.php`, `woocommerce/emails/email-header.php`, `woocommerce/emails/email-order-details.php`, `inc/correos.php`, `inc/woocommerce/correos.php`, `template-parts/correos/boleta-intro.php`, `template-parts/correos/contacto.php`, `template-parts/correos/newsletter.php`
- **Skill:** wp-woocommerce
- **Comportamiento:** lo describen "Estructura común", cada correo (1 a 10) y "Cómo quedó", arriba. Los 8 correos del plugin (10 desde la 0.22.0, con los dos del reembolso) viven en `angelitozzz-cursos` (`includes/correos.php`, `includes/correos/`, `templates/emails/`); el tema les da la caja con `woocommerce_email_styles`.
- **Estado:** aplicado

**Campos ACF**

Ninguno: los textos son fijos del tema y del plugin.

**Criterios de aceptación**

- [x] Los 10 correos tienen la caja común (cabecera con el logo, banda del título, cuerpo y pie con el WhatsApp de Ajustes del sitio)
- [x] Los 8 correos del plugin aparecen en WooCommerce → Ajustes → Correos con su casilla "Activar"
- [x] Los 12 correos llegaron a Mailpit y las capturas en Chrome coinciden con Figma (2026-12-01)
