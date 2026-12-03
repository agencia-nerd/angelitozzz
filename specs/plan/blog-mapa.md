# Blog: mapa de artículos, categorías y etiquetas

Fuente: "Angelitozzz – Nueva organización del Blog.pdf" (aprobado por la clienta el 2026-12-02) y las etiquetas que cada artículo tiene hoy en producción (API REST pública, leída el 2026-12-02). Lo usa el importador de la fase C y las redirecciones de la fase F (plan de migración del blog).

- **URL de los artículos:** la misma de producción (`/<slug>/`), incluidos los slugs con `-2`. Los títulos cambian al del PDF; el slug nunca.
- **Estado de cada fila:** `aprobado` (viene del PDF). Las etiquetas de tema son una **propuesta** sacada de producción: la clienta las revisa (ver "Etiquetas de tema").
- **Totales:** 92 artículos se migran, 3 no; 24 ya están en el local y 68 faltan importar.

## Categorías (una por artículo)

| Categoría | Slug | Artículos |
|---|---|---|
| Fundamentos del sueño | `fundamentos-del-sueno` | 20 |
| Horarios y rutinas | `horarios-y-rutinas` | 7 |
| Siestas | `siestas` | 10 |
| Noches: despertares, madrugadas y tomas | `noches` | 10 |
| Enseñar a dormir | `ensenar-a-dormir` | 10 |
| Crisis y regresiones | `crisis-y-regresiones` | 9 |
| Recién nacidos (0–4 meses) | `recien-nacidos` | 6 |
| Sueño seguro | `sueno-seguro` | 7 |
| Mamá y bienestar | `mama-y-bienestar` | 8 |
| Vida real | `vida-real` | 5 |

La categoría por defecto pasa a ser "Fundamentos del sueño"; "Sin categoría" se borra.

## Edad (filtro) y series

- **Edad** (taxonomía `edad`, filtro `?edades=` en los listados; su página `/edad/<slug>/` usa el mismo listado y lleva noindex): `0-4-meses` (0–4 meses), `4-12-meses` (4–12 meses), `12-24-meses` (12–24 meses), `2-4-anos` (2–4 años). "Todas" = sin edad.
- **Serie** (taxonomía `serie`, página `/serie/<slug>/`, ordenada de la primera parte a la última):
  - Serie Sueño Saludable (`sueno-saludable`): 6 artículos
  - Serie Rompecabezas (`rompecabezas`): 4 artículos
  - Serie Post Parto (`post-parto`): 3 artículos
  - Serie Melatonina (`melatonina`): 3 artículos
  - Serie Baby Sleep Tips (`baby-sleep-tips`): 3 artículos
  - Serie Llanto (`llanto`): 3 artículos
  - La "Serie Sueño Seguro" del PDF no se crea: tenía los mismos 7 artículos que la categoría Sueño seguro (decisión del usuario, 2026-12-02, se consulta a la clienta). La categoría se queda porque todo artículo necesita una; una serie solo tiene sentido como parte de una categoría para leer en orden.

## Etiquetas de tema (propuesta para la clienta)

El mapa del PDF no dice qué etiqueta de tema lleva cada artículo. Se proponen juntando las etiquetas que ya tiene cada artículo en producción. Las que repiten una categoría o una serie se proponen **no crear**: tendrían casi los mismos artículos y competirían con esa página en Google.

