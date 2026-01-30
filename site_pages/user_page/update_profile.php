<?php
session_start();
require_once '../common_resources/php/db_config.php';

if (!isset($_SESSION['username'])) {
    echo "Errore: sessione non attiva.";
    exit;
}

$username = $_SESSION['username'];
$name = $_POST['name'] ?? '';
$surname = $_POST['surname'] ?? '';
$birthdate = $_POST['birthdate'] ?? null;
$mail = $_POST['email'] ?? '';

$query = "UPDATE users SET name = $1, surname = $2, birthdate = $3, mail = $4 WHERE username = $5";
pg_prepare($dbconn, "update_user", $query);
$result = pg_execute($dbconn, "update_user", array($name, $surname, $birthdate, $mail, $username));

if ($result) {
    echo "successo: Profilo aggiornato correttamente";
} else {
    echo "Errore durante l'aggiornamento dei dati.";
}
?>