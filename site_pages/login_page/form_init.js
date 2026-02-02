import { formSubmit } from "../common_resources/javascript/database_handler.js";
import { isFormValid } from "../common_resources/javascript/form_validation.js";

// Inizializza la gestione dei submit per login e registrazione
export function formInit() {
    const loginForm = document.getElementById("login-form");
    const signupForm = document.getElementById("signup-form");

    // Gestione del submit del form di login
    if (loginForm) {
        loginForm.addEventListener("submit", function(event) {
            // Blocca l'invio standard del form
            event.preventDefault();

            // Se il form è valido, invia i dati via formSubmit
            if (isFormValid(this)) { 
                formSubmit(this, "login.php", "../main_page/index.php");
            }
        });
    }

    // Gestione del submit del form di registrazione
    if (signupForm) {
        signupForm.addEventListener("submit", function(event) {
            event.preventDefault();
            
            // Se il form è valido, invia i dati via formSubmit
            if (isFormValid(this)) {
                formSubmit(this, "signup.php", "../login_page/index.html");
            }
        });
    }
}