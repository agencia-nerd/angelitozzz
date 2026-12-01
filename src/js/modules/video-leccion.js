/*
 * Video de la lección (template-parts/pages/leccion/video.php, specs/leccion.md → video). El reproductor
 * del plugin (angelitozzz_cursos_video_html(): [data-angelitozzz-video] con el iframe de Vimeo o el
 * <video> firmado, la marca de agua y el botón "Pantalla completa") viene en un <template>: hasta pulsar
 * play solo se pidió la portada. Al pulsar:
 * - se pone el reproductor en el marco, empieza a reproducir y recibe el foco (Vimeo, con autoplay=1);
 * - con Vimeo (F5-e): el iframe no trae allowfullscreen, así la pantalla completa es la del marco con la
 *   marca. Si el navegador no puede poner el marco en pantalla completa (iPhone), se le da
 *   allowfullscreen para que funcione la de Vimeo (ahí la marca no se ve, como con el <video>) y se
 *   quita el botón propio;
 * - la marca de agua cambia de esquina cada 30 s (los dos tipos).
 * Solo con el <video> (archivo privado):
 * - "Pantalla completa" (y el doble clic) pone en pantalla completa el marco entero, para que la marca
 *   siga a la vista; en iPhone, que solo deja hacerlo con el <video>, se usa la del <video> (ahí la marca
 *   no se ve: límite aceptado en el spec). Si el navegador pone el <video> solo en pantalla completa con
 *   su propio botón (Firefox no respeta controlslist="nofullscreen"), se pasa al marco entero;
 * - el clic derecho no abre el menú;
 * - si la dirección firmada venció (4 h) o falla, se pide una nueva a la ruta REST del plugin
 *   (GET angelitozzz/v1/lecciones/<id>/video) y se sigue en la misma posición; como mucho un intento
 *   por minuto, y si no se puede, un aviso.
 * Fin del video (con acceso al curso, la capa [data-video-leccion-fin] de la plantilla):
 * - al terminar (evento `ended` del <video>; con Vimeo, su API de mensajes: se le pide por postMessage el
 *   evento que en sus mensajes se llama `finish`, el `ended` de player.js) se muestra la capa dentro del marco, así se ve también en pantalla completa, y el
 *   foco pasa a "Continuar";
 * - "Ver de nuevo" (o Escape) cierra la capa; "Ver de nuevo" además vuelve el video a 0 y lo reproduce;
 * - "Continuar" marca la lección con el botón de la cabecera (leccion-completar.js, misma ruta REST, y
 *   actualiza el botón y el temario) y va a su enlace (la lección siguiente o "Mis cursos"). Si no se
 *   pudo guardar, muestra el error en la capa y no sale de la página.
 * Se activa con [data-video-leccion].
 */

import { marcarLeccion } from './leccion-completar.js';

const ESQUINAS = ['arriba-izquierda', 'arriba-derecha', 'abajo-derecha', 'abajo-izquierda'];
const CADA_ESQUINA = 30_000;
const ENTRE_INTENTOS = 60_000;
const ORIGEN_VIMEO = 'https://player.vimeo.com';

/** Milisegundos en que vence una dirección firmada (su parámetro `e`), o 0. */
const venceEn = (src) => {
    try {
        return Number(new URL(src, location.href).searchParams.get('e') || 0) * 1000;
    } catch {
        return 0;
    }
};

const pantallaCompleta = () => document.fullscreenElement || document.webkitFullscreenElement || null;

export function initVideoLeccion() {
    for (const marco of document.querySelectorAll('[data-video-leccion]')) {
        const plantilla = marco.querySelector('template[data-video-leccion-plantilla]');
        const boton = marco.querySelector('[data-video-leccion-play]');
        if (!plantilla || !boton) continue;

        boton.addEventListener('click', () => iniciar(marco, plantilla, boton), { once: true });
    }
}

/** Si el navegador puede poner un elemento (el marco) en pantalla completa. */
const puedePantallaDelMarco = (marco) =>
    Boolean((marco.requestFullscreen || marco.webkitRequestFullscreen) && (document.fullscreenEnabled ?? document.webkitFullscreenEnabled ?? true));

