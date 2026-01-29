<?php
    include_once "../database/db_getgame.php"; // carica i dati del gioco

    $pathToWorkingDirectory = "../../";
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>ByteTheGames</title>

        <!-- questa è una libreria di icone presa direttamente da  w3schools
        tutte le icone sono che sono incluse in questa libreria vengono richiamate
        con la classe generale "fa" e poi un'altra classe come ad esempio "fa-cart-plus"-->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
        <link type="text/css" rel="stylesheet" href="./game_stylesheet.css">


    </head>
    <body>
        <!-- HEADER -->
        <?php # include_once "../main_page/header_not_autenticated.html" ?>

        <section class="body">
            <div class="section-showcase">
                <div class="subsection-game-brief">
                    <div class="game-brief-text">
                        <div class="cover-image">
                            <img src="<?php echo $pathToWorkingDirectory . $game['cover_image']; ?>" alt="cover image">
                        </div>

                        <h2><?php echo $game['title']; ?></h2>
                        <p><?php echo $game['brief_description']; ?></p>
                        <p>DATA DI RILASCIO: <?php echo $game['release_date']; ?></p>
                        <p>NOME DELLO SVILUPPATORE: <?php echo $game['developer']; ?><br>
                        NOME DELL'EDITORE: <?php echo $game['publisher']; ?></p>
                        
                    </div>
                    <div class="game-tags">
                        <p>Etichette per questo prodotto:</p>
                        
                        <div class="game-tags-pool">
                            <?php 
                                // game['genres'] non è un'array ma una stringa definita
                                // ad esempio in questo modo: "{Action,RPG,Adventure}"
                                // per usare il foreach abbiamo bisogno di scomporla in un array
                                // attraverso la funzione explode
                                $genres = explode(',', trim($game['genres'], '{}'));

                                foreach($genres as $value) {
                                    echo "<div class=\"game-tag\">" . $value . "</div>\n";
                                }
                            ?>
                        </div>
                    </div>
                </div>
                <div class="subsection-game-medias">
                    <!--parte dello slideshow di immagini e video-->
                    <div class="slideshow-focus">
                        <img src="" alt="img">
                    </div>
                    <div class="slideshow-container">

                        <!--Bottoni per la navigazione dello slideshow-->
                        <button class="slideshow-btn prev">&#10094</button>
                        <button class="slideshow-btn next">&#10095</button>

                        <div class="slideshow-track">      
                            
                            <?php 
                                $mediaIndex = 0;

                                // game['media'] non è un'array ma una stringa definita
                                // ad esempio in questo modo: "{URL1,URL2,URL3}"
                                // per usare il foreach abbiamo bisogno di scomporla in un array
                                // attraverso la funzione explode
                                $media = explode(',', trim($game['media'], '{}'));

                                /*
                                foreach($media as $value) {
                                    echo    "<div class=\"slideshow-card\" data-card=\"". $mediaIndex++ . "\">\n" .
                                                "<div class=\"card-content\">\n" .
                                                    "<img src=\"" . $pathToWorkingDirectory . $value . "\" alt=\"img\">\n" .
                                                "</div>" .
                                            "</div>\n" ;
                                }*/

                                // Codice di prova da eliminare
                                for($i = 0; $i < 10; $i++) {
                                    echo    "<div class=\"slideshow-card\" data-card-index=\"". $mediaIndex++ . "\">\n" .
                                                "<div class=\"card-content\">\n" .
                                                    "<img src=\"" . $pathToWorkingDirectory . $game['cover_image'] . "\" alt=\"img\">\n" .
                                                "</div>" .
                                            "</div>\n" ;
                                }
                            ?>

                        </div>
                    </div>
                </div>
            </div>
            
            <div class="section-review">
                <h2>La valutazione degli utenti</h2>
                <div class="stars">

                    <?php 
                        $numberRating = $game['rating'];
                        $rating = floor($game['rating'] / 10);

                        for($i = 1; $i <= 5; $i++) {
                            $htmlCode = "<span class=\"star\">\n";

                            $currRating = 2*$i;

                            if($currRating <= $rating) {
                                $htmlCode = $htmlCode . "<div class=\"fa fa-star-half\" style=\"color:var(--text-light);\"></div>\n" .
                                                        "<div class=\"fa fa-star\" style=\"color:var(--text-light);\"></div>\n";
                            } elseif($currRating-1 == $rating) {
                                $htmlCode = $htmlCode . "<div class=\"fa fa-star-half\" style=\"color:var(--text-light);\"></div>\n" .
                                                        "<div class=\"fa fa-star\"></div>\n";
                            } else {
                                $htmlCode = $htmlCode . "<div class=\"fa fa-star-half\"></div>\n" .
                                                        "<div class=\"fa fa-star\"></div>\n";
                            }

                            echo $htmlCode . "</span>\n";
                        }
                    
                        echo "<span style=\"color:var(--text-light);\">" . $numberRating . "</span>\n";
                    ?>

                </div>
            </div>

            <div class="section-info">
                <div class="subsection-game-long">
                    <h2>Informazioni aggiuntive sul gioco</h2>
                    <p>
                        <?php echo $game['long_description']; ?>
                    </p>
                </div>
                <div class="subsection-extra">
                    <div class="game-buying">
                        <div class="platform-selection">
                            <h3>Scegli una piattaforma:</h3>
                            <div class="platform-selection-pool">

                                <?php 
                                    // A quanto pare, PostgreSQL non mantiene i booleani come tali
                                    // bensì come stringhe: 't' = true, 'f' = false
                                    // Per questo motivo utilizzo il triplo uguale per constatare che sia una
                                    // stringa e che il suo valore sia 't'
                                    if($game['xbox_supported'] === 't') 
                                        echo "<div class=\"platform xbox\"><img src=\"" . $pathToWorkingDirectory . "/assets/logo_imgs/xbox_logo_light.png\" alt=\"Xbox\"></div>\n";
                                    if($game['playstation_supported'] === 't') 
                                        echo "<div class=\"platform playstation\"><img src=\"" . $pathToWorkingDirectory . "/assets/logo_imgs/playstation_logo_light.png\" alt=\"PlayStation\"></div>\n";
                                    if($game['pc_supported'] === 't') 
                                        echo "<div class=\"platform pc\"><img src=\"" . $pathToWorkingDirectory . "/assets/logo_imgs/pc_logo_light.png\" alt=\"PC\"></div>\n";
                                    if($game['nintendo_supported'] === 't') 
                                        echo "<div class=\"platform nintendo\"><img src=\"" . $pathToWorkingDirectory . "assets/logo_imgs/nintendo_logo_light.png\" alt=\"Nintendo\"></div>\n";
                                ?>
    
                            </div>
                        </div>
                        <div class="price">
                            <div class="price-value">
                                <?php echo $game['price']; ?>€
                                <span class="fa fa-tag"></span>
                            </div>
                            <!--fa fa-cart-plus è l'immagine del carrello-->
                            <button class="add-to-cart-btn"><span class="fa fa-cart-plus"></span>Aggiungi al carrello</button>
                        </div>
                    </div>
                    <div class="language-pool"> 
                        <h4>Lingue disponibili:</h4>
                        <?php 
                            echo "<ul class=\"languages\">\n";
 
                            $languages = explode(',', trim($game['languages'], '{}'));

                            foreach($languages as $value) {
                                echo "<li><p>" . $value ."</p></li>\n";
                            }

                            echo "</ul>\n";
                        ?>
                    </div>
                </div>
            </div>
        </section>
    
        <!-- FOOTER -->
        <?php include_once "../main_page/footer.html" ?>        

        
        <script src="game_script_slideshow.js"></script>
        <script src="game_script_platforms.js"></script>
    </body>
</html>