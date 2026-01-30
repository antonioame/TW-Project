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
                <!--fa fa-cart-plus è l'immagine del carrello
                l'utilizzo dell'attributo onclick è l'equivalente html di
                associare un EventListener a questo elemento-->
                <button class="add-to-cart-btn" onclick="showPopup()"><span class="fa fa-cart-plus"></span>Aggiungi al carrello</button>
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