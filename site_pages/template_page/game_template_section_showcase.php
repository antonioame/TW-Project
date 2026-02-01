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
            <!--di default sia l'immagine che il video in focus non devono essere visibili--> 
            <img class="focus-hidden" src="" alt="img">
            <!--a quanto pare, i browser moderni permettono l'autoplay all'atto del caricamento della
            pagina solo ed unicamente se il video è muto. Anche steam da browser lo fa. Per questo motivo
            basta che inserisco l'attributo booleano muted che può essere però disattivabile dall'utente-->
            <video class="focus-hidden" muted controls><source src=""></video>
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

                
                    $mediaIndex = 0;

                    // se è video deve essere il primo a sinistra
                    // i video hanno la classe "video" per essere poi
                    // identificati dallo script js.
                    foreach($media as $value) {
                        if(fnmatch('*.mp4', basename($value))) {
                            $filepath =  $pathToWorkingDirectory . $value;          
                        
                            // Per evitare di rompere il layout dello slideshow nel caso non trovi nulla
                            if(!file_exists($filepath)) {
                                continue;
                            }

                            echo    "<div class=\"slideshow-card video\" data-card-index=\"" . $mediaIndex++ . "\">\n" .
                                        "<div class=\"card-content\">\n" .
                                        // preload serve a definire cosa viene caricato del video e quando, in particolare
                                        // con il valore "metadata" permette di scaricare solo il primo frame e le informazioni principali
                                        // come dimensioni e durata
                                            "<video class=\"video-thumbnail\" preload=\"metadata\">\n" .
                                                    "<source src=\"" . $filepath . "\" type=\"video/mp4\">\n" .
                                            "</video>\n" . 
                                        "</div>\n" .
                                    "</div>\n" ;                    
                        }                
                    }

                    
                    // le immagini vengono caricate dopo
                    foreach($media as $value) {
                        if(!fnmatch('*.mp4', basename($value))) {
                            $filepath =  $pathToWorkingDirectory . $value;          
                        
                            // Per evitare di rompere il layout dello slideshow nel caso non trovi nulla
                            if(!file_exists($filepath)) {
                                continue;
                            }

                            echo    "<div class=\"slideshow-card\" data-card-index=\"". $mediaIndex++ . "\">\n" .
                                        "<div class=\"card-content\">\n" .
                                            "<img src=\"" . $filepath . "\" alt=\"img\">\n" .
                                        "</div>\n" .
                                    "</div>\n" ;
                        }
                    }

                    /*
                    // Codice di prova da eliminare
                    for($i = 0; $i < 10; $i++) {
                        echo    "<div class=\"slideshow-card\" data-card-index=\"". $mediaIndex++ . "\">\n" .
                                    "<div class=\"card-content\">\n" .
                                        "<img src=\"" . $pathToWorkingDirectory . $game['cover_image'] . "\" alt=\"img\">\n" .
                                    "</div>" .
                                "</div>\n" ;
                    }
                    */
                ?>

            </div>
        </div>
    </div>
    
</div>