| Etiqueta | Slug | Junta las de producción | Artículos | Propuesta |
|---|---|---|---|---|
| Siestas | `siestas` | `siestas`, `transicion-de-siestas`, `transicion-de-siestas-2` | 19 | no crear (repite categoría Siestas) |
| Ventanas de vigilia | `ventanas-de-vigilia` | `ventanas-de-sueno` | 5 | crear |
| Despertares | `despertares` | `despertar` | 2 | crear |
| Madrugadas | `madrugadas` | `madrugada`, `madrugadas`, `toddler-clock` | 4 | crear |
| Tomas nocturnas | `tomas-nocturnas` | `tomas-nocturnas`, `leche`, `lactancia`, `biberon`, `dream-feed` | 5 | crear |
| Regresiones | `regresiones` | `regresion`, `regresiones`, `crisis` | 8 | crear |
| Sleep learning | `sleep-learning` | `sleep-learning`, `sueno-independiente` | 19 | crear |
| Llanto | `llanto` | `lagrimas` | 2 | no crear (repite serie Llanto) |
| Asociaciones de sueño | `asociaciones-de-sueno` | `asociacion-de-sueno`, `asociacion`, `dormir-de-corrido` | 7 | crear |
| Rutinas | `rutinas` | `rutinas`, `rutina`, `rutinas-de-sueno` | 4 | crear |
| Recién nacido | `recien-nacido` | `recien-nacido`, `colico`, `colicos`, `colicos-del-lactante`, `herramientas-de-calma`, `swaddle` | 8 | no crear (repite categoría Recién nacidos) |
| Sueño seguro | `sueno-seguro` | `sueno-seguro`, `muerte-subita-del-lactante` | 7 | no crear (repite categoría Sueño seguro) |
| Melatonina | `melatonina` | `melatonina` | 2 | no crear (repite serie Melatonina) |
| Bienestar materno | `bienestar-materno` | `depresion-post-parto` | 3 | no crear (repite serie Post Parto) |
| Viajes | `viajes` | `vacaciones`, `fiestas`, `navidad` | 2 | crear |

Etiquetas de producción que no pasan (genéricas o ya cubiertas por categoría o serie): `tips` (59), `sueno-saludable` (39), `bienestar` (38), `horarios` (27), `consistencia` (11), `sueno-reparador` (8), `rompecabezas` (6), `sueno-chatarra` (5), `toddlers` (4), `ambiente-de-sueno` (4), `toddler` (3), `beneficios-del-sueno` (3), `salud` (3), `metaforas` (2), `enfermedad` (2), `cansancio` (2), `ruido-blanco` (2), `denticion` (1), `dientes` (1), `tanque-de-sueno` (1), `presion-de-sueno` (1), `caso-de-estudio` (1), `cortisol` (1), `mitos` (1), `chupon` (1), `nido` (1), `enfermo` (1), `metafora` (1), `oscuridad` (1), `cama` (1), `cuna` (1), `senales-de-sueno` (1). Su URL vieja se redirige en la fase F.

## Mapa de los 95 artículos

