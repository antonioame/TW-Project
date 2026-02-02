<?php
// Connessione al database
require_once '../common_resources/php/database/db_connection.php';

// Inclusione dei validatori lato server
require_once '../common_resources/php/validators.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Recupero dei dati inviati dal form
    $name = $_POST['name'] ?? '';
    $surname = $_POST['surname'] ?? '';
    $birthdate = $_POST['birthdate'] ?? '';
    $username = $_POST['username'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm-password'] ?? ''; // Recuperiamo anche la conferma

    // Validazione lato server dei dati
    if (!validateNotEmpty([$name, $surname, $birthdate, $username, $email, $password])) {
        die("Errore: Tutti i campi sono obbligatori.");
    }

    if (!validateEmail($email)) {
        die("Errore: Formato email non valido.");
    }

    if (!validateDateInRange($birthdate)) {
        die("Errore: Data di nascita non valida.");
    }

    if (!validatePasswordFormat($password)) {
        die("Errore: La password non rispetta i requisiti di sicurezza.");
    }

    if (!validateIdentical($password, $confirmPassword)) {
        die("Errore: Le password non coincidono.");
    }

    // Hash della password per la memorizzazione sicura
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Inserimento del nuovo utente nel database (query parametrizzata)
    $query = "INSERT INTO users (name, surname, birthdate, username, mail, password) VALUES ($1, $2, $3, $4, $5, $6)";
    $prep = pg_prepare($db, "insert_user", $query);
    
    // Eseguiamo la query e gestiamo manualmente eventuali errori
    $result = @pg_execute($db, "insert_user", array($name, $surname, $birthdate, $username, $email, $hashedPassword));

    if ($result) {
        // Registrazione completata con successo
        echo "successo: Registrazione completata! Ora puoi accedere.";
    } else {
        // Errore di database (probabile violazione di vincoli di unicità)
        echo "Errore: Lo username inserito è già registrati.";
    }
}
?>