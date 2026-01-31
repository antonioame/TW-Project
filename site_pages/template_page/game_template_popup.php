<div class="popup-add-to-cart">
    <?php 
        // Il popup viene generato quando viene premuto il pulsante di 
        // aggiunta al carrello
        // Tuttavia in base a se l'utente è loggato o meno allora deve
        // essere presentato un popup diverso

        //Utente non autenticato
        if(!isset($_SESSION['username'])) :
    ?>

    <h2>ALT! Non sei un utente autenticato</h2>
    <div class="popup-actions">
        <div id="close-button" onclick="closePopup()">&times;</div>
        <button id="signup-button" onclick="window.location.href = '<?php echo $pathToWorkingDirectory . 'site_pages/login_page/login_page.html?signup' ?>'" >Registrati</button>
        <button id="login-button" onclick="window.location.href = '<?php echo $pathToWorkingDirectory . 'site_pages/login_page/login_page.html' ?>'" >Effettua il login</button>
    </div>

    <!-- Ulteriore modo per circonadare codice html in php, senza abusare di echo -->
    <?php 
        endif; 
        if(isset($_SESSION['username'])) :
    ?>

    <h2>Il gioco è stato inserito nel carrello!</h2>
    <div class="popup-game-brief"> 
        <?php echo "<img src=\"" . $pathToWorkingDirectory . $game['cover_image'] . "\"alt=\"img\">" ?>
        <div class="popup-game-info">
            <?php 
                echo $game['title'];
                echo "<img src=\"" . $pathToWorkingDirectory . "assets/logo_imgs/" . $_SESSION['last-added-game-selected-platform'] . "_logo_light.png" . "\" alt=\"img\">" ;
                unset($_SESSION['last-added-game-selected-platform']);
            ?>
        </div>
        <div class="popup-price">
            <?php echo $game['price']; ?>€
            <span class="fa fa-tag"></span>  
        </div>
    </div>
    <div class="popup-actions">
        <div id="close-button" onclick="closePopup()">&times;</div>
        <button id="continue-shopping-button" onclick="closePopup()">Fai altri acquisti</button>
        <button id="go-to-cart-button" onclick="window.location.href = '<?php echo $pathToWorkingDirectory . 'site_pages/cart/cart_page.php' ?>'">Vai al carrello (<?php echo isset($_SESSION['carrello']) ? count($_SESSION['carrello']) : 0; ?>)</button>
    </div>

    <!-- Ulteriore modo per circonadare codice html in php, senza abusare di echo -->
    <?php endif; ?>
</div>