# Página: Iniciar sesión

- **Resumen:** Pantalla de acceso de la alumna: entra con su correo y contraseña para ver sus cursos, su historial y sus regalos. Desde aquí recupera la contraseña o va a crear su cuenta.
- **Fuente:** `figma:iniciar-sesion`
- **Plantilla:** `pages/template-iniciar-sesion.php`
- **Tipo:** estática
- **Contenido:** ninguno
- **Secciones (en orden):** formulario
- **Skills usadas:** wp-helper (imagen del logo). El formulario lo procesa el plugin `angelitozzz-cursos` (no wp-form)
- **Grupo ACF:** ninguno
- **Ubicación:** ninguna
- **Padre:** ninguno
- **Notas de página:**
    - Página propia `/iniciar-sesion/` (sin Tutor LMS desde 2026-11-13; `_shared.md` → WooCommerce: `cuenta` = `no aplica` porque la cuenta es propia). El formulario se envía a una acción del plugin `angelitozzz-cursos`, que usa `wp_signon()` con nonce, límite de intentos por IP y por correo, y un mensaje que no revela si el correo existe. "Mi cuenta" de Woo (`/mi-cuenta/`), `wp-login.php` para alumnas y cualquier página de la cuenta sin sesión redirigen aquí, con `redirect_to` validado con `wp_validate_redirect` (solo URL del propio sitio). El `redirect_to` nunca es otra página de acceso: si lo es, se usa la vuelta que esa página traía o ninguna, para que la URL no crezca con cada clic (F4, bloque 6b). `/wp-admin/` sin sesión usa la pantalla de WordPress (`wp-login.php`, con sus propios enlaces de registro y contraseña): es la entrada del equipo; las cuentas son las mismas.
    - Sin campos ACF: los textos son fijos del tema (text domain `angelitozzz`).
    - Decisiones del usuario (2026-11-13): "Iniciar sesión" del header lleva a esta página (sin modal). Al entrar bien, vuelve a la página de la que venía (checkout, landing, lección; `redirect_to`), y si entró directo, va al escritorio de la alumna.
    - Los campos de estas pantallas son cajas (estilo de `campo-acceso`), distintos de los subrayados del checkout: se respeta cada diseño (decisión del usuario, 2026-11-13).
    - `h1`: "Inicia sesión". Título SEO "Iniciar sesión | Angelitozzz", con `noindex`.
    - El checkout dice "Iniciar sesión" y "Regístrate"; esta pantalla, "Inicia sesión" y "Crea una aquí": se respeta cada diseño.
    - Cintillo, header y footer salen de `header.php` y `footer.php`. Sin frame móvil: el móvil es una propuesta.
- **Estado:** aplicado

## Sección: formulario

