<?php
// Avvio della sessione per poterla chiudere correttamente
session_start();

// Rimuove tutte le variabili di sessione
session_unset();

// Distrugge definitivamente la sessione
session_destroy();

// Messaggio di conferma per il frontend
echo "successo: Sessione terminata correttamente";
?>