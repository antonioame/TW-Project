import { showToast } from "./alert.js";

// database_handler.js
export function formSubmit(form, action, redirectPage = null, onSuccess = null) {
    if (!form) return;
    const formData = new FormData(form);

    fetch(action, { method: 'POST', body: formData })
    .then(response => response.text())
    .then(data => {
        if (data.includes("successo")) {
            const msg = data.includes(":") ? data.split(":")[1] : "Operazione completata!";
            showToast(msg, "success");

            // SE l'operazione ha successo, eseguiamo la callback (es. chiudere i campi)
            if (onSuccess) onSuccess();

            if (redirectPage) {
                setTimeout(() => { window.location.href = redirectPage; }, 1000);
            }
        } else {
            showToast(data, "error");
        }
    })
    .catch(err => {
        showToast("Errore di connessione al server.", "error");
    });
}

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
            // Mostriamo il toast per l'errore di caricamento dati
            showToast(err.message, "error");
            throw err; // Rilanciamo l'errore per chi chiama la funzione
        });
}