import { formSubmit } from "../common_resources/javascript/database_handler.js";
import { isFormValid } from "../common_resources/javascript/form_validation.js";

export function formInit() {
    const personalDetailsForm = document.getElementById("personal-details-form");
    const accountSecurityForm = document.getElementById("account-security-form");

    if (personalDetailsForm) {
        personalDetailsForm.addEventListener("submit", function(event) {
            event.preventDefault(); // Blocca sempre l'invio standard subito
            // Passiamo 'this' che in una function classica è il form
            if (isFormValid(this)) { 
                formSubmit(this, "update_profile.php", "user_page.html");
            }
        });
    }

    if (accountSecurityForm) {
        accountSecurityForm.addEventListener("submit", function(event) {
            event.preventDefault();
            if (isFormValid(this)) {
                formSubmit(this, "update_password.php", "user_page.html");
            }
        });
    }
}