async function iniciar(marco, plantilla, boton) {
    const reproductor = plantilla.content.querySelector('[data-angelitozzz-video]')?.cloneNode(true);
    if (!reproductor) return;

    const iframe = reproductor.querySelector('iframe');
    if (iframe) {
        iniciarVimeo(marco, reproductor, iframe, boton);
        return;
    }

    const video = reproductor.querySelector('video');
    if (!video) return;

    const aviso = marco.querySelector('[data-video-leccion-error]');
    const datos = marco.dataset;
    let ultimoIntento = 0;

    const mostrarError = () => {
        if (!aviso) return;
        aviso.textContent = datos.textoError || '';
        aviso.hidden = false;
    };

    /** Dirección nueva del video (o null si no se pudo). */
    const direccionNueva = async () => {
        ultimoIntento = Date.now();
        try {
            const respuesta = await fetch(datos.videoLeccionUrl, {
                credentials: 'same-origin',
                headers: datos.videoLeccionNonce ? { 'X-WP-Nonce': datos.videoLeccionNonce } : {},
                cache: 'no-store',
            });
            const json = await respuesta.json().catch(() => ({}));
            return respuesta.ok && json.url ? json.url : null;
        } catch {
            return null;
        }
    };

    // Si la dirección de la página ya venció (o está por vencer), se pide otra antes de empezar.
    if (venceEn(video.getAttribute('src')) < Date.now() + 60_000) {
        const url = await direccionNueva();
        if (url) video.src = url;
    }

    // Si se estaba reproduciendo y dónde (tras un error, `paused` y `currentTime` ya no lo dicen): se
    // recuerda la última posición con datos cargados.
    let reproduciendo = true;
    let ultimaPosicion = 0;
    video.addEventListener('play', () => (reproduciendo = true));
    video.addEventListener('pause', () => {
        if (!video.error) reproduciendo = false;
    });
    video.addEventListener('timeupdate', () => {
        if (video.readyState >= 2 && !video.error) ultimaPosicion = video.currentTime;
    });

    // Renovar si falla, en la misma posición y con el mismo estado.
    video.addEventListener('error', async () => {
        if (Date.now() - ultimoIntento < ENTRE_INTENTOS) {
            mostrarError();
            return;
        }
        const posicion = ultimaPosicion;
        const seguia = reproduciendo;
        const url = await direccionNueva();
        if (!url) {
            mostrarError();
            return;
        }
        video.addEventListener(
            'loadedmetadata',
            () => {
                if (posicion > 0) video.currentTime = posicion;
                if (seguia) video.play().catch(() => {});
            },
            { once: true },
        );
        video.src = url;
        video.load();
    });

    marco.addEventListener('contextmenu', (evento) => evento.preventDefault());

    moverMarca(reproductor);

    // Pantalla completa del marco entero.
    const { pantalla, alternarPantalla, textoEntrar } = pantallaDelMarco(marco, reproductor, () => video.webkitEnterFullscreen?.());
    const alCambiar = () => {
        // Firefox no respeta controlslist="nofullscreen": su botón pone en pantalla completa el <video>
        // solo, sin la marca de agua. Se pasa al marco entero; si el navegador no lo deja, se sale.
        if (pantallaCompleta() === video) {
            const salir = (document.exitFullscreen || document.webkitExitFullscreen)?.call(document);
            Promise.resolve(salir)
                .catch(() => {})
                .then(() => marco.requestFullscreen?.())
                .catch(() => {});
            return;
        }
        if (pantalla) pantalla.textContent = pantallaCompleta() === marco ? datos.textoSalir || textoEntrar : textoEntrar;
    };
    video.addEventListener('dblclick', (evento) => {
        evento.preventDefault();
        alternarPantalla();
    });
    document.addEventListener('fullscreenchange', alCambiar);
    document.addEventListener('webkitfullscreenchange', alCambiar);

    prepararFin(marco, {
        reiniciar: () => {
            video.currentTime = 0;
            video.play().catch(() => {});
        },
        enfocar: () => video.focus(),
        alTerminar: (mostrar) => video.addEventListener('ended', mostrar),
    });

    marco.querySelector('[data-video-leccion-portada]')?.remove();
    boton.replaceWith(reproductor);
    video.focus();
    video.play().catch(() => {});
}

/** Marca de agua: cambia de esquina cada 30 s. */
function moverMarca(reproductor) {
    const marca = reproductor.querySelector('[data-angelitozzz-video-marca]');
    if (!marca) return;
    let esquina = 0;
    marca.dataset.esquina = ESQUINAS[esquina];
    setInterval(() => {
        esquina = (esquina + 1) % ESQUINAS.length;
        marca.dataset.esquina = ESQUINAS[esquina];
    }, CADA_ESQUINA);
}

/**
 * El botón "Pantalla completa" pone el marco entero (con la marca); si el navegador no puede, llama a
 * `sinMarco` (el <video> en iPhone).
 */
function pantallaDelMarco(marco, reproductor, sinMarco) {
    const pantalla = reproductor.querySelector('[data-angelitozzz-video-pantalla]');
    const textoEntrar = pantalla?.textContent || '';
    const alternarPantalla = () => {
        if (pantallaCompleta() === marco) {
            (document.exitFullscreen || document.webkitExitFullscreen)?.call(document);
        } else if (marco.requestFullscreen) {
            marco.requestFullscreen().catch(() => {});
        } else if (marco.webkitRequestFullscreen) {
            marco.webkitRequestFullscreen();
        } else {
            sinMarco();
        }
    };
    pantalla?.addEventListener('click', alternarPantalla);
    return { pantalla, alternarPantalla, textoEntrar };
}

