<?php
// Avvia la sessione per verificare se l'utente è loggato
session_start();

// Include la configurazione del database
require_once __DIR__ . '/../common_resources/php/database/db_connection.php';

// Legge il genere dal parametro GET (se presente)
$initialGenre = isset($_GET['genre']) ? htmlspecialchars($_GET['genre']) : null;

// Legge la query di ricerca dal parametro GET (se presente)
$initialSearch = isset($_GET['search']) ? htmlspecialchars($_GET['search']) : null;

// Costruisce la query SQL che seleziona i campi e ordina per titolo
$query = "SELECT 
    title, 
    price, 
    brief_description, 
    cover_image,
    playstation_supported, 
    xbox_supported, 
    nintendo_supported, 
    pc_supported,
    genres,
    rating,
    release_date
FROM games
ORDER BY title ASC";

// Memorizza il risultato della query in $result
$result = pg_query($db, $query);

// Se l'esecuzione fallisce, interrompe l'esecuzione mostrando l'errore restituito dal server PostgreSQL
if (!$result) {
    die("Errore nella query: " . pg_last_error($db));
}

// Recupera tutte le righe del result set come array associativo
    // $games sarà un array di righe oppure `false` se vuoto
$games = pg_fetch_all($result);
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catalogo Giochi | ByteTheGames</title>

    <meta name="description" content="Catalogo contenente i giochi">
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
    <link rel="stylesheet" href="../common_resources/css/alert.css">
    <link rel="stylesheet" href="../common_resources/css/utility.css">
    <?php if (isset($_SESSION['username'])): ?>
        <link rel="stylesheet" href="../main_page/header_authenticated_stylesheet.css">
    <?php else: ?>
        <link rel="stylesheet" href="../main_page/header_not_authenticated_stylesheet.css">
    <?php endif; ?>
    <link rel="stylesheet" href="../main_page/footer_stylesheet.css">
    <link rel="stylesheet" href="products.css">
    <link rel="stylesheet" href="../common_resources/components/search_bar.css">
