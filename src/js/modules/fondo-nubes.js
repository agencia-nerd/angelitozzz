// Parallax del fondo de nubes (.fondo-nubes en <main>, ver src/css/input.css): la tira de nubes baja más
// lento que el contenido, así acompaña el scroll y se va viendo entera. Mueve la capa fija con transform
// (variable --fondo-y). Sin JS o con movimiento reducido queda quieta, mostrando la parte de arriba.
const VELOCIDAD_MAX = 0.5; // como mucho, la mitad de lo que baja la página.

export function initFondoNubes() {
    const main = document.querySelector('.fondo-nubes');
    if (!main) return;

    const reducido = window.matchMedia('(prefers-reduced-motion: reduce)');
    let velocidad = 0;
    let pendiente = false;

    const medir = () => {
        // Alto de la tira ya escalada (aspect-ratio en el CSS) contra lo que se puede bajar en la página.
        const capa = getComputedStyle(main, '::before');
        const altoTira = parseFloat(capa.height) || 0;
        const recorrido = Math.max(altoTira - window.innerHeight, 0);
        const scrollMax = Math.max(document.documentElement.scrollHeight - window.innerHeight, 1);
        velocidad = reducido.matches ? 0 : Math.min(VELOCIDAD_MAX, recorrido / scrollMax);
    };

    const mover = () => {
        pendiente = false;
        main.style.setProperty('--fondo-y', `${(-window.scrollY * velocidad).toFixed(1)}px`);
    };

    const pedir = () => {
        if (!pendiente) {
            pendiente = true;
            requestAnimationFrame(mover);
        }
    };

    const actualizar = () => {
        medir();
        pedir();
    };

    actualizar();
    window.addEventListener('scroll', pedir, { passive: true });
    window.addEventListener('resize', actualizar, { passive: true });
    window.addEventListener('load', actualizar, { once: true }); // el alto de la página cambia al cargar imágenes
    reducido.addEventListener('change', actualizar);
}
