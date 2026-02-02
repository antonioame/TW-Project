<?php
// Avvio sessione e inclusione dipendenze
session_start();
require_once '../common_resources/php/database/db_connection.php';
require_once '../common_resources/php/validators.php';

// Controllo sessione attiva
if (!isset($_SESSION['username'])) {
    die("Errore: sessione non attiva.");
}

// Recupero dati dal form
$username = $_SESSION['username'];
$name = $_POST['name'] ?? '';
$surname = $_POST['surname'] ?? '';
$birthdate = $_POST['birthdate'] ?? null;
$mail = $_POST['email'] ?? '';

// Validazione lato server
if (!validateNotEmpty([$name, $surname, $mail])) {
    die("Errore: Nome, Cognome e Email sono obbligatori.");
}
if (!validateEmail($mail)) {
    die("Errore: Indirizzo email non valido.");
}
if ($birthdate && !validateDateInRange($birthdate)) {
    die("Errore: Data di nascita non valida.");
}

// Aggiornamento dati utente
$query = "UPDATE users SET name = $1, surname = $2, birthdate = $3, mail = $4 WHERE username = $5";
pg_prepare($db, "update_user", $query);
$result = @pg_execute($db, "update_user", array($name, $surname, $birthdate, $mail, $username));

// Risposta al client
if ($result) {
    echo "successo: Profilo aggiornato correttamente";
} else {
    echo "Errore: Errore nella modifica del profilo";
}
?>