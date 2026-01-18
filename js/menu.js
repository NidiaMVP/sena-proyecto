let lastScroll = 0;
const menu = document.getElementById("menu");

// Ajustar padding-top del body para que el menú no tape contenido
document.addEventListener("DOMContentLoaded", function() {
  const menuHeight = menu.offsetHeight;
  document.body.style.paddingTop = menuHeight + "px";
});

// Detectar scroll
window.addEventListener("scroll", function() {
  const currentScroll = window.pageYOffset;

  if (currentScroll > lastScroll) {
    // Bajando → ocultar menú
    menu.style.top = `-${menu.offsetHeight}px`;
  } else {
    // Subiendo → mostrar menú
    menu.style.top = "0";
  }

  lastScroll = currentScroll;
});
