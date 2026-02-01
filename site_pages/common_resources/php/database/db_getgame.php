<?php
require_once "db_connection.php"; //stabilisci la connessione

// Ottiene il titolo dal parametro GET
if (!isset($_GET['title']) || empty($_GET['title'])) {
    die("Errore: titolo del gioco non specificato");
}

$title = $_GET['title'];

$query = "SELECT * FROM games WHERE title = $1;";
pg_prepare($db, "getGame", $query);                 // prepara la query parametrizzata per evitare una SQL injection
$result = pg_execute($db, "getGame", [$title]);     // esegue la query
$game = pg_fetch_assoc($result);                    // recupera la riga e la converte in array associativo

if(!$game) {
    die("Errore query per i giochi: " . pg_last_error($db));      // in debug
}

/* Si ricordi che nel campo media, come nel campo cover_image,
della nostra tabella sono mantenuti i path RELATIVI delle risorse
rispetto alla WORKING DIRECTORY.
Significa che qualora bisognasse accedere ad una risorsa recuperata
direttamente dalla tabella games, allora bisognerebbe anteporre al
path recuperato i necessari "parent directories" ("..") per risalire
fino alla working directory. */
?>