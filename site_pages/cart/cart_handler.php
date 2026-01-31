<?php 
    session_start();
    include __DIR__ . "/../common_resources/php/database/db_connection.php";

    // Aggiunta del prodotto al carrello
    if(isset($_POST['add-to-cart'])) {
        if(!isset($_SESSION['carrello'])) {
            $_SESSION['carrello'] = [];     // il carrello è un array di titoli
        }

        $_SESSION['carrello'][] = $_POST['title'];
        

        // Per mostrare il popup di aggiunta al carrello
        // appena viene ricaricata la pagina
        $_SESSION['show-popup'] = true;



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

        // Redirect alla pagina chiamante
        header("Location: " . $_SERVER['HTTP_REFERER']); 
        exit;
    }
?>