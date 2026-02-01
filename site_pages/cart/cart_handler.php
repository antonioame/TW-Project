<?php 
    session_start();
    include __DIR__ . "/../common_resources/php/database/db_connection.php";

    if(!isset($_SESSION['username'])) {
        // Per mostrare il popup di aggiunta al carrello
        // appena viene ricaricata la pagina
        $_SESSION['show-popup'] = true;

        // Redirect alla pagina chiamante
        header("Location: " . $_SERVER['HTTP_REFERER']); 
        exit;
    }

    // Aggiunta del prodotto al carrello
    if(isset($_POST['add-to-cart'])) {
        if(!isset($_SESSION['carrello'])) {
            $_SESSION['carrello'] = [];     // il carrello è un array di titoli
        }

        // $_SESSION['carrello'][] = $_POST['title'];
        $_SESSION['carrello'][] = [
            'title' => $_POST['title'],
            'platform' => $_POST['input-selected-platform']
        ];
        // Di conseguenza, ogni elemento del carrello sarà del tipo:
        // [
        //      0 => title: Forza Horizon, platform: xbox
        //      etc.
        // ]

        // Per mostrare il popup di aggiunta al carrello
        // appena viene ricaricata la pagina
        $_SESSION['show-popup'] = true;

        // Al fine di poter accedere all'ultimo gioco
        // aggiunto al carrello per poter impostare
        // l'immagine della piattaforma selezionata nel
        // popup di confermato inserimento nel carrello
        // del gioco in game_template.php, ho deciso
        // di conservare le informazioni necessarie in una
        // "variabile" temporanea nell'array delle informazioni
        // sulla sessione
        $_SESSION['last-added-game-selected-platform'] = $_POST['input-selected-platform'];

        // Redirect alla pagina chiamante
        header("Location: " . $_SERVER['HTTP_REFERER']); 
        exit;
    }

    // Rimozione del singolo prodotto dal carrello
    if(isset($_POST['remove-from-cart'])) {
        if(isset($_SESSION['carrello'][$_POST['index-of-product']])) {
            unset($_SESSION['carrello'][$_POST['index-of-product']]); 
            $_SESSION['carrello'] = array_values($_SESSION['carrello']);    // riordina il carrello per evitare
                                                                          // problemi con l'index-of-product  
        }

        if(count($_SESSION['carrello']) == 0) unset($_SESSION['carrello']);

        // Redirect alla pagina chiamante
        header("Location: " . $_SERVER['HTTP_REFERER']); 
        exit;
    }

    if(isset($_POST['checkout-done'])) {
        unset($_SESSION['carrello']);

        // Dopo aver ricaricato la pagina, in quanto viene fatta la redirezione dall'header sottostante
        // voglio che venga mostrato il toast (messaggio al lato dello schermo) di avvenuto pagamento
        $_SESSION['show-checkout-toast'] = true;

        // Redirect alla pagina chiamante
        header("Location: " . $_SERVER['HTTP_REFERER']); 
        exit;
    }
?>