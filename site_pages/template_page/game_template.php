<?php
    session_start();
    include_once "../common_resources/php/database/db_getgame.php"; // carica i dati del gioco

    $pathToWorkingDirectory = "../../";         // Non utilizzo $_SERVER['DOCUMENT_ROOT'] in quanto nel mio caso (Francesco Vecchione), la working directory non corrisponde
                                                // al root document.
    $pathRelativeToCartHandler = "site_pages/cart/cart_handler.php";
?>
<!DOCTYPE html>
<html lang="it">
    <head>
        <meta charset="UTF-8">
        <title><?php echo $game['title'] ?> | ByteTheGames </title>
        
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <meta name="description" content="Pagina descrittiva del prodotto">
        <meta name="author" content="Francesco Vecchione">
        <meta name="application-name" content="ByteTheGames">
        <meta name="copyright" content="Copyright 2026 - DIEM - UNISA">
        <meta name="language" content="Italian">
        <meta name="robots" content="index, follow"> 
        <!-- (Questi servono per dire se spider e crawler devono indicizzare la pagina. 
        In generale vanno indicizzate solo la home il catalogo e il singolo gioco. 
        Per le altre va noindex e nofollow) -->

        <link rel="icon" type="image/x-icon" href="../../assets/site_media/favicon.ico">

        <!-- Jersey 10 per il nome del sito (da Google Fonts) -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Jersey+10&display=swap" rel="stylesheet">
        
        <!-- questa è una libreria di icone presa direttamente da  w3schools
        tutte le icone sono che sono incluse in questa libreria vengono richiamate
        con la classe generale "fa" e poi un'altra classe come ad esempio "fa-cart-plus"-->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

        <link type="text/css" rel="stylesheet" href="<?php echo $pathToWorkingDirectory . "site_pages/main_page/header_base_stylesheet.css" ?>">
        <?php if(!isset($_SESSION['username'])) : ?>
            <link type="text/css" rel="stylesheet" href="<?php echo $pathToWorkingDirectory . "site_pages/main_page/header_not_authenticated_stylesheet.css" ?>">
        <?php 
            endif;
            if(isset($_SESSION['username'])) :
        ?>
            <link type="text/css" rel="stylesheet" href="<?php echo $pathToWorkingDirectory . "site_pages/main_page/header_authenticated_stylesheet.css" ?>">
        <?php endif; ?>

        <link type="text/css" rel="stylesheet" href="./game_stylesheet.css">
        <link type="text/css" rel="stylesheet" href="./game_stylesheet_section_showcase.css">
        <link type="text/css" rel="stylesheet" href="./game_stylesheet_section_review.css">
        <link type="text/css" rel="stylesheet" href="./game_stylesheet_section_info.css">
        <link type="text/css" rel="stylesheet" href="./game_stylesheet_popup.css">

        <link type="text/css" rel="stylesheet" href="<?php echo $pathToWorkingDirectory . "site_pages/main_page/footer_stylesheet.css" ?>">
    </head>
    <body>

        <div class="base-layer">
            <!-- HEADER -->
            <?php # 
                if(!isset($_SESSION['username'])) {
                    include_once $pathToWorkingDirectory . "site_pages/main_page/header_not_authenticated.html"; 
                } else {
                    include_once $pathToWorkingDirectory . "site_pages/main_page/header_authenticated.php";
                }
            ?>

            <section class="body-section">
                <?php include_once "./game_template_section_showcase.php" ?>
                
                <?php include_once "./game_template_section_review.php" ?>

                <?php include_once "./game_template_section_info.php" ?>
                
            </section>

            <!-- FOOTER -->
            <?php include_once $pathToWorkingDirectory . "site_pages/main_page/footer.html" ?>        
        </div>
        
        <!-- OVERLAY e POP-UP --> 
        <div class="overlay hidden">
            
            <?php include_once "./game_template_popup.php" ?>

        </div>
        
        <script src="<?php echo $pathToWorkingDirectory . "site_pages/main_page/header_script.js" ?>"></script>
        <script src="game_script_slideshow.js"></script>
        <script src="game_script_platforms.js"></script>
        <script src="game_script_popup.js"></script>
        <script>
            // Al fine di essere aggiornato del numero di elementi presenti all'interno del
            // carrello, deve essere ricaricata la pagina. Tuttavia, dopo essere stata ricaricata
            // la pagina deve mostrare il popup di confermata aggiunta al carrello
            <?php 
                if(isset($_SESSION['show-popup']) && $_SESSION['show-popup']) :
            ?>
            document.addEventListener('DOMContentLoaded', function() {
                showPopup();
            });
            <?php
                unset($_SESSION['show-popup']);
                endif;
            ?>
        </script>
        
    </body>
</html>