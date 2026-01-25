initialize();

function initialize(){
    //Per lo switch di modalità
    document.querySelectorAll(".mode-switcher").forEach(element => {
        element.addEventListener("click", (e) => {
            e.preventDefault();
            toggleSignUpMode();
        })
    });

    //Per lo switch di pagina
    document.querySelectorAll(".page-switcher").forEach(element => {
        element.addEventListener("click", (e) => {
            toggleAccountPage();
        })
    });

    //Validazioni per i campi

    //Aggiunta delle funzioni di validazione ai controlli
    // Usiamo querySelectorAll perché permette di usare .forEach direttamente
    document.querySelectorAll(".validable").forEach(element => {
        // Leggiamo il tipo dell'input (o l'attributo type)
        const type = element.type;

        switch(type) {
            case "text":
                element.validateValue = validateNotNull;
                break;
            case "date":
                element.validateValue = validateDateInRange;
                break;
            case "email":
                element.validateValue = validateEmailFormat;
                break;
            case "password":
                element.validateValue = validatePasswordFormat;
                break;
            default:
                // Opzionale: un fallback se il tipo non è tra quelli sopra
                element.validateValue = () => true;
        }
    });

    //Aggiunta della funzione al pulsante di registrazione e accesso
    document.getElementById("login-form").addEventListener("submit", (event) => {
        // 1. Eseguiamo la validazione
        const isFormValid = validateValues();

        // 2. Se NON è valido, blocchiamo l'invio
        if (!isFormValid) {
            event.preventDefault(); 
        }
    
        // Se è valido, il browser procederà normalmente con l'invio
    });

    document.getElementById("signup-form").addEventListener("submit", (event) => {
        // 1. Eseguiamo la validazione
        const isFormValid = validateValues();

        // 2. Se NON è valido, blocchiamo l'invio
        if (!isFormValid) {
            event.preventDefault(); 
        }
    
        // Se è valido, il browser procederà normalmente con l'invio
    });
}

/**
 * Controlla se il campo non è vuoto.
 * Ritorna true se c'è un valore, false se è vuoto o solo spazi.
 */
function validateNotNull() {
    return this.value.trim().length > 0;
}

/**
 * Valida che la data inserita sia tra oggi e 100 anni fa.
 * Non servono parametri: calcola tutto internamente.
 */
function validateDateInRange() {
    // Se il campo è vuoto, non è valido (o puoi decidere diversamente)
    if (!this.value) return false;

    const dataInserita = new Date(this.value);
    
    // Calcolo limiti
    const oggi = new Date();
    const centanniFa = new Date();
    centanniFa.setFullYear(oggi.getFullYear() - 100);

    // Ritorna true solo se la data è nel range
    return dataInserita <= oggi && dataInserita >= centanniFa;
}

/**
 * Valida il formato email tramite Regex.
 */
function validateEmailFormat() {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(this.value);
}

/**
 * Password: min 8 caratteri, almeno 1 numero, 1 lettera e 1 speciale.
 */
function validatePasswordFormat() {
    const val = this.value;
    const hasLetter = /[a-zA-Z]/.test(val);
    const hasNumber = /[0-9]/.test(val);
    const hasSpecial = /[!@#$%^&*(),.?":{}|<>]/.test(val);
    const isLongEnough = val.length >= 8;

    return hasLetter && hasNumber && hasSpecial && isLongEnough;
}

function validateValues() {
    let isAllValid = true; // Partiamo dal presupposto che sia tutto ok

    document.querySelectorAll(".validable").forEach(element => {
        // Controlliamo se la funzione di validazione esiste ed eseguiamola
        if (element.validateValue && !element.validateValue()) {
            element.classList.add("invalid-value");
            isAllValid = false; // Se anche solo uno è sbagliato, il form è invalido
        } else {
            // Se è valido, ricordiamoci di togliere la classe di errore!
            element.classList.remove("invalid-value");
        }
    });

    document.querySelectorAll(".error").forEach(element => {
        if(isAllValid){
            element.classList.add("hidden");
        } else {
            element.classList.remove("hidden");
        }
    })

    return isAllValid; // Restituisce true se tutti i campi sono passati
}

function toggleSignUpMode(){
    let loginForm = document.getElementById("login-form");
    let signupForm = document.getElementById("signup-form");
    
    //toggle() aggiunge la classe se non c'è, la toglie se c'è
    loginForm.classList.toggle("hidden");
    signupForm.classList.toggle("hidden");

    return;
}

function toggleAccountPage(){
    let personalDetailsPage = document.getElementById("personal-details");
    let accountPage = document.getElementById("account");

    //toggle() aggiunge la classe se non c'è, la toglie se c'è
    personalDetailsPage.classList.toggle("hidden");
    accountPage.classList.toggle("hidden");

    return;
}