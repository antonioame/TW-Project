import { fetchUserData } from "../common_resources/javascript/database_handler.js";
import { showToast } from "../common_resources/javascript/alert.js"; // Importa il toast

export function initProfile() {
    fetchUserData('fetch_user.php')
        .then(user => {
            if (user) {
                // Impostiamo i valori recuperati
                document.getElementById("account").textContent = user.username;
                document.getElementById('name').defaultValue = user.name;
                document.getElementById('surname').defaultValue = user.surname;
                document.getElementById('birthdate').defaultValue = user.birthdate;
                document.getElementById('email').defaultValue = user.mail;
            }
        })
        .catch(err => {
            console.error("Errore durante l'inizializzazione:", err.message);

            if (err.message === "Sessione non attiva") {
                // Usiamo il toast invece dell'alert
                showToast("Sessione scaduta. Verrai reindirizzato al login.", "error");

                // Aspettiamo 2 secondi per dare tempo all'utente di leggere il toast
                setTimeout(() => {
                    window.location.href = "../login_page/index.html"; 
                }, 2000);
            } else {
                // Gestione generica per altri errori di caricamento
                showToast("Errore nel caricamento dati utente.", "error");
            }
        });
}