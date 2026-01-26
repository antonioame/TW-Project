import * as v from "./validators.js";

export function initValidation() {
    const inputs = document.querySelectorAll("[data-not-empty], [data-email-format], [data-date-in-range], [data-password-format], [data-password-identical]");
    
    inputs.forEach(input => {
        // Usiamo un array locale o assicuriamoci che sia definito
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
            // Sicurezza: aggiungi la validazione solo se il target esiste davvero
            if (targetInput) {
                input.validations.push(() => v.validateIdentical(input.value, targetInput.value));
            } else {
                console.warn(`Validation Error: Target #${targetId} non trovato.`);
            }
        }
    });

    const forms = document.querySelectorAll("#login-form, #signup-form");
    forms.forEach(form => {
        form.addEventListener("submit", (e) => {
            // Selezioniamo solo gli input interni a QUESTO form specifico
            const formInputs = form.querySelectorAll("[data-not-empty], [data-email-format], [data-date-in-range], [data-password-format], [data-password-identical]");
            if (!validateAllFields(Array.from(formInputs))) {
                e.preventDefault();
            }
        });
    });
}

function validateAllFields(fields) {
    let allOk = true;
    fields.forEach(field => {
        // Sicurezza: se validations non esiste, consideriamolo un array vuoto
        const validations = field.validations || [];
        const isValid = validations.every(fn => fn());

        if (!isValid) {
            field.classList.add("invalid-value");
            allOk = false;
        } else {
            field.classList.remove("invalid-value");
        }
    });

    // Sicurezza: concatenazione opzionale per evitare crash se manca il form o l'errorMsg
    const errorMsg = fields[0]?.closest('form')?.querySelector(".error");
    if (errorMsg) {
        errorMsg.classList.toggle("hidden", allOk);
    }

    return allOk;
}