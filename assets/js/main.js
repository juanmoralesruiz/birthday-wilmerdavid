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
      startMusic();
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




/* === Confetti desde arriba (ya lo tienes definido) === */
function fireConfetti(duration=1200, count=70){
  const cont = document.createElement('div');
  cont.className = 'confetti-container';
  document.body.appendChild(cont);

  const colors = ['#FFD670', '#DDB762', '#2F91D9', '#D1EBFA', '#F7C948', '#EF6B6B'];
  const w = window.innerWidth;

  for (let i = 0; i < count; i++){
    const piece = document.createElement('div');
    piece.className = 'confetti';
    piece.style.left = (Math.random() * w) + 'px';
    piece.style.background = colors[i % colors.length];
    piece.style.width  = (8 + Math.random()*6) + 'px';
    piece.style.height = (10 + Math.random()*8) + 'px';
    const dur = 800 + Math.random()*1200;
    const delay = Math.random()*200;
    piece.style.animationDuration = dur + 'ms';
    piece.style.animationDelay = delay + 'ms';
    cont.appendChild(piece);
  }

  setTimeout(()=> cont.remove(), duration + 1500);
}

/* === Envío del formulario SIN bucle === */
const asisForm = document.querySelector('#asis form');
if (asisForm){
  let fired = false; // evita re-entradas

  asisForm.addEventListener('submit', (e)=>{
    // Si ya disparamos, dejamos que el submit nativo continúe.
    if (fired) return;

    // Valida primero (deja que el browser muestre mensajes si falta algo)
    if (!asisForm.checkValidity()) {
      // Permite que el navegador maneje el mensaje nativo
      return;
    }

    // Intercepta solo la primera vez para mostrar confetti
    e.preventDefault();

    // Si deshabilitas el botón, agrega un hidden 'action' para el PHP
    let hidden = asisForm.querySelector('input[type="hidden"][name="action"]');
    if(!hidden){
      hidden = document.createElement('input');
      hidden.type = 'hidden';
      hidden.name = 'action';
      hidden.value = 'enviar';
      asisForm.appendChild(hidden);
    }

    const submitBtn = asisForm.querySelector('button[type="submit"]');
    if (submitBtn) submitBtn.disabled = true;

    fired = true;          // marca para no volver a interceptar
    fireConfetti();        // 🎉 animación
    setTimeout(()=>{
      // Enviar de verdad SIN disparar de nuevo el evento submit (no hay bucle)
      asisForm.submit();   // nativo; no re-dispara el listener
    }, 1200);
  }, { capture: true });    // opcional: en captura, por si hay otros listeners
}



/* === Música: play al entrar y botón para pausar/reanudar === */
const musicBtn = document.getElementById('musicToggle');
const bgMusic  = document.getElementById('bgMusic');

function updateMusicUI(paused){
  if (!musicBtn) return;
  if (paused) {
    musicBtn.classList.add('paused');
    musicBtn.setAttribute('aria-pressed','false');
    musicBtn.setAttribute('aria-label','Reproducir música');
  } else {
    musicBtn.classList.remove('paused');
    musicBtn.setAttribute('aria-pressed','true');
    musicBtn.setAttribute('aria-label','Pausar música');
  }
  musicBtn.hidden = false; // aseguramos que se vea el botón
}

function startMusic(){
  if (!bgMusic) return;
  bgMusic.volume = 0.6; // ajusta a gusto
  // Intentar reproducir tras la interacción del usuario
  bgMusic.play()
    .then(()=> updateMusicUI(false))
    .catch(()=> {
      // Algunos navegadores piden otra interacción: mostramos el botón en "pausa"
      updateMusicUI(true);
    });
}

if (musicBtn && bgMusic) {
  // toggle manual
  musicBtn.addEventListener('click', ()=>{
    if (bgMusic.paused) {
      bgMusic.play().then(()=> updateMusicUI(false));
    } else {
      bgMusic.pause();
      updateMusicUI(true);
    }
  });
}
