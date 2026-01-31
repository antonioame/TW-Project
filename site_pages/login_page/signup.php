<?php
require_once __DIR__ . '/../common_resources/php/database/db_connection.php';
require_once '../common_resources/php/validators.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $_POST['name'] ?? '';
    $surname = $_POST['surname'] ?? '';
    $birthdate = $_POST['birthdate'] ?? '';
    $username = $_POST['username'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm-password'] ?? ''; // Recuperiamo anche la conferma

    // 1. Validazione Formale (Replica del JS)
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

    // 2. Hash della password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // 3. Tentativo di inserimento nel DB
    $query = "INSERT INTO users (name, surname, birthdate, username, mail, password) VALUES ($1, $2, $3, $4, $5, $6)";
    $prep = pg_prepare($dbconn, "insert_user", $query);
    
    // Usiamo @ per gestire l'errore manualmente senza warning di PHP
    $result = @pg_execute($dbconn, "insert_user", array($name, $surname, $birthdate, $username, $email, $hashedPassword));

    if ($result) {
        echo "successo: Registrazione completata! Ora puoi accedere.";
    } else {
        // Errore di database (probabilmente violazione di UNIQUE constraint)
        echo "Errore: Lo username o l'email inseriti sono già registrati.";
    }
}
?>