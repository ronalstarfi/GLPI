const navperfil = document.querySelector("#navperfil");
const abrirperfil = document.querySelector("#abrirperfil");
const estorbop = document.querySelector("#estorbop");

// Abrir menú perfil
abrirperfil.addEventListener("click", () => {
    navperfil.classList.add("visible");
});

// Cerrar menú perfil (puedes agregar un botón de cerrar dentro de #navperfil si lo necesitas)
navperfil.addEventListener("mouseleave", () => {
    navperfil.classList.remove("visible");
});

const cerrarperfil = document.querySelector("#cerrarperfil");
cerrarperfil.addEventListener("click", () => {
    navperfil.classList.remove("visible");
});

