import { initMenu } from './modules/menu.js';
import { initHeaderScroll } from './modules/header-scroll.js';

initMenu();
initHeaderScroll();

if (document.querySelector('[data-testimonios-cinta]')) {
    import('./modules/testimonios-slider.js').then(({ initTestimoniosSlider }) => initTestimoniosSlider()).catch(console.error);
}

if (document.querySelector('[data-carrusel-tarjetas]')) {
    import('./modules/carrusel-tarjetas.js').then(({ initCarruselTarjetas }) => initCarruselTarjetas()).catch(console.error);
}

if (document.querySelector('.fondo-nubes')) {
    import('./modules/fondo-nubes.js').then(({ initFondoNubes }) => initFondoNubes()).catch(console.error);
}

if (document.querySelector('form[data-form]')) {
    import('./modules/form.js').then(({ initForms }) => initForms()).catch(console.error);
}

if (document.querySelector('meta[name="angelitozzz-recaptcha"]') && document.querySelector('form[data-form], input[name="angelitozzz_recaptcha"]')) {
    import('./modules/recaptcha.js').then(({ initRecaptcha }) => initRecaptcha()).catch(console.error);
}

if (document.querySelector('dialog[data-modal]')) {
    import('./modules/modal.js').then(({ initModals }) => initModals()).catch(console.error);
    import('./modules/modal-coach.js').then(({ initModalCoach }) => initModalCoach()).catch(console.error);
}

if (document.querySelector('[data-query="resultados"]')) {
    import('./modules/query.js').then(({ initQuery }) => initQuery()).catch(console.error);
}

if (document.querySelector('[data-accordion]')) {
    import('./modules/accordion.js').then(({ initAccordions }) => initAccordions()).catch(console.error);
}

if (document.querySelector('[data-colgantes]')) {
    import('./modules/colgantes.js').then(({ initColgantes }) => initColgantes()).catch(console.error);
}

if (document.querySelector('[data-aos]')) {
    import('./modules/aos.js').then(({ initAos }) => initAos()).catch(console.error);
}

if (document.querySelector('[data-pastillas]')) {
    import('./modules/pastillas.js').then(({ initPastillas }) => initPastillas()).catch(console.error);
}

if (document.querySelector('[data-ver-mas]')) {
    import('./modules/ver-mas.js').then(({ initVerMas }) => initVerMas()).catch(console.error);
}

if (document.querySelector('[data-testimonio-destacado-slider]')) {
    import('./modules/testimonio-destacado.js').then(({ initTestimonioDestacado }) => initTestimonioDestacado()).catch(console.error);
}

if (document.querySelector('[data-solucion-galeria]')) {
    import('./modules/solucion-galeria.js').then(({ initSolucionGaleria }) => initSolucionGaleria()).catch(console.error);
}

if (document.querySelector('[data-video-play]')) {
    import('./modules/video-portada.js').then(({ initVideoPortada }) => initVideoPortada()).catch(console.error);
}

if (document.querySelector('[data-carrito-contenido], form[data-cupon-hero]')) {
    import('./modules/carrito.js').then(({ initCarrito }) => initCarrito()).catch(console.error);
}

if (document.querySelector('[data-checkout-paso]')) {
    import('./modules/checkout-pasos.js').then(({ initCheckoutPasos }) => initCheckoutPasos()).catch(console.error);
}

if (document.getElementById('place_order')) {
    import('./modules/checkout-boton.js').then(({ initCheckoutBoton }) => initCheckoutBoton()).catch(console.error);
    import('./modules/checkout-procesando.js').then(({ initCheckoutProcesando }) => initCheckoutProcesando()).catch(console.error);
}

if (document.querySelector('[data-documento-tipo]')) {
    import('./modules/documento-teclado.js').then(({ initDocumentoTeclado }) => initDocumentoTeclado()).catch(console.error);
}

if (document.querySelector('[data-solucion-agregar]')) {
    import('./modules/solucion-compra.js').then(({ initSolucionCompra }) => initSolucionCompra()).catch(console.error);
}

if (document.querySelector('[data-reglas-contrasena]')) {
    import('./modules/reglas-contrasena.js').then(({ initReglasContrasena }) => initReglasContrasena()).catch(console.error);
}

if (document.querySelector('[data-copiar-codigo]')) {
    import('./modules/copiar-codigo.js').then(({ initCopiarCodigo }) => initCopiarCodigo()).catch(console.error);
}

if (document.querySelector('form[data-enviar-una-vez]')) {
    import('./modules/enviar-una-vez.js').then(({ initEnviarUnaVez }) => initEnviarUnaVez()).catch(console.error);
}

if (document.querySelector('[data-ver-contrasena]')) {
    import('./modules/ver-contrasena.js').then(({ initVerContrasena }) => initVerContrasena()).catch(console.error);
}

if (document.querySelector('[data-pestanas]')) {
    import('./modules/pestanas.js').then(({ initPestanas }) => initPestanas()).catch(console.error);
}

if (document.querySelector('[data-perfil]')) {
    import('./modules/perfil.js').then(({ initPerfil }) => initPerfil()).catch(console.error);
}

if (document.querySelector('[data-leccion-completar]')) {
    import('./modules/leccion-completar.js').then(({ initLeccionCompletar }) => initLeccionCompletar()).catch(console.error);
}

if (document.querySelector('[data-video-leccion]')) {
    import('./modules/video-leccion.js').then(({ initVideoLeccion }) => initVideoLeccion()).catch(console.error);
}

if (document.querySelector('[data-admin-reembolsos]')) {
    import('./modules/admin-reembolsos.js').then(({ initAdminReembolsos }) => initAdminReembolsos()).catch(console.error);
}

if (document.querySelector('[data-admin-cursos]')) {
    import('./modules/admin-cursos.js').then(({ initAdminCursos }) => initAdminCursos()).catch(console.error);
}

if (document.querySelector('[data-constructor-basico]')) {
    import('./modules/constructor-basico.js').then(({ initConstructorBasico }) => initConstructorBasico()).catch(console.error);
}

if (document.querySelector('[data-constructor-contenido]')) {
    import('./modules/constructor-contenido.js').then(({ initConstructorContenido }) => initConstructorContenido()).catch(console.error);
}

if (document.querySelector('[data-constructor-publicar]')) {
    import('./modules/constructor-publicar.js').then(({ initConstructorPublicar }) => initConstructorPublicar()).catch(console.error);
}
