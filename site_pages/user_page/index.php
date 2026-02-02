<?php
    // Avvia la sessione PHP per la gestione dell'utente autenticato
    session_start();
?>
<!DOCTYPE html>
<html lang="it">
    <head>
        <!-- Titolo della pagina -->
        <title>Account | ByteTheGames</title>

        <!-- Meta tag di base -->
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <!-- Meta informazioni descrittive -->
        <meta name="description" content="Controlla o modifica i dati dell'account">
        <meta name="author" content="Hermann Galluccio">
        <meta name="application-name" content="ByteTheGames">
        <meta name="copyright" content="Copyright 2026 - DIEM - UNISA">
        <meta name="language" content="Italian">
        <meta name="robots" content="noindex, nofollow">

        <!-- Icona del sito -->
        <link rel="icon" type="image/x-icon" href="../../assets/site_media/favicon.ico">

        <!-- Jersey 10 per il nome del sito (da Google Fonts) -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Jersey+10&display=swap" rel="stylesheet">

        <!-- Stili generali e variabili CSS (deve essere caricato prima degli altri CSS) -->
        <link rel="stylesheet" href="../common_resources/css/general_style.css">
        <link rel="stylesheet" href="../main_page/header_base_stylesheet.css">
        <link rel="stylesheet" href="../main_page/header_authenticated_stylesheet.css">
        <link rel="stylesheet" href="../main_page/footer_stylesheet.css">

        <!-- Foglio di stile specifico della pagina account -->
        <link rel="stylesheet" href="user_page.css">

        <!-- Script per l'effetto scroll dell'header -->
        <script src="../main_page/header_script.js" defer></script>

        <!-- Script di inizializzazione della pagina account -->
        <script type="module" src="user_page_init.js" defer></script>
    </head>

    <body>
        <!-- Header per utenti autenticati -->
        <?php include '../main_page/header_authenticated.php'; ?>

        <!-- Contenitore principale della pagina -->
        <div class="v-box full justify-start" id="main-container">

            <!-- Sezione con username e logout (nascosta perché sostituita dall'header) -->
            <div id="username-container" class="h-box justify-between align-center hidden">
                <!-- Username dell'utente -->
                <h2 id="account"></h2>
                <!-- Form di logout -->
                <form id="logout-form">
                    <button class="control danger" type="submit">Logout</button>
                </form>
            </div>
            
            <!-- Contenitore dei dati dell'account -->
            <hr> <div class="v-box expansive" id="data-container">
                
                <!-- Sezione dati personali -->
                <section id="personal-details-section" class="v-box full">
                    <h2 class="form-title">Dettagli personali</h2>
                    <!-- Form per la modifica dei dati personali -->
                    <form id="personal-details-form" class="v-box align-start" method="post">
                        <!-- Campi informativi dell'utente -->
                        <div class="v-box full">
                            <input disabled data-not-empty placeholder="nome" id="name" name="name" class="control" type="text">
                            <input disabled data-not-empty placeholder="cognome" id="surname" name="surname" class="control" type="text">
                            <input disabled data-not-empty data-date-in-range placeholder="data di nascita" class="control" type="date" name="birthdate" id="birthdate" onfocus="(this.type='date')" onblur="if(!this.value)this.type='text'">
                            <input disabled data-not-empty data-email-format placeholder="email" id="email" name="email" class="control" type="email">
                        </div>
                        <!-- Pulsanti di modifica e salvataggio -->
                        <div class="h-box">
                            <button id="modify-enabler" class="control" type="button">Modifica</button>
                            <button id="personal-details-saver" class="control hidden" type="submit">Salva</button>
                        </div>
                    </form>
                </section>

                <hr>
                
                <!-- Sezione sicurezza dell'account -->
                <section id="account-security-section" class="v-box full">
                    <h2 class="form-title">Sicurezza account</h2>
                    <!-- Form per la modifica della password -->
                    <form id="account-security-form" class="v-box align-start" method="post">
                        <!-- Pulsante per abilitare il cambio password -->
                        <button id="change-password-enabler" class="control" type="button">Modifica password</button>
                        <!-- Contenitore del cambio password -->
                        <div class="v-box full hidden" id="change-password-container">
                            <input data-not-empty data-password-format placeholder="Vecchia password" class="control" type="password" name="old-password" id="old-password">
                            <input data-not-empty data-password-format placeholder="Nuova password" class="control" type="password" name="new-password" id="new-password">
                            <input data-not-empty data-password-format data-password-identical="new-password" placeholder="Conferma nuova password" class="control" type="password" name="confirm-new-password" id="confirm-new-password">
                            <!-- Pulsante di salvataggio della nuova password -->
                            <button id="change-password-saver" class="control" type="submit">Salva</button>
                        </div>
                    </form>
                </section>

            </div>
        </div>

        <!-- Footer del sito -->
        <?php include '../main_page/footer.html'; ?>
    </body>
</html>