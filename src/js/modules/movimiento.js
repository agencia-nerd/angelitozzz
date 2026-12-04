// true si la persona pidió reducir el movimiento. Aparte de slider-base.js para no cargar Swiper solo por esto.
export const sinMovimiento = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;
