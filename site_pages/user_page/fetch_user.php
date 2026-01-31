<?php
session_start();

$_SESSION['username'] = 'Shuzer07'; //Test per il caricamento dati

header('Content-Type: application/json'); // Comunica al browser che inviamo JSON
require_once __DIR__ . '/../common_resources/php/database/db_connection.php';

if (!isset($_SESSION['username'])) {
    echo json_encode(["error" => "Sessione non attiva"]);
    exit;
}

$username = $_SESSION['username'];

// Selezioniamo i campi richiesti
$query = "SELECT name, surname, birthdate, mail, username FROM users WHERE username = $1";
pg_prepare($dbconn, "get_user_data", $query);
$result = pg_execute($dbconn, "get_user_data", array($username));

if ($row = pg_fetch_assoc($result)) {
    // Restituiamo i dati come oggetto JSON
    echo json_encode($row);
} else {
    echo json_encode(["error" => "Utente non trovato"]);
}
?>