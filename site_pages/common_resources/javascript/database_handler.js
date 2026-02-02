import { showToast } from "./alert.js";

/**
 * Invia i dati di un form tramite POST a uno script server-side
 * @param {HTMLFormElement} form - Il form da inviare
 * @param {string} action - L'URL dello script server-side
 * @param {string|null} redirectPage - Pagina di redirect in caso di successo
 * @param {Function|null} onSuccess - Callback da eseguire in caso di successo (es. aggiornare UI)
 */
export function formSubmit(form, action, redirectPage = null, onSuccess = null) {
    if (!form) return;
    const formData = new FormData(form);

    fetch(action, { method: 'POST', body: formData })
    .then(response => response.text())
    .then(data => {
        if (data.includes("successo")) {
            // Estrae il messaggio di successo (dopo eventuale ":")
            const msg = data.includes(":") ? data.split(":")[1] : "Operazione completata!";
            showToast(msg, "success");

            // Esegue callback personalizzata in caso di successo
            if (onSuccess) onSuccess();

            // Redirect dopo 2 secondi se specificato
            if (redirectPage) {
                setTimeout(() => { window.location.href = redirectPage; }, 2000);
            }
        } else {
            // Mostra messaggio di errore se il server non restituisce successo
            showToast(data, "error");
        }
    })
    .catch(err => {
        // Mostra errore di connessione
        showToast("Errore di connessione al server.", "error");
    });
}

/**
 * Recupera i dati dell'utente dal server tramite fetch
 * @param {string} url - URL dello script server-side che restituisce i dati utente in JSON
 * @returns {Promise<Object>} - Ritorna i dati utente come oggetto
 * @throws Rilancia un errore se il fetch o la risposta JSON falliscono
 */
export function fetchUserData(url) {
    return fetch(url)
        .then(response => {
            if (!response.ok) throw new Error("Errore nella risposta del server");
            return response.json(); 
        })
        .then(data => {
            if (data.error) {
                throw new Error(data.error);
            }
            return data;
        })
        .catch(err => {
            // Mostra toast in caso di errore e rilancia
            showToast(err.message, "error");
            throw err;
        });
}