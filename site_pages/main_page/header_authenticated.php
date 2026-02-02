<?php
// Inizializza il nome utente con valore di default (fallback)
$userName = '';
// Verifica se esiste una sessione attiva con username
if (isset($_SESSION['username'])) {
    // Include la configurazione per la connessione al database
    require_once __DIR__ . '/../common_resources/php/database/db_connection.php';
    // Costruisce la query per selezionare il nome dell'utente in base allo username della sessione
    $query = "SELECT username FROM users WHERE username = $1";
    // Esegue la query preparata passando lo username della sessione come parametro
    $result = @pg_query_params($db, $query, array($_SESSION['username']));
    // Verifica se la query ha avuto successo e recupera una riga dal risultato della query
    if ($result && $row = pg_fetch_assoc($result)) {
        // Assegna il nome recuperato dal database alla variabile userName (escapato)
        $userName = htmlspecialchars($row['username']);
    }
}
?>
<header class="header">
    <div class="header-container">
        <div class="logo-section">
            <a href="../main_page/index.php" style="text-decoration: none; color: inherit; display: flex; align-items: center; gap: 0.8rem;">
                <img src="../../assets/site_media/Byte_The_Games_Logo.png" alt="ByteTheGames logo" class="logo-img">
                <h1 class="site-name">ByteTheGames</h1>
            </a>
        </div>
        <nav class="nav-buttons">
            <button class="btn-catalog" onclick="window.location.href='../products/index.php'">Catalogo</button>
            <button class="btn-cart" onclick="window.location.href='../cart/cart_page.php'">Carrello 
                <?php 
                    if(isset($_SESSION['carrello'])) {
                        echo " (" . count($_SESSION['carrello']) . ")";
                    } 
                ?> 
            </button>
            <button class="btn-profile" onclick="window.location.href='../user_page/index.php'">
                <span class="profile-text"><?php echo $userName ? "Ciao, " . $userName . "!" : "Profilo"; ?></span>
            </button>
            <button class="btn-logout" onclick="handleLogout()">Logout</button>
        </nav>
    </div>
</header>

<script>
// Funzione per gestire il logout dell'utente
function handleLogout() {
    // Mostra una finestra di conferma per chiedere l'autorizzazione al logout
    if (confirm('Sei sicuro di voler effettuare il logout?')) {
        // Effettua una richiesta POST al file di logout per terminare la sessione
        fetch('../user_page/logout.php', {
            // Specifica il metodo HTTP POST
            method: 'POST',
            // Includi le credenziali nella richiesta (cookie di sessione)
            credentials: 'same-origin'
        })
        // Converte la risposta in testo
        .then(response => response.text())
        // Elabora la risposta ricevuta dal server
        .then(data => {
            // Reindirizza l'utente alla pagina principale dopo il logout
            window.location.href = '../main_page/index.php';
        })
        // Gestisce eventuali errori durante la richiesta
        .catch(error => {
            // Registra l'errore nella console del browser
            console.error('Errore durante il logout:', error);
            // Reindirizza comunque alla pagina principale, anche in caso di errore
            window.location.href = '../main_page/index.php';
        });
    }
}
</script>
