<?php
// Avvia la sessione per la gestione dell'autenticazione
session_start();

// Connessione al database
require_once '../common_resources/php/database/db_connection.php';

// Inclusione dei validatori lato server
require_once '../common_resources/php/validators.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Recupero dei dati inviati dal form
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    // Validazione server-side dei dati (sicurezza)
    if (!validateNotEmpty([$username, $password])) {
        die("Errore: Compila tutti i campi obbligatori.");
    }

    // Controllo del formato della password
    if (!validatePasswordFormat($password)) {
        die("Errore: La password non rispetta i requisiti di sicurezza.");
    }

    // Query parametrizzata per prevenire SQL Injection
    $query = "SELECT username, password FROM users WHERE username = $1";
    pg_prepare($db, "check_login", $query);
    $result = pg_execute($db, "check_login", array($username));

    // Verifica dell'esistenza dell'utente
    if ($row = pg_fetch_assoc($result)) {

        // Verifica della password tramite hash
        if (password_verify($password, $row['password'])) {
            // Login riuscito: salviamo l'utente in sessione
            $_SESSION['username'] = $row['username'];
            echo "successo: Login autorizzato";
        } else {
            // Messaggio generico per evitare enumerazione degli utenti
            echo "Errore: Credenziali non corrette.";
        }
    } else {
        // Messaggio identico per sicurezza
        echo "Errore: Credenziali non corrette.";
    }
}
?>