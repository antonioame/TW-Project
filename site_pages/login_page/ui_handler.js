// Definisce una funzione che "attacca" i listener
export const initUIEvents = () => {
    
    // Switch di modalità
    document.querySelectorAll(".mode-switcher").forEach(element => {
        element.addEventListener("click", (e) => {
            e.preventDefault();
            toggleSignUpMode();
        });
    });

    // Switch di pagina
    document.querySelectorAll(".page-switcher").forEach(element => {
        element.addEventListener("click", (e) => {
            toggleAccountPage();
        });
    });
};

export function toggleSignUpMode(){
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