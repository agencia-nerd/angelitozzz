// Escritorio del administrador · "Reembolsos por aprobar" (plugin angelitozzz-cursos 0.22.0).
// Cada fila tiene "Aprobar reembolso" y "Descartar": se confirma, se llama a la API del plugin
// (POST reembolsos/<pedido>/<línea>/aprobar|descartar) y, si sale bien, la fila se quita. El error
// del servidor (por ejemplo, que Openpay no hizo la devolución) se muestra arriba de la tabla.
import { crearApi } from './admin-comun.js';

/** Reemplaza %1$s y %2$s del texto de confirmación. */
const armar = (texto, uno, dos) => texto.replace('%1$s', uno).replace('%2$s', dos);

export function initAdminReembolsos() {
    const raiz = document.querySelector('[data-admin-reembolsos]');
    if (!raiz) return;

    const pedir = crearApi(raiz.dataset.api, raiz.dataset.nonce);
    const error = raiz.querySelector('[data-admin-error]');
    const aviso = raiz.querySelector('[data-reembolso-aviso]');

    const mostrarError = (texto) => {
        error.textContent = texto;
        error.hidden = !texto;
    };

    raiz.addEventListener('click', async (evento) => {
        const boton = evento.target.closest('[data-reembolso-accion]');
        if (!boton) return;
        evento.preventDefault();

        const fila = boton.closest('[data-reembolso]');
        const accion = boton.dataset.reembolsoAccion;
        const texto = raiz.dataset[accion === 'aprobar' ? 'confirmarAprobar' : 'confirmarDescartar'];
        // eslint-disable-next-line no-alert -- confirmación simple de una acción que mueve dinero.
        if (!window.confirm(armar(texto, fila.dataset.monto, fila.dataset.alumna))) return;

        const botones = fila.querySelectorAll('[data-reembolso-accion]');
        botones.forEach((b) => { b.disabled = true; });
        fila.setAttribute('aria-busy', 'true');
        mostrarError('');

        try {
            const respuesta = await pedir('POST', boton.dataset.ruta);
            aviso.textContent = respuesta?.aviso ?? '';
            fila.remove();
            if (!raiz.querySelector('[data-reembolso]')) {
                raiz.querySelector('table')?.remove();
            }
        } catch (fallo) {
            mostrarError(fallo?.message || raiz.dataset.errorGenerico);
            botones.forEach((b) => { b.disabled = false; });
            fila.removeAttribute('aria-busy');
        }
    });
}