/** Reproductor de Vimeo (F5-e): el iframe del plugin con autoplay, la marca y la pantalla del marco. */
function iniciarVimeo(marco, reproductor, iframe, boton) {
    try {
        const url = new URL(iframe.getAttribute('src'), location.href);
        url.searchParams.set('autoplay', '1');
        iframe.src = url.toString();
    } catch {
        return;
    }
    iframe.removeAttribute('loading');

    if (puedePantallaDelMarco(marco)) {
        const { pantalla, textoEntrar } = pantallaDelMarco(marco, reproductor, () => {});
        const alCambiar = () => {
            if (pantalla) pantalla.textContent = pantallaCompleta() === marco ? marco.dataset.textoSalir || textoEntrar : textoEntrar;
        };
        document.addEventListener('fullscreenchange', alCambiar);
        document.addEventListener('webkitfullscreenchange', alCambiar);
    } else {
        // iPhone: solo la pantalla completa de Vimeo (sin la marca, límite aceptado en el spec).
        iframe.setAttribute('allow', 'autoplay; fullscreen; picture-in-picture');
        iframe.setAttribute('allowfullscreen', '');
        reproductor.querySelector('[data-angelitozzz-video-pantalla]')?.remove();
    }

    moverMarca(reproductor);

    // API de mensajes del reproductor de Vimeo: se le pide avisar del final cuando está listo.
    const aVimeo = (method, value) =>
        iframe.contentWindow?.postMessage(JSON.stringify(value === undefined ? { method } : { method, value }), ORIGEN_VIMEO);
    prepararFin(marco, {
        reiniciar: () => {
            aVimeo('setCurrentTime', 0);
            aVimeo('play');
        },
        enfocar: () => iframe.focus(),
        alTerminar: (mostrar) => {
            window.addEventListener('message', (evento) => {
                if (evento.origin !== ORIGEN_VIMEO || evento.source !== iframe.contentWindow) return;
                let datos = evento.data;
                if (typeof datos === 'string') {
                    try {
                        datos = JSON.parse(datos);
                    } catch {
                        return;
                    }
                }
                if (datos?.event === 'ready') aVimeo('addEventListener', 'finish');
                if (datos?.event === 'finish' || datos?.event === 'ended') mostrar();
            });
            // Por si el aviso de "listo" llegó antes de escuchar.
            iframe.addEventListener('load', () => aVimeo('addEventListener', 'finish'));
        },
    });

    marco.querySelector('[data-video-leccion-portada]')?.remove();
    boton.replaceWith(reproductor);
    iframe.focus();
}

/**
 * Capa de fin del video. `alTerminar(mostrar)` engancha el aviso de final del reproductor; `reiniciar`
 * vuelve el video a 0 y lo reproduce; `enfocar` devuelve el foco al reproductor.
 */
function prepararFin(marco, { reiniciar, enfocar, alTerminar }) {
    const capa = marco.querySelector('[data-video-leccion-fin]');
    if (!capa) return;
    const repetir = capa.querySelector('[data-video-leccion-repetir]');
    const continuar = capa.querySelector('[data-video-leccion-continuar]');
    const error = capa.querySelector('[data-video-leccion-fin-error]');
    let guardando = false;

    const cerrar = () => {
        capa.hidden = true;
        if (error) error.hidden = true;
    };

    alTerminar(() => {
        if (!capa.hidden) return;
        capa.hidden = false;
        continuar?.focus();
    });

    repetir?.addEventListener('click', () => {
        cerrar();
        enfocar();
        reiniciar();
    });

    capa.addEventListener('keydown', (evento) => {
        if (evento.key !== 'Escape') return;
        evento.stopPropagation();
        cerrar();
        enfocar();
    });

    continuar?.addEventListener('click', async (evento) => {
        // Con Ctrl/Cmd/Shift se abre en otra pestaña sin marcar, como cualquier enlace.
        if (evento.ctrlKey || evento.metaKey || evento.shiftKey || evento.button !== 0) return;
        evento.preventDefault();
        if (guardando) return;
        guardando = true;
        continuar.setAttribute('aria-disabled', 'true');
        if (error) error.hidden = true;
        try {
            await marcarLeccion(capa.dataset.leccionId);
            window.location.assign(continuar.href);
        } catch (e) {
            if (error) {
                error.textContent = e.message;
                error.hidden = false;
            }
            continuar.removeAttribute('aria-disabled');
            guardando = false;
        }
    });
}