| Slug (URL) | Título nuevo | Categoría | Edad | Serie | Etiquetas de tema (propuesta) | En local |
|---|---|---|---|---|---|---|
| `el-tanque-de-sueno` | El tanque de sueño | Fundamentos del sueño | todas |  | sleep-learning, ventanas-de-vigilia | sí |
| `la-presion-de-sueno` | La presión de sueño | Fundamentos del sueño | todas |  | ventanas-de-vigilia | sí |
| `el-sueno-saludable-y-como-prevenir-la-diabetes-de-tipo-2` | El sueño saludable y cómo prevenir la diabetes de tipo 2 | Fundamentos del sueño | todas |  |  | sí |
| `5-tips-magicos-para-que-tu-angelito-descanse-como-merece` | 5 tips mágicos para que tu Angelito descanse como merece | Fundamentos del sueño | todas |  |  | sí |
| `los-5-principales-culpables-de-las-malas-noches-de-tus-angelitos` | Los 5 principales culpables de las malas noches | Fundamentos del sueño | todas |  | asociaciones-de-sueno, rutinas | sí |
| `melatonina-mito-y-verdad-parte-1` | Melatonina: mitos y verdad, parte 1 | Fundamentos del sueño | todas | Melatonina |  |  |
| `melatonina-mitos-y-verdad-parte-2` | Melatonina: mitos y verdad, parte 2 | Fundamentos del sueño | todas | Melatonina |  |  |
| `melatonina-si-o-no` | Melatonina: ¿sí o no? | Fundamentos del sueño | todas | Melatonina |  |  |
| `esta-durmiendo-mucho-o-muy-poco` | ¿Está durmiendo mucho o muy poco? | Fundamentos del sueño | todas |  |  |  |
| `el-rompecabezas-del-sueno` | El rompecabezas del sueño | Fundamentos del sueño | todas | Rompecabezas | sleep-learning |  |
| `primera-pieza-las-asociaciones-de-sueno` | 1. Las asociaciones de sueño | **no se migra** | — |  | asociaciones-de-sueno, sleep-learning |  |
| `2-horarios-adecuados-para-su-edad` | 2. Horarios adecuados para su edad | Fundamentos del sueño | todas | Rompecabezas | sleep-learning |  |
| `3-ambiente-apropiado-de-sueno` | 3. Ambiente apropiado de sueño | Fundamentos del sueño | todas | Rompecabezas |  |  |
| `suenio-saludable-parte-i-duracion-del-suenio` | Sueño saludable, parte 1: duración del sueño | Fundamentos del sueño | todas | Sueño Saludable |  |  |
| `suenio-saludable-parte-2-las-siestas` | Sueño saludable, parte 2: las siestas | Fundamentos del sueño | todas | Sueño Saludable |  |  |
| `suenio-saludable-parte-3-suenio-consolidado` | Sueño saludable, parte 3: sueño consolidado | Fundamentos del sueño | todas | Sueño Saludable |  |  |
| `suenio-saludable-parte-4-horarios-y-el-momento-perfecto` | Sueño saludable, parte 4: horarios y el momento perfecto | Fundamentos del sueño | todas | Sueño Saludable |  |  |
| `el-suenio-saludable-parte-5-regularidad-del-suenio` | Sueño saludable, parte 5: regularidad del sueño | Fundamentos del sueño | todas | Sueño Saludable |  |  |
| `el-suenio-chatarra-vs-el-suenio-saludable` | El sueño chatarra vs el sueño saludable | Fundamentos del sueño | todas | Sueño Saludable |  |  |
| `cortisol-y-estres-los-malos-de-la-pelicula` | Cortisol y estrés: los "malos" de la película | Fundamentos del sueño | todas |  |  |  |
| `la-importancia-del-sueno-de-nuestros-bebes` | La importancia del sueño de nuestros bebés | Fundamentos del sueño | todas |  |  |  |
| `como-descifrar-exactamente-en-que-momento-acostar-a-tu-angelito-un-caso-de-estudio` | ¿Cómo descifrar en qué momento acostar a tu Angelito? Un caso de estudio | Horarios y rutinas | todas |  | sleep-learning, ventanas-de-vigilia | sí |
| `ventanas-de-sueno-de-0-3-anos-y-como-saber-usarlas` | Ventanas de sueño de 0 a 3 años y cómo usarlas | Horarios y rutinas | todas |  | sleep-learning, ventanas-de-vigilia | sí |
| `ventanas-de-sueno-para-bebes-hasta-14-meses-o-en-2-siestas` | Ventanas de vigilia para bebés hasta 14 meses (o en 2 siestas) | Horarios y rutinas | 0-4-meses, 4-12-meses, 12-24-meses |  | ventanas-de-vigilia | sí |
| `cansa-a-tu-bebe-para-que-duerma-mejor-error` | "Cansa a tu bebé para que duerma mejor": ¡error! | Horarios y rutinas | todas |  |  | sí |
| `tips-para-sobrevivir-la-hora-de-dormir-de-tu-bebe-grande-y-hasta-pasarla-bien` | Tips para sobrevivir la hora de dormir de tu "bebé grande" | Horarios y rutinas | 12-24-meses, 2-4-anos |  | rutinas |  |
| `la-magia-de-las-rutinas-para-dormir` | 3. La magia de las rutinas para dormir | Horarios y rutinas | todas | Rompecabezas | asociaciones-de-sueno, rutinas |  |
| `despertar-o-no-despertar-a-tu-angelito-esa-es-la-cuestion` | Despertar o no despertar a tu Angelito | Horarios y rutinas | todas |  |  |  |
| `5-senales-de-que-tu-angelito-esta-en-transicion-de-siestas` | 5 señales de que tu Angelito está en transición de siestas | Siestas | 4-12-meses |  |  | sí |
| `transicion-de-3-2-siestas` | Transición de 3 a 2 siestas | Siestas | 4-12-meses |  |  | sí |
| `siestas-lo-mas-dificil-de-ensenar-a-tu-bebe` | Siestas: lo más difícil de enseñar a tu bebé | Siestas | todas |  | sleep-learning |  |
| `buenas-siestas-fuera-de-casa-como` | Buenas siestas fuera de casa: ¿cómo? | Siestas | todas |  |  |  |
| `misterio-de-las-siestas-cortas-resuelto-2` | Misterio de las siestas cortas: resuelto | Siestas | todas |  |  |  |
| `tu-angelito-entra-al-nido-y-no-sabes-como-hacer-con-sus-siestas` | Tu Angelito entra al nido y no sabes qué hacer con sus siestas | Siestas | 4-12-meses, 12-24-meses |  |  |  |
| `transicion-de-2-a-1-sola-siesta` | Transición de 2 a 1 sola siesta | Siestas | 12-24-meses |  |  |  |
| `como-saber-si-tu-angelito-esta-listo-para-dejar-una-de-sus-siestas-parte-1` | ¿Cómo saber si tu Angelito está listo para dejar una siesta? Parte 1 | Siestas | todas |  |  |  |
| `todo-siestas-donde-como-cuando-y-cuanto` | Todo siestas: dónde, cómo, cuándo y cuánto | Siestas | todas |  |  |  |
| `la-siesta-tu-mejor-amiga` | La siesta: tu mejor amiga | Siestas | todas |  |  |  |
| `despertares-nocturnos-prolongados-7-problemas-y-soluciones` | Despertares nocturnos prolongados: 7 problemas y soluciones | Noches: despertares, madrugadas y tomas | todas |  | despertares, regresiones | sí |
| `toddlers-amaneciendo-al-alba-una-posible-solucion-2` | Toddlers amaneciendo al alba: una posible solución | Noches: despertares, madrugadas y tomas | 12-24-meses, 2-4-anos |  | madrugadas | sí |
| `5-problemas-y-soluciones-para-los-despertares-de-madrugada-de-tu-angelito` | 5 problemas (y soluciones) para los despertares de madrugada | Noches: despertares, madrugadas y tomas | todas |  | madrugadas |  |
| `terrores-nocturnos-que-son` | Terrores nocturnos: ¿qué son? | Noches: despertares, madrugadas y tomas | 12-24-meses, 2-4-anos |  |  |  |
| `por-que-mi-angelito-se-levanta-de-madrugada` | ¿Por qué mi Angelito se levanta de madrugada? | Noches: despertares, madrugadas y tomas | todas |  | madrugadas |  |
| `como-eliminar-tomas-nocturnas` | ¿Cómo eliminar tomas nocturnas? | Noches: despertares, madrugadas y tomas | 4-12-meses, 12-24-meses |  | tomas-nocturnas |  |
| `baby-sleep-tip-3-como-mantener-algunas-tomas-nocturnas-cuando-intentas-romper-la-asociacion-lechesueno` | Baby Sleep Tip #3: cómo mantener algunas tomas nocturnas al romper la asociación leche/sueño | Noches: despertares, madrugadas y tomas | 4-12-meses, 12-24-meses | Baby Sleep Tips | asociaciones-de-sueno, tomas-nocturnas |  |
| `baby-sleep-tip-2-para-eliminar-las-tomas-nocturnas-sin-confusion` | Baby Sleep Tip #2: para eliminar las tomas nocturnas sin confusión | Noches: despertares, madrugadas y tomas | 4-12-meses, 12-24-meses | Baby Sleep Tips | asociaciones-de-sueno, tomas-nocturnas |  |
| `baby-sleep-tip-1-leche-y-sueno` | Baby Sleep Tip #1: leche y sueño | Noches: despertares, madrugadas y tomas | 4-12-meses | Baby Sleep Tips | asociaciones-de-sueno, tomas-nocturnas, sleep-learning |  |
| `a-quien-madruga-dios-le-ayuda-okey-pero-nunca-tanto-tips-para-que-nuestros-angelitozzz-se-levanten-a-una-hora-decente` | A quien madruga Dios le ayuda… pero nunca tanto: tips para que se levanten a una hora decente | Noches: despertares, madrugadas y tomas | todas |  | despertares, madrugadas |  |
| `aprendizaje-de-sueno-y-las-lagrimas` | Aprendizaje de sueño y las lágrimas | Enseñar a dormir | todas | Llanto | sleep-learning | sí |
| `lista-para-empezar-el-sleep-learning` | ¿Lista para empezar el sleep learning? | Enseñar a dormir | 4-12-meses, 12-24-meses |  | sleep-learning |  |
| `deja-que-tu-bebe-te-sorprenda` | Deja que tu bebé te sorprenda | **no se migra** | — |  |  |  |
| `una-herramienta-poderosa-el-objeto-de-transicion-o-apego` | Una herramienta poderosa: el objeto de transición o apego | Enseñar a dormir | 4-12-meses, 12-24-meses |  | sleep-learning |  |
| `el-refuerzo-intermitente-o-la-metafora-del-tragamonedas` | El refuerzo intermitente o la metáfora del tragamonedas | Enseñar a dormir | todas |  | sleep-learning |  |
| `la-metafora-de-la-almohada-por-que-tu-angelito-si-puede-dormir-sin-ayuda` | La metáfora de la almohada: por qué tu Angelito sí puede dormir sin ayuda | Enseñar a dormir | todas |  | asociaciones-de-sueno, sleep-learning |  |
| `puedo-enseniar-a-dormir-a-mi-angelito-si-se-puede` | ¿Puedo enseñar a dormir a mi Angelito? ¡Sí se puede! | Enseñar a dormir | todas |  | sleep-learning |  |
| `desmitificando-el-llanto-por-que-el-entrenamiento-de-sueno-no-danara-a-tu-engreida` | Desmitificando el llanto: por qué el entrenamiento de sueño no dañará a tu engreída | Enseñar a dormir | todas | Llanto |  |  |
| `las-lagrimas-sobre-la-balanza-el-regalo-del-descanso` | Las lágrimas sobre la balanza: el regalo del descanso | Enseñar a dormir | todas | Llanto |  |  |
| `por-que-tu-bebe-no-duerme-corrido-las-asociaciones-de-sueno` | Por qué tu bebé no duerme corrido: las asociaciones de sueño | Enseñar a dormir | todas |  | asociaciones-de-sueno, sleep-learning |  |
| `sientes-que-en-vez-de-avanzar-retrocedes` | ¿Sientes que en vez de avanzar… retrocedes? | Enseñar a dormir | todas |  | sleep-learning | sí |
| `los-dientes-y-el-sueno-de-tu-angelito` | Los dientes y el sueño de tu Angelito | Crisis y regresiones | 4-12-meses, 12-24-meses |  |  | sí |
| `cuando-bebe-aprende-a-darse-vuelta` | Cuando bebé aprende a darse vuelta | Crisis y regresiones | 0-4-meses, 4-12-meses |  | regresiones | sí |
| `la-crisis-de-los-12-meses` | La crisis de los 12 meses | Crisis y regresiones | 12-24-meses |  | regresiones | sí |
| `la-crisis-de-los-18-meses-que-es-y-como-la-manejo` | La crisis de los 18 meses: qué es y cómo la manejo | Crisis y regresiones | 12-24-meses |  | regresiones, sleep-learning | sí |
| `tips-practicos-para-pasar-la-crisis-de-los-8-meses` | Tips prácticos para pasar la crisis de los 8 meses | Crisis y regresiones | 4-12-meses |  | regresiones | sí |
| `cuando-aprenden-nuevas-habilidades-y-el-sueno-se-ve-afectado` | Cuando aprenden nuevas habilidades y el sueño se ve afectado | Crisis y regresiones | 4-12-meses, 12-24-meses |  | regresiones | sí |
| `crisis-de-separacion-a-los-8-meses-mas-o-menos` | Crisis de separación a los 8 meses (más o menos) | Crisis y regresiones | 4-12-meses |  | regresiones, sleep-learning |  |
| `la-crisis-o-regresion-de-los-4-meses-que-es` | La crisis o regresión de los 4 meses: ¿qué es? | Crisis y regresiones | 0-4-meses |  | regresiones |  |
| `y-cuando-se-enferma-mi-angelito-que-hago` | Y cuando se enferma mi Angelito, ¿qué hago? | Crisis y regresiones | todas |  |  |  |
| `la-hora-loca-de-los-recien-nacidos` | La "hora loca" de los recién nacidos | Recién nacidos (0–4 meses) | 0-4-meses |  |  |  |
| `el-dream-feed-o-la-ultima-leche` | El "dream feed" o "la última leche" | Recién nacidos (0–4 meses) | 0-4-meses, 4-12-meses |  | tomas-nocturnas |  |
| `tip-para-bebes-de-2-meses-en-adelante-acuestalo-entre-6-y-8pm` | Tip para bebés de 2 meses en adelante: acuéstalo entre 6 y 8 pm | Recién nacidos (0–4 meses) | 0-4-meses |  |  |  |
| `cuatro-herramientas-para-calmar-a-tu-bebe-recien-nacido` | Cuatro herramientas para calmar a tu bebé recién nacido | Recién nacidos (0–4 meses) | 0-4-meses |  |  |  |
| `medicando-la-normalidad-los-colicos-de-los-recien-nacidos` | Medicando la normalidad: los "cólicos" de los recién nacidos | Recién nacidos (0–4 meses) | 0-4-meses |  |  |  |
| `las-siestas-entre-los-0-y-4-meses-dos-tips-indispensables-para-preparar-el-camino-al-sueno-saludable` | Las siestas entre los 0 y 4 meses: tips indispensables | Recién nacidos (0–4 meses) | 0-4-meses |  |  |  |
| `colecho-seguro` | ¿Colecho seguro? | Sueño seguro | 0-4-meses, 4-12-meses |  |  |  |
| `hay-bebes-con-mayor-riesgo-de-muerte-subita` | ¿Hay bebés con mayor riesgo de muerte súbita? | Sueño seguro | 0-4-meses, 4-12-meses |  |  |  |
| `tu-angelito-no-se-va-a-ahogar-con-su-propio-vomito-por-dormir-boca-arriba` | Tu Angelito no se va a ahogar con su propio vómito por dormir boca arriba | Sueño seguro | 0-4-meses, 4-12-meses |  |  |  |
| `por-que-no-debes-echar-a-tu-angelito-a-dormir-boca-abajo-aunque-parezca-que-solo-asi-duerme` | Por qué no debes echar a tu Angelito a dormir boca abajo | Sueño seguro | 0-4-meses, 4-12-meses |  |  |  |
| `sindrome-de-muerte-subita-del-lactante-smsl-parte-1` | Cómo crear un ambiente de sueño 100% seguro | Sueño seguro | 0-4-meses, 4-12-meses |  |  |  |
| `el-suenio-seguro-introduccion` | El sueño seguro: introducción | Sueño seguro | 0-4-meses, 4-12-meses |  |  |  |
| `sueno-seguro` | El sueño seguro | Sueño seguro | 0-4-meses, 4-12-meses |  |  |  |
| `como-tener-una-vida-y-cumplir-con-el-sueno-de-tu-angelito` | Cómo tener vida y cumplir con el sueño de tu Angelito | Mamá y bienestar | todas |  | rutinas | sí |
| `que-no-cunda-el-panico-no-somos-robots-somos-humanos` | Que no cunda el pánico: no somos robots, somos humanos | Mamá y bienestar | todas |  |  | sí |
| `dormir-bien-tu-arma-contra-la-depresion-post-parto` | Dormir bien: tu arma contra la depresión post parto | Mamá y bienestar | todas | Post Parto |  |  |
| `depresion-post-parto-la-luz-al-final-del-tunel-parte-2` | Depresión post parto: la luz al final del túnel, parte 2 | Mamá y bienestar | todas | Post Parto |  |  |
| `depresion-post-parto-mi-historia-parte-1` | Depresión post parto: mi historia, parte 1 | Mamá y bienestar | todas | Post Parto |  |  |
| `feliz-dia-mama` | ¡Feliz día mamá! | Mamá y bienestar | todas |  |  |  |
| `obsesionada-por-el-sueno-de-mis-hijos-la-historia-de-barbara` | Obsesionada por el sueño de mis hijos: la historia de Bárbara | Mamá y bienestar | todas |  |  |  |
| `en-caso-de-emergencia` | En caso de emergencia… | Mamá y bienestar | todas |  |  |  |
| `lista-para-pasar-a-tu-angelito-a-su-propia-habitacion-6-tips-para-ayudarte` | ¿Lista para pasar a tu Angelito a su propia habitación? 6 tips | Vida real | 4-12-meses, 12-24-meses |  | sleep-learning | sí |
| `lista-para-la-llegada-del-segundo-angelito-parte-1` | ¿Lista para la llegada del segundo Angelito? Parte 1 | Vida real | todas |  | sleep-learning |  |
| `como-sobrevivir-las-fiestas-y-no-morir-en-el-intento` | Cómo sobrevivir las fiestas y no morir en el intento | Vida real | todas |  | viajes |  |
| `vacaciones-con-tus-angelitozzz-ayuda-para-madres-desesperadas` | Vacaciones con tus Angelitozzz: ayuda para madres desesperadas | Vida real | todas |  | viajes |  |
| `cuna-o-cama` | ¿Cuna o cama? | Vida real | 12-24-meses, 2-4-anos |  |  |  |
| `bienvenidos-a-angelitozzz` | Bienvenidos a Angelitozzz! | **no se migra** | — |  |  |  |

