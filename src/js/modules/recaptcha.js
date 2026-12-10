/*
 * reCAPTCHA v3 (invisible) en los formularios protegidos:
 * - los de wp-form (form[data-form]: contacto, coach, newsletter), con la acción = su id;
 * - los del plugin que traen el campo oculto `angelitozzz_recaptcha` (iniciar sesión, crear cuenta,
 *   recuperar), con la acción de su data-recaptcha-accion.
 *
 * La clave del sitio llega en <meta name="angelitozzz-recaptcha"> (inc/recaptcha.php); sin ella no
 * se hace nada. El script de Google se carga cuando la visitante toca o enfoca un form protegido
 * (no al ver la página: el newsletter está en todas).
 *
 * Al enviar, en fase de captura (antes que form.js y enviar-una-vez.js), detiene el envío, pide un
 * token nuevo y vuelve a enviar. En los forms del plugin el token va en su campo oculto; en los de
 * wp-form, que arma el envío campo por campo sin dejar sumar nada, va en la cookie
 * `angelitozzz_recaptcha` (2 minutos), que el servidor lee y borra. Si Google no carga (bloqueador,
 * sin red), envía sin token y el servidor responde con el mensaje de error.
 */

const CAMPO = 'angelitozzz_recaptcha';
const COOKIE = 'angelitozzz_recaptcha';
const ESPERA_MS = 10000;

let clave = '';
let carga = null;

function cargarGoogle() {
    if (!carga) {
        carga = new Promise((resolve, reject) => {
            const script = document.createElement('script');
            script.src = `https://www.google.com/recaptcha/api.js?render=${encodeURIComponent(clave)}`;
            script.async = true;
            script.onload = () => window.grecaptcha.ready(() => resolve(window.grecaptcha));
            script.onerror = () => {
                script.remove();
                reject(new Error('reCAPTCHA no cargó'));
            };
            document.head.append(script);
        });
        // Si falló, el próximo intento vuelve a cargarlo.
        carga.catch(() => {
            carga = null;
        });
    }
    return carga;
}

function conLimite(promesa) {
    return Promise.race([
        promesa,
        new Promise((_, reject) => setTimeout(() => reject(new Error('reCAPTCHA tardó demasiado')), ESPERA_MS)),
    ]);
}

function campoDe(form) {
    return form.querySelector(`input[name="${CAMPO}"]`);
}

function accionDe(form) {
    const campo = campoDe(form);
    if (campo) return campo.dataset.recaptchaAccion || '';
    if (form.matches('form[data-form]')) return (form.dataset.form || '').replace(/-/g, '_');
    return '';
}

function guardarToken(form, token) {
    const campo = campoDe(form);
    if (campo) {
        campo.value = token;
        return;
    }
    const seguro = window.location.protocol === 'https:' ? '; Secure' : '';
    const vida = token ? 120 : 0; // Sin token se borra el de antes.
    document.cookie = `${COOKIE}=${encodeURIComponent(token)}; Max-Age=${vida}; Path=/; SameSite=Strict${seguro}`;
}

export function initRecaptcha() {
    clave = document.querySelector('meta[name="angelitozzz-recaptcha"]')?.content ?? '';
    if (!clave) return;

    const protegido = (objetivo) => {
        const form = objetivo instanceof Element ? objetivo.closest('form') : null;
        return form && accionDe(form) ? form : null;
    };

    const precargar = (evento) => {
        if (protegido(evento.target)) cargarGoogle().catch(() => {});
    };
    document.addEventListener('focusin', precargar);
    document.addEventListener('pointerdown', precargar);

    const listos = new WeakSet(); // Ya tienen token: el próximo submit sigue su camino.
    const esperando = new WeakSet(); // Pidiendo token: un doble clic no pide otro.

    document.addEventListener(
        'submit',
        (evento) => {
            const form = evento.target;
            if (!(form instanceof HTMLFormElement) || !accionDe(form)) return;

            if (listos.has(form)) {
                listos.delete(form);
                return;
            }

            evento.preventDefault();
            evento.stopImmediatePropagation();
            if (esperando.has(form)) return;

            esperando.add(form);
            form.setAttribute('aria-busy', 'true');
            const boton = evento.submitter?.form === form ? evento.submitter : undefined;

            conLimite(cargarGoogle().then((grecaptcha) => grecaptcha.execute(clave, { action: accionDe(form) })))
                .then((token) => guardarToken(form, token))
                .catch(() => guardarToken(form, ''))
                .finally(() => {
                    esperando.delete(form);
                    form.removeAttribute('aria-busy');
                    listos.add(form);
                    form.requestSubmit(boton);
                });
        },
        true
    );
}
