// Valida che un campo non sia vuoto
export const validateNotNull = (val) => 
    val.trim().length > 0 || "Uno o più campi obbligatori sono vuoti";

// Valida che l'input sia un indirizzo email valido
export const validateEmailFormat = (val) => {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(val) || "Inserisci un indirizzo email valido (es. nome@mail.it)";
};

// Valida che la data sia compresa negli ultimi 100 anni e non nel futuro
export const validateDateInRange = (val) => {
    if (!val) return "Data di nascita obbligatoria";
    const dataInserita = new Date(val);
    const oggi = new Date();
    const centanniFa = new Date();
    centanniFa.setFullYear(oggi.getFullYear() - 100);
    
    if (dataInserita > oggi) return "La data non può essere nel futuro";
    if (dataInserita < centanniFa) return "Data non valida (max 100 anni fa)";
    return true;
};

// Valida la complessità della password: almeno 8 caratteri, lettere, numeri e caratteri speciali
export const validatePasswordFormat = (val) => {
    const hasLetter = /[a-zA-Z]/.test(val);
    const hasNumber = /[0-9]/.test(val);
    const hasSpecial = /[!@#$%^&*(),.?":{}|<>]/.test(val);
    
    if (val.length < 8) return "La password deve avere almeno 8 caratteri";
    if (!hasLetter || !hasNumber || !hasSpecial) {
        return "La password deve contenere lettere, numeri e caratteri speciali";
    }
    return true;
};

// Valida che due valori siano identici (es. password e conferma password)
export const validateIdentical = (val1, val2) => {
    return (val1 === val2 && val1 !== "") || "Le password non coincidono";
};