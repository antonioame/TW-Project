<?php
    // Avvia la sessione per poter accedere ai dati dell'utente
    session_start();
    
    include_once "./cart_service.php"; // carica i dati del gioco

    $pathToWorkingDirectory = "../../";
    $pathRelativeToCartHandler = "site_pages/cart/cart_handler.php";

    $games = array_column($cart, 'game');
    $platforms = array_column($cart, 'platform');
?>
<!DOCTYPE html>
<html lang="it">
    <head>
        <meta charset="UTF-8">
        <title>Carrello | ByteTheGames</title>

        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <meta name="description" content="Il tuo carrello">
        <meta name="author" content="Francesco Vecchione">
        <meta name="application-name" content="ByteTheGames">
        <meta name="copyright" content="Copyright 2026 - DIEM - UNISA">
        <meta name="language" content="Italian">
        <meta name="robots" content="noindex, nofollow">

        <link rel="icon" type="image/x-icon" href="../../assets/site_media/favicon.ico">

        <!-- Jersey 10 per il nome del sito (da Google Fonts) -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Jersey+10&display=swap" rel="stylesheet">
        
        <!-- questa è una libreria di icone presa direttamente da  w3schools
        tutte le icone sono che sono incluse in questa libreria vengono richiamate
        con la classe generale "fa" e poi un'altra classe come ad esempio "fa-cart-plus"-->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
        <link tyoe="text/css" rel="stylesheet" href="<?php echo $pathToWorkingDirectory . "site_pages/main_page/header_autenticated_stylesheet.css" ?>">
        <link type="text/css" rel="stylesheet" href="./cart_stylesheet.css">
        <link rel="stylesheet" href="../common_resources/css/alert.css">
        <link type="text/css" rel="stylesheet" href="<?php echo $pathToWorkingDirectory . "site_pages/main_page/footer_stylesheet.css" ?>">

    </head>
    <body>

        <div class="base-layer">

            <?php include_once $pathToWorkingDirectory . "site_pages/main_page/header_autenticated.php" ?>
            <style> 
                .btn-cart { display: none; }        /* Non serve che venga mostrato il bottone per andare al carrello */
            </style>

            <section class="body-section">
                <div class="navigation-section">
                    <button id="return-to-main-page-btn" onclick="window.location.href = '<?php echo $pathToWorkingDirectory . 'site_pages/main_page/index.php' ?>'">Ritorna alla main page</button>
                </div>

                <div class="main-container">
                    <div class="cart-container">
                        <h2>Il tuo carrello</h2>

                        <?php 
                            if(isset($_SESSION['carrello'])) :
                                foreach($games as $index => $game) :
                        ?>

                            <div class="cart-entry">
                                <img src="<?php echo $pathToWorkingDirectory . $game['cover_image'] ?>" class="cart-entry-cover-image" alt="img">
                                <div class="cart-entry-brief">
                                    <h3><?php echo $game['title'] ?></h3>        
                                    <img src="<?php echo $pathToWorkingDirectory . "assets/logo_imgs/" . $platforms[$index] . "_logo_light.png" ?>" class="cart-entry-platform-image" alt="img">
                                </div>
                                <form method="POST" id="remove-from-cart-form" action="<?php echo $pathToWorkingDirectory . $pathRelativeToCartHandler; ?>"> 
                                    <input type="hidden" name="title" value="<?php echo $game['title']; ?>">
                                    <input type="hidden" name="index-of-product" value="<?php echo $game['index-of-product']; ?>">
                                    <button id="remove-btn" name="remove-from-cart">Rimuovi</button>
                                </form>
                                <div class="cart-entry-price">
                                    <?php echo $game['price'] ?>€
                                    <span class="fa fa-tag"></span>
                                </div>
                            </div>

                        <?php 
                                endforeach;
                            endif;
                            if(!isset($_SESSION['carrello'])) {
                                echo "<h1>Non c'è nulla qui T_T </h1>\n";
                            }
                        ?>

                    </div>
                    <div class="buying-section">
                        <div class="buying-subsection">
                            <div class="buying-brief">

                                <?php 
                                    foreach($games as $game) :
                                ?>
                                
                                <div class="price-entry">
                                    <p class="game-name"><?php echo $game['title'] ?></p><p class="single-price"><?php echo $game['price'] ?>€</p>
                                </div>       
                                
                                <?php 
                                    endforeach;
                                ?>

                                <hr>
                                <div class="total-price-container">
                                    <h4>Totale:</h4>
                                    <span><h4>
                                        <?php 
                                            $total = 0;

                                            foreach($games as $game) {
                                                $total += $game['price'];
                                            }

                                            echo $total . "€";
                                        ?>
                                    </h4></span>
                                </div>
                            </div>
                            <form class="pay-btn-container" method="POST" action="<?php echo $pathToWorkingDirectory . $pathRelativeToCartHandler; ?>">
                                <input type="hidden" name="checkout-done" value="checkout">
                                <button type="submit" id="pay-btn" <?php if(!isset($_SESSION['carrello'])) echo "disabled"?>>
                                    Procedi al pagamento
                                </button>
                            </form>
                        </div>  
                    </div>
                </div>

            </section>

            <!-- FOOTER -->
            <?php include_once $pathToWorkingDirectory . "site_pages/main_page/footer.html" ?> 
        </div>
            
            <script type="module"> // Definito come modulo per far funzionare l'import 
                <?php 
                    // Quando viene ricaricata la pagina, viene mostrato il toast che notifica l'avvenuto ordine
                    // show-checkout-toast è valorizzata dal form con il bottone #pay-btn di submit
                    if(isset($_SESSION['show-checkout-toast']) && $_SESSION['show-checkout-toast']) :
                ?>
                import { showToast } from "../common_resources/javascript/alert";

                document.addEventListener('DOMContentLoaded', function() {
                    showToast("Ordine completato con successo", "success");
                    setTimeout(() => { window.location.href = "../main_page/index.php"; }, 4000);
                });
                <?php
                    unset($_SESSION['show-checkout-toast']);
                    endif;
                ?>       
            </script>
    </body>
</html>