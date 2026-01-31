// Definisce una funzione che "attacca" i listener
export const initUIEvents = () => {
    
    // Abilitatore delle modifiche dei dati personali
    document.getElementById("modify-enabler").addEventListener("click", (e) => {
        toggleModifyMode();
    });

    // Abilitatore al cambio password
    document.getElementById("change-password-enabler").addEventListener("click", (e) => {
        toggleChangePasswordMode();
    });
};

export function toggleModifyMode(){
    let nameControl = document.getElementById("name");
    let surnameControl = document.getElementById("surname");
    let birthdateControl = document.getElementById("birthdate");
    let emailControl = document.getElementById("email");

    let modifyEnabler = document.getElementById("modify-enabler");
    let personalDetailsSaver = document.getElementById("personal-details-saver");
    let personalDetailsForm = document.getElementById("personal-details-form");

    nameControl.disabled = !nameControl.disabled;
    surnameControl.disabled = !surnameControl.disabled;
    birthdateControl.disabled = !birthdateControl.disabled;
    emailControl.disabled = !emailControl.disabled;

    //Pulizia errori
    const allControls = personalDetailsForm.querySelectorAll(".control");
    allControls.forEach(control => {
        control.classList.remove("invalid-value");
    });

    modifyEnabler.textContent = !personalDetailsSaver.classList.contains("hidden") ? "Modifica" : "Annulla";
    if(!personalDetailsSaver.classList.contains("hidden")) personalDetailsForm.reset();
    personalDetailsSaver.classList.toggle("hidden");

    return;
}

export function toggleChangePasswordMode(){
    let changePasswordContainer = document.getElementById("change-password-container");
    let changePasswordEnabler = document.getElementById("change-password-enabler");
    let changePasswordForm = document.getElementById("account-security-form");

    // Se stiamo chiudendo il pannello, puliamo tutto
    if (!changePasswordContainer.classList.contains("hidden")) {
        changePasswordForm.reset();
        changePasswordForm.querySelectorAll(".control").forEach(i => i.classList.remove("invalid-value"));
    }

    changePasswordContainer.classList.toggle("hidden");
    changePasswordEnabler.textContent = changePasswordContainer.classList.contains("hidden") ? "Modifica" : "Annulla";

    return;
}

export function commitNewValues() {
    const fields = ["name", "surname", "birthdate", "email"];
    
    fields.forEach(id => {
        const input = document.getElementById(id);
        if (input) {
            // Trasforma il valore attuale nel valore di default per il prossimo reset()
            input.defaultValue = input.value;
        }
    });

    // Dopo aver salvato i valori, chiudiamo la modalità modifica
    toggleModifyMode();
}