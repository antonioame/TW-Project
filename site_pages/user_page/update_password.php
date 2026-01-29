<?php
session_start();
require_once '../common_resources/php/db_config.php';

if (!isset($_SESSION['username'])) {
    echo "Errore: sessione non attiva.";
    exit;
}

$username = $_SESSION['username'];
$old_pw = $_POST['old-password'] ?? '';
$new_pw = $_POST['new-password'] ?? '';
$confirm_pw = $_POST['confirm-new-password'] ?? '';

// 3. Recupero la vecchia password hashata dal DB per confrontarla
$query = "SELECT password FROM users WHERE username = $1";
pg_prepare($dbconn, "get_pw", $query);
$result = pg_execute($dbconn, "get_pw", array($username));
$row = pg_fetch_assoc($result);

if ($row && password_verify($old_pw, $row['password'])) {
    // 4. Hash della nuova password e aggiornamento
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
    echo "Errore: la vecchia password non è corretta.";
}
?>