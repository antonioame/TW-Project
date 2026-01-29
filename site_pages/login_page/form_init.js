import { formSubmit } from "../common_resources/javascript/database_handler";
import { isFormValid } from "../common_resources/javascript/form_validation";

export function formInit() {
    const loginForm = document.getElementById("login-form");
    const signupForm = document.getElementById("signup-form");

    if (loginForm) {
        loginForm.addEventListener("submit", function(event) {
            event.preventDefault(); // Blocca sempre l'invio standard subito
            // Passiamo 'this' che in una function classica è il form
            if (isFormValid(this)) { 
                formSubmit(this, "login.php", "index.html");
            }
        });
    }

    if (signupForm) {
        signupForm.addEventListener("submit", function(event) {
            event.preventDefault();
            if (isFormValid(this)) {
                formSubmit(this, "signup.php", "index.html");
            }
        });
    }
}