- **Origen:** `specs/figma/lectura/iniciar-sesion/formulario.ref.txt` (nodo 4156:23795; tarjeta 4156:23796)
- **Destino:** `pages/template-iniciar-sesion.php`, `template-parts/pages/iniciar-sesion/formulario.php`, `template-parts/components/acceso-tarjeta.php`, `template-parts/components/campo-acceso.php`
- **Grupo:** ninguno
- **Skill:** wp-helper
- **Comportamiento:** fondo crema `--color-fondo` con la decoración de acceso (nube dormida abajo a la izquierda, destellos rosa y beige, luna salvia; decorativa, `aria-hidden`) y la tarjeta blanca centrada del componente `acceso-tarjeta`: logo de Mundo Angelitozzz, `h1` "Inicia sesión" y bajada "Entra para ver tus cursos, tu historial y tus regalos.". Formulario (`<form method="post">` a `admin-post.php`, acción `angelitozzz_iniciar_sesion` del plugin, con nonce y `redirect_to` por `angelitozzz_cursos_campos_ocultos()`) con `campo-acceso`: "Correo electrónico" (ícono sobre, placeholder "tucorreo@ejemplo.com", `type="email"`, `name="correo"`, `autocomplete="username"`) y "Contraseña" (ícono candado, botón ojo para ver u ocultar con `aria-pressed` y nombre accesible, `name="clave"`, `autocomplete="current-password"`). Sin "Recordarme" en el diseño: el plugin siempre abre la sesión recordada, así que no hay campo `rememberme`. Debajo, "¿Olvidaste tu contraseña?" (enlace subrayado verde a `/recuperar-contrasena/`), el `boton` frambuesa "Iniciar sesión" (`boton` con `enviar`: un `<button type="submit">`) y "¿No tienes cuenta? Crea una aquí" (enlace a `/crear-cuenta/`). **Errores** (propuesta): el mensaje "Correo o contraseña incorrectos" (el mismo en los dos casos) o "Demasiados intentos. Prueba de nuevo en unos minutos." arriba del formulario, en un recuadro con `role="alert"` (componente `aviso-formulario`), y el campo con borde frambuesa y `aria-invalid`; el texto es el del plugin ("Correo o contraseña incorrectos."). Un aviso (por ejemplo "Tu contraseña se cambió. Ya puedes iniciar sesión.") va en el mismo lugar con `role="status"`. Sin el plugin activo, la tarjeta muestra un aviso en vez del formulario. Mientras envía, el botón se desactiva. Valores sueltos: borde de campo `#d7d0b5` (= `--color-neutro`), tarjeta 560 px, padding 56, radio 28, sombra `0 12px 40px #24454a14`, separación 32 px. Móvil (propuesta): la tarjeta ocupa el ancho con 16 px de margen y padding 32 px; la decoración se reduce y no tapa la tarjeta. **reCAPTCHA v3** (2026-12-10, plugin 0.23.0): con las claves en `wp-config.php`, `angelitozzz_cursos_campos_ocultos()` suma el campo oculto `angelitozzz_recaptcha` (acción `iniciar_sesion`), que `src/js/modules/recaptcha.js` llena al enviar. El plugin lo verifica antes de la lógica: sin token o con puntaje bajo sale "No pudimos comprobar el envío. Vuelve a intentarlo." en el mismo recuadro, y no cuenta como intento. Si Google no responde, entra igual.
- **Indicaciones del diseño:**
    - nota: te paso link de la secccion especifica: https://www.figma.com/design/FumWuCPT1PPDg5vBTYoufA/Benchmark-Angelitozzz?node-id=4156-23796&t=lySNWh2dFHTQgiTC-4
- **Estado:** aplicado

**Campos ACF**

| Campo | Tipo | Descripción | Valor actual | Requerido |
| ----- | ---- | ----------- | ------------ | --------- |

**Criterios de aceptación**

- [x] Cumple los criterios comunes de `_shared.md`
- [x] El formulario lleva nonce; tras varios intentos fallidos se bloquea un rato y el mensaje no revela si el correo existe (probado en el navegador: el 5.º fallo de la IP bloquea; y en las pruebas del plugin). Desde el plugin 0.13.0:
    - por cuenta bloquea a los 20 fallos, desde cualquier IP;
    - recuperar la contraseña borra el bloqueo;
    - un envío desde otro sitio se rechaza (CSRF de inicio de sesión);
    - 30 intentos simultáneos solo prueban 5 contraseñas (probado en el Local, 2026-11-26).
- [x] `redirect_to` solo acepta URL del propio sitio (una URL externa cae en la cuenta)
- [x] Cada campo tiene `<label>` asociado y el `autocomplete` correcto
- [x] El ojo muestra y oculta la contraseña, con nombre accesible y `aria-pressed`
- [x] Al entrar vuelve a la página de origen; sin origen (o si el origen es otra página de acceso), a la página de inicio de su rol: `/cuenta/` para la alumna y `/administrador/` para quien gestiona cursos (instructora o administradora)
- [x] Un error de acceso se muestra con `role="alert"` sin perder el correo escrito
- [x] En móvil la tarjeta no tiene scroll horizontal y la decoración no tapa los campos (se oculta bajo 1024 px)

- [x] `/mi-cuenta/` de Woo lleva a esta pantalla sin sesión (o al escritorio con sesión) (probado en la F4, bloque 5)