</head>
<body>
    <!-- Div nascosto che contiene il genere iniziale da filtrare al caricamento -->
    <?php if ($initialGenre): ?>
        <div id="initialGenre" data-genre="<?php echo $initialGenre; ?>" style="display: none;"></div>
    <?php endif; ?>
    
    <!-- Div nascosto che contiene la query di ricerca iniziale -->
    <?php if ($initialSearch): ?>
        <div id="initialSearch" data-search="<?php echo $initialSearch; ?>" style="display: none;"></div>
    <?php endif; ?>

    <!-- HEADER -->
    <?php 
    // Include il frammento HTML dell'header appropriato in base allo stato di login
    if (isset($_SESSION['username'])) {
        include_once "../main_page/header_authenticated.php";
    } else {
        include_once "../main_page/header_not_authenticated.html";
    }
    ?>

    <div class="container">
        <header class="products-page-header">
            <h1>Catalogo Giochi</h1>
            <p class="subtitle">Scopri tutti i nostri titoli disponibili</p>
            
            <!-- Barra di ricerca -->
            <?php include_once "../common_resources/components/search_bar.php"; ?>
            
            <!-- Filtri per genere -->
            <div class="genre-filters">
                <button class="genre-filter" data-genre="Action" style="background-image: url('../../assets/site_media/genre_covers/action.png');">
                    <span>Action</span>
                </button>
                <button class="genre-filter" data-genre="Adventure" style="background-image: url('../../assets/site_media/genre_covers/adventure.png');">
                    <span>Adventure</span>
                </button>
                <button class="genre-filter" data-genre="FPS" style="background-image: url('../../assets/site_media/genre_covers/fps.png');">
                    <span>FPS</span>
                </button>
                <button class="genre-filter" data-genre="Horror" style="background-image: url('../../assets/site_media/genre_covers/horror.png');">
                    <span>Horror</span>
                </button>
                <button class="genre-filter" data-genre="Indie" style="background-image: url('../../assets/site_media/genre_covers/indie.png');">
                    <span>Indie</span>
                </button>
                <button class="genre-filter" data-genre="Racing" style="background-image: url('../../assets/site_media/genre_covers/racing.png');">
                    <span>Racing</span>
                </button>
                <button class="genre-filter" data-genre="RPG" style="background-image: url('../../assets/site_media/genre_covers/rpg.png');">
                    <span>RPG</span>
                </button>
                <button class="genre-filter" data-genre="Simulation" style="background-image: url('../../assets/site_media/genre_covers/simulation.png');">
                    <span>Simulation</span>
                </button>
                <button class="genre-filter" data-genre="Sports" style="background-image: url('../../assets/site_media/genre_covers/sports.png');">
                    <span>Sports</span>
                </button>
                <button class="genre-filter" data-genre="Strategy" style="background-image: url('../../assets/site_media/genre_covers/strategy.png');">
                    <span>Strategy</span>
                </button>
            </div>
        </header>

        <main class="products-grid">
            <?php // Verifica che array $games non sia vuoto
            if ($games && count($games) > 0): ?>
                <?php // Itera su ogni elemento dell'array $games, assegnando la riga corrente a $game
                foreach ($games as $game): ?>
                    <article class="game-card" data-game-id="<?php // Stampa il titolo come identificatore della card
                    echo htmlspecialchars($game['title']); ?>">
                        <!-- Immagine di sfondo -->
                        <div class="game-card-background" style="background-image: url('../../<?php // Stampa il percorso dell'immagine di copertina
                        echo htmlspecialchars($game['cover_image']); ?>');"></div>
                        
                        <!-- Overlay scuro per migliorare la leggibilità -->
                        <div class="game-card-overlay"></div>
                        
                        <!-- Contenuto della scheda -->
                        <div class="game-card-content">
                            <!-- Header con titolo e prezzo -->
                            <div class="game-card-header">
                                <h2 class="game-title"><?php
                                echo htmlspecialchars($game['title']); ?></h2>
                                <span class="game-price">€<?php echo number_format($game['price'], 2, ',', ''); /* Formattazione del Prezzo */?></span>
                            </div>

                            <!-- Descrizione breve -->
                            <p class="game-description"><?php // Echo della descrizione breve dopo escaping
                            echo htmlspecialchars($game['brief_description']); ?></p>

                            <!-- Info aggiuntive -->
                            <div class="game-info">
                                <?php if ($game['rating']): ?>
                                    <div class="game-rating">
                                        <span class="rating-label">Valutazione:</span>
                                        <span class="rating-value"><?= htmlspecialchars($game['rating']) ?>/100</span>
                                    </div>
                                <?php endif; ?>

                                <?php if ($game['genres']): ?>
                                    <div class="game-genres">
                                        <?php 
                                        // Converti l'array PostgreSQL in array PHP
                                        $genres_string = trim($game['genres'], '{}');
                                        $genres = explode(',', $genres_string);
                                        foreach ($genres as $genre): 
                                            $genre = trim($genre, '"');
                                        ?>
                                            <span class="genre-tag"><?= htmlspecialchars($genre) ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <!-- Piattaforme supportate -->
                            <div class="game-platforms">
                                <span class="platforms-label">Disponibile su:</span>
                                <div class="platform-icons">
                                    <?php if ($game['playstation_supported'] === 't'): ?>
                                        <img src="../../assets/logo_imgs/playstation_logo_light.png" 
                                             alt="PlayStation" 
                                             class="platform-icon"
                                             title="PlayStation">
                                    <?php endif; ?>
                                    
                                    <?php if ($game['xbox_supported'] === 't'): ?>
                                        <img src="../../assets/logo_imgs/xbox_logo_light.png" 
                                             alt="Xbox" 
                                             class="platform-icon"
                                             title="Xbox">
                                    <?php endif; ?>
                                    
                                    <?php if ($game['nintendo_supported'] === 't'): ?>
                                        <img src="../../assets/logo_imgs/nintendo_logo_light.png" 
                                             alt="Nintendo" 
                                             class="platform-icon"
                                             title="Nintendo">
                                    <?php endif; ?>
                                    
                                    <?php if ($game['pc_supported'] === 't'): ?>
                                        <img src="../../assets/logo_imgs/pc_logo_light.png" 
                                             alt="PC" 
                                             class="platform-icon"
                                             title="PC">
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- Bottone di azione -->
                            <div class="game-card-footer">
                                <button class="btn-view-details btn-full-width" data-game-title="<?php // Passa il titolo tramite data attribute (per evitare problemi con caratteri speciali, es. apostrofo)
                                echo htmlspecialchars($game['title']); ?>">
                                    Vedi Dettagli
                                </button>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="no-products">
                    <p>Nessun gioco disponibile al momento.</p>
                </div>
            <?php endif; ?>
        </main>
    </div>

    <!-- FOOTER -->
    <?php include_once "../main_page/footer.html" ?>

    <!-- Script per effetti header -->
    <script src="../main_page/header_script.js"></script>
    <script src="../common_resources/components/search_bar.js"></script>
    <script src="products.js"></script>
</body>
</html>

<?php
// Chiudi la connessione al database
pg_close($db);
?>
