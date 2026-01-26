<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>placeholder</title>

        <!-- questa è una libreria di icone presa direttamente da  w3schools-->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
        <link type="text/css" rel="stylesheet" href="./game_stylesheet.css">
    </head>
    <body>
        <!-- HEADER -->
        <?php # include_once "../main_page/header.html" ?>

        <body>
            <div class="section-showcase">
                <div class="subsection-game-brief">
                    <div class="game-brief-text">
                        <!--esempio che rimuoverò-->
                        <h2>Placeholder</h2>
                        <p>Placeholder</p>
                        <p>DATA DI RILASCIO: placeholder<br><br>
                        NOME DELLO SVILUPPATORE: Placeholder<br>
                        NOME DELL'EDITORE: Placeholder</p>
                        
                    </div>
                    <div class="game-tags">
                        <p>Etichette per questo prodotto:</p>
                        
                        <!--esempio che rimuoverò-->
                        <div class="game-tag">Placeholder</div>
                        <div class="game-tag">Placeholder</div>
                        <div class="game-tag">Placeholder</div>
                        <div class="game-tag">Placeholder</div>                        
                        <div class="game-tag">Placeholder</div>
                        <div class="game-tag">Placeholder</div>

                    </div>
                </div>
                <div class="subsection-game-medias">
                    <!--parte del carosello di immagini e video-->
                    <div class="slideshow-focus">
                        <!--numero di immagini recuperato dal database-->
                        <img src="../../assets/template_image.jpg" alt="img">
                    </div>
                    <div class="slideshow-container">

                        <!--Bottoni per la navigazione dello slideshow-->
                        <button class="slideshow-btn prev">&#10094</button>
                        <button class="slideshow-btn next">&#10095</button>

                        <div class="slideshow-track">
                            <!--esempio che rimuoverò-->
                            <div class="slideshow-card" data-card="0">
                                <div class="card-content">
                                    <img src="../../assets/template_image.jpg" alt="img">
                                </div>
                            </div>

                            <div class="slideshow-card">
                                <div class="card-content" data-card="1">
                                    <img src="../../assets/template_image.jpg" alt="img">
                                </div>
                            </div>    
                        
                            
                            <!--esempio che rimuoverò-->
                            <div class="slideshow-card">
                                <div class="card-content" data-card="2">
                                    <img src="../../assets/template_image.jpg" alt="img">
                                </div>
                            </div>

                            <div class="slideshow-card">
                                <div class="card-content" data-card="3">
                                    <img src="../../assets/template_image.jpg" alt="img">
                                </div>
                            </div>

                            
                            <!--esempio che rimuoverò-->
                            <div class="slideshow-card">
                                <div class="card-content" data-card="4">
                                    <img src="../../assets/template_image.jpg" alt="img">
                                </div>
                            </div>

                            <div class="slideshow-card">
                                <div class="card-content" data-card="5">
                                    <img src="../../assets/template_image.jpg" alt="img">
                                </div>
                            </div>

                            
                            <!--esempio che rimuoverò-->
                            <div class="slideshow-card">
                                <div class="card-content" data-card="6">
                                    <img src="../../assets/template_image.jpg" alt="img">
                                </div>
                            </div>

                            <div class="slideshow-card">
                                <div class="card-content" data-card="7">
                                    <img src="../../assets/template_image.jpg" alt="img">
                                </div>
                            </div>

                            
                            <!--esempio che rimuoverò-->
                            <div class="slideshow-card">
                                <div class="card-content" data-card="8">
                                    <img src="../../assets/template_image.jpg" alt="img">
                                </div>
                            </div>

                            <div class="slideshow-card">
                                <div class="card-content" data-card="9">
                                    <img src="../../assets/template_image.jpg" alt="img">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="section-review">
                <h2>La valutazione degli utenti</h2>
                <div class="stars">
                    <span class="fa fa-star"></span>
                    <span class="fa fa-star"></span>
                    <span class="fa fa-star"></span>
                    <span class="fa fa-star"></span>
                    <span class="fa fa-star"></span>
                </div>
            </div>

            <div class="section-info">
                <div class="subsection-game-long">
                    <h2>Informazioni aggiuntive sul gioco</h2>
                    <p>placeholder</p>
                </div>
                <div class="subsection-game-buying">
                    <div class="platform-selection">
                        <h3>Scegli una piattaforma</h3>
                        <div class="platform">Placeholder</div>
                        <div class="platform">Placeholder</div>
                        <div class="platform">Placeholder</div>
                        <div class="platform">Placeholder</div>
                    </div>
                    <div class="price">
                        <h3>Prezzo</h3>
                        <p>Placeholder</p>
                        <p>Aggiungi al carrello</p>
                    </div>
                </div>
            </div>
        </body>

        <!-- FOOTER -->
        <?php # include_once "../main_page/footer.html" ?>

        <script src="game_script.js"></script>
    </body>
</html>