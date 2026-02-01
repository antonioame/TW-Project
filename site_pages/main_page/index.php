<?php
// Avvia la sessione per verificare se l'utente è loggato
session_start();

// Include il file di connessione al database PostgreSQL
require_once __DIR__ . "/../common_resources/php/database/db_connection.php";

// Inizializza un array vuoto per memorizzare i dati dei giochi
$games = [];

// Tenta di recuperare i 5 giochi con il rating più alto dal database
try {
    $query = "SELECT title, cover_image, rating FROM public.games ORDER BY rating DESC LIMIT 5";
    $result = @pg_query($db, $query);

    // Se la query è riuscita, il codice popola l'array dei giochi
    if ($result) {
        while ($row = pg_fetch_assoc($result)) {
            $games[] = $row;
        }
        // Libera le risorse della query eseguita
        pg_free_result($result);
    }
} catch (Exception $e) {
    // Il codice ignora gli errori di connessione al database
}

// Se non sono stati recuperati giochi dal database, il codice utilizza dati hardcoded come fallback
if (empty($games)) {
    $games = [
        ['title' => 'Call of Duty: Black Ops 7', 'cover_image' => 'assets/games_media/Call_of_Duty_Black_Ops_7/main.jpg', 'rating' => '85'],
        ['title' => 'Dead by Daylight', 'cover_image' => 'assets/games_media/Dead_by_Daylight/main.jpg', 'rating' => '82'],
        ['title' => 'Red Dead Redemption 2', 'cover_image' => 'assets/games_media/Red_Dead_Redemption_2/main.jpg', 'rating' => '97'],
        ['title' => 'Forza Horizon 6', 'cover_image' => 'assets/games_media/Forza_Horizon_6/main.jpg', 'rating' => '88'],
        ['title' => 'Geometry Dash', 'cover_image' => 'assets/games_media/Geometry_Dash/main.jpg', 'rating' => '78'],
    ];
}

