<?php
defined('ABSPATH') || exit;

/*
 * Preloader de marca, estilo "ondas": la luna del logo con ondas que se
 * expanden y, al final, la página se abre en un círculo desde la luna.
 *
 * Pensado para no penalizar PageSpeed:
 * - CSS y JS críticos inline en el <head>: no esperan al bundle de Vite.
 * - Sin JS no aparece: solo se muestra si el script pone la clase en <html>.
 * - El contenido se pinta normal debajo (el LCP no cambia). El velo empieza a
 *   abrirse a los 1.6 s (o al DOMContentLoaded si tarda más, con tope de 1.8 s)
 *   y la apertura dura 0.6 s: nunca más de 2.4 s en total.
 * - Una vez por sesión (sessionStorage).
 */

function angelitozzz_preloader_activo(): bool
{
    $activo = !is_admin()
        && !is_customize_preview()
        && !is_feed()
        && !is_embed()
        && !wp_is_json_request();

    return (bool) apply_filters('angelitozzz_preloader_activo', $activo);
}

function angelitozzz_preloader_head(): void
{
    if (!angelitozzz_preloader_activo()) {
        return;
    }

    $css = <<<'CSS'
.angelitozzz-preloader{display:none}
.angelitozzz-cargando .angelitozzz-preloader{position:fixed;inset:0;z-index:9999;display:flex;align-items:center;justify-content:center;overflow:hidden;background:var(--color-fondo,#f8f6f1)}
.angelitozzz-saliendo .angelitozzz-preloader{transition:clip-path .6s cubic-bezier(.65,0,.35,1);pointer-events:none}
.angelitozzz-preloader__contenido{display:flex;flex-direction:column;align-items:center;gap:clamp(1rem,4vw,1.75rem);transition:opacity .35s ease,transform .35s ease}
.angelitozzz-saliendo .angelitozzz-preloader__contenido{opacity:0;transform:scale(.96)}
.angelitozzz-preloader__isotipo{position:relative;display:block;width:clamp(64px,16vw,96px);aspect-ratio:1}
.angelitozzz-preloader__luna{position:relative;z-index:1;display:block;width:100%;height:auto;transform-origin:50% 60%;animation:angelitozzz-mecer 2.4s ease-in-out infinite}
.angelitozzz-preloader__onda{position:absolute;inset:0;border-radius:50%;opacity:0;transform:scale(.6);animation:angelitozzz-onda 2s cubic-bezier(.2,.6,.3,1) infinite}
.angelitozzz-preloader__onda--1{border:1.5px solid var(--color-etiqueta,#9cb0b0)}
.angelitozzz-preloader__onda--2{background:var(--color-fondo-rosa,#f1dbd5);animation-delay:.5s}
.angelitozzz-preloader__onda--3{border:1.5px solid var(--color-acento,#a8566a);animation-delay:1s}
.angelitozzz-preloader__marca{position:relative;z-index:1;display:flex;flex-direction:column;align-items:flex-end;font-family:"Barlow Condensed","Arial Narrow",sans-serif;line-height:1;color:var(--color-marca,#234549);opacity:0;animation:angelitozzz-aparecer .5s ease .2s forwards}
.angelitozzz-preloader__palabra{font-size:clamp(2rem,9vw,3rem);font-weight:400;letter-spacing:.01em}
.angelitozzz-preloader__z{display:inline-block;animation:angelitozzz-respirar 1.8s ease-in-out infinite}
.angelitozzz-preloader__z--1{color:var(--color-marca-suave,#56706f)}
.angelitozzz-preloader__z--2{color:#7a9190;animation-delay:.2s}
.angelitozzz-preloader__z--3{color:var(--color-etiqueta,#9cb0b0);animation-delay:.4s}
.angelitozzz-preloader__lema{margin-top:.4em;font-size:clamp(.625rem,2.4vw,.8125rem);letter-spacing:.18em;text-transform:uppercase;color:var(--color-etiqueta,#9cb0b0)}
@keyframes angelitozzz-mecer{0%,100%{transform:rotate(-5deg)}50%{transform:rotate(5deg)}}
@keyframes angelitozzz-onda{0%{opacity:0;transform:scale(.6)}15%{opacity:.6}100%{opacity:0;transform:scale(2.6)}}
@keyframes angelitozzz-aparecer{to{opacity:1}}
@keyframes angelitozzz-respirar{0%,100%{opacity:1;transform:none}50%{opacity:.25;transform:translateY(-.12em)}}
@media (prefers-reduced-motion:reduce){.angelitozzz-preloader__luna,.angelitozzz-preloader__marca,.angelitozzz-preloader__z{animation:none;opacity:1}.angelitozzz-preloader__onda{display:none}}
CSS;

    // Velo que se abre en círculo desde la luna: clip-path con un hueco (evenodd) que crece.
    $js = <<<'JS'
(function(){var d=document.documentElement,k='angelitozzz-preloader';try{if(sessionStorage.getItem(k))return;sessionStorage.setItem(k,'1')}catch(e){}
d.classList.add('angelitozzz-cargando');var t0=Date.now(),hecho=false;
function q(){return document.querySelector('.angelitozzz-preloader')}
function fin(){d.classList.remove('angelitozzz-cargando','angelitozzz-saliendo');var p=q();if(p&&p.parentNode)p.parentNode.removeChild(p)}
function salir(){if(hecho)return;hecho=true;var p=q(),l=p&&p.querySelector('.angelitozzz-preloader__luna');if(!l||matchMedia('(prefers-reduced-motion: reduce)').matches)return fin();
var W=Math.max(innerWidth,d.clientWidth),H=Math.max(innerHeight,d.clientHeight),c=l.getBoundingClientRect(),x=c.left+c.width/2,y=c.top+c.height/2,R=Math.hypot(Math.max(x,W-x),Math.max(y,H-y))*1.05+8;
function h(r){return 'path(evenodd,"M-9999 -9999H19999V19999H-9999ZM'+(x-r)+' '+y+'a'+r+' '+r+' 0 1 0 '+2*r+' 0a'+r+' '+r+' 0 1 0 '+(-2*r)+' 0Z")'}
p.style.clipPath=h(.01);p.getBoundingClientRect();d.classList.add('angelitozzz-saliendo');p.style.clipPath=h(R);
p.addEventListener('transitionend',function(e){if(e.target===p)fin()});setTimeout(fin,900)}
function listo(){setTimeout(salir,Math.max(0,1600-(Date.now()-t0)))}
if(document.readyState!=='loading')listo();else document.addEventListener('DOMContentLoaded',listo);
setTimeout(salir,1800);addEventListener('pageshow',function(e){if(e.persisted)fin()})})();
JS;

    echo '<style id="angelitozzz-preloader-css">' . $css . "</style>\n"; // phpcs:ignore WordPress.Security.EscapeOutput -- CSS fijo del tema.
    wp_print_inline_script_tag($js, ['id' => 'angelitozzz-preloader-js']);
}
add_action('wp_head', 'angelitozzz_preloader_head', 1);

function angelitozzz_preloader_body(): void
{
    if (!angelitozzz_preloader_activo()) {
        return;
    }

    get_template_part('template-parts/components/preloader');
}
add_action('wp_body_open', 'angelitozzz_preloader_body', 1);
