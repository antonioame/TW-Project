// + Controlla l'apertura e la chiusura del popup
const body = document.querySelector('body');
const baseLayer = document.querySelector('.base-layer'); 
const overlay = document.querySelector('.overlay');
const closeBtn = document.querySelector('#close-button');

function lockPage() {
    body.style.overflowY = 'hidden';     /* non puoi scrollare mentre il popup è sullo schermo */ 
    baseLayer.classList.add('blur');
}

function unlockPage() {
    body.style.overflowY = 'initial';
    baseLayer.classList.remove('blur');    
}

function showPopup() {
    const selectedPlatform = document.querySelector('.platform.selected img');
    const popupImg = document.querySelector('.popup-game-info img');

    lockPage();
    overlay.classList.remove('hidden');
    popupImg.src = selectedPlatform.src.replace('_dark', '_light');;
}

function closePopup() {
    overlay.classList.add('hidden');
    unlockPage();
}

// Aggiungi dalla parte client il path dell'immagine della piattaforma selezionata
const addToCartForm = document.getElementById('add-to-cart-form');
addToCartForm.addEventListener('submit', function() {
    const selectedPlatform = document.querySelector('.platform.selected img');
    
    if(selectedPlatform) {
        document.getElementsByName('selected-platform').value = selectedPlatform.src;
    }
});



