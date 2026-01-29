// + Cambia l'immagine della piattaforma quando ci vado sopra con il cursore
// + Seleziona una singola piattaforma
// + Sblocca il pulsante di aggiunta al carrello se è selezionata almeno una 
// piattaforma
const platforms = document.querySelectorAll('.platform');
const cartButton = document.querySelector('.add-to-cart-btn');

// In questo modo, cioè rimpiazziando una parola, possiamo usufruire del fatto che le
// immagini in questione abbiano un nome standard definito come "piattaforma_logo_light/dark.png"
function setDark(img) {
  img.src = img.src.replace('_light', '_dark');
}

function setLight(img) {
  img.src = img.src.replace('_dark', '_light');
}

// Imposta a disabilitato di default il bottone
cartButton.disabled = true;

platforms.forEach(platform => {
  const img = platform.querySelector('img');

  platform.addEventListener('mouseenter', () => {
    platform.classList.add('hovered');
    setDark(img);

  });

  platform.addEventListener('mouseleave', () => {
    platform.classList.remove('hovered');
    setLight(img);

    // Se la classe è selezionata, il togliere il mouse dalla piattaforma 
    // non deve rimuovere la proprietà che caratterizza la piattaforma 
    // selezionata 
    if(platform.classList.contains('selected')) setDark(img); 
  });

  platform.addEventListener('click', () => {
    // Se la piattaforma è già selezionata, la dobbiamo deselezionare
    if(platform.classList.contains('selected')) {
      platform.classList.remove('selected');
      setLight(img);
      cartButton.disabled = true;   
      return;
    } 

    platforms.forEach(tmp => {
      tmp.classList.remove('selected');      
      tmp.classList.remove('hovered');
      setLight(tmp.querySelector('img'));
    });

    platform.classList.add('selected');
    setDark(img);
    cartButton.disabled = false;   
  });
});