## Dudas del PDF (revisadas en producción el 2026-12-02)

- **No se migran 3:** `bienvenidos-a-angelitozzz`, `deja-que-tu-bebe-te-sorprenda`, `primera-pieza-las-asociaciones-de-sueno`. Sus URLs redirigen (fase F): la primera a Conoce a Bárbara, la segunda a la categoría Enseñar a dormir y la tercera a "Por qué tu bebé no duerme corrido: las asociaciones de sueño" (mismo tema).
- **URLs con `-2`:** no hay copia publicada; la URL sin `-2` ya redirige a la `-2` en producción. Se migra la `-2` tal cual.
- **`sindrome-de-muerte-subita-del-lactante-smsl-parte-1`:** es "Cómo crear un ambiente de sueño 100% seguro" (título cambiado). Se mantiene la URL.
- **Partes 2 que faltan** ("Segundo Angelito", "Dejar una siesta"): dan 404 en producción, no están publicadas. Pendiente: mirar en el admin de producción si hay borradores antes de pisar la base. Si no existen, se quita "Parte 1" del título.
- **Numeración del Rompecabezas:** al no migrar "1. Las asociaciones", quedan "2. Horarios", "3. Ambiente" y "3. La magia de las rutinas". Pendiente decidir: renumerar 1-2-3 o quitar los números (solo el título).
- **Artículos sin etiquetas en producción** (no reciben etiqueta de tema automática): `melatonina-si-o-no`, `cortisol-y-estres-los-malos-de-la-pelicula`, `la-importancia-del-sueno-de-nuestros-bebes`, `desmitificando-el-llanto-por-que-el-entrenamiento-de-sueno-no-danara-a-tu-engreida`, `sueno-seguro`, `feliz-dia-mama`, `obsesionada-por-el-sueno-de-mis-hijos-la-historia-de-barbara`, `en-caso-de-emergencia`.
