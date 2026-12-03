/*
 * "Ver más". Dos modos, ambos dentro de un [data-ver-mas-root]:
 *
 * 1. Por lotes (página Preguntas frecuentes): el servidor imprime los grupos ocultos
 *    ([data-ver-mas-grupo][hidden]); cada clic muestra el siguiente y lleva el foco a su primera
 *    pregunta. Al mostrar el último grupo, el botón desaparece.
 *
 * 2. Mejora progresiva (landings de soluciones): el servidor imprime todo visible, con los ítems de
 *    más marcados [data-ver-mas-extra] y el botón con `hidden`. Sin JS se ve la lista completa; con
 *    JS los extras se ocultan y el botón aparece. Con data-ver-mas-menos="Ver menos" el botón
 *    alterna; sin él, desaparece después de mostrar el resto.
 *
 * 3. De a N, con mejora progresiva (columna de series del blog): la raíz lleva data-ver-mas-lote="3" y
 *    los ítems [data-ver-mas-item]; el que tiene aria-current dentro siempre queda a la vista. Sin JS se
 *    ve todo; con JS se ven los primeros N y el botón (al final de la lista) muestra N más en cada clic,
 *    con el texto de data-ver-mas-mas ("%d" = cuántos aparecerán). Cuando no queda ninguno, pasa al de
 *    data-ver-mas-menos y vuelve a los primeros N.
 *
 * La raíz puede llegar nueva cuando wp-query reemplaza una zona (evento wp-query:update): se inicia de
 * nuevo lo que no tenga data-ver-mas-listo.
 */

function initLotes(boton, raiz) {
    boton.addEventListener('click', () => {
        const grupo = raiz.querySelector('[data-ver-mas-grupo][hidden]');
        if (!grupo) {
            boton.hidden = true;
            return;
        }

        grupo.hidden = false;
        grupo.querySelector('summary')?.focus();

        const siguiente = raiz.querySelector('[data-ver-mas-grupo][hidden]');
        if (siguiente) {
            boton.setAttribute('aria-controls', siguiente.id);
        } else {
            boton.hidden = true;
        }
    });
}

function initExtras(boton, raiz) {
    const extras = [...raiz.querySelectorAll('[data-ver-mas-extra]')];
    if (!extras.length) return;

    const texto = boton.querySelector('[data-ver-mas-texto]');
    const textoMas = texto?.textContent ?? '';
    const textoMenos = boton.dataset.verMasMenos ?? '';

    const mostrar = (abierto) => {
        for (const extra of extras) extra.hidden = !abierto;
        boton.setAttribute('aria-expanded', String(abierto));
        if (texto) texto.textContent = abierto && textoMenos ? textoMenos : textoMas;
    };

    mostrar(false);
    boton.hidden = false;

    boton.addEventListener('click', () => {
        const abrir = boton.getAttribute('aria-expanded') !== 'true';
        mostrar(abrir);

        if (abrir) {
            // El foco pasa al primer ítem nuevo (su <summary> si es una pregunta).
            const destino = extras[0].querySelector('summary') ?? extras[0];
            if (!destino.matches('summary')) destino.setAttribute('tabindex', '-1');
            destino.focus();
            if (!textoMenos) boton.hidden = true;
        }
    });
}

function initLoteItems(boton, raiz) {
    const items = [...raiz.querySelectorAll('[data-ver-mas-item]')];
    const lote = Math.max(1, Number(raiz.dataset.verMasLote) || 3);
    if (items.length <= lote) return;

    const texto = boton.querySelector('[data-ver-mas-texto]');
    const textoMas = boton.dataset.verMasMas ?? '';
    const textoMenos = boton.dataset.verMasMenos ?? '';
    // El ítem actual siempre a la vista: se arranca mostrando hasta el lote que lo contiene.
    const actual = items.findIndex((item) => item.querySelector('[aria-current]'));
    const inicial = actual >= lote ? Math.ceil((actual + 1) / lote) * lote : lote;
    let visibles = inicial;

    const pintar = () => {
        items.forEach((item, i) => {
            item.hidden = i >= visibles;
        });
        const quedan = items.length - visibles;
        if (texto) texto.textContent = quedan > 0 ? textoMas.replace('%d', String(Math.min(lote, quedan))) : textoMenos;
        boton.setAttribute('aria-expanded', String(quedan <= 0));
        boton.dataset.verMasEstado = quedan > 0 ? 'mas' : 'menos';
    };

    pintar();
    boton.hidden = false;

    boton.addEventListener('click', () => {
        if (visibles >= items.length) {
            visibles = inicial;
            pintar();
            return;
        }
        const primero = visibles;
        visibles = Math.min(items.length, visibles + lote);
        pintar();
        // El foco pasa al primer ítem nuevo.
        items[primero].querySelector('a, button')?.focus();
    });
}

function iniciar() {
    for (const boton of document.querySelectorAll('[data-ver-mas]:not([data-ver-mas-listo])')) {
        const raiz = boton.closest('[data-ver-mas-root]');
        if (!raiz) continue;
        boton.setAttribute('data-ver-mas-listo', '');

        if (raiz.hasAttribute('data-ver-mas-lote')) {
            initLoteItems(boton, raiz);
        } else if (raiz.querySelector('[data-ver-mas-extra]')) {
            initExtras(boton, raiz);
        } else {
            initLotes(boton, raiz);
        }
    }
}

export function initVerMas() {
    iniciar();
    document.addEventListener('wp-query:update', iniciar);
}
