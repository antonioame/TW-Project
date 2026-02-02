import * as v from "./validators.js";
import { showToast } from "./alert.js";

// Inizializza la validazione dei campi in base agli attributi data-*
export function initValidation() {
    const inputs = document.querySelectorAll("[data-not-empty], [data-email-format], [data-date-in-range], [data-password-format], [data-password-identical]");
    
    inputs.forEach(input => {
        // Array di funzioni di validazione associato al campo
        input.validations = input.validations || [];

        if ('notEmpty' in input.dataset) {
            input.validations.push(() => v.validateNotNull(input.value));
        }
        
        if ('emailFormat' in input.dataset) {
            input.validations.push(() => v.validateEmailFormat(input.value));
        }

        if ('dateInRange' in input.dataset) {
            input.validations.push(() => v.validateDateInRange(input.value));
        }

        if ('passwordFormat' in input.dataset) {
            input.validations.push(() => v.validatePasswordFormat(input.value));
        }

        if ('passwordIdentical' in input.dataset) {
            const targetId = input.dataset.passwordIdentical;
            const targetInput = document.getElementById(targetId);
            if (targetInput) {
                input.validations.push(() => v.validateIdentical(input.value, targetInput.value));
            }
        }
    });
}

// Valida tutti i campi di un form e mostra un toast in caso di errore
export function isFormValid(form) {
    const formInputs = form.querySelectorAll("[data-not-empty], [data-email-format], [data-date-in-range], [data-password-format], [data-password-identical]");
    
    // Valida tutti i campi e ottiene l'esito complessivo
    const result = validateAllFields(Array.from(formInputs));
    
    if (!result.isValid) {
        showToast(result.errorMessage, "error");
        console.log("Validazione fallita:", result.errorMessage);
    }
    
    return result.isValid;
}

// Esegue tutte le validazioni sui campi passati
function validateAllFields(fields) {
    let allOk = true;
    let firstErrorFound = "";

    fields.forEach(field => {
        const validations = field.validations || [];
        let fieldErrorMessage = "";

        // Esegue le validazioni in ordine e si ferma al primo errore
        for (const validateFn of validations) {
            const res = validateFn();
            if (res !== true) {
                fieldErrorMessage = res;
                break;
            }
        }

        if (fieldErrorMessage !== "") {
            field.classList.add("invalid-value");
            allOk = false;
            
            // Salva solo il primo errore globale per il toast
            if (!firstErrorFound) firstErrorFound = fieldErrorMessage;
        } else {
            field.classList.remove("invalid-value");
        }
    });

    return {
        isValid: allOk,
        errorMessage: firstErrorFound
    };
}