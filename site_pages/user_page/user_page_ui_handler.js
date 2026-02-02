// Inizializza i listener dell'interfaccia per la pagina utente
export const initUIEvents = () => {
    
    // Abilita/disabilita la modifica dei dati personali
    document.getElementById("modify-enabler").addEventListener("click", (e) => {
        toggleModifyMode();
    });

    // Abilita/disabilita il pannello di cambio password
    document.getElementById("change-password-enabler").addEventListener("click", (e) => {
        toggleChangePasswordMode();
    });
};

// Alterna la modalità modifica dei dati personali
export function toggleModifyMode(){
    let nameControl = document.getElementById("name");
    let surnameControl = document.getElementById("surname");
    let birthdateControl = document.getElementById("birthdate");
    let emailControl = document.getElementById("email");

    let modifyEnabler = document.getElementById("modify-enabler");
    let personalDetailsSaver = document.getElementById("personal-details-saver");
    let personalDetailsForm = document.getElementById("personal-details-form");

    // Attiva/disattiva i campi
    nameControl.disabled = !nameControl.disabled;
    surnameControl.disabled = !surnameControl.disabled;
    birthdateControl.disabled = !birthdateControl.disabled;
    emailControl.disabled = !emailControl.disabled;

    // Rimuove eventuali errori di validazione dai campi
    const allControls = personalDetailsForm.querySelectorAll(".control");
    allControls.forEach(control => {
        control.classList.remove("invalid-value");
    });

    // Aggiorna il testo del pulsante e mostra/nasconde il pulsante "Salva"
    modifyEnabler.textContent = !personalDetailsSaver.classList.contains("hidden") ? "Modifica" : "Annulla";
    if(!personalDetailsSaver.classList.contains("hidden")) personalDetailsForm.reset();
    personalDetailsSaver.classList.toggle("hidden");
}

// Alterna la modalità cambio password
export function toggleChangePasswordMode(){
    let changePasswordContainer = document.getElementById("change-password-container");
    let changePasswordEnabler = document.getElementById("change-password-enabler");
    let changePasswordForm = document.getElementById("account-security-form");

    // Se il pannello viene chiuso, resetta il form e rimuove gli errori
    if (!changePasswordContainer.classList.contains("hidden")) {
        changePasswordForm.reset();
        changePasswordForm.querySelectorAll(".control").forEach(i => i.classList.remove("invalid-value"));
    }

    // Mostra o nasconde il pannello e aggiorna il testo del pulsante
    changePasswordContainer.classList.toggle("hidden");
    changePasswordEnabler.textContent = changePasswordContainer.classList.contains("hidden") ? "Modifica" : "Annulla";
}

// Aggiorna i valori di default dei campi con i valori attuali (dopo il salvataggio)
export function commitNewValues() {
    const fields = ["name", "surname", "birthdate", "email"];
    
    fields.forEach(id => {
        const input = document.getElementById(id);
        if (input) {
            // Imposta il valore corrente come default per il reset futuro
            input.defaultValue = input.value;
        }
    });

    // Chiude la modalità modifica dopo aver salvato i valori
    toggleModifyMode();
}