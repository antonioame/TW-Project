const track = document.querySelector(".slideshow-track");
const cards = Array.from(track.children);
const prevBtn = document.querySelector(".slideshow-btn.prev");
const nextBtn = document.querySelector(".slideshow-btn.next");

let currentIndex = 0;
const visibleCards = 5;
const gapPx = 5; // stessa cosa che nel file css
const cardWidth =  (track.parentElement.offsetWidth - (gapPx * (visibleCards - 1))) / visibleCards; // larghezza + margin

// Funzione per aggiornare la posizione della track
function updateCarousel() {
  track.style.transform = `translateX(-${currentIndex * cardWidth}px)`;
}

// Pulsante avanti
nextBtn.addEventListener("click", () => {
  if (currentIndex < cards.length - visibleCards) {
    currentIndex++;
    updateCarousel();
  }
});

// Pulsante indietro
prevBtn.addEventListener("click", () => {
  if (currentIndex > 0) {
    currentIndex--;
    updateCarousel();
  }
});