<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ByteTheGames - By Gamers. For Gamers.</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <!-- HEADER -->
    <?php include_once "./header_not_autenticated.html" ?>

    <!-- SEZIONE PRINCIPALE CON VIDEO IN BACKGROUND -->
    <section class="hero">
        <div class="video-background">
            <video autoplay muted loop playsinline id="heroVideo">
                <source src="../../assets/hero-video.mp4" type="video/mp4">
            </video>
            <div class="video-overlay"></div>
        </div>
        <div class="hero-content">
            <div class="motto">
                <p class="by-gamers">By Gamers.</p>
                <p class="for-gamers">For Gamers.</p>
            </div>
            <div class="search-container">
                <input type="text" class="search-bar" placeholder="Cerca il tuo prossimo gioco">
                <button class="search-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="8"></circle>
                        <path d="m21 21-4.35-4.35"></path>
                    </svg>
                </button>
            </div>
        </div>
    </section>

    <!-- SEZIONE DEI GIOCHI IN EVIDENZA -->
    <section class="featured-games">
        <h2 class="section-title">Giochi in evidenza</h2>
        <div class="carousel-container">
            <!-- Bottone "Precedente" del carosello: muove la vista alla card precedente. -->
            <button class="carousel-btn prev" aria-label="Precedente">
                <!-- Icona SVG: freccia a sinistra. viewBox definisce il sistema di coordinate (24×24).
                     stroke="currentColor" permette di controllare il colore via CSS sul bottone. -->
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <!-- "d" usa comandi SVG: M = moveTo, l = lineTo relativo -->
                    <path d="M15 18l-6-6 6-6"/>
                </svg>
            </button>
            
            <div class="carousel">
                <div class="carousel-track">
                    <div class="game-card" data-game="0">
                        <img src="../../assets/game1.jpg" alt="The Witcher 3" class="game-image">
                        <video class="game-video" muted loop>
                            <source src="../../assets/game1-trailer.mp4" type="video/mp4">
                        </video>
                        <div class="game-info">
                            <h3 class="game-title">The Witcher 3</h3>
                        </div>
                    </div>
                    <div class="game-card" data-game="1">
                        <img src="../../assets/game2.jpg" alt="Cyberpunk 2077" class="game-image">
                        <video class="game-video" muted loop>
                            <source src="../../assets/game2-trailer.mp4" type="video/mp4">
                        </video>
                        <div class="game-info">
                            <h3 class="game-title">Cyberpunk 2077</h3>
                        </div>
                    </div>
                    <div class="game-card active" data-game="2">
                        <img src="../../assets/game3.jpg" alt="Red Dead Redemption 2" class="game-image">
                        <video class="game-video" muted loop>
                            <source src="../../assets/game3-trailer.mp4" type="video/mp4">
                        </video>
                        <div class="game-info">
                            <h3 class="game-title">Red Dead Redemption 2</h3>
                        </div>
                    </div>
                    <div class="game-card" data-game="3">
                        <img src="../../assets/game4.jpg" alt="Elden Ring" class="game-image">
                        <video class="game-video" muted loop>
                            <source src="../../assets/game4-trailer.mp4" type="video/mp4">
                        </video>
                        <div class="game-info">
                            <h3 class="game-title">Elden Ring</h3>
                        </div>
                    </div>
                    <div class="game-card" data-game="4">
                        <img src="../../assets/game5.jpg" alt="God of War" class="game-image">
                        <video class="game-video" muted loop>
                            <source src="../../assets/game5-trailer.mp4" type="video/mp4">
                        </video>
                        <div class="game-info">
                            <h3 class="game-title">God of War</h3>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottone "Successivo" del carosello: muove la vista alla card successiva.
                 Usa le stesse convenzioni del bottone precedente per accessibilità e stile. -->
            <button class="carousel-btn next" aria-label="Successivo">
                <!-- Icona SVG: freccia a destra; rimane scalabile e stilabile via CSS. -->
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <!-- Path che disegna la chevron (indicatore grafico) verso destra. -->
                    <path d="M9 18l6-6-6-6"/>
                </svg>
            </button>
        </div>
        
        <!-- BARRA DI PROGRESSO -->
        <div class="progress-container">
            <div class="progress-dots">
                <span class="dot"></span>
                <span class="dot"></span>
                <span class="dot active"></span>
                <span class="dot"></span>
                <span class="dot"></span>
            </div>
            <div class="progress-bar">
                <div class="progress-fill"></div>
            </div>
        </div>
    </section>

    <!-- SEZIONE CATEGORIE -->
    <section class="browse-categories">
        <h2 class="section-title">Sfoglia per categoria</h2>
        <div class="categories-grid">
            <a href="#" class="category-card">
                <div class="category-overlay"></div>
                <span class="category-name">Action</span>
            </a>
            <a href="#" class="category-card">
                <div class="category-overlay"></div>
                <span class="category-name">RPG</span>
            </a>
            <a href="#" class="category-card">
                <div class="category-overlay"></div>
                <span class="category-name">Adventure</span>
            </a>
            <a href="#" class="category-card">
                <div class="category-overlay"></div>
                <span class="category-name">Sports</span>
            </a>
            <a href="#" class="category-card">
                <div class="category-overlay"></div>
                <span class="category-name">Strategy</span>
            </a>
            <a href="#" class="category-card">
                <div class="category-overlay"></div>
                <span class="category-name">Horror</span>
            </a>
            <a href="#" class="category-card">
                <div class="category-overlay"></div>
                <span class="category-name">Racing</span>
            </a>
            <a href="#" class="category-card">
                <div class="category-overlay"></div>
                <span class="category-name">Indie</span>
            </a>
            <a href="#" class="category-card">
                <div class="category-overlay"></div>
                <span class="category-name">Simulation</span>
            </a>
            <a href="#" class="category-card">
                <div class="category-overlay"></div>
                <span class="category-name">FPS</span>
            </a>
        </div>
    </section>

    <!-- FOOTER -->
    <?php include_once "./footer.html" ?>

    <script src="script.js"></script>
</body>
</html>
