import { formSubmit } from "../common_resources/javascript/database_handler.js";
import { isFormValid } from "../common_resources/javascript/form_validation.js";
import { commitNewValues, toggleChangePasswordMode } from "./user_page_ui_handler.js";

// Inizializza la gestione dei form della pagina utente
export function formInit() {
    const personalDetailsForm = document.getElementById("personal-details-form");
    const accountSecurityForm = document.getElementById("account-security-form");
    const logoutForm = document.getElementById("logout-form");

    // Gestione del submit dei dettagli personali
    if (personalDetailsForm) {
        personalDetailsForm.addEventListener("submit", function(event) {
            // Blocca l’invio standard del form
            event.preventDefault();

            // Se il form è valido, invia i dati e aggiorna la UI
            if (isFormValid(this)) { 
                formSubmit(this, "update_profile.php", null, commitNewValues);
            }
        });
    }

    // Gestione del submit del form per la sicurezza/account (password)
    if (accountSecurityForm) {
        accountSecurityForm.addEventListener("submit", function(event) {
            event.preventDefault();

            // Se il form è valido, invia i dati e aggiorna la UI
            if (isFormValid(this)) {
                formSubmit(this, "update_password.php", null, toggleChangePasswordMode);
            }
        });
    }

    // Gestione del submit del form di logout
    if (logoutForm) {
        logoutForm.addEventListener("submit", function(event) {
            event.preventDefault();
            // Invia la richiesta di logout e reindirizza alla pagina di login
            formSubmit(this, "logout.php", "../login_page/index.html");
        });
    }
}