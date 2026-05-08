document.addEventListener('DOMContentLoaded', () => {
    const carousels = document.querySelectorAll('.carousel-wrapper');

    carousels.forEach(carousel => {
        const track = carousel.querySelector('.carousel-track');
        const cards = carousel.querySelectorAll('.event-card'); // Cambiado a .event-card
        const prevButton = carousel.querySelector('.carousel-button.prev');
        const nextButton = carousel.querySelector('.carousel-button.next');
        const container = carousel.querySelector('.carousel-container');

        if (!cards.length) return;

        let currentIndex = 0;
        const cardStyle = window.getComputedStyle(cards[0]);
        const cardWidth = cards[0].offsetWidth + 
                         parseInt(cardStyle.marginLeft) + 
                         parseInt(cardStyle.marginRight);

        const updateCarousel = () => {
            track.style.transform = `translateX(-${currentIndex * cardWidth}px)`;
            prevButton.disabled = currentIndex === 0;
            
            const visibleCards = Math.floor(container.offsetWidth / cardWidth);
            nextButton.disabled = currentIndex >= cards.length - visibleCards;
        };

        prevButton.addEventListener('click', () => {
            if (currentIndex > 0) {
                currentIndex--;
                updateCarousel();
            }
        });

        nextButton.addEventListener('click', () => {
            const visibleCards = Math.floor(container.offsetWidth / cardWidth);
            if (currentIndex < cards.length - visibleCards) {
                currentIndex++;
                updateCarousel();
            }
        });

        // Inicializar y manejar redimensionamiento
        updateCarousel();
        window.addEventListener('resize', updateCarousel);
    });
});

document.addEventListener('DOMContentLoaded', function() {
  const carousel = document.querySelector('.carousel');
  const prevBtn = document.querySelector('.prev');
  const nextBtn = document.querySelector('.next');
  const cursorIndicator = document.querySelector('.cursor-limit-indicator');
  
  let isAtStart = false;
  
  // Inicialización
  checkScrollPosition();
  
  // Mover el indicador con el cursor
  document.addEventListener('mousemove', (e) => {
    cursorIndicator.style.left = `${e.clientX}px`;
    cursorIndicator.style.top = `${e.clientY}px`;
    
    // Solo mostrar sobre el botón prev cuando está deshabilitado
    if (isAtStart && e.target === prevBtn) {
      cursorIndicator.style.opacity = '1';
    } else {
      cursorIndicator.style.opacity = '0';
    }
  });
  
  // Eventos de los botones
  prevBtn.addEventListener('click', function() {
    if (!isAtStart) {
      carousel.scrollBy({ left: -200, behavior: 'smooth' });
      setTimeout(checkScrollPosition, 300);
    }
  });
  
  nextBtn.addEventListener('click', function() {
    carousel.scrollBy({ left: 200, behavior: 'smooth' });
    setTimeout(checkScrollPosition, 300);
  });
  
  // Verificar posición del scroll
  function checkScrollPosition() {
    const atStart = carousel.scrollLeft === 0;
    const atEnd = carousel.scrollLeft + carousel.clientWidth >= carousel.scrollWidth - 1;
    
    prevBtn.disabled = atStart;
    nextBtn.disabled = atEnd;
    isAtStart = atStart;
    
    // Cambiar clase para estilos CSS
    prevBtn.classList.toggle('disabled', atStart);
    nextBtn.classList.toggle('disabled', atEnd);
  }
  
  // Verificar al redimensionar
  window.addEventListener('resize', checkScrollPosition);
});