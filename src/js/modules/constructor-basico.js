/*
 * Constructor · paso 1 "Básico" (specs/admin-constructor.md → paso-basico): guarda la información del
 * curso por la API del plugin (POST cursos o cursos/<id>) y la portada aparte (POST|DELETE
 * cursos/<id>/portada). En un curso nuevo la portada elegida se sube justo después de crearlo.
 *
 * Errores del servidor (400, data.campos): junto a cada campo (aria-invalid + aria-describedby) y en
 * un resumen role="alert"; lo escrito no se pierde. Mientras haya cambios sin guardar, el navegador
 * pregunta antes de salir.
 */

import { crearApi, avisarCambiosSinGuardar } from './admin-comun.js';

const TIPOS_PORTADA = ['image/jpeg', 'image/png', 'image/webp'];

/** Agrega parámetros a una URL. */
const conParametros = (url, parametros) => {
    const destino = new URL(url, location.href);
    Object.entries(parametros).forEach(([clave, valor]) => destino.searchParams.set(clave, valor));
    return destino.toString();
};

export function initConstructorBasico() {
    const form = document.querySelector('[data-constructor-basico]');
    const raiz = form?.closest('[data-constructor]');
    if (!form || !raiz) return;

    const pedir = crearApi(raiz.dataset.api, raiz.dataset.nonce);
    let cursoId = Number(raiz.dataset.curso) || 0;

    const resumen = form.querySelector('[data-errores]');
    const estado = form.querySelector('[data-estado]');
    // Los botones de los pasos del preámbulo se manejan aparte (se agregan y se desactivan en los extremos).
    const botones = [...form.querySelectorAll('button')].filter((boton) => !boton.closest('[data-preambulo]'));

    // ---------- Suscripción y "Lo que incluye la primera lección": paneles y avisos (no se bloquea) ----------
    // Los interruptores (mes gratis, "Activa a Angelita", preámbulo) no dependen de Suscripción. Al apagar uno, su
    // panel se oculta sin borrar lo escrito. Los avisos rojos dicen qué falta para que se vea en la lección.

    const el = form.elements;
    const preambulo = form.querySelector('[data-preambulo]');
    const aviso = (dato, visible) => form.querySelector(`[data-aviso="${dato}"]`)?.classList.toggle('hidden', !visible);

    // Botones con "Lleva a" (plugin 0.18.0): prefijo del botón → interruptor de su bloque. Con "Un enlace" se ve el
    // campo Enlace; con un WhatsApp, el Mensaje (el otro se oculta sin borrarse). Si el número de ese WhatsApp falta
    // en Ajustes del sitio, o falta el enlace, avisa (solo si el botón tiene texto).
    const BOTONES = { mundo: 'mes_mundo', activacion: 'con_activacion', activacion_secundario: 'con_activacion' };
    const conNumero = {
        whatsapp: form.dataset.conWhatsapp === '1',
        whatsapp_coach: form.dataset.conWhatsappCoach === '1',
    };
    const sincronizarBoton = (p) => {
        const destino = el[`${p}_destino`]?.value || 'enlace';
        form.querySelectorAll(`[data-lleva-a="${p}"]`).forEach((zona) => {
            zona.classList.toggle('hidden', (zona.dataset.para === 'enlace') !== (destino === 'enlace'));
        });
        const listo = el[BOTONES[p]]?.checked && Boolean(el[`${p}_boton`]?.value.trim());
        aviso(`${p}-enlace`, listo && destino === 'enlace' && !el[`${p}_enlace`]?.value.trim());
        aviso(`${p}-whatsapp`, listo && destino === 'whatsapp' && !conNumero.whatsapp);
        aviso(`${p}-whatsapp_coach`, listo && destino === 'whatsapp_coach' && !conNumero.whatsapp_coach);
    };

    const sincronizarAvisos = () => {
        const esSuscripcion = el.tipo?.value === 'suscripcion';
        ['con_prueba', 'mes_mundo', 'con_activacion', 'con_preambulo'].forEach((nombre) => {
            form.querySelector(`[data-panel="${nombre}"]`)?.classList.toggle('hidden', !el[nombre]?.checked);
        });
        aviso('ilimitado', esSuscripcion && el.duracion?.value === '0');
        aviso('mundo-suscripcion', esSuscripcion && el.mes_mundo?.checked);
        Object.keys(BOTONES).forEach(sincronizarBoton);
        aviso('preambulo-titulo', el.con_preambulo?.checked && !el.preambulo_titulo?.value.trim());
    };
    const BOTON_CAMPOS = Object.keys(BOTONES).flatMap((p) => [`${p}_boton`, `${p}_enlace`]);
    const BOTON_SELECTS = Object.keys(BOTONES).map((p) => `${p}_destino`);
    ['tipo', 'duracion', 'con_prueba', 'mes_mundo', 'con_activacion', 'con_preambulo', ...BOTON_SELECTS].forEach((nombre) => el[nombre]?.addEventListener('change', sincronizarAvisos));
    ['preambulo_titulo', ...BOTON_CAMPOS].forEach((nombre) => el[nombre]?.addEventListener('input', sincronizarAvisos));
    sincronizarAvisos();

    /** Botón de un bloque para la API: texto, adónde lleva, enlace y mensaje. */
    const datosBoton = (p) => ({
        boton: el[`${p}_boton`]?.value ?? '',
        destino: el[`${p}_destino`]?.value ?? '',
        enlace: el[`${p}_enlace`]?.value.trim() ?? '',
        mensaje: el[`${p}_mensaje`]?.value ?? '',
    });

    // Pasos del preámbulo: número, nombres accesibles, Subir/Bajar desactivados en los extremos y tope. Se ordenan
    // arrastrando el asa; Subir/Bajar quedan para el teclado (visibles con el foco) y el celular.
    const listaPasos = preambulo?.querySelector('[data-pasos]');
    const plantillaPaso = preambulo?.querySelector('[data-paso-plantilla]');
    const agregarPaso = preambulo?.querySelector('[data-paso-agregar]');
    const maxPasos = Number(preambulo?.dataset.maxPasos) || 6;
    const texto = (clave, n) => (preambulo?.dataset[clave] || '%d').replace('%d', String(n));
    const actualizarPasos = () => {
        if (!listaPasos) return;
        const pasos = [...listaPasos.querySelectorAll('[data-preambulo-paso]')];
        pasos.forEach((paso, i) => {
            const n = i + 1;
            paso.querySelector('[data-paso-numero]').textContent = String(n);
            paso.querySelector('[data-paso-texto]').setAttribute('aria-label', texto('textoPaso', n));
            const subir = paso.querySelector('[data-paso-mover="arriba"]');
            const bajar = paso.querySelector('[data-paso-mover="abajo"]');
            subir.setAttribute('aria-label', texto('textoSubir', n));
            bajar.setAttribute('aria-label', texto('textoBajar', n));
            paso.querySelector('[data-paso-quitar]').setAttribute('aria-label', texto('textoQuitar', n));
            subir.disabled = i === 0;
            bajar.disabled = i === pasos.length - 1;
        });
        if (agregarPaso) agregarPaso.disabled = pasos.length >= maxPasos;
    };
    agregarPaso?.addEventListener('click', () => {
        if (listaPasos.querySelectorAll('[data-preambulo-paso]').length >= maxPasos) return;
        listaPasos.append(plantillaPaso.content.firstElementChild.cloneNode(true));
        actualizarPasos();
        sucio = true;
        listaPasos.lastElementChild.querySelector('[data-paso-texto]').focus();
    });
    listaPasos?.addEventListener('click', (event) => {
        const boton = event.target.closest('button');
        const paso = boton?.closest('[data-preambulo-paso]');
        if (!paso) return;
        if (boton.matches('[data-paso-quitar]')) {
            const vecino = paso.nextElementSibling || paso.previousElementSibling;
            paso.remove();
            actualizarPasos();
            (vecino?.querySelector('[data-paso-texto]') || agregarPaso)?.focus();
        } else if (boton.dataset.pasoMover === 'arriba' && paso.previousElementSibling) {
            paso.previousElementSibling.before(paso);
            actualizarPasos();
            boton.disabled ? paso.querySelector('[data-paso-mover="abajo"]').focus() : boton.focus();
        } else if (boton.dataset.pasoMover === 'abajo' && paso.nextElementSibling) {
            paso.nextElementSibling.after(paso);
            actualizarPasos();
            boton.disabled ? paso.querySelector('[data-paso-mover="arriba"]').focus() : boton.focus();
        } else {
            return;
        }
        sucio = true;
    });

    // Arrastre nativo desde el asa, como en el paso Contenido (en el celular, el asa no se ve y quedan Subir/Bajar).
    let pasoArrastrado = null;
    listaPasos?.addEventListener('pointerdown', (event) => {
        const asa = event.target.closest('[data-asa-paso]');
        if (asa) asa.closest('[data-preambulo-paso]').draggable = true;
    });
    document.addEventListener('pointerup', () => {
        if (pasoArrastrado) return;
        listaPasos?.querySelectorAll('[draggable="true"]').forEach((paso) => {
            paso.draggable = false;
        });
    });
    listaPasos?.addEventListener('dragstart', (event) => {
        const paso = event.target.closest?.('[draggable="true"]');
        if (!paso) return;
        pasoArrastrado = paso;
        paso.dataset.arrastrando = '';
        event.dataTransfer.effectAllowed = 'move';
        event.dataTransfer.setData('text/plain', paso.querySelector('[data-paso-texto]')?.value || '');
    });
    listaPasos?.addEventListener('dragover', (event) => {
        if (!pasoArrastrado) return;
        event.preventDefault();
        event.dataTransfer.dropEffect = 'move';
        const destino = event.target.closest('[data-preambulo-paso]');
        if (!destino || destino === pasoArrastrado) return;
        const caja = destino.getBoundingClientRect();
        listaPasos.insertBefore(pasoArrastrado, event.clientY < caja.top + caja.height / 2 ? destino : destino.nextElementSibling);
    });
    listaPasos?.addEventListener('drop', (event) => {
        if (pasoArrastrado) event.preventDefault();
    });
    listaPasos?.addEventListener('dragend', () => {
        if (!pasoArrastrado) return;
        delete pasoArrastrado.dataset.arrastrando;
        pasoArrastrado.draggable = false;
        pasoArrastrado = null;
        actualizarPasos();
        sucio = true;
    });
    actualizarPasos();

    // ---------- Cambios sin guardar ----------

    let sucio = false;
    let portadaPendiente = null; // Archivo elegido en un curso nuevo (se sube al crear el curso).
    const quitarAviso = avisarCambiosSinGuardar(() => sucio || portadaPendiente !== null);

    form.addEventListener('input', (event) => {
        if (!event.target.matches('[data-portada-input]')) sucio = true;
    });
    form.addEventListener('change', (event) => {
        if (!event.target.matches('[data-portada-input]')) sucio = true;
    });

    // ---------- Mensajes ----------

    const anunciar = (texto) => {
        estado.textContent = '';
        requestAnimationFrame(() => {
            estado.textContent = texto;
        });
    };

    const limpiarErrores = () => {
        resumen.replaceChildren();
        form.querySelectorAll('[aria-invalid="true"]').forEach((control) => control.removeAttribute('aria-invalid'));
        form.querySelectorAll('[data-error-de]').forEach((zona) => {
            zona.textContent = '';
        });
    };

    const errorDeCampo = (nombre, texto) => {
        const zona = form.querySelector(`[data-error-de="${nombre}"]`);
        if (zona) zona.textContent = texto;
        const control = form.elements.namedItem(nombre);
        if (!(control instanceof HTMLElement)) return;
        if (texto) {
            control.setAttribute('aria-invalid', 'true');
        } else {
            control.removeAttribute('aria-invalid');
        }
    };

    const mostrarErrores = (error) => {
        const parrafo = document.createElement('p');
        parrafo.textContent = error?.message || raiz.dataset.errorGenerico;
        const nodos = [parrafo];

        const campos = error?.data?.campos;
        if (campos && typeof campos === 'object') {
            const lista = document.createElement('ul');
            lista.className = 'mt-2 list-disc pl-5';
            Object.entries(campos).forEach(([nombre, texto]) => {
                errorDeCampo(nombre, texto);
                const item = document.createElement('li');
                item.textContent = texto;
                lista.append(item);
            });
            nodos.push(lista);
        }

        resumen.replaceChildren(...nodos);
        resumen.focus({ preventScroll: false });
    };

    const ocupado = (si) => {
        botones.forEach((boton) => {
            boton.disabled = si;
        });
        form.setAttribute('aria-busy', si ? 'true' : 'false');
    };

    // ---------- Portada ----------

    const zonaPortada = form.querySelector('[data-portada-zona]');
    const vistaPortada = form.querySelector('[data-portada-vista]');
    const imagenPortada = form.querySelector('[data-portada-imagen]');
    const inputPortada = form.querySelector('[data-portada-input]');
    const soltar = form.querySelector('[data-portada-soltar]');
    let urlLocal = '';

    const mostrarVista = (url) => {
        imagenPortada.src = url;
        zonaPortada.classList.add('hidden');
        vistaPortada.classList.remove('hidden');
    };

    const mostrarZona = () => {
        if (urlLocal) URL.revokeObjectURL(urlLocal);
        urlLocal = '';
        imagenPortada.removeAttribute('src');
        inputPortada.value = '';
        vistaPortada.classList.add('hidden');
        zonaPortada.classList.remove('hidden');
    };

    const subirPortada = async (id, archivo) => {
        const datos = new FormData();
        datos.append('portada', archivo);
        return pedir('POST', `/cursos/${id}/portada`, datos);
    };

    const elegirPortada = async (archivo) => {
        if (!archivo) return;
        errorDeCampo('portada', '');
        if (!TIPOS_PORTADA.includes(archivo.type)) {
            errorDeCampo('portada', form.dataset.errorPortada);
            inputPortada.value = '';
            return;
        }

        if (!cursoId) {
            // Curso nuevo: se sube al guardar, después de crear el curso.
            portadaPendiente = archivo;
            if (urlLocal) URL.revokeObjectURL(urlLocal);
            urlLocal = URL.createObjectURL(archivo);
            mostrarVista(urlLocal);
            form.querySelector('[data-portada-cambiar]').focus();
            return;
        }

        ocupado(true);
        try {
            const respuesta = await subirPortada(cursoId, archivo);
            mostrarVista(respuesta.url);
            anunciar(form.dataset.guardado);
            form.querySelector('[data-portada-cambiar]').focus();
        } catch (error) {
            errorDeCampo('portada', error?.message || form.dataset.errorPortada);
            inputPortada.value = '';
        } finally {
            ocupado(false);
        }
    };

    inputPortada.addEventListener('change', () => elegirPortada(inputPortada.files?.[0]));

    form.querySelector('[data-portada-cambiar]').addEventListener('click', () => inputPortada.click());

    form.querySelector('[data-portada-quitar]').addEventListener('click', async () => {
        if (portadaPendiente || !cursoId) {
            portadaPendiente = null;
            mostrarZona();
            inputPortada.focus();
            return;
        }
        ocupado(true);
        try {
            await pedir('DELETE', `/cursos/${cursoId}/portada`);
            mostrarZona();
            anunciar(form.dataset.guardado);
            inputPortada.focus();
        } catch (error) {
            errorDeCampo('portada', error?.message || raiz.dataset.errorGenerico);
        } finally {
            ocupado(false);
        }
    });

    // Arrastrar y soltar sobre la zona (la etiqueta del input).
    ['dragenter', 'dragover'].forEach((tipo) => {
        soltar.addEventListener(tipo, (event) => {
            event.preventDefault();
            soltar.dataset.arrastrando = '';
        });
    });
    ['dragleave', 'dragend'].forEach((tipo) => {
        soltar.addEventListener(tipo, () => delete soltar.dataset.arrastrando);
    });
    soltar.addEventListener('drop', (event) => {
        event.preventDefault();
        delete soltar.dataset.arrastrando;
        elegirPortada(event.dataTransfer?.files?.[0]);
    });

    // ---------- Guardar ----------

    const datosDelFormulario = () => ({
        titulo: form.elements.titulo.value,
        descripcion: form.elements.descripcion.value,
        edad: form.elements.edad.value,
        tipo: form.elements.tipo.value,
        // Lo de la primera lección se envía siempre (también apagado): se guarda tal cual y no se pierde al encenderlo.
        con_activacion: Boolean(form.elements.con_activacion?.checked),
        activacion: {
            titulo: form.elements.activacion_titulo?.value ?? '',
            texto: form.elements.activacion_texto?.value ?? '',
            pie: form.elements.activacion_pie?.value ?? '',
            ...datosBoton('activacion'),
            secundario: datosBoton('activacion_secundario'),
        },
        con_preambulo: Boolean(form.elements.con_preambulo?.checked),
        preambulo: {
            titulo: form.elements.preambulo_titulo?.value ?? '',
            descripcion: form.elements.preambulo_descripcion?.value ?? '',
            pasos: [...(listaPasos?.querySelectorAll('[data-paso-texto]') ?? [])].map((campo) => campo.value.trim()).filter(Boolean),
            nota: form.elements.preambulo_nota?.value ?? '',
        },
        precio: form.elements.precio.value,
        precio_lanzamiento: form.elements.precio_lanzamiento.value,
        duracion: form.elements.duracion.value,
        // 7 días de prueba (plugin 0.22.0): el texto se envía también apagado, como lo de la primera lección.
        con_prueba: Boolean(form.elements.con_prueba?.checked),
        prueba_texto: form.elements.prueba_texto?.value ?? '',
        mes_mundo: form.elements.mes_mundo.checked,
        mundo: {
            titulo: form.elements.mundo_titulo?.value ?? '',
            texto: form.elements.mundo_texto?.value ?? '',
            pie: form.elements.mundo_pie?.value ?? '',
            ...datosBoton('mundo'),
        },
    });

    const irA = (url) => {
        sucio = false;
        portadaPendiente = null;
        quitarAviso();
        location.assign(url);
    };

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        const accion = event.submitter?.dataset.accion === 'continuar' ? 'continuar' : 'borrador';

        limpiarErrores();
        ocupado(true);

        let respuesta;
        try {
            respuesta = await pedir('POST', cursoId ? `/cursos/${cursoId}` : '/cursos', datosDelFormulario());
        } catch (error) {
            ocupado(false);
            mostrarErrores(error);
            return;
        }

        const nuevo = !cursoId;
        cursoId = Number(respuesta.id) || cursoId;
        sucio = false;

        // Curso nuevo con portada elegida: se sube ahora que el curso existe.
        let errorPortada = false;
        if (portadaPendiente) {
            try {
                await subirPortada(cursoId, portadaPendiente);
            } catch {
                errorPortada = true;
            }
            portadaPendiente = null;
        }

        if (accion === 'continuar' && !errorPortada) {
            irA(respuesta.url_paso_2);
            return;
        }
        if (nuevo) {
            // Con la URL de edición se habilitan los pasos 2 y 3.
            irA(conParametros(respuesta.url_editar, errorPortada ? { guardado: '1', portada: 'error' } : { guardado: '1' }));
            return;
        }

        ocupado(false);
        if (errorPortada) {
            errorDeCampo('portada', form.dataset.errorPortada);
        }
        anunciar(form.dataset.guardado);
    });

    // ---------- Al cargar ----------

    if (vistaPortada && !vistaPortada.classList.contains('hidden') && !imagenPortada.getAttribute('src')) {
        mostrarZona();
    }

    const url = new URL(location.href);
    if (url.searchParams.has('guardado') || url.searchParams.has('portada')) {
        if (url.searchParams.get('portada') === 'error') errorDeCampo('portada', form.dataset.errorPortada);
        if (url.searchParams.has('guardado')) anunciar(form.dataset.guardado);
        url.searchParams.delete('guardado');
        url.searchParams.delete('portada');
        history.replaceState(history.state, '', url);
    }
}
