<?php
session_start();
require_once __DIR__ . '/../common_resources/php/database/db_connection.php';
require_once '../common_resources/php/validators.php'; // Includiamo i validatori

if (!isset($_SESSION['username'])) {
    die("Errore: sessione non attiva."); // Il toast mostrerà questo messaggio
}

$username = $_SESSION['username'];
$name = $_POST['name'] ?? '';
$surname = $_POST['surname'] ?? '';
$birthdate = $_POST['birthdate'] ?? null;
$mail = $_POST['email'] ?? '';

// VALIDAZIONE LATO SERVER
if (!validateNotEmpty([$name, $surname, $mail])) {
    die("Errore: Nome, Cognome e Email sono obbligatori.");
}
if (!validateEmail($mail)) {
    die("Errore: Indirizzo email non valido.");
}
if ($birthdate && !validateDateInRange($birthdate)) {
    die("Errore: Data di nascita non valida.");
}

$query = "UPDATE users SET name = $1, surname = $2, birthdate = $3, mail = $4 WHERE username = $5";
pg_prepare($dbconn, "update_user", $query);
$result = @pg_execute($dbconn, "update_user", array($name, $surname, $birthdate, $mail, $username));

if ($result) {
    echo "successo: Profilo aggiornato correttamente";
} else {
    echo "Errore: Errore nella modifica del profilo";
}
?>