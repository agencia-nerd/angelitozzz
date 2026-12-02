/*
 * Capa "Procesando tu pago…" del checkout (specs/checkout.md → hero, "Pagando";
 * template-parts/pages/checkout/procesando.php). Se ve mientras form.checkout tiene la clase `processing`: la
 * pone checkout.js de WooCommerce al enviar el pedido y la quita si hay un error (el aviso queda a la vista).
 * Si sale bien, Woo redirige a "gracias" con la capa puesta. Mientras se ve, la página no hace scroll.
 * No se engancha al clic: si Openpay rechaza la tarjeta antes de enviar, `processing` nunca se pone y la capa
 * no se queda pegada.
 */
export function initCheckoutProcesando() {
    const form = document.querySelector('form.checkout');
    const capa = document.querySelector('[data-checkout-procesando]');
    if (!form || !capa) return;

    const mostrar = (si) => {
        capa.hidden = !si;
        document.documentElement.classList.toggle('checkout-procesando-activo', si);
    };
    const revisar = () => mostrar(form.classList.contains('processing'));

    revisar();
    new MutationObserver(revisar).observe(form, { attributes: true, attributeFilter: ['class'] });

    // Al volver atrás desde "gracias", el navegador puede restaurar la página tal como quedó (con la capa).
    window.addEventListener('pageshow', (evento) => {
        if (evento.persisted) mostrar(false);
    });
}
