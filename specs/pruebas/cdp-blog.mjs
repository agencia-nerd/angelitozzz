// Blog nuevo (specs/blog.md, listado-del-blog), contra el Local y su contenido (92 artículos, series y temas del mapa).
// - Series: la tarjeta abre la serie (con data-query-ignorar; antes solo cambiaba la URL), partes numeradas en orden;
//   desde la serie, pastilla y búsqueda sin recargar; la serie actual marcada y desmarcada al ir a "Todos".
// - Columna: sin posición fija; de 3 en 3 con "Ver más"/"Ver menos"; la serie actual siempre visible.
// - Edad: filtra sin recargar y "Todas" vuelve al total.
// - Temas: debajo de las series; un tema lleva a /tag/ sin recargar y queda marcado; "Todos" lo desmarca.
// No necesita datos de prueba.
// Uso: node cdp-blog.mjs   (puerto 9348)
import { abrir } from './lib/cdp.mjs';

const c = await abrir({ puerto: 9348 });
const out = {};

const sinPreloader = () => c.ev(`for (let i = 0; i < 40 && document.querySelector('.angelitozzz-preloader'); i++) await new Promise((r) => setTimeout(r, 100)); return 1;`);
const marcar = () => c.ev(`window.__sinRecarga = 1; return 1;`);
const esperar = (ms = 2000) => c.ev(`await new Promise((r) => setTimeout(r, ${ms})); return 1;`);
// Clic real (por coordenadas) en el primer enlace de `selector` cuyo texto contiene `texto`.
const clic = async (selector, texto) => {
    const p = await c.ev(`
        const a = [...document.querySelectorAll(${JSON.stringify(selector)})].find((x) => x.textContent.includes(${JSON.stringify(texto)}));
        if (!a) return null;
        a.scrollIntoView({ block: 'center' });
        const q = a.getBoundingClientRect();
        return { x: q.x + q.width / 2, y: q.y + q.height / 2 };`);
    if (p) await c.clic(p.x, p.y);
    await esperar();
    return !!p;
};
const estado = () => c.ev(`
    const col = document.querySelector('aside[aria-labelledby="blog-series-titulo"]');
    const temas = document.querySelector('nav[aria-labelledby="blog-temas-titulo"]');
    const boton = col?.querySelector('[data-ver-mas]');
    const limpio = (e) => e.textContent.replace(/\\s+/g, ' ').trim();
    return {
        url: location.pathname + location.search,
        sinRecarga: window.__sinRecarga === 1,
        h1: document.querySelector('h1')?.textContent.trim(),
        total: document.querySelector('[data-query="total"]')?.textContent.trim(),
        numeros: [...document.querySelectorAll('[data-query="resultados"] li span[aria-hidden="true"].rounded-full')].map((e) => e.textContent.trim()).join(','),
        serieMarcada: [...(col?.querySelectorAll('[aria-current]') || [])].map((e) => e.querySelector('.text-rotulo')?.textContent.trim()),
        fondoMarcada: col?.querySelector('[aria-current]') ? getComputedStyle(col.querySelector('[aria-current]')).backgroundColor : '',
        seriesVisibles: [...(col?.querySelectorAll('li') || [])].filter((e) => !e.hidden).length,
        boton: boton && !boton.hidden ? boton.textContent.trim() : null,
        sticky: col ? getComputedStyle(col).position : '',
        temas: temas ? temas.querySelectorAll('a').length : 0,
        temaMarcado: [...(temas?.querySelectorAll('[aria-current]') || [])].map(limpio),
        edadActiva: [...document.querySelectorAll('nav[aria-label="Filtrar por edad"] [aria-current]')].map(limpio),
    };`);
const pulsarVerMas = () => c.ev(`document.querySelector('aside[aria-labelledby="blog-series-titulo"] [data-ver-mas]').click(); await new Promise((r) => setTimeout(r, 200)); return 1;`);

// 1. Blog: columna de series y temas.
await c.ir('/blog/');
await sinPreloader();
out.blog = await estado();
c.comprobar('blog: 3 series visibles, "Ver 3 series más" y sin posición fija', out.blog.seriesVisibles === 3 && out.blog.boton === 'Ver 3 series más' && out.blog.sticky === 'static', out.blog);
c.comprobar('blog: hay temas debajo de las series', out.blog.temas > 0, out.blog);
await pulsarVerMas();
out.verMas = await estado();
await pulsarVerMas();
out.verMenos = await estado();
c.comprobar('blog: "Ver más" muestra 3 más y "Ver menos" vuelve a 3', out.verMas.seriesVisibles > 3 && out.verMenos.seriesVisibles === 3, { verMas: out.verMas.seriesVisibles, verMenos: out.verMenos.seriesVisibles });

