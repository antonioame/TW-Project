<?php
require_once '../common_resources/php/db_config.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $_POST['name'] ?? '';
    $surname = $_POST['surname'] ?? '';
    $birthdate = $_POST['birthdate'] ?? '';
    $username = $_POST['username'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    // Hash della password per sicurezza
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $query = "INSERT INTO users (name, surname, birthdate, username, mail, password) VALUES ($1, $2, $3, $4, $5, $6)";
    
    $prep = pg_prepare($dbconn, "insert_user", $query);
    $result = @pg_execute($dbconn, "insert_user", array($name, $surname, $birthdate, $username, $email, $hashedPassword));

    if ($result) {
        echo "successo: Utente creato correttamente!";
    } else {
        echo "Errore: Username o Email già esistenti nel sistema.";
    }
}
?>