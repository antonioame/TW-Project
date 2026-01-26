export const validateNotNull = (val) => val.trim().length > 0;

export const validateEmailFormat = (val) => {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(val);
};

export const validateDateInRange = (val) => {
    if (!val) return false;
    const dataInserita = new Date(val);
    const oggi = new Date();
    const centanniFa = new Date();
    centanniFa.setFullYear(oggi.getFullYear() - 100);
    return dataInserita <= oggi && dataInserita >= centanniFa;
};

export const validatePasswordFormat = (val) => {
    const hasLetter = /[a-zA-Z]/.test(val);
    const hasNumber = /[0-9]/.test(val);
    const hasSpecial = /[!@#$%^&*(),.?":{}|<>]/.test(val);
    return hasLetter && hasNumber && hasSpecial && val.length >= 8;
};

export const validateIdentical = (val1, val2) => {
    return val1 === val2 && val1 !== "";
};