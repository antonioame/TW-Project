import { fetchUserData } from "../common_resources/javascript/database_handler.js";

export function initProfile() {
    // Chiamiamo la funzione che esegue la fetch
    fetchUserData('fetch_user.php')
        .then(user => {
            // Questo blocco viene eseguito solo quando i dati arrivano
            if (user) {
                document.getElementById("account").textContent = user.username;
                document.getElementById('name').value = user.name;
                document.getElementById('surname').value = user.surname;
                document.getElementById('birthdate').value = user.birthdate;
                document.getElementById('email').value = user.mail;
            }
        })
        .catch(err => {
            // Se la sessione non è attiva, l'errore finisce qui
            console.error("Errore durante l'inizializzazione:", err.message);

            if (err.message === "Sessione non attiva") {
                // Esempio: reindirizza alla login se non è loggato
                alert("Sessione scaduta o non attiva. Effettua il login.");
                window.location.href = "../login_page/login_page.html"; 
            }
        });
}