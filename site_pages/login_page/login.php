<?php
session_start();
require_once '../common_resources/php/db_config.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    $query = "SELECT username, password FROM users WHERE username = $1";
    pg_prepare($dbconn, "check_login", $query);
    $result = pg_execute($dbconn, "check_login", array($username));

    if ($row = pg_fetch_assoc($result)) {
        if (password_verify($password, $row['password'])) {
            $_SESSION['username'] = $row['username'];
            echo "successo: Login autorizzato";
        } else {
            echo "Password errata. Riprova.";
        }
    } else {
        echo "Utente non trovato.";
    }
}
?>