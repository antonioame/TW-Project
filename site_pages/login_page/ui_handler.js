// Inizializza i listener dell’interfaccia utente
export const initUIEvents = () => {
    
    // Gestisce lo switch tra login e registrazione
    document.querySelectorAll(".mode-switcher").forEach(element => {
        element.addEventListener("click", (e) => {
            e.preventDefault();
            toggleSignUpMode();
        });
    });

    // Gestisce lo switch tra le pagine dell’account
    document.querySelectorAll(".page-switcher").forEach(element => {
        element.addEventListener("click", (e) => {
            toggleAccountPage();
        });
    });
};

// Alterna la visibilità tra form di login e form di registrazione
export function toggleSignUpMode(){
    let loginForm = document.getElementById("login-form");
    let signupForm = document.getElementById("signup-form");
    
    // Aggiunge o rimuove la classe "hidden" per entrambi i form
    loginForm.classList.toggle("hidden");
    signupForm.classList.toggle("hidden");

    return;
}

// Alterna la visibilità tra pagina dati personali e pagina account
function toggleAccountPage(){
    let personalDetailsPage = document.getElementById("personal-details");
    let accountPage = document.getElementById("account");

    // Aggiunge o rimuove la classe "hidden" per entrambe le sezioni
    personalDetailsPage.classList.toggle("hidden");
    accountPage.classList.toggle("hidden");

    return;
}