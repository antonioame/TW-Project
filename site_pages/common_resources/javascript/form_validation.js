import * as v from "./validators.js";
import { showToast } from "./alert.js";

export function initValidation() {
    const inputs = document.querySelectorAll("[data-not-empty], [data-email-format], [data-date-in-range], [data-password-format], [data-password-identical]");
    
    inputs.forEach(input => {
        input.validations = input.validations || [];

        // Nota: i nomi dei campi nel dataset sono camelCase (es: notEmpty per data-not-empty)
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

export function isFormValid(form) {
    const formInputs = form.querySelectorAll("[data-not-empty], [data-email-format], [data-date-in-range], [data-password-format], [data-password-identical]");
    
    // Ora prendiamo l'oggetto con l'esito e il messaggio
    const result = validateAllFields(Array.from(formInputs));
    
    if (!result.isValid) {
        showToast(result.errorMessage, "error");
        console.log("Validazione fallita:", result.errorMessage);
    }
    
    return result.isValid;
}

function validateAllFields(fields) {
    let allOk = true;
    let firstErrorFound = "";

    fields.forEach(field => {
        const validations = field.validations || [];
        let fieldErrorMessage = "";

        for (const validateFn of validations) {
            const res = validateFn();
            if (res !== true) {
                fieldErrorMessage = res; // Salviamo la stringa d'errore (es: "Password troppo corta")
                break; // Ci fermiamo al primo errore di questo campo
            }
        }

        if (fieldErrorMessage !== "") {
            field.classList.add("invalid-value");
            allOk = false;
            // Salviamo solo il primo errore in assoluto del form per il Toast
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