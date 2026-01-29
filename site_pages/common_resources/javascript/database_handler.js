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