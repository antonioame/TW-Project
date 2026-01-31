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
                            echo "<div class=\"platform\" data-platform=\"xbox\"><img src=\"" . $pathToWorkingDirectory . "/assets/logo_imgs/xbox_logo_light.png\" alt=\"Xbox\"></div>\n";
                        if($game['playstation_supported'] === 't') 
                            echo "<div class=\"platform\" data-platform=\"playstation\"><img src=\"" . $pathToWorkingDirectory . "/assets/logo_imgs/playstation_logo_light.png\" alt=\"PlayStation\"></div>\n";
                        if($game['pc_supported'] === 't') 
                            echo "<div class=\"platform\" data-platform=\"pc\"><img src=\"" . $pathToWorkingDirectory . "/assets/logo_imgs/pc_logo_light.png\" alt=\"PC\"></div>\n";
                        if($game['nintendo_supported'] === 't') 
                            echo "<div class=\"platform\" data-platform=\"nintendo\"><img src=\"" . $pathToWorkingDirectory . "assets/logo_imgs/nintendo_logo_light.png\" alt=\"Nintendo\"></div>\n";
                    ?>

                </div>
            </div>
            <div class="price">
                <div class="price-value">
                    <?php echo $game['price']; ?>€
                    <span class="fa fa-tag"></span>
                </div>
                <!--Al fine di poter notificare dell'avvenuto inserimento nel carrello al server,
                inglobiamo in un form il bottone che deve essere di tipo submit. Inoltre il form 
                deve anche avere un tag input che deve avere il valore da passare al server. Chiaramente
                tale tag deve essere nascosto in quanto non vogliamo che l'utente modifichi il valore-->
                <form method="POST" id="add-to-cart-form" action="<?php echo $pathToWorkingDirectory . $pathRelativeToCartHandler; ?>"> 
                    <input type="hidden" name="title" value="<?php echo $game['title']; ?>"> 
                    <input type="hidden" name="input-selected-platform">              
                    <button type="submit" name="add-to-cart" class="add-to-cart-btn">
                        <!--fa fa-cart-plus è l'immagine del carrello
                        l'utilizzo dell'attributo onclick è l'equivalente html di
                        associare un EventListener a questo elemento-->
                        <span class="fa fa-cart-plus"></span>Aggiungi al carrello
                    </button>
                </form>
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