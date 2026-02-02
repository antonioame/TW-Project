/**
 * Mostra un messaggio di notifica stile Toast
 * @param {string} message - Il testo da visualizzare
 * @param {string} type - Tipo di messaggio: 'error' (default) o 'success'
 * @param {number} duration - Durata in millisecondi prima della scomparsa (default 4000ms)
 */
export function showToast(message, type = 'error', duration = 4000) {
    // 1. Recupera il contenitore dei toast; se non esiste, lo crea
    let container = document.getElementById('toast-container');
    if (!container) {
        container = document.createElement('div');
        container.id = 'toast-container';
        document.body.appendChild(container);
    }

    // 2. Crea l'elemento toast e applica la classe corretta in base al tipo
    const toast = document.createElement('div');
    toast.className = `toast ${type}`;
    toast.innerText = message;

    // 3. Aggiunge il toast al contenitore
    container.appendChild(toast);

    // 4. Funzione per rimuovere il toast con animazione
    const removeToast = () => {
        toast.classList.add('fade-out');

        // Rimuove l'elemento al termine dell'animazione
        toast.addEventListener('animationend', () => {
            toast.remove();

            // Se il contenitore è vuoto, lo rimuove dal DOM
            if (container.childNodes.length === 0) {
                container.remove();
            }
        }, { once: true });
    };

    // 5. Chiude automaticamente dopo il tempo impostato
    setTimeout(removeToast, duration);

    // 6. Opzionale: chiusura al click manuale
    toast.onclick = removeToast;
}