// Funzione che genera il percorso del trailer a partire dal percorso della copertina
function getTrailerPath($coverImagePath) {
    // Il codice sostituisce "main.jpg" con "trailer.mp4" nello stesso percorso
    return str_replace('main.jpg', 'trailer.mp4', $coverImagePath);
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home | ByteTheGames</title>

    <meta name="description" content="Scopri una favolosa selezione di videogiochi">
    <meta name="author" content="Antonio Ametrano">
    <meta name="application-name" content="ByteTheGames">
    <meta name="copyright" content="Copyright 2026 - DIEM - UNISA">
    <meta name="language" content="Italian">
    <meta name="robots" content="index, follow">

    <link rel="icon" type="image/x-icon" href="../../assets/site_media/favicon.ico">
    <!-- Jersey 10 per il nome del sito (da Google Fonts) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Jersey+10&display=swap" rel="stylesheet">
    <!-- Variabili CSS globali -->
    <link rel="stylesheet" href="../common_resources/css/general_style.css">
    <link rel="stylesheet" href="styles.css">
    <!-- Include il frammento HTML dell'header appropriato in base allo stato di login dell'utente (per la sessione corrente) -->
    <?php if (isset($_SESSION['username'])): ?>
        <link rel="stylesheet" href="header_autenticated_stylesheet.css">
    <?php else: ?>
        <link rel="stylesheet" href="header_not_autenticated_stylesheet.css">
    <?php endif; ?>
</head>
<body>
    <!-- HEADER -->
    <?php 
    if (isset($_SESSION['username'])) {
        include_once "./header_autenticated.php";
    } else {
        include_once "./header_not_autenticated.html";
    }
    ?>

    <!-- SEZIONE PRINCIPALE CON VIDEO IN BACKGROUND -->
    <section class="hero">
        <div class="video-background">
            <video autoplay muted loop playsinline id="heroVideo">
                <source src="../../assets/site_media/main_page_video.mp4" type="video/mp4">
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
                    <?php 
                    // Itera su ogni gioco nell'array per generare una card nel carosello
                    foreach ($games as $index => $game) {
                        // Assegna la classe "active" alla prima card (indice 0)
                        $activeClass = ($index === 0) ? 'active' : '';
                        // Genera il percorso del trailer sostituendo main.jpg con trailer.mp4
                        $trailerPath = getTrailerPath($game['cover_image']);
                        // Genera l'elemento HTML della card con attributo data-game per identificazione e data-title per il nome del gioco
                        echo '<div class="game-card ' . $activeClass . '" data-game="' . $index . '" data-title="' . htmlspecialchars($game['title']) . '" style="cursor: pointer;">';
                        // Inserisce l'immagine di copertina (con protezione da injection)
                        echo '  <img src="../../' . htmlspecialchars($game['cover_image']) . '" alt="' . htmlspecialchars($game['title']) . '" class="game-image">';
                        // Genera l'elemento video con autoplay, loop e precaricamento
                        echo '  <video class="game-video" muted loop playsinline preload="auto">';
                        // Specifica il percorso del trailer video
                        echo '    <source src="../../' . htmlspecialchars($trailerPath) . '" type="video/mp4">';
                        echo '  </video>';
                        // Aggiunge la sezione informazioni con il titolo del gioco
                        echo '  <div class="game-info">';
                        echo '    <h3 class="game-title">' . htmlspecialchars($game['title']) . '</h3>';
                        echo '  </div>';
                        echo '</div>';
                    }
                    ?>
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
                <?php 
                // Genera un numero di indicatori puntini uguale al numero di giochi nel carosello
                for ($i = 0; $i < count($games); $i++) {
                    // Assegna la classe "active" al primo puntino
                    $activeClass = ($i === 0) ? 'active' : '';
                    // Crea un elemento span per ogni gioco nella lista
                    echo '<span class="dot ' . $activeClass . '"></span>';
                }
                ?>
            </div>
            <div class="progress-bar">
                <div class="progress-fill"></div>
            </div>
        </div>
    </section>

    <!-- SEZIONE CATEGORIE -->
    <section class="browse-categories" id="browse-categories">
        <!-- id "browse-categories" permette l'ancoraggio dal footer -->
        <h2 class="section-title">Sfoglia per categoria</h2>
        <div class="categories-grid">
            <a href="../products/products.php?genre=Action" class="category-card" style="background-image: url('../../assets/site_media/genre_covers/action.png');">
                <div class="category-overlay"></div>
                <span class="category-name">Action</span>
            </a>
            <a href="../products/products.php?genre=RPG" class="category-card" style="background-image: url('../../assets/site_media/genre_covers/rpg.png');">
                <div class="category-overlay"></div>
                <span class="category-name">RPG</span>
            </a>
            <a href="../products/products.php?genre=Adventure" class="category-card" style="background-image: url('../../assets/site_media/genre_covers/adventure.png');">
                <div class="category-overlay"></div>
                <span class="category-name">Adventure</span>
            </a>
            <a href="../products/products.php?genre=Sports" class="category-card" style="background-image: url('../../assets/site_media/genre_covers/sports.png');">
                <div class="category-overlay"></div>
                <span class="category-name">Sports</span>
            </a>
            <a href="../products/products.php?genre=Strategy" class="category-card" style="background-image: url('../../assets/site_media/genre_covers/strategy.png');">
                <div class="category-overlay"></div>
                <span class="category-name">Strategy</span>
            </a>
            <a href="../products/products.php?genre=Horror" class="category-card" style="background-image: url('../../assets/site_media/genre_covers/horror.png');">
                <div class="category-overlay"></div>
                <span class="category-name">Horror</span>
            </a>
            <a href="../products/products.php?genre=Racing" class="category-card" style="background-image: url('../../assets/site_media/genre_covers/racing.png');">
                <div class="category-overlay"></div>
                <span class="category-name">Racing</span>
            </a>
            <a href="../products/products.php?genre=Indie" class="category-card" style="background-image: url('../../assets/site_media/genre_covers/indie.png');">
                <div class="category-overlay"></div>
                <span class="category-name">Indie</span>
            </a>
            <a href="../products/products.php?genre=Simulation" class="category-card" style="background-image: url('../../assets/site_media/genre_covers/simulation.png');">
                <div class="category-overlay"></div>
                <span class="category-name">Simulation</span>
            </a>
            <a href="../products/products.php?genre=FPS" class="category-card" style="background-image: url('../../assets/site_media/genre_covers/fps.png');">
                <div class="category-overlay"></div>
                <span class="category-name">FPS</span>
            </a>
        </div>
    </section>

    <!-- FOOTER -->
    <?php include_once "./footer.html" ?>

    <!-- Script per l'effetto scroll dell'header -->
    <script src="header_script.js"></script>
    <!-- Script specifici della pagina principale -->
    <script src="script.js"></script>
</body>
</html>
