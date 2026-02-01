import { formSubmit } from "../common_resources/javascript/database_handler.js";
import { isFormValid } from "../common_resources/javascript/form_validation.js";
import { commitNewValues, toggleChangePasswordMode } from "./user_page_ui_handler.js";

export function formInit() {
    const personalDetailsForm = document.getElementById("personal-details-form");
    const accountSecurityForm = document.getElementById("account-security-form");
    const logoutForm = document.getElementById("logout-form");

    if (personalDetailsForm) {
        personalDetailsForm.addEventListener("submit", function(event) {
            event.preventDefault(); // Blocca sempre l'invio standard subito
            // Passiamo 'this' che in una function classica è il form
            if (isFormValid(this)) { 
                formSubmit(this, "update_profile.php", null, commitNewValues);
            }
        });
    }

    if (accountSecurityForm) {
        accountSecurityForm.addEventListener("submit", function(event) {
            event.preventDefault();
            if (isFormValid(this)) {
                formSubmit(this, "update_password.php", null, toggleChangePasswordMode);
            }
        });
    }

    if (logoutForm) {
        logoutForm.addEventListener("submit", function(event) {
            event.preventDefault();
            // Usiamo formSubmit: action = logout.php, redirect = home o login
            formSubmit(this, "logout.php", "../login_page/index.html");
        });
    }
}