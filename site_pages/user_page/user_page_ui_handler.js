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

function toggleModifyMode(){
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

    modifyEnabler.textContent = !personalDetailsSaver.classList.contains("hidden") ? "Modifica" : "Annulla";
    if(!personalDetailsSaver.classList.contains("hidden")) personalDetailsForm.reset();
    personalDetailsSaver.classList.toggle("hidden");

    return;
}

function toggleChangePasswordMode(){
    let changePasswordContainer = document.getElementById("change-password-container");
    let changePasswordEnabler = document.getElementById("change-password-enabler");

    changePasswordContainer.classList.toggle("hidden");
    changePasswordEnabler.textContent = changePasswordContainer.classList.contains("hidden") ? "Modifica" : "Annulla";

    return;
}