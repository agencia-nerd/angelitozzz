# Mapeo de redirecciones

- **Caso:** otra plataforma, mismo dominio (Elementor + Tutor LMS → tema a medida; se sube con All-in-One y pisa la base)

Revisa cada fila: cambia la URL nueva si hace falta y pon el Estado en `aprobado` (se importa) o `descartado` (no se
redirige). Coincidencia: `igual` (misma ruta, no necesita redirección), `slug` (mismo final de la URL), `parecida`
(palabras en común) o `sin par` (elige la página más cercana o la de su sección; la portada solo si de verdad no hay otra,
y una página sin equivalente puede quedar en 404: Estado `descartado`).
Al volver a correr --mapear se conservan tus cambios.

`manual`: destino aprobado el 2026-12-03. `regla del tema`: la redirige `inc/redirecciones.php` (artículos con fecha en la
URL y cursos). `no es contenido`: queda en 404 a propósito.

| URL vieja | URL nueva | Coincidencia | Estado |
|---|---|---|---|
| `/` | `/` | igual | descartado |
| `/.well-known/openid-configuration` | — | no es contenido | descartado |
| `/2-horarios-adecuados-para-su-edad/` | `/2-horarios-adecuados-para-su-edad/` | igual | descartado |
| `/2016/12/` | `/2016/12/` | igual | descartado |
| `/2016/12/13/buscando-el-unicornio-la-historia-de-pamela/` | `/blog/` | manual | aprobado |
| `/2016/12/13/obsesionada-por-el-sueno-de-mis-hijos-la-historia-de-barbara/` | — | regla del tema | descartado |
| `/2016/12/13/por-que-tu-bebe-no-duerme-corrido-las-asociaciones-de-sueno/` | — | regla del tema | descartado |
| `/2017/01/` | `/2017/01/` | igual | descartado |
| `/2017/03/` | `/2017/03/` | igual | descartado |
| `/2017/03/05/desmitificando-el-llanto-por-que-el-entrenamiento-de-sueno-no-danara-a-tu-engreida/` | — | regla del tema | descartado |
| `/2017/04/` | `/2017/04/` | igual | descartado |
| `/2017/06/` | `/2017/06/` | igual | descartado |
| `/2017/06/30/la-siesta-tu-mejor-amiga/` | — | regla del tema | descartado |
| `/2017/07/` | `/2017/07/` | igual | descartado |
| `/2017/08/` | `/2017/08/` | igual | descartado |
| `/2017/09/` | `/2017/09/` | igual | descartado |
| `/2017/11/` | `/2017/11/` | igual | descartado |
| `/2017/11/21/la-magia-de-las-rutinas-para-dormir/` | — | regla del tema | descartado |
| `/2018/` | `/2018/` | igual | descartado |
| `/2018/04/` | `/2018/04/` | igual | descartado |
| `/2018/06/` | `/2018/06/` | igual | descartado |
| `/2018/10/` | `/2018/10/` | igual | descartado |
| `/2018/11/` | `/2018/11/` | igual | descartado |
| `/2018/11/07/colecho-seguro/` | — | regla del tema | descartado |
| `/2018/11/07/el-suenio-seguro-introduccion/` | — | regla del tema | descartado |
| `/2018/11/07/hay-bebes-con-mayor-riesgo-de-muerte-subita/` | — | regla del tema | descartado |
| `/2018/11/07/por-que-no-debes-echar-a-tu-angelito-a-dormir-boca-abajo-aunque-parezca-que-solo-asi-duerme/` | — | regla del tema | descartado |
| `/2018/11/07/sindrome-de-muerte-subita-del-lactante-smsl-parte-1/` | — | regla del tema | descartado |
| `/2018/11/07/tu-angelito-no-se-va-a-ahogar-con-su-propio-vomito-por-dormir-boca-arriba/` | — | regla del tema | descartado |
| `/2018/12/` | `/2018/12/` | igual | descartado |
| `/2018/12/15/depresion-post-parto-mi-historia-parte-1/` | — | regla del tema | descartado |
| `/2019/` | `/2019/` | igual | descartado |
| `/2019/01/` | `/2019/01/` | igual | descartado |
| `/2019/01/07/2-horarios-adecuados-para-su-edad/` | — | regla del tema | descartado |
| `/2019/01/07/primera-pieza-las-asociaciones-de-sueno/` | `/por-que-tu-bebe-no-duerme-corrido-las-asociaciones-de-sueno/` | manual | aprobado |
| `/2019/01/10/3-ambiente-apropiado-de-sueno/` | — | regla del tema | descartado |
| `/2019/02/` | `/2019/02/` | igual | descartado |
| `/2019/02/10/vacaciones-con-tus-angelitozzz-ayuda-para-madres-desesperadas/` | — | regla del tema | descartado |
| `/2019/02/17/el-refuerzo-intermitente-o-la-metafora-del-tragamonedas/` | — | regla del tema | descartado |
| `/2019/02/19/baby-sleep-tip-1-leche-y-sueno/` | — | regla del tema | descartado |
| `/2019/02/21/baby-sleep-tip-2-para-eliminar-las-tomas-nocturnas-sin-confusion/` | — | regla del tema | descartado |
| `/2019/02/28/baby-sleep-tip-3-como-mantener-algunas-tomas-nocturnas-cuando-intentas-romper-la-asociacion-lechesueno/` | — | regla del tema | descartado |
| `/2019/03/` | `/2019/03/` | igual | descartado |
| `/2019/03/02/tu-angelito-entra-al-nido-y-no-sabes-como-hacer-con-sus-siestas/` | — | regla del tema | descartado |
| `/2019/03/09/una-herramienta-poderosa-el-objeto-de-transicion-o-apego/` | — | regla del tema | descartado |
| `/2019/03/18/cuatro-herramientas-para-calmar-a-tu-bebe-recien-nacido/` | — | regla del tema | descartado |
| `/2019/03/21/tip-para-bebes-de-2-meses-en-adelante-acuestalo-entre-6-y-8pm/` | — | regla del tema | descartado |
| `/2019/04/` | `/blog/` | manual | aprobado |
| `/2019/04/02/deja-que-tu-bebe-te-sorprenda/` | `/category/ensenar-a-dormir/` | manual | aprobado |
| `/2019/04/11/como-eliminar-tomas-nocturnas/` | — | regla del tema | descartado |
| `/2019/05/` | `/2019/05/` | igual | descartado |
| `/2019/05/28/misterio-de-las-siestas-cortas-resuelto/` | `/misterio-de-las-siestas-cortas-resuelto-2/` | manual | aprobado |
| `/2019/07/` | `/2019/07/` | igual | descartado |
| `/2019/07/02/por-que-mi-angelito-se-levanta-de-madrugada/` | — | regla del tema | descartado |
| `/2019/07/14/la-crisis-o-regresion-de-los-4-meses-que-es/` | — | regla del tema | descartado |
| `/2019/08/` | `/2019/08/` | igual | descartado |
| `/2019/08/04/crisis-de-separacion-a-los-8-meses-mas-o-menos/` | — | regla del tema | descartado |
| `/2019/09/` | `/2019/09/` | igual | descartado |
| `/2019/09/02/buenas-siestas-fuera-de-casa-como/` | — | regla del tema | descartado |
| `/2019/09/17/terrores-nocturnos-que-son/` | — | regla del tema | descartado |
| `/2019/11/17/5-problemas-y-soluciones-para-los-despertares-de-madrugada-de-tu-angelito/` | — | regla del tema | descartado |
| `/2020/05/03/que-no-cunda-el-panico-no-somos-robots-somos-humanos/` | — | regla del tema | descartado |
| `/2020/05/13/tips-practicos-para-pasar-la-crisis-de-los-8-meses/` | — | regla del tema | descartado |
| `/2020/05/16/como-tener-una-vida-y-cumplir-con-el-sueno-de-tu-angelito/` | — | regla del tema | descartado |
| `/2020/07/03/la-crisis-de-los-18-meses-que-es-y-como-la-manejo/` | — | regla del tema | descartado |
| `/2020/07/07/los-5-principales-culpables-de-las-malas-noches-de-tus-angelitos/` | — | regla del tema | descartado |
| `/2020/07/29/cansa-a-tu-bebe-para-que-duerma-mejor-error/` | — | regla del tema | descartado |
| `/3-ambiente-apropiado-de-sueno/` | `/3-ambiente-apropiado-de-sueno/` | igual | descartado |
| `/5-problemas-y-soluciones-para-los-despertares-de-madrugada-de-tu-angelito/` | `/5-problemas-y-soluciones-para-los-despertares-de-madrugada-de-tu-angelito/` | igual | descartado |
| `/5-senales-de-que-tu-angelito-esta-en-transicion-de-siestas/` | `/5-senales-de-que-tu-angelito-esta-en-transicion-de-siestas/` | igual | descartado |
| `/5-tips-magicos-para-que-tu-angelito-descanse-como-merece/` | `/5-tips-magicos-para-que-tu-angelito-descanse-como-merece/` | igual | descartado |
| `/a-dormir-por-fin/` | `/soluciones-de-sueno/a-dormir-por-fin/` | manual | aprobado |
| `/a-quien-madruga-dios-le-ayuda-okey-pero-nunca-tanto-tips-para-que-nuestros-angelitozzz-se-levanten-a-una-hora-decente/` | `/a-quien-madruga-dios-le-ayuda-okey-pero-nunca-tanto-tips-para-que-nuestros-angelitozzz-se-levanten-a-una-hora-decente/` | igual | descartado |
| `/aprendizaje-de-sueno-y-las-lagrimas/` | `/aprendizaje-de-sueno-y-las-lagrimas/` | igual | descartado |
| `/author/adminwebmaster/` | `/blog/` | manual | aprobado |
| `/author/adminwebmaster/page/2/` | `/blog/` | manual | aprobado |
| `/author/adminwebmaster/page/3/` | `/blog/` | manual | aprobado |
| `/author/adminwebmaster/page/4/` | `/blog/` | manual | aprobado |
| `/author/adminwebmaster/page/5/` | `/blog/` | manual | aprobado |
| `/author/ricardo/` | `/blog/` | manual | aprobado |
| `/baby-sleep-tip-1-leche-y-sueno/` | `/baby-sleep-tip-1-leche-y-sueno/` | igual | descartado |
| `/baby-sleep-tip-2-para-eliminar-las-tomas-nocturnas-sin-confusion/` | `/baby-sleep-tip-2-para-eliminar-las-tomas-nocturnas-sin-confusion/` | igual | descartado |
| `/baby-sleep-tip-3-como-mantener-algunas-tomas-nocturnas-cuando-intentas-romper-la-asociacion-lechesueno/` | `/baby-sleep-tip-3-como-mantener-algunas-tomas-nocturnas-cuando-intentas-romper-la-asociacion-lechesueno/` | igual | descartado |
| `/bienvenidos-a-angelitozzz/` | `/conoce-a-barbara/` | manual | aprobado |
| `/blog-y-noticias/` | `/blog/` | manual | aprobado |
| `/blog/` | `/blog/` | igual | descartado |
| `/blog/page/2/` | `/blog/page/2/` | igual | descartado |
| `/blog/page/3/` | `/blog/page/3/` | igual | descartado |
| `/blog/page/6/` | `/blog/page/6/` | igual | descartado |
| `/blog/page/7/` | `/blog/page/7/` | igual | descartado |
| `/buenas-siestas-fuera-de-casa-como/` | `/buenas-siestas-fuera-de-casa-como/` | igual | descartado |
| `/cansa-a-tu-bebe-para-que-duerma-mejor-error/` | `/cansa-a-tu-bebe-para-que-duerma-mejor-error/` | igual | descartado |
| `/cansada-de-adivinar-como-hacer-para-que-tu-recien-nacido-duerma/` | `/soluciones-de-sueno/recien-nacidos-go/` | manual | aprobado |
| `/carrito-de-compras/` | `/carrito/` | manual | aprobado |
| `/cart/` | `/carrito/` | manual | aprobado |
| `/categoria-producto/cursos/` | `/soluciones-de-sueno/` | manual | aprobado |
| `/categoria-producto/sin-categorizar/` | `/categoria-producto/sin-categorizar/` | igual | descartado |
| `/categoria-producto/talleres/` | `/soluciones-de-sueno/horarios-ideales/` | manual | aprobado |
| `/category/4-meses/` | `/category/recien-nacidos/` | manual | aprobado |
| `/category/ambiente-de-sueno/` | `/category/fundamentos-del-sueno/` | manual | aprobado |
| `/category/asociaciones-de-suenio/` | `/tag/asociaciones-de-sueno/` | manual | aprobado |
| `/category/barbara/` | `/conoce-a-barbara/` | manual | aprobado |
| `/category/bases-del-sueno/` | `/category/fundamentos-del-sueno/` | manual | aprobado |
| `/category/bases-del-sueno/page/2/` | `/category/fundamentos-del-sueno/` | manual | aprobado |
| `/category/bebes-0-4-meses/` | `/category/recien-nacidos/` | manual | aprobado |
| `/category/bebes-0-4-meses/page/2/` | `/category/recien-nacidos/` | manual | aprobado |
| `/category/bebes-0-4-meses/page/3/` | `/category/recien-nacidos/` | manual | aprobado |
| `/category/bebes-24-m-4-anos/` | `/blog/` | manual | aprobado |
| `/category/bebes-24-m-4-anos/page/2/` | `/blog/` | manual | aprobado |
| `/category/bebes-24-m-4-anos/page/4/` | `/blog/` | manual | aprobado |
| `/category/bebes-4-24-meses/` | `/blog/` | manual | aprobado |
| `/category/beneficios-del-suenio/` | `/category/fundamentos-del-sueno/` | manual | aprobado |
| `/category/bienestar/` | `/category/mama-y-bienestar/` | manual | aprobado |
| `/category/consejos-para-dormir-mejor/` | `/blog/` | manual | aprobado |
| `/category/crisis/` | `/tag/regresiones/` | manual | aprobado |
| `/category/enfermos/` | `/y-cuando-se-enferma-mi-angelito-que-hago/` | manual | aprobado |
| `/category/especiales/` | `/blog/` | manual | aprobado |
| `/category/especiales/page/2/` | `/blog/` | manual | aprobado |
| `/category/especiales/page/4/` | `/blog/` | manual | aprobado |
| `/category/estres/` | `/category/fundamentos-del-sueno/` | manual | aprobado |
| `/category/horarios/` | `/category/horarios-y-rutinas/` | manual | aprobado |
| `/category/lagrimas/` | `/serie/llanto/` | manual | aprobado |
| `/category/leche/` | `/tag/tomas-nocturnas/` | manual | aprobado |
| `/category/llanto/` | `/serie/llanto/` | manual | aprobado |
| `/category/madrugadas/` | `/tag/madrugadas/` | manual | aprobado |
| `/category/metaforas/` | `/blog/` | manual | aprobado |
| `/category/mitos/` | `/blog/` | manual | aprobado |
| `/category/nido/` | `/tu-angelito-entra-al-nido-y-no-sabes-como-hacer-con-sus-siestas/` | manual | aprobado |
| `/category/otros/` | `/blog/` | manual | aprobado |
| `/category/pamela/` | `/blog/` | manual | aprobado |
| `/category/recien-nacidos/` | `/category/recien-nacidos/` | igual | descartado |
| `/category/reflujo/` | `/category/recien-nacidos/` | manual | aprobado |
| `/category/regresion/` | `/tag/regresiones/` | manual | aprobado |
| `/category/rutinas-de-suenio/` | `/tag/rutinas/` | manual | aprobado |
| `/category/siestas/` | `/category/siestas/` | igual | descartado |
| `/category/sin_categoria/` | `/blog/` | manual | aprobado |
| `/category/sin-categoria/` | `/blog/` | manual | aprobado |
| `/category/suenio-saludable/` | `/serie/sueno-saludable/` | manual | aprobado |
| `/category/suenio-seguro/` | `/category/sueno-seguro/` | manual | aprobado |
| `/category/terrores-nocturnos/` | `/terrores-nocturnos-que-son/` | manual | aprobado |
| `/category/tips/` | `/blog/` | manual | aprobado |
| `/category/toddlers/` | `/blog/` | manual | aprobado |
| `/category/transicion-de-siestas/` | `/category/siestas/` | manual | aprobado |
| `/category/vacaciones/` | `/tag/viajes/` | manual | aprobado |
| `/checkout/` | `/carrito/` | manual | aprobado |
| `/colecho-seguro/` | `/colecho-seguro/` | igual | descartado |
| `/comments/feed/` | `/comments/feed/` | igual | descartado |
| `/como-descifrar-exactamente-en-que-momento-acostar-a-tu-angelito-un-caso-de-estudio/` | `/como-descifrar-exactamente-en-que-momento-acostar-a-tu-angelito-un-caso-de-estudio/` | igual | descartado |
| `/como-eliminar-tomas-nocturnas/` | `/como-eliminar-tomas-nocturnas/` | igual | descartado |
| `/como-saber-si-tu-angelito-esta-listo-para-dejar-una-de-sus-siestas-parte-1/` | `/como-saber-si-tu-angelito-esta-listo-para-dejar-una-de-sus-siestas-parte-1/` | igual | descartado |
| `/como-sobrevivir-las-fiestas-y-no-morir-en-el-intento/` | `/como-sobrevivir-las-fiestas-y-no-morir-en-el-intento/` | igual | descartado |
| `/como-tener-una-vida-y-cumplir-con-el-sueno-de-tu-angelito/` | `/como-tener-una-vida-y-cumplir-con-el-sueno-de-tu-angelito/` | igual | descartado |
| `/conoce-a-barbara/` | `/conoce-a-barbara/` | igual | descartado |
| `/contactanos/` | `/contacto/` | manual | aprobado |
| `/contacto/` | `/contacto/` | igual | descartado |
| `/cortisol-y-estres-los-malos-de-la-pelicula/` | `/cortisol-y-estres-los-malos-de-la-pelicula/` | igual | descartado |
| `/course-category/talleres/` | `/soluciones-de-sueno/horarios-ideales/` | manual | aprobado |
| `/courses/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin-aventura-en-equipo-2/leccion/dia-0-3/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin-aventura-en-equipo-2/leccion/leccion-1-dia-1-2/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin-aventura-en-equipo-2/leccion/semana-1-dia-2-2/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin-aventura-en-equipo-2/leccion/semana-1-dia-3-2/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin-aventura-en-equipo-2/leccion/semana-1-dia-4-2/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin-aventura-en-equipo-2/leccion/semana-1-dia-5-2/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin-aventura-en-equipo-2/leccion/semana-1-dia-6-2/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin-aventura-en-equipo-2/leccion/semana-1-dia-7-2/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin-aventura-en-equipo-2/leccion/semana-2-dia-1-2-2/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin-aventura-en-equipo-2/leccion/semana-2-dia-2-2/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin-aventura-en-equipo-2/leccion/semana-2-dia-3-2/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin-aventura-en-equipo-2/leccion/semana-2-dia-4-2/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin-aventura-en-equipo-2/leccion/semana-2-dia-5-2/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin-aventura-en-equipo-2/leccion/semana-2-dia-6-2/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin-aventura-en-equipo-2/leccion/semana-2-dia-7-2/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin-aventura-en-equipo-2/leccion/semana-3-dia-1-2-2/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin-aventura-en-equipo-2/leccion/semana-3-dia-2-2/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin-aventura-en-equipo-2/leccion/semana-3-dia-3-2/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin-aventura-en-equipo-2/leccion/semana-3-dia-4-2/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin-aventura-en-equipo-2/leccion/semana-3-dia-5-2/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin-aventura-en-equipo-2/leccion/semana-3-dia-6-2/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin-aventura-en-equipo-2/leccion/semana-3-dia-7-2/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin-aventura-en-equipo-2/leccion/videollamada-01-11-de-diciembre-2/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin-aventura-en-equipo-2/leccion/videollamada-02-2/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin-aventura-en-equipo-2/leccion/videollamada-03-2/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin-aventura-en-equipo-2/leccion/videollamada-04-2/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin-aventura-en-equipo-2/leccion/videollamada-05-2/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin-aventura-en-equipo/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin-aventura-en-equipo/leccion/dia-0/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin-aventura-en-equipo/leccion/leccion-1-dia-1/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin-aventura-en-equipo/leccion/semana-1-dia-2/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin-aventura-en-equipo/leccion/semana-1-dia-3/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin-aventura-en-equipo/leccion/semana-1-dia-4/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin-aventura-en-equipo/leccion/semana-1-dia-5/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin-aventura-en-equipo/leccion/semana-1-dia-6/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin-aventura-en-equipo/leccion/semana-1-dia-7/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin-aventura-en-equipo/leccion/semana-2-dia-1-2/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin-aventura-en-equipo/leccion/semana-2-dia-2/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin-aventura-en-equipo/leccion/semana-2-dia-3/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin-aventura-en-equipo/leccion/semana-2-dia-4/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin-aventura-en-equipo/leccion/semana-2-dia-5/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin-aventura-en-equipo/leccion/semana-2-dia-6/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin-aventura-en-equipo/leccion/semana-2-dia-7/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin-aventura-en-equipo/leccion/semana-3-dia-1-2/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin-aventura-en-equipo/leccion/semana-3-dia-2/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin-aventura-en-equipo/leccion/semana-3-dia-3/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin-aventura-en-equipo/leccion/semana-3-dia-4/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin-aventura-en-equipo/leccion/semana-3-dia-5/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin-aventura-en-equipo/leccion/semana-3-dia-6/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin-aventura-en-equipo/leccion/semana-3-dia-7/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin-aventura-en-equipo/leccion/videollamada-01-11-de-diciembre/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin-aventura-en-equipo/leccion/videollamada-02/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin-aventura-en-equipo/leccion/videollamada-03/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin-aventura-en-equipo/leccion/videollamada-04/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin-aventura-en-equipo/leccion/videollamada-05/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin-online/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin-online/leccion/dia-0/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin-online/leccion/leccion-1-dia-1/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin-online/leccion/semana-1-dia-2/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin-online/leccion/semana-1-dia-3/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin-online/leccion/semana-1-dia-4/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin-online/leccion/semana-1-dia-5/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin-online/leccion/semana-1-dia-6/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin-online/leccion/semana-1-dia-7/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin-online/leccion/semana-2-dia-1-2/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin-online/leccion/semana-2-dia-2/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin-online/leccion/semana-2-dia-3/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin-online/leccion/semana-2-dia-4/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin-online/leccion/semana-2-dia-5/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin-online/leccion/semana-2-dia-6/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin-online/leccion/semana-2-dia-7/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin-online/leccion/semana-3-dia-1-2/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin-online/leccion/semana-3-dia-2/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin-online/leccion/semana-3-dia-3/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin-online/leccion/semana-3-dia-4/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin-online/leccion/semana-3-dia-5/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin-online/leccion/semana-3-dia-6/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin-online/leccion/semana-3-dia-7/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin-online/leccion/videollamada-01-11-de-diciembre/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin-online/leccion/videollamada-02/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin-online/leccion/videollamada-03/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin-online/leccion/videollamada-04/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin-online/leccion/videollamada-05/` | — | regla del tema | descartado |
| `/courses/a-dormir-por-fin/` | — | regla del tema | descartado |
| `/courses/recien-nacidos-go-online/` | — | regla del tema | descartado |
| `/courses/recien-nacidos-go-online/leccion/capitulo-1-conoce-a-barbara-fundadora-de-angelitozzz/` | — | regla del tema | descartado |
| `/courses/recien-nacidos-go-online/leccion/capitulo-10-consejos-para-siestas-no-hay-perfeccion/` | — | regla del tema | descartado |
| `/courses/recien-nacidos-go-online/leccion/capitulo-11-consejos-para-las-noches/` | — | regla del tema | descartado |
| `/courses/recien-nacidos-go-online/leccion/capitulo-2-objetivos-del-curso/` | — | regla del tema | descartado |
| `/courses/recien-nacidos-go-online/leccion/capitulo-3-el-sueno-seguro/` | — | regla del tema | descartado |
| `/courses/recien-nacidos-go-online/leccion/capitulo-4-el-rompecabezas-del-sueno/` | — | regla del tema | descartado |
| `/courses/recien-nacidos-go-online/leccion/capitulo-5-herramientas-de-calma/` | — | regla del tema | descartado |
| `/courses/recien-nacidos-go-online/leccion/capitulo-6-demostracion-practica-herramientas-de-calma-y-swaddle/` | — | regla del tema | descartado |
| `/courses/recien-nacidos-go-online/leccion/capitulo-7-alguien-dijo-horarios/` | — | regla del tema | descartado |
| `/courses/recien-nacidos-go-online/leccion/capitulo-8-consejos-para-practicar-el-sueno-independiente/` | — | regla del tema | descartado |
| `/courses/recien-nacidos-go-online/leccion/capitulo-9-demostracion-escalera-de-sueno/` | — | regla del tema | descartado |
| `/courses/recien-nacidos-go-online/leccion/pdf-recien-nacidos-go-online/` | — | regla del tema | descartado |
| `/courses/taller-de-horarios-4-9-meses-online/` | — | regla del tema | descartado |
| `/courses/taller-de-horarios-4-9-meses-online/leccion/video-01-introduccion/` | — | regla del tema | descartado |
| `/courses/taller-de-horarios-4-9-meses-online/leccion/video-02-ritmos-y-homeostasis-del-sueno/` | — | regla del tema | descartado |
| `/courses/taller-de-horarios-4-9-meses-online/leccion/video-03-tres-factores-a-considerar/` | — | regla del tema | descartado |
| `/courses/taller-de-horarios-4-9-meses-online/leccion/video-04-introduccion-a-horarios-ideales-entre-4-9-meses/` | — | regla del tema | descartado |
| `/courses/taller-de-horarios-4-9-meses-online/leccion/video-05-en-caso-de-emergencia/` | — | regla del tema | descartado |
| `/courses/taller-de-horarios-4-9-meses-online/leccion/video-06-tanque-de-sueno-presion-de-sueno/` | — | regla del tema | descartado |
| `/courses/taller-de-horarios-4-9-meses-online/leccion/video-07-ventanas-de-vigilia-y-horarios-4-5-meses/` | — | regla del tema | descartado |
| `/courses/taller-de-horarios-4-9-meses-online/leccion/video-08-ventana-de-vigilia-y-horarios-bebe-6-9-meses/` | — | regla del tema | descartado |
| `/courses/taller-de-horarios-4-9-meses-online/leccion/video-09-preguntas-frecuentes/` | — | regla del tema | descartado |
| `/crisis-de-separacion-a-los-8-meses-mas-o-menos/` | `/crisis-de-separacion-a-los-8-meses-mas-o-menos/` | igual | descartado |
| `/cuando-aprenden-nuevas-habilidades-y-el-sueno-se-ve-afectado/` | `/cuando-aprenden-nuevas-habilidades-y-el-sueno-se-ve-afectado/` | igual | descartado |
| `/cuando-bebe-aprende-a-darse-vuelta/` | `/cuando-bebe-aprende-a-darse-vuelta/` | igual | descartado |
| `/cuatro-herramientas-para-calmar-a-tu-bebe-recien-nacido/` | `/cuatro-herramientas-para-calmar-a-tu-bebe-recien-nacido/` | igual | descartado |
| `/cuna-o-cama/` | `/cuna-o-cama/` | igual | descartado |
| `/cupon/` | `/soluciones-de-sueno/` | manual | aprobado |
| `/cursos-angelitozzz/` | `/soluciones-de-sueno/` | manual | aprobado |
| `/deja-que-tu-bebe-te-sorprenda/` | `/category/ensenar-a-dormir/` | manual | aprobado |
| `/depresion-post-parto-la-luz-al-final-del-tunel-parte-2/` | `/depresion-post-parto-la-luz-al-final-del-tunel-parte-2/` | igual | descartado |
| `/depresion-post-parto-mi-historia-parte-1/` | `/depresion-post-parto-mi-historia-parte-1/` | igual | descartado |
| `/desmitificando-el-llanto-por-que-el-entrenamiento-de-sueno-no-danara-a-tu-engreida/` | `/desmitificando-el-llanto-por-que-el-entrenamiento-de-sueno-no-danara-a-tu-engreida/` | igual | descartado |
| `/despertar-o-no-despertar-a-tu-angelito-esa-es-la-cuestion/` | `/despertar-o-no-despertar-a-tu-angelito-esa-es-la-cuestion/` | igual | descartado |
| `/despertares-nocturnos-prolongados-7-problemas-y-soluciones/` | `/despertares-nocturnos-prolongados-7-problemas-y-soluciones/` | igual | descartado |
| `/dormir-bien-tu-arma-contra-la-depresion-post-parto/` | `/dormir-bien-tu-arma-contra-la-depresion-post-parto/` | igual | descartado |
| `/el-dream-feed-o-la-ultima-leche/` | `/el-dream-feed-o-la-ultima-leche/` | igual | descartado |
| `/el-refuerzo-intermitente-o-la-metafora-del-tragamonedas/` | `/el-refuerzo-intermitente-o-la-metafora-del-tragamonedas/` | igual | descartado |
| `/el-rompecabezas-del-sueno/` | `/el-rompecabezas-del-sueno/` | igual | descartado |
| `/el-suenio-chatarra-vs-el-suenio-saludable/` | `/el-suenio-chatarra-vs-el-suenio-saludable/` | igual | descartado |
| `/el-suenio-saludable-parte-5-regularidad-del-suenio/` | `/el-suenio-saludable-parte-5-regularidad-del-suenio/` | igual | descartado |
| `/el-suenio-seguro-introduccion/` | `/el-suenio-seguro-introduccion/` | igual | descartado |
| `/el-sueno-saludable-y-como-prevenir-la-diabetes-de-tipo-2/` | `/el-sueno-saludable-y-como-prevenir-la-diabetes-de-tipo-2/` | igual | descartado |
| `/el-tanque-de-sueno/` | `/el-tanque-de-sueno/` | igual | descartado |
| `/elementor-hf/firma/` | — | no es contenido | descartado |
| `/elementor-hf/footer-sitio-blog/` | — | no es contenido | descartado |
| `/elementor-hf/footer-sitio/` | — | no es contenido | descartado |
| `/elementor-popup/cupon/` | — | no es contenido | descartado |
| `/elementor-popup/la-historia-de-barbara/` | — | no es contenido | descartado |
| `/elementor-popup/on-load/` | — | no es contenido | descartado |
| `/en-caso-de-emergencia/` | `/en-caso-de-emergencia/` | igual | descartado |
| `/en-mantenimiento/` | — | no es contenido | descartado |
| `/equipo/` | `/conoce-a-barbara/` | manual | aprobado |
| `/escritorio/` | `/iniciar-sesion/` | manual | aprobado |
| `/escritorio/{{ data.link }}` | — | no es contenido | descartado |
| `/escritorio/retrieve-password/` | `/recuperar-contrasena/` | manual | aprobado |
| `/esta-durmiendo-mucho-o-muy-poco/` | `/esta-durmiendo-mucho-o-muy-poco/` | igual | descartado |
| `/feed/` | `/feed/` | igual | descartado |
| `/felicidades-por-tu-inscripcion-a-la-masterclass-recien-nacidos-go/` | `/soluciones-de-sueno/recien-nacidos-go/` | manual | aprobado |
| `/feliz-dia-mama/` | `/feliz-dia-mama/` | igual | descartado |
| `/hay-bebes-con-mayor-riesgo-de-muerte-subita/` | `/hay-bebes-con-mayor-riesgo-de-muerte-subita/` | igual | descartado |
| `/inscribete-en-la-master-class/` | `/soluciones-de-sueno/recien-nacidos-go/` | manual | aprobado |
| `/la-crisis-de-los-12-meses/` | `/la-crisis-de-los-12-meses/` | igual | descartado |
| `/la-crisis-de-los-18-meses-que-es-y-como-la-manejo/` | `/la-crisis-de-los-18-meses-que-es-y-como-la-manejo/` | igual | descartado |
| `/la-crisis-o-regresion-de-los-4-meses-que-es/` | `/la-crisis-o-regresion-de-los-4-meses-que-es/` | igual | descartado |
| `/la-hora-loca-de-los-recien-nacidos/` | `/la-hora-loca-de-los-recien-nacidos/` | igual | descartado |
| `/la-importancia-del-sueno-de-nuestros-bebes/` | `/la-importancia-del-sueno-de-nuestros-bebes/` | igual | descartado |
| `/la-magia-de-las-rutinas-para-dormir/` | `/la-magia-de-las-rutinas-para-dormir/` | igual | descartado |
| `/la-metafora-de-la-almohada-por-que-tu-angelito-si-puede-dormir-sin-ayuda/` | `/la-metafora-de-la-almohada-por-que-tu-angelito-si-puede-dormir-sin-ayuda/` | igual | descartado |
| `/la-presion-de-sueno/` | `/la-presion-de-sueno/` | igual | descartado |
| `/la-siesta-tu-mejor-amiga/` | `/la-siesta-tu-mejor-amiga/` | igual | descartado |
| `/las-lagrimas-sobre-la-balanza-el-regalo-del-descanso/` | `/las-lagrimas-sobre-la-balanza-el-regalo-del-descanso/` | igual | descartado |
| `/las-siestas-entre-los-0-y-4-meses-dos-tips-indispensables-para-preparar-el-camino-al-sueno-saludable/` | `/las-siestas-entre-los-0-y-4-meses-dos-tips-indispensables-para-preparar-el-camino-al-sueno-saludable/` | igual | descartado |
| `/lesson/` | `/soluciones-de-sueno/` | manual | aprobado |
| `/lista-para-empezar-el-sleep-learning/` | `/lista-para-empezar-el-sleep-learning/` | igual | descartado |
| `/lista-para-la-llegada-del-segundo-angelito-parte-1/` | `/lista-para-la-llegada-del-segundo-angelito-parte-1/` | igual | descartado |
| `/lista-para-pasar-a-tu-angelito-a-su-propia-habitacion-6-tips-para-ayudarte/` | `/lista-para-pasar-a-tu-angelito-a-su-propia-habitacion-6-tips-para-ayudarte/` | igual | descartado |
| `/los-5-principales-culpables-de-las-malas-noches-de-tus-angelitos/` | `/los-5-principales-culpables-de-las-malas-noches-de-tus-angelitos/` | igual | descartado |
| `/los-dientes-y-el-sueno-de-tu-angelito/` | `/los-dientes-y-el-sueno-de-tu-angelito/` | igual | descartado |
| `/masterclass/` | `/soluciones-de-sueno/recien-nacidos-go/` | manual | aprobado |
| `/medicando-la-normalidad-los-colicos-de-los-recien-nacidos/` | `/medicando-la-normalidad-los-colicos-de-los-recien-nacidos/` | igual | descartado |
| `/melatonina-mito-y-verdad-parte-1/` | `/melatonina-mito-y-verdad-parte-1/` | igual | descartado |
| `/melatonina-mitos-y-verdad-parte-2/` | `/melatonina-mitos-y-verdad-parte-2/` | igual | descartado |
| `/melatonina-si-o-no/` | `/melatonina-si-o-no/` | igual | descartado |
| `/mi-cuenta/` | `/mi-cuenta/` | igual | descartado |
| `/mi-cuenta/lost-password/` | `/mi-cuenta/lost-password/` | igual | descartado |
| `/misterio-de-las-siestas-cortas-resuelto-2/` | `/misterio-de-las-siestas-cortas-resuelto-2/` | igual | descartado |
| `/mundo-angelitozzz/` | `/mundo-angelitozzz/` | igual | descartado |
| `/obsesionada-por-el-sueno-de-mis-hijos-la-historia-de-barbara/` | `/obsesionada-por-el-sueno-de-mis-hijos-la-historia-de-barbara/` | igual | descartado |
| `/pagina-de-pago/` | `/carrito/` | manual | aprobado |
| `/pagina-de-registro-para-instructores/` | — | no es contenido | descartado |
| `/pagina-principal/feed/` | — | no es contenido | descartado |
| `/paquete-premium-recien-nacidos/` | `/soluciones-de-sueno/recien-nacidos-go/` | manual | aprobado |
| `/politica-de-privacidad/` | `/politicas-de-privacidad/` | manual | aprobado |
| `/por-que-mi-angelito-se-levanta-de-madrugada/` | `/por-que-mi-angelito-se-levanta-de-madrugada/` | igual | descartado |
| `/por-que-no-debes-echar-a-tu-angelito-a-dormir-boca-abajo-aunque-parezca-que-solo-asi-duerme/` | `/por-que-no-debes-echar-a-tu-angelito-a-dormir-boca-abajo-aunque-parezca-que-solo-asi-duerme/` | igual | descartado |
| `/por-que-tu-bebe-no-duerme-corrido-las-asociaciones-de-sueno/` | `/por-que-tu-bebe-no-duerme-corrido-las-asociaciones-de-sueno/` | igual | descartado |
| `/primera-pieza-las-asociaciones-de-sueno/` | `/por-que-tu-bebe-no-duerme-corrido-las-asociaciones-de-sueno/` | manual | aprobado |
| `/producto/a-dormir-por-fin-aventura-en-equipo/` | `/soluciones-de-sueno/a-dormir-por-fin/` | manual | aprobado |
| `/producto/a-dormir-por-fin-online-2/` | `/soluciones-de-sueno/a-dormir-por-fin/` | manual | aprobado |
| `/producto/a-dormir-por-fin-online/` | `/soluciones-de-sueno/a-dormir-por-fin/` | manual | aprobado |
| `/producto/a-dormir-por-fin/` | `/soluciones-de-sueno/a-dormir-por-fin/` | manual | aprobado |
| `/producto/llamada-con-barbara/` | `/contacto/` | manual | aprobado |
| `/producto/pruebas-niubiz/` | — | no es contenido | descartado |
| `/producto/recien-nacidos-go-online-funnel/` | `/soluciones-de-sueno/recien-nacidos-go/` | manual | aprobado |
| `/producto/recien-nacidos-go-online/` | `/soluciones-de-sueno/recien-nacidos-go/` | manual | aprobado |
| `/producto/taller-de-horarios-15-a-36-meses/` | `/soluciones-de-sueno/horarios-ideales/` | manual | aprobado |
| `/producto/taller-de-horarios-9-a-15-meses/` | `/soluciones-de-sueno/horarios-ideales/` | manual | aprobado |
| `/producto/taller-de-horarios-de-4-9-meses/` | `/soluciones-de-sueno/horarios-ideales/` | manual | aprobado |
| `/profile/adminwebmaster` | — | no es contenido | descartado |
| `/profile/ricardo/` | — | no es contenido | descartado |
| `/proximamente/` | — | no es contenido | descartado |
| `/puedo-enseniar-a-dormir-a-mi-angelito-si-se-puede/` | `/puedo-enseniar-a-dormir-a-mi-angelito-si-se-puede/` | igual | descartado |
| `/que-no-cunda-el-panico-no-somos-robots-somos-humanos/` | `/que-no-cunda-el-panico-no-somos-robots-somos-humanos/` | igual | descartado |
| `/quienes-somos/` | `/conoce-a-barbara/` | manual | aprobado |
| `/recien-nacidos-go-online/` | `/soluciones-de-sueno/recien-nacidos-go/` | manual | aprobado |
| `/registro-de-estudiante/` | `/crear-cuenta/` | manual | aprobado |
| `/servicios/` | `/soluciones-de-sueno/` | manual | aprobado |
| `/sientes-que-en-vez-de-avanzar-retrocedes/` | `/sientes-que-en-vez-de-avanzar-retrocedes/` | igual | descartado |
| `/siestas-lo-mas-dificil-de-ensenar-a-tu-bebe/` | `/siestas-lo-mas-dificil-de-ensenar-a-tu-bebe/` | igual | descartado |
| `/sindrome-de-muerte-subita-del-lactante-smsl-parte-1/` | `/sindrome-de-muerte-subita-del-lactante-smsl-parte-1/` | igual | descartado |
| `/soporte-tecnico/` | `/contacto/` | manual | aprobado |
| `/suenio-saludable-parte-2-las-siestas/` | `/suenio-saludable-parte-2-las-siestas/` | igual | descartado |
| `/suenio-saludable-parte-3-suenio-consolidado/` | `/suenio-saludable-parte-3-suenio-consolidado/` | igual | descartado |
| `/suenio-saludable-parte-4-horarios-y-el-momento-perfecto/` | `/suenio-saludable-parte-4-horarios-y-el-momento-perfecto/` | igual | descartado |
| `/suenio-saludable-parte-i-duracion-del-suenio/` | `/suenio-saludable-parte-i-duracion-del-suenio/` | igual | descartado |
| `/sueno-seguro/` | `/sueno-seguro/` | igual | descartado |
| `/tag/ambiente-de-sueno/` | `/category/fundamentos-del-sueno/` | manual | aprobado |
| `/tag/asociacion-de-sueno/` | `/tag/asociaciones-de-sueno/` | manual | aprobado |
| `/tag/asociacion/` | `/tag/asociaciones-de-sueno/` | manual | aprobado |
| `/tag/beneficios-del-sueno/` | `/category/fundamentos-del-sueno/` | manual | aprobado |
| `/tag/biberon/` | `/tag/tomas-nocturnas/` | manual | aprobado |
| `/tag/bienestar/` | `/category/mama-y-bienestar/` | manual | aprobado |
| `/tag/bienestar/page/2/` | `/category/mama-y-bienestar/` | manual | aprobado |
| `/tag/bienestar/page/4/` | `/category/mama-y-bienestar/` | manual | aprobado |
| `/tag/cama/` | `/cuna-o-cama/` | manual | aprobado |
| `/tag/cansancio/` | `/blog/` | manual | aprobado |
| `/tag/caso-de-estudio/` | `/como-descifrar-exactamente-en-que-momento-acostar-a-tu-angelito-un-caso-de-estudio/` | manual | aprobado |
| `/tag/chupon/` | `/tag/asociaciones-de-sueno/` | manual | aprobado |
| `/tag/colico/` | `/category/recien-nacidos/` | manual | aprobado |
| `/tag/colicos-del-lactante/` | `/category/recien-nacidos/` | manual | aprobado |
| `/tag/colicos/` | `/category/recien-nacidos/` | manual | aprobado |
| `/tag/consistencia/` | `/tag/sleep-learning/` | manual | aprobado |
| `/tag/cortisol/` | `/cortisol-y-estres-los-malos-de-la-pelicula/` | manual | aprobado |
| `/tag/crisis/` | `/tag/regresiones/` | manual | aprobado |
| `/tag/cuna/` | `/cuna-o-cama/` | manual | aprobado |
| `/tag/denticion/` | `/los-dientes-y-el-sueno-de-tu-angelito/` | manual | aprobado |
| `/tag/depresion-post-parto/` | `/serie/post-parto/` | manual | aprobado |
| `/tag/despertar/` | `/tag/despertares/` | manual | aprobado |
| `/tag/dientes/` | `/los-dientes-y-el-sueno-de-tu-angelito/` | manual | aprobado |
| `/tag/dormir-de-corrido/` | `/tag/asociaciones-de-sueno/` | manual | aprobado |
| `/tag/dream-feed/` | `/tag/tomas-nocturnas/` | manual | aprobado |
| `/tag/enfermedad/` | `/y-cuando-se-enferma-mi-angelito-que-hago/` | manual | aprobado |
| `/tag/enfermo/` | `/y-cuando-se-enferma-mi-angelito-que-hago/` | manual | aprobado |
| `/tag/fiestas/` | `/tag/viajes/` | manual | aprobado |
| `/tag/herramientas-de-calma/` | `/category/recien-nacidos/` | manual | aprobado |
| `/tag/horarios/` | `/category/horarios-y-rutinas/` | manual | aprobado |
| `/tag/horarios/page/2/` | `/category/horarios-y-rutinas/` | manual | aprobado |
| `/tag/lactancia/` | `/tag/tomas-nocturnas/` | manual | aprobado |
| `/tag/lagrimas/` | `/serie/llanto/` | manual | aprobado |
| `/tag/leche/` | `/tag/tomas-nocturnas/` | manual | aprobado |
| `/tag/madrugada/` | `/tag/madrugadas/` | manual | aprobado |
| `/tag/madrugadas/` | `/tag/madrugadas/` | igual | descartado |
| `/tag/melatonina/` | `/serie/melatonina/` | manual | aprobado |
| `/tag/metafora/` | `/blog/` | manual | aprobado |
| `/tag/metaforas/` | `/blog/` | manual | aprobado |
| `/tag/mitos/` | `/blog/` | manual | aprobado |
| `/tag/muerte-subita-del-lactante/` | `/category/sueno-seguro/` | manual | aprobado |
| `/tag/navidad/` | `/tag/viajes/` | manual | aprobado |
| `/tag/nido/` | `/tu-angelito-entra-al-nido-y-no-sabes-como-hacer-con-sus-siestas/` | manual | aprobado |
| `/tag/oscuridad/` | `/category/fundamentos-del-sueno/` | manual | aprobado |
| `/tag/presion-de-sueno/` | `/la-presion-de-sueno/` | manual | aprobado |
| `/tag/recien-nacido/` | `/category/recien-nacidos/` | manual | aprobado |
| `/tag/regresion/` | `/tag/regresiones/` | manual | aprobado |
| `/tag/regresiones/` | `/tag/regresiones/` | igual | descartado |
| `/tag/rompecabezas/` | `/serie/rompecabezas/` | manual | aprobado |
| `/tag/ruido-blanco/` | `/category/fundamentos-del-sueno/` | manual | aprobado |
| `/tag/rutina/` | `/tag/rutinas/` | manual | aprobado |
| `/tag/rutinas-de-sueno/` | `/tag/rutinas/` | manual | aprobado |
| `/tag/rutinas/` | `/tag/rutinas/` | igual | descartado |
| `/tag/salud/` | `/blog/` | manual | aprobado |
| `/tag/senales-de-sueno/` | `/category/horarios-y-rutinas/` | manual | aprobado |
| `/tag/siestas/` | `/category/siestas/` | manual | aprobado |
| `/tag/sleep-learning/` | `/tag/sleep-learning/` | igual | descartado |
| `/tag/sueno-chatarra/` | `/el-suenio-chatarra-vs-el-suenio-saludable/` | manual | aprobado |
| `/tag/sueno-independiente/` | `/tag/sleep-learning/` | manual | aprobado |
| `/tag/sueno-independiente/page/2/` | `/tag/sleep-learning/` | manual | aprobado |
| `/tag/sueno-reparador/` | `/category/fundamentos-del-sueno/` | manual | aprobado |
| `/tag/sueno-saludable/` | `/serie/sueno-saludable/` | manual | aprobado |
| `/tag/sueno-saludable/page/2/` | `/serie/sueno-saludable/` | manual | aprobado |
| `/tag/sueno-saludable/page/4/` | `/serie/sueno-saludable/` | manual | aprobado |
| `/tag/sueno-seguro/` | `/category/sueno-seguro/` | manual | aprobado |
| `/tag/swaddle/` | `/category/recien-nacidos/` | manual | aprobado |
| `/tag/tanque-de-sueno/` | `/el-tanque-de-sueno/` | manual | aprobado |
| `/tag/tips/` | `/blog/` | manual | aprobado |
| `/tag/tips/page/2/` | `/blog/` | manual | aprobado |
| `/tag/tips/page/3/` | `/blog/` | manual | aprobado |
| `/tag/tips/page/5/` | `/blog/` | manual | aprobado |
| `/tag/toddler-clock/` | `/tag/madrugadas/` | manual | aprobado |
| `/tag/toddler/` | `/blog/` | manual | aprobado |
| `/tag/toddlers/` | `/blog/` | manual | aprobado |
| `/tag/tomas-nocturnas/` | `/tag/tomas-nocturnas/` | igual | descartado |
| `/tag/transicion-de-siestas-2/` | `/category/siestas/` | manual | aprobado |
| `/tag/transicion-de-siestas/` | `/category/siestas/` | manual | aprobado |
| `/tag/vacaciones/` | `/tag/viajes/` | manual | aprobado |
| `/tag/ventanas-de-sueno/` | `/tag/ventanas-de-vigilia/` | manual | aprobado |
| `/terminos-y-condiciones/` | `/terminos-y-condiciones/` | igual | descartado |
| `/terrores-nocturnos-que-son/` | `/terrores-nocturnos-que-son/` | igual | descartado |
| `/testimonios/` | `/testimonios/` | igual | descartado |
| `/tienda/` | `/tienda/` | igual | descartado |
| `/tip-para-bebes-de-2-meses-en-adelante-acuestalo-entre-6-y-8pm/` | `/tip-para-bebes-de-2-meses-en-adelante-acuestalo-entre-6-y-8pm/` | igual | descartado |
| `/tips-para-sobrevivir-la-hora-de-dormir-de-tu-bebe-grande-y-hasta-pasarla-bien/` | `/tips-para-sobrevivir-la-hora-de-dormir-de-tu-bebe-grande-y-hasta-pasarla-bien/` | igual | descartado |
| `/tips-practicos-para-pasar-la-crisis-de-los-8-meses/` | `/tips-practicos-para-pasar-la-crisis-de-los-8-meses/` | igual | descartado |
| `/toddlers-amaneciendo-al-alba-una-posible-solucion-2/` | `/toddlers-amaneciendo-al-alba-una-posible-solucion-2/` | igual | descartado |
| `/toddlers-amaneciendo-al-alba-una-posible-solucion/` | `/toddlers-amaneciendo-al-alba-una-posible-solucion/` | igual | descartado |
| `/todo-siestas-donde-como-cuando-y-cuanto/` | `/todo-siestas-donde-como-cuando-y-cuanto/` | igual | descartado |
| `/transicion-de-2-a-1-sola-siesta/` | `/transicion-de-2-a-1-sola-siesta/` | igual | descartado |
| `/transicion-de-3-2-siestas/` | `/transicion-de-3-2-siestas/` | igual | descartado |
| `/tu-angelito-entra-al-nido-y-no-sabes-como-hacer-con-sus-siestas/` | `/tu-angelito-entra-al-nido-y-no-sabes-como-hacer-con-sus-siestas/` | igual | descartado |
| `/tu-angelito-no-se-va-a-ahogar-con-su-propio-vomito-por-dormir-boca-arriba/` | `/tu-angelito-no-se-va-a-ahogar-con-su-propio-vomito-por-dormir-boca-arriba/` | igual | descartado |
| `/una-herramienta-poderosa-el-objeto-de-transicion-o-apego/` | `/una-herramienta-poderosa-el-objeto-de-transicion-o-apego/` | igual | descartado |
| `/vacaciones-con-tus-angelitozzz-ayuda-para-madres-desesperadas/` | `/vacaciones-con-tus-angelitozzz-ayuda-para-madres-desesperadas/` | igual | descartado |
| `/ventanas-de-sueno-de-0-3-anos-y-como-saber-usarlas/` | `/ventanas-de-sueno-de-0-3-anos-y-como-saber-usarlas/` | igual | descartado |
| `/ventanas-de-sueno-para-bebes-hasta-14-meses-o-en-2-siestas/` | `/ventanas-de-sueno-para-bebes-hasta-14-meses-o-en-2-siestas/` | igual | descartado |
| `/wp-admin/admin-ajax.php` | — | no es contenido | descartado |
| `/wp-admin/upload.php` | — | no es contenido | descartado |
| `/wp-json/` | — | no es contenido | descartado |
| `/wp-json/contact-form-7/v1` | — | no es contenido | descartado |
| `/wp-json/jet-elements-api/v1/elementor-template` | — | no es contenido | descartado |
| `/wp-json/oembed/1.0` | — | no es contenido | descartado |
| `/wp-json/oembed/1.0/embed` | — | no es contenido | descartado |
| `/wp-json/wp/v2/pages/1677` | — | no es contenido | descartado |
| `/wp-json/wp/v2/pages/2` | — | no es contenido | descartado |
| `/wp-login.php` | — | no es contenido | descartado |
| `/xmlrpc.php` | — | no es contenido | descartado |
| `/y-cuando-se-enferma-mi-angelito-que-hago/` | `/y-cuando-se-enferma-mi-angelito-que-hago/` | igual | descartado |
| `/wp-content/uploads/2021/03/terminos-y-condiciones-a-dormir-por-fin.pdf` | `/terminos-y-condiciones/` | manual | aprobado |
| `/wp-content/uploads/2023/07/TERMINOS-Y-CONDICIONES-CURSO-A-DORMIR-POR-FIN-ONLINE.pdf` | `/terminos-y-condiciones/` | manual | aprobado |
