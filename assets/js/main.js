const body = document.querySelector("body");

// Popup ventana emergente mapa
const map = document.getElementById("map");
const openMap = document.getElementById("open-map");
const closeMap = document.getElementById("close-map");

openMap.addEventListener("click", () => {
    map.style.display = 'flex';
    body.classList.add("block-scroll");
});
closeMap.addEventListener("click", () => {
    map.style.display = 'none';
    body.classList.remove("block-scroll");
});


// Popup ventana emergente asistencia
const asis = document.getElementById("asis");
const openAsis = document.getElementById("open-asis");
const closeAsis = document.getElementById("close-asis");

openAsis.addEventListener("click", () => {
    asis.style.display = 'flex';
    body.classList.add("block-scroll");
});
closeAsis.addEventListener("click", () => {
    asis.style.display = 'none';
    body.classList.remove("block-scroll");
});