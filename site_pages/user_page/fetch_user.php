<?php
// Avvio della sessione per recuperare l'utente autenticato
session_start();

//$_SESSION['username'] = 'Shuzer07'; //Test per il caricamento dati

// Impostiamo l'header per indicare che la risposta è in formato JSON
header('Content-Type: application/json');

// Connessione al database
require_once '../common_resources/php/database/db_connection.php';

// Verifica della sessione attiva
if (!isset($_SESSION['username'])) {
    echo json_encode(["error" => "Sessione non attiva"]);
    exit;
}

// Recuperiamo lo username dalla sessione
$username = $_SESSION['username'];

// Query per ottenere i dati del profilo utente
$query = "SELECT name, surname, birthdate, mail, username FROM users WHERE username = $1";
pg_prepare($db, "get_user_data", $query);
$result = pg_execute($db, "get_user_data", array($username));

if ($row = pg_fetch_assoc($result)) {
    // Restituiamo i dati dell'utente come oggetto JSON
    echo json_encode($row);
} else {
    // Utente non trovato nel database
    echo json_encode(["error" => "Utente non trovato"]);
}
?>