<?php
session_start();
require_once __DIR__ . '/../common_resources/php/database/db_connection.php';
require_once '../common_resources/php/validators.php'; // Includiamo i validatori

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    // 1. Validazione Server-side (Sicurezza)
    if (!validateNotEmpty([$username, $password])) {
        die("Errore: Compila tutti i campi obbligatori.");
    }

    if (!validatePasswordFormat($password)) {
        die("Errore: La password non rispetta i requisiti di sicurezza.");
    }

    $query = "SELECT username, password FROM users WHERE username = $1";
    pg_prepare($dbconn, "check_login", $query);
    $result = pg_execute($dbconn, "check_login", array($username));

    if ($row = pg_fetch_assoc($result)) {
        if (password_verify($password, $row['password'])) {
            $_SESSION['username'] = $row['username'];
            echo "successo: Login autorizzato";
        } else {
            // 2. Messaggio generico per sicurezza
            echo "Errore: Credenziali non corrette.";
        }
    } else {
        // 2. Messaggio generico identico al precedente
        echo "Errore: Credenziali non corrette.";
    }
}
?>