// 2. La tarjeta de una serie abre la serie con sus partes numeradas.
await clic('aside[aria-labelledby="blog-series-titulo"] a', 'Sueño Saludable');
await sinPreloader();
out.serie = await estado();
const partes = out.serie.numeros.split(',').filter(Boolean);
c.comprobar('serie: la tarjeta abre la serie', out.serie.url === '/serie/sueno-saludable/' && out.serie.h1 === 'Sueño Saludable', out.serie);
c.comprobar('serie: partes numeradas 1…N en orden', partes.length > 1 && partes.every((n, i) => Number(n) === i + 1), out.serie.numeros);
c.comprobar('serie: la suya marcada con #fff4f4', out.serie.serieMarcada.join() === 'Sueño Saludable' && out.serie.fondoMarcada === 'rgb(255, 244, 244)', out.serie);

// 3. Desde la serie, "Todos" sin recargar: listado del blog y ninguna serie marcada.
await marcar();
await clic('[data-pastillas] a', 'Todos');
out.todos = await estado();
c.comprobar('serie → "Todos": sin recargar y sin serie marcada', out.todos.sinRecarga && out.todos.url === '/blog/' && out.todos.serieMarcada.length === 0 && out.todos.total === out.blog.total, out.todos);

// 4. Desde una serie, una pastilla de categoría y la búsqueda sin recargar.
await c.ir('/serie/melatonina/');
await sinPreloader();
out.serieOculta = await estado();
c.comprobar('serie fuera de las 3 primeras: visible y marcada desde el inicio', out.serieOculta.serieMarcada.join() === 'Melatonina' && out.serieOculta.seriesVisibles > 3, out.serieOculta);
await marcar();
await clic('[data-pastillas] a', 'Siestas');
out.desdeSerieCategoria = await estado();
c.comprobar('serie → pastilla de categoría sin recargar', out.desdeSerieCategoria.sinRecarga && out.desdeSerieCategoria.url === '/category/siestas/' && out.desdeSerieCategoria.numeros === '', out.desdeSerieCategoria);
await c.ir('/serie/melatonina/');
await sinPreloader();
await marcar();
await c.ev(`const f = document.querySelector('form[data-query="filtros"]'); f.q.value = 'melatonina'; f.requestSubmit(); return 1;`);
await esperar();
out.desdeSerieBusqueda = await estado();
c.comprobar('serie → búsqueda sin recargar', out.desdeSerieBusqueda.sinRecarga && out.desdeSerieBusqueda.url.startsWith('/blog/?q=') && out.desdeSerieBusqueda.total !== 'Sin artículos', out.desdeSerieBusqueda);

// 5. Edad: filtra sin recargar y "Todas" vuelve al total.
await c.ir('/blog/');
await sinPreloader();
await marcar();
await clic('nav[aria-label="Filtrar por edad"] a', '4–12');
out.edad = await estado();
c.comprobar('edad: filtra sin recargar', out.edad.sinRecarga && out.edad.url.includes('edades=4-12-meses') && out.edad.total !== out.blog.total && out.edad.edadActiva.length === 1, out.edad);
await clic('nav[aria-label="Filtrar por edad"] a', 'Todas');
out.edadTodas = await estado();
c.comprobar('edad: "Todas" vuelve al total', out.edadTodas.sinRecarga && out.edadTodas.total === out.blog.total, out.edadTodas);

// 6. Temas: un tema lleva a /tag/ sin recargar y queda marcado; "Todos" lo desmarca.
await c.ir('/blog/');
await sinPreloader();
const tema = await c.ev(`return document.querySelector('nav[aria-labelledby="blog-temas-titulo"] a')?.textContent.replace(/\\s*\\(\\d+\\)\\s*$/, '').trim() || null;`);
await marcar();
await clic('nav[aria-labelledby="blog-temas-titulo"] a', tema);
out.tema = await estado();
c.comprobar('tema: lleva a /tag/ sin recargar y queda marcado', out.tema.sinRecarga && out.tema.url.startsWith('/tag/') && out.tema.h1 === `Tema: ${tema}` && out.tema.temaMarcado.length === 1, out.tema);
await clic('[data-pastillas] a', 'Todos');
out.temaTodos = await estado();
c.comprobar('tema → "Todos": desmarcado', out.temaTodos.url === '/blog/' && out.temaTodos.temaMarcado.length === 0, out.temaTodos);

await c.terminar(out);
