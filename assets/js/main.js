const nav = document.querySelector("#nav");
const abrir = document.querySelector("#abrir");
const cerrar = document.querySelector("#cerrar");
const estorbo = document.querySelector("#estorbo");
abrir.addEventListener("click", () => {
    nav.classList.add("visible");
    estorbo.classList.remove("nav");
})

cerrar.addEventListener("click", () => {
    nav.classList.remove("visible");
    estorbo.classList.add("nav");
})
const myCarouselElement = document.querySelector('#myCarousel')

const carousel = new bootstrap.Carousel(myCarouselElement, {
    interval: 60, cycle,
    touch: false
})

  