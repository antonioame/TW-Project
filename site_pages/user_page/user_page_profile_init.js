import { fetchUserData } from "../common_resources/javascript/database_handler.js";
import { showToast } from "../common_resources/javascript/alert.js"; // Importa il toast

// Inizializza e popola i dati del profilo utente
export function initProfile() {
    // Recupera i dati utente dal server
    fetchUserData('fetch_user.php')
        .then(user => {
            if (user) {
                // Imposta i valori dei campi nella pagina
                document.getElementById("account").textContent = user.username;
                document.getElementById('name').defaultValue = user.name;
                document.getElementById('surname').defaultValue = user.surname;
                document.getElementById('birthdate').defaultValue = user.birthdate;
                document.getElementById('email').defaultValue = user.mail;
            }
        })
        .catch(err => {
            // Log dell’errore per debugging
            console.error("Errore durante l'inizializzazione:", err.message);

            // Se la sessione non è attiva, mostra un toast e reindirizza al login
            if (err.message === "Sessione non attiva") {
                showToast("Sessione scaduta. Verrai reindirizzato al login.", "error");

                // Delay di 2 secondi prima del redirect per permettere la lettura del toast
                setTimeout(() => {
                    window.location.href = "../login_page/index.html"; 
                }, 2000);
            } else {
                // Gestione generica di altri errori di caricamento
                showToast("Errore nel caricamento dati utente.", "error");
            }
        });
}