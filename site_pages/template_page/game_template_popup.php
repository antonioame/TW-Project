<div class="popup-add-to-cart">
    <?php 
        // Il popup viene generato quando viene premuto il pulsante di 
        // aggiunta al carrello
        // Tuttavia in base a se l'utente è loggato o meno allora deve
        // essere presentato un popup diverso

        //Supponiamo l'utente autenticato
        

    ?>

    <h2>Il gioco è stato inserito nel carrello!</h2>
    <div class="popup-game-brief"> 
        <?php echo "<img src=\"" . $pathToWorkingDirectory . $game['cover_image'] . "\"alt=\"img\">" ?>
        <div class="popup-game-info">
            <?php 
                echo $game['title']; 
                echo "<img src=\"\" alt=\"img\">" ;
            ?>
        </div>
        <div class="popup-price">
            <?php echo $game['price']; ?>€
            <span class="fa fa-tag"></span>  
        </div>
    </div>
    <div class="popup-actions">
        <div id="close-button" onclick="closePopup()">&times;</div>
        <button id="continue-shopping-button">Fai altri acquisti</button>
        <button id="go-to-cart-button">Vai al carrello (numero)</button>
    </div>
</div>