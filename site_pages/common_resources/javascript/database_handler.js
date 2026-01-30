/**
 * Esegue l'invio asincrono di un form.
 * @param {HTMLFormElement} form Elemento DOM del form (passato dal listener)
 * @param {string} action URL a cui inviare i dati
 * @param {string} redirectPage URL di destinazione in caso di successo
 */
export function formSubmit(form, action, redirectPage) {
    if (!form) return;

    const formData = new FormData(form);
    const errorMsg = form.querySelector('.error');

    fetch(action, {
        method: 'POST',
        body: formData
    })
    .then(response => response.text())
    .then(data => {
        if (data.includes("successo")) {
            window.location.href = redirectPage;
        } else if (errorMsg) {
            errorMsg.textContent = data;
            errorMsg.classList.remove('hidden');
        }
    })
    .catch(err => console.error("Errore invio:", err));
}

/**
 * Recupera i dati utente e restituisce la Promise.
 * @param {string} url - L'URL del file PHP.
 * @returns {Promise} - La promessa della fetch
 */
export function fetchUserData(url) {
    // Aggiungi 'return' all'inizio per passare la promessa all'esterno
    return fetch(url)
        .then(response => {
            if (!response.ok) throw new Error("Errore nella risposta del server");
            return response.json(); 
        })
        .then(data => {
            if (data.error) {
                // Lanciamo un errore così viene catturato dal .catch esterno
                throw new Error(data.error);
            }
            return data; // Questo dato finirà nel .then di initProfile
        });
        // Rimosso il .catch qui per gestirlo centralmente in initProfile
}