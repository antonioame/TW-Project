// + Logica di scorrimento dello slideshow
const focusImg = document.querySelector('.slideshow-focus img');
const focusVideo = document.querySelector('.slideshow-focus video');

const track = document.querySelector('.slideshow-track');
const cards = document.querySelectorAll('.slideshow-card');
const prevBtn = document.querySelector('.prev');
const nextBtn = document.querySelector('.next');

// Quando viene caricata la pagina, la prima carta da sinistra deve 
// essere selezionata
let currIndex = 0;

// Alla volta devono essere visibili 5 carte
// all'inizio saranno visibili le carte dall'indice 0 a 4
const visibleCards = 5;

// Indici della prima e dell'ultima carta visibile 
let leftTrackLimit = 0;
let rightTrackLimit = visibleCards - 1;

// Chiamare all'inizio la funzione permette di visualizzare
// come selezionata la prima carta senza dover interagire con
// i bottoni next e prev
updateFocusedCard();


function updateVisibleCards() {

  // Larghezza di una carta compreso il gap tra le carte
  const gap = parseInt(getComputedStyle(track).gap) || 0;   // Lo zero è perchè getComputedStyle(track).gap potrebbe
                                                            // restituire valori non numerici (NaN). In quel caso,
                                                            // gap = 0 grazie a "|| 0"
  const cardWidth = cards[0].offsetWidth + gap;
  
  // Scorre a destra
  if(currIndex > rightTrackLimit) {
    const difference = currIndex - rightTrackLimit;
    rightTrackLimit += difference;
    leftTrackLimit += difference;
  }

  // Scorre a sinistra
  if(currIndex < leftTrackLimit) {
    const difference = leftTrackLimit - currIndex;
    leftTrackLimit -= difference;
    rightTrackLimit -= difference; 
  }

  // Calcolato con leftTrackLimit per permettere di evitare di "muovere
  // carte" mentre si selezionano carte ancora visibili scorrendo verso
  // sinistra
  track.style.transform = `translateX(-${leftTrackLimit * cardWidth}px)`;
}

function updateFocusedCard() {
  // Rimuovi tutti gli elementi definiti come focused
  document.querySelectorAll('.slideshow-card.card-focused')
          .forEach(elem => elem.classList.remove('card-focused'));

  // Viene utilizzato il carattere backtick " ` " in quanto
  // questo carattere permette di espandere le variabili presenti
  // nelle stringhe  
  const currElem = document.querySelector(`.slideshow-card[data-card-index="${currIndex}"]`);
  
  // Se l'elemento corrente non è nullo, allora aggiungi la classe che lo
  // evidenzia
  if(!currElem) return;

  currElem.classList.add('card-focused');

  if(currElem.classList.contains('video')) {
    focusImg.classList.add('focus-hidden');
    focusVideo.classList.remove('focus-hidden');

    const sourceElem = currElem.querySelector('source');
    if(sourceElem) {
      focusVideo.querySelector('source').src = sourceElem.src;
      focusVideo.load();
      focusVideo.play();
    }
  } else {
    focusImg.classList.remove('focus-hidden');
    focusVideo.classList.add('focus-hidden');
    focusVideo.pause();

    const imgElm = currElem.querySelector('img');
    if(imgElm)
      focusImg.src = imgElm.src;
  }
}

prevBtn.addEventListener('click', () => {
  if(currIndex-1 >= 0) {
    currIndex--; 
    updateFocusedCard();
    updateVisibleCards();
  } 
});

nextBtn.addEventListener('click', () => {
  if(currIndex+1 < cards.length) {
    currIndex++;
    updateFocusedCard();
    updateVisibleCards();
  }
});

// Bisogna poter selezionare l'immagine dallo slideshow track anche
// cliccandoci sopra
cards.forEach(card => {
  card.addEventListener('click', () => {
    // Ottieni il valore dell'attributo data-card-index ("data" da 
    // dataset e "card-index" in cardIndex) e converti tale stringa
    // in intero in base 10.  
    currIndex = parseInt(card.dataset.cardIndex, 10);
    updateFocusedCard();

    // UpdateVisibleCards non necessario in quanto possiamo selezionare
    // solo tra le 5 carte che mostriamo al momento
  });
});