const body = document.querySelector("body");


function openPanel(el){
  el.classList.add('show');
  el.setAttribute('aria-hidden','false');
  body.classList.add("block-scroll");
}
function closePanel(el){
  el.classList.remove('show');
  el.setAttribute('aria-hidden','true');
  body.classList.remove("block-scroll");
}


// Popup ventana emergente mapa
const map = document.getElementById("map");
const openMap = document.getElementById("open-map");
const closeMap = document.getElementById("close-map");

openMap.addEventListener("click", () => openPanel(map));
closeMap.addEventListener("click", () => closePanel(map));

/* Cerrar con fondo y ESC */
map.addEventListener('click', (e)=> { if(e.target.id === 'map') closePanel(map); });
window.addEventListener('keydown', (e)=> { if(e.key === 'Escape' && map.classList.contains('show')) closePanel(map); });



// Popup ventana emergente asistencia
const asis = document.getElementById("asis");
const openAsis = document.getElementById("open-asis");
const closeAsis = document.getElementById("close-asis");

openAsis.addEventListener("click", () => openPanel(asis));
closeAsis.addEventListener("click", () => closePanel(asis));

/* Cerrar con fondo y ESC */
asis.addEventListener('click', (e)=> { if(e.target.id === 'asis') closePanel(asis); });
window.addEventListener('keydown', (e)=> { if(e.key === 'Escape' && asis.classList.contains('show')) closePanel(asis); });




/* ===== COVER: abrir invitación al clic ===== */
(function(){
  const cover = document.getElementById('cover');
  const app   = document.getElementById('app');
  const btn   = document.getElementById('enterBtn');

  // Bloquea scroll mientras está el cover
  document.body.classList.add('block-scroll');

  function openApp(){
    // Fade out del cover
    cover.classList.add('hide');

    // Cuando termina la animación, ocultamos cover y mostramos app
    const finish = () => {
      cover.style.display = 'none';
      app.classList.add('show');
      document.body.classList.remove('block-scroll');
      cover.removeEventListener('animationend', finish);
    };

    // Si hay animación, esperamos; si no, mostramos de una
    if (matchMedia('(prefers-reduced-motion: no-preference)').matches) {
      cover.addEventListener('animationend', finish);
    } else {
      finish();
    }
  }

  // Click en botón o en el centro
  btn?.addEventListener('click', openApp);
  cover.addEventListener('click', (e)=>{
    // Solo si clic en el área central (evita cierres accidentales al borde)
    const box = e.currentTarget.querySelector('.cover-content')?.getBoundingClientRect();
    if (!box) return;
    const x = e.clientX, y = e.clientY;
    if (x > box.left && x < box.right && y > box.top && y < box.bottom) {
      openApp();
    }
  });

  // Tecla Enter/Espacio también abre
  window.addEventListener('keydown', (e)=>{
    if (e.key === 'Enter' || e.code === 'Space') openApp();
  });
})();
