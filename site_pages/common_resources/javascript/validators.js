export const validateNotNull = (val) => 
    val.trim().length > 0 || "Uno o più campi obbligatori sono vuoti";

export const validateEmailFormat = (val) => {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(val) || "Inserisci un indirizzo email valido (es. nome@mail.it)";
};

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

export const validateIdentical = (val1, val2) => {
    return (val1 === val2 && val1 !== "") || "Le password non coincidono";
};