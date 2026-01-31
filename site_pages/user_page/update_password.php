<?php
session_start();
require_once __DIR__ . '/../common_resources/php/database/db_connection.php';
require_once '../common_resources/php/validators.php';

if (!isset($_SESSION['username'])) {
    die("Errore: sessione non attiva.");
}

$username = $_SESSION['username'];
$old_pw = $_POST['old-password'] ?? '';
$new_pw = $_POST['new-password'] ?? '';
$confirm_pw = $_POST['confirm-new-password'] ?? '';

// VALIDAZIONE FORMALE
if (!validateNotEmpty([$old_pw, $new_pw, $confirm_pw])) {
    die("Errore: Tutti i campi password sono obbligatori.");
}
if (!validatePasswordFormat($new_pw)) {
    die("Errore: La nuova password non rispetta i requisiti di sicurezza.");
}
if (!validateIdentical($new_pw, $confirm_pw)) {
    die("Errore: La conferma non coincide con la nuova password.");
}

$query = "SELECT password FROM users WHERE username = $1";
pg_prepare($dbconn, "get_pw", $query);
$result = pg_execute($dbconn, "get_pw", array($username));
$row = pg_fetch_assoc($result);

if ($row && password_verify($old_pw, $row['password'])) {
    $hashed_pw = password_hash($new_pw, PASSWORD_DEFAULT);
    $update_query = "UPDATE users SET password = $1 WHERE username = $2";
    pg_prepare($dbconn, "set_pw", $update_query);
    $update_result = pg_execute($dbconn, "set_pw", array($hashed_pw, $username));

    if ($update_result) {
        echo "successo: Password aggiornata con successo";
    } else {
        echo "Errore tecnico durante l'aggiornamento.";
    }
} else {
    echo "Errore: La vecchia password inserita non è corretta.";
}
?>