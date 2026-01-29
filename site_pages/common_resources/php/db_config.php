<?php

$host = "localhost";
$port = "5432";
$dbname = "postgres";
$user = "www";
$password = "www";

$conn_string = "host=$host port=$port dbname=$dbname user=$user password=$password";

// Connessione con or die
$dbconn = pg_connect($conn_string) or die("Errore critico: Impossibile connettersi al database.");
?>