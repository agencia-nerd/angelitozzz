/*
 * "Marcar como completo" de la lección (template-parts/pages/leccion/cabecera.php). Sin JS el botón envía
 * un formulario a la acción angelitozzz_completar_leccion del plugin (marca o desmarca y vuelve). Con JS se
 * cancela ese envío y se llama a la ruta REST del plugin (POST marca, DELETE desmarca) con el nonce
 * wp_rest; con la respuesta se actualiza sin recargar el botón (aria-pressed), el check de la lección en
 * las dos copias del temario y su texto para lectores, el avance "x/y" de cada módulo plegable, y se anuncia el avance del curso (aria-live). Si
 * falla, vuelve al estado anterior y muestra el error (role="alert"). Los textos vienen traducidos en
 * data-* del botón.
 *
 * marcarLeccion(id) hace lo mismo que pulsar el botón para marcar (no desmarca): la usa la capa de fin del
 * video (video-leccion.js, "Continuar"). Resuelve true si la lección quedó completada.
 */

const formatear = (plantilla, ...valores) =>
    valores.reduce((texto, valor, i) => texto.replace(`%${i + 1}$s`, String(valor)), plantilla).replace('%%', '%');

/** Controlador de cada botón (uno solo por botón, aunque se pida dos veces). */
const controladores = new WeakMap();

function controlador(boton) {
    if (controladores.has(boton)) return controladores.get(boton);

    const raiz = boton.closest('[data-leccion-completar-raiz]') ?? boton.parentElement;
    const aviso = raiz.querySelector('[data-leccion-completar-aviso]');
    const error = raiz.querySelector('[data-leccion-completar-error]');
    const marcarCampo = raiz.querySelector('[data-leccion-completar-marcar]');
    const id = boton.dataset.leccionCompletar;
    const t = boton.dataset;

    const pintar = (completada) => {
        boton.setAttribute('aria-pressed', completada ? 'true' : 'false');
        if (marcarCampo) marcarCampo.value = completada ? '0' : '1';
        document.querySelectorAll(`[data-leccion-estado="${id}"]`).forEach((estado) => {
            estado.dataset.completada = completada ? 'true' : 'false';
        });
        document.querySelectorAll(`[data-leccion-estado-texto="${id}"]`).forEach((texto) => {
            texto.textContent = completada ? t.textoCompletada : t.textoPendiente;
        });
        // Avance de cada módulo plegable ("3/12"), en las dos copias del temario.
        document.querySelectorAll('[data-temario-modulo]').forEach((modulo) => {
            const avance = modulo.querySelector('[data-temario-avance]');
            if (!avance) return;
            const hechas = modulo.querySelectorAll('[data-leccion-estado][data-completada="true"]').length;
            avance.textContent = `${hechas}/${avance.dataset.total}`;
        });
    };

    /** Marca (true) o desmarca (false). Lanza un Error con el mensaje si no se pudo. */
    const enviar = async (marcar) => {
        const antes = boton.getAttribute('aria-pressed') === 'true';
        error.hidden = true;
        error.textContent = '';
        boton.disabled = true;
        pintar(marcar);

        try {
            const respuesta = await fetch(t.url, {
                method: marcar ? 'POST' : 'DELETE',
                credentials: 'same-origin',
                headers: { 'X-WP-Nonce': t.nonce },
            });
            const datos = await respuesta.json().catch(() => ({}));
            if (!respuesta.ok) throw new Error(datos.message || t.error);

            pintar(Boolean(datos.completada));
            aviso.textContent = `${datos.completada ? t.avisoCompletada : t.avisoPendiente} ${formatear(t.avisoAvance, datos.porcentaje, datos.completadas, datos.total)}`;
            return Boolean(datos.completada);
        } catch (e) {
            pintar(antes);
            error.textContent = e.message || t.error;
            error.hidden = false;
            throw new Error(e.message || t.error);
        } finally {
            boton.disabled = false;
        }
    };

    const control = { boton, enviar };
    controladores.set(boton, control);
    return control;
}

export function initLeccionCompletar() {
    for (const boton of document.querySelectorAll('button[data-leccion-completar]')) {
        const { enviar } = controlador(boton);
        const raiz = boton.closest('[data-leccion-completar-raiz]') ?? boton.parentElement;
        if (raiz.dataset.leccionCompletarListo) continue;
        raiz.dataset.leccionCompletarListo = '1';

        raiz.addEventListener('submit', (evento) => {
            evento.preventDefault();
            if (boton.disabled) return;
            enviar(boton.getAttribute('aria-pressed') !== 'true').catch(() => {});
        });
    }
}

/**
 * Marca la lección como completada (si no lo estaba) con el botón de la cabecera. Resuelve true si quedó
 * completada; lanza un Error con el mensaje si falló. Sin botón (vista previa sin compra), resuelve false.
 */
export async function marcarLeccion(id) {
    const boton = document.querySelector(`button[data-leccion-completar="${CSS.escape(String(id))}"]`);
    if (!boton) return false;
    if (boton.getAttribute('aria-pressed') === 'true') return true;
    return controlador(boton).enviar(true);
}
