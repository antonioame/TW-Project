<?php
// Avvio sessione e inclusione dipendenze
session_start();
require_once '../common_resources/php/database/db_connection.php';
require_once '../common_resources/php/validators.php';

// Controllo sessione attiva
if (!isset($_SESSION['username'])) {
    die("Errore: sessione non attiva.");
}

// Recupero dati
$username = $_SESSION['username'];
$old_pw = $_POST['old-password'] ?? '';
$new_pw = $_POST['new-password'] ?? '';
$confirm_pw = $_POST['confirm-new-password'] ?? '';

// Validazione formale dei campi lato server
if (!validateNotEmpty([$old_pw, $new_pw, $confirm_pw])) {
    die("Errore: Tutti i campi password sono obbligatori.");
}
if (!validatePasswordFormat($new_pw)) {
    die("Errore: La nuova password non rispetta i requisiti di sicurezza.");
}
if (!validateIdentical($new_pw, $confirm_pw)) {
    die("Errore: La conferma non coincide con la nuova password.");
}

// Recupero password attuale dal database
/* Il recupero dell'hash della password dal database avviene solo al momento della
verifica per minimizzare la permanenza di dati sensibili nella memoria
volatile del server. */
$query = "SELECT password FROM users WHERE username = $1";
pg_prepare($db, "get_pw", $query);
$result = pg_execute($db, "get_pw", array($username));
$row = pg_fetch_assoc($result);

// Verifica password attuale e aggiornamento
if ($row && password_verify($old_pw, $row['password'])) {
    $hashed_pw = password_hash($new_pw, PASSWORD_DEFAULT);
    $update_query = "UPDATE users SET password = $1 WHERE username = $2";
    pg_prepare($db, "set_pw", $update_query);
    $update_result = pg_execute($db, "set_pw", array($hashed_pw, $username));

    if ($update_result) {
        echo "successo: Password aggiornata con successo";
    } else {
        echo "Errore tecnico durante l'aggiornamento.";
    }
} else {
    echo "Errore: La vecchia password inserita non è corretta.";
}
?>