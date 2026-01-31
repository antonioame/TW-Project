<?php
    session_start();
    include_once __DIR__ . "/../common_resources/php/database/db_connection.php";

    $cart = [];

    // Recupero giochi nel carrello
    if(isset($_SESSION['carrello'])) {
        
        $titles = $_SESSION['carrello'];
        // l'array del carrello è formato in questo modo:
        //      0 => title
        //      1 => title 
        //      etc.
        // per questo motivo abbiamo bisogno di fare più passaggi per poter
        // fare una query

        // Preventivamente, se non c'è nulla nel carrello, non faccio alcuna
        // elaborazione
        if(empty($titles)) {
            return;
        }

        $uniqueTitles = array_unique($titles);
        // Per come è implementato il carrello è possibile introdurre duplicati
        // di ogni gioco, supponiamo ad esempio di voler comprare uno stesso gioco
        // più volte: 
        //      $_SESSION['carrello'] = [ 
        //              0 => "COD",
        //              1 => "COD"
        //      ];
        // la funzione array_unique restituisce un array con senza VALORI duplicati
        // proprio ciò che fa al caso nostro
            
        $indexes = [];  // indici del tipo $1, $2 etc. Servono per la query

        foreach($uniqueTitles as $index => $title) {
            $indexes[] = '$' . ($index + 1);        // I parametri delle query iniziano sempre da $1, NON da $0
        }

        // in questo modo la stringa di query sarà così:
        // SELECT * FROM games WHERE title IN ($1, $2, $3, ...);
        // A ciascun $1 corrisponde un elemento dell'array titles
        $query = "SELECT * FROM games WHERE title IN (" . implode(',', $indexes) . ");";
        pg_prepare($db, "getAllUniqueGamesInCart", $query);
        $result = pg_execute($db, "getAllUniqueGamesInCart", $uniqueTitles);
        if(!$result) {
            die("Errore query per i giochi nel carrello: " . pg_last_error($db));      // in debug
        }

        // non uso pg_fetch_assoc perchè devo prendere più righe
        $rows = pg_fetch_all($result); 
        
        // indicizza i risultati in base al titolo
        // questo permette di accedere alla riga del gioco
        // in base al titolo
        $rowsByTitle = [];
        foreach($rows as $row) {
            $rowsByTitle[$row['title']] = $row;
        }

        // In questo modo posso ricostruire i duplicati
        // si ricordi che titles è il carrello dei soli titoli
        // con duplicati all'interno
        // cart invece è il carrello con tutte righe recupeate
        // dal db, assieme ai duplicati
        foreach($titles as $index => $title) {
            if(isset($rowsByTitle[$title])) {
                $row = $rowsByTitle[$title];
                $row['index-of-product'] = $index;  // Oltre ai campi provenienti dal db
                                                    // aggiungo questo ulteriore indice per
                                                    // tenere conto della posizione dell'elemento
                                                    // all'interno dell'array $_SESSION['carrello']
                $cart[] = $row;
            }
        }
    }
?>

<?php
/*
        $indexes = [];
        $titles = [];

        foreach($cartTiltes as $index => $title) {
            $indexes[] = '$' . ($index + 1);
            $titles[] = $title;
        }

        if(empty($titles)) {
            return;
        }

        // in questo modo la stringa di query sarà così:
        // SELECT * FROM games WHERE title IN ($1, $2, $3, ...);
        // A ciascun $1 corrisponde un elemento dell'array titles
        $queryCart = "SELECT * FROM games WHERE title IN (" . implode(',', $indexes) . ");";
        pg_prepare($db, "getAllGamesInCart", $queryCart);
        $result = pg_execute($db, "getAllGamesInCart", $titles);
        if(!$result) {
            die("Errore query per i giochi nel carrello: " . pg_last_error($db));      // in debug
        }
        
        // non uso pg_fetch_assoc perchè devo prendere più righe
        $cart = pg_fetch_all($result);
*/
?>