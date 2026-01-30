/**
 * Mostra un messaggio di notifica stile Toast
 * @param {string} message - Il testo da visualizzare
 * @param {string} type - 'error' (default) o 'success'
 * @param {number} duration - Durata in millisecondi prima della scomparsa
 */
export function showToast(message, type = 'error', duration = 4000) {
    // 1. Cerca il contenitore, se non esiste lo crea
    let container = document.getElementById('toast-container');
    if (!container) {
        container = document.createElement('div');
        container.id = 'toast-container';
        document.body.appendChild(container);
    }

    // 2. Crea l'elemento del toast
    const toast = document.createElement('div');
    toast.className = `toast ${type}`;
    toast.innerText = message;

    // 3. Aggiunge il toast al contenitore
    container.appendChild(toast);

    // 4. Gestione della chiusura automatica
    const removeToast = () => {
        toast.classList.add('fade-out');
        // Aspetta la fine dell'animazione CSS prima di rimuovere l'elemento
        toast.addEventListener('animationend', () => {
            toast.remove();
            // Se il contenitore è vuoto, possiamo rimuovere anche quello
            if (container.childNodes.length === 0) {
                container.remove();
            }
        }, { once: true });
    };

    // Chiudi dopo il timeout prestabilito
    setTimeout(removeToast, duration);

    // Opzionale: chiusura al click manuale
    toast.onclick = removeToast;
}