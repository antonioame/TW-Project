/**
 * Gestione della pagina dei prodotti (catalogo)
 */

// Reindirizza alla pagina specifica del gioco selezionato
function viewGameDetails(gameId) {
    console.log('Visualizzazione dettagli per il gioco:', gameId);
    // Reindirizza passando il titolo come parametro 
    window.location.href = `../template_page/game_template.php?title=${encodeURIComponent(gameId)}`;
}

// Inizializza i listener per i bottoni "Vedi Dettagli"
function initViewDetailsButtons() {
    // Seleziona tutti i bottoni "Vedi Dettagli" dalle schede dei giochi
    const viewDetailsButtons = document.querySelectorAll('.btn-view-details');
    
    // Itera su ogni bottone per aggiungere il listener di click
    viewDetailsButtons.forEach(button => {
        // Aggiunge listener di click al bottone
        button.addEventListener('click', function() {
            // Estrae il titolo del gioco dall'attributo data-game-title
            const gameTitle = this.getAttribute('data-game-title');
            // Verifica che il titolo sia presente prima di procedere
            if (gameTitle) {
                // Chiama la funzione per reindirizzare alla pagina del gioco
                viewGameDetails(gameTitle);
            }
        });
    });
}

// Array per tenere traccia dei generi selezionati dall'utente
let selectedGenres = [];

// Stringa per la ricerca testuale attuale
let searchQuery = '';

// Inizializzazione al caricamento della pagina
document.addEventListener('DOMContentLoaded', function() {
    // Configura i listener per i filtri di genere 
    initGenreFilters();
    
    // Configura i listener per i bottoni "Vedi Dettagli"
    initViewDetailsButtons();
    
    // Inizializza la barra di ricerca con callback che aggiorna il filtro
    new SearchBar({
        onSearch: function(query) {
            searchQuery = query.toLowerCase(); // salva query normalizzata
            filterGames(); // applica il filtro
        }
    });
    
    // Verifica se è stato passato un genere (filtro) iniziale via URL (Metodo GET)
    const initialGenreElement = document.getElementById('initialGenre');
    if (initialGenreElement) {
        const initialGenre = initialGenreElement.getAttribute('data-genre');
        
        if (initialGenre) {
            // Aggiunge il genere selezionato all'array
            selectedGenres.push(initialGenre);
            
            // Attiva lo stile del bottone filtro
            const genreFilter = document.querySelector(`.genre-filter[data-genre="${initialGenre}"]`);
            if (genreFilter) {
                genreFilter.classList.add('active');
            }
        }
    }
    
    // Verifica se è stata passata una query di ricerca iniziale via URL (Metodo GET)
    const initialSearchElement = document.getElementById('initialSearch');
    if (initialSearchElement) {
        const initialSearchQuery = initialSearchElement.getAttribute('data-search');
        
        if (initialSearchQuery) {
            // Imposta la query di ricerca
            searchQuery = initialSearchQuery.toLowerCase();
            
            // Imposta il valore nella barra di ricerca
            const searchBar = document.querySelector('.search-bar');
            if (searchBar) {
                searchBar.value = initialSearchQuery;
            }
        }
    }
    
    // Applica i filtri se presenti (genere o ricerca)
    if (selectedGenres.length > 0 || searchQuery) {
        filterGames();
    }
});

// Inizializza i listener di click sui filtri di genere
function initGenreFilters() {
    // Seleziona tutti gli elementi filtro genere dalla pagina
    const genreFilters = document.querySelectorAll('.genre-filter');
    
    genreFilters.forEach(filter => {
        // Aggiunge listener di click a ogni filtro
        filter.addEventListener('click', function() {
            // Estrae il nome del genere dall'attributo data
            const genre = this.getAttribute('data-genre');
            
            // Attiva o disattiva la classe active sul filtro
            this.classList.toggle('active');
            
            // Aggiunge il genere all'array se non presente, altrimenti lo rimuove
            if (selectedGenres.includes(genre)) {
                selectedGenres = selectedGenres.filter(g => g !== genre);
            } else {
                selectedGenres.push(genre);
            }
            
            // Applica il filtro alla visualizzazione
            filterGames();
        });
    });
}

// Filtra le schede in base a genere e ricerca testuale
function filterGames() {
    const gameCards = document.querySelectorAll('.game-card');
    
    gameCards.forEach(card => {
        let showCard = true;
        
        // Verifica filtro genere
        if (selectedGenres.length > 0) {
            const gameGenreTags = card.querySelectorAll('.genre-tag');
            const gameGenres = Array.from(gameGenreTags).map(tag => tag.textContent.trim());
            
        // Verifica se almeno un genere della scheda corrisponde ai filtri selezionati
            const hasMatchingGenre = selectedGenres.some(selectedGenre => 
                gameGenres.some(gameGenre => 
                    gameGenre.toLowerCase() === selectedGenre.toLowerCase()
                )
            );
        
        
            if (!hasMatchingGenre) {
                showCard = false;
            }
        }
        
        // Verifica filtro ricerca testuale (titolo)
        if (searchQuery && showCard) {
            const gameTitle = card.querySelector('.game-title');
            if (gameTitle) {
                const titleText = gameTitle.textContent.toLowerCase();
                if (!titleText.includes(searchQuery)) {
                    showCard = false;
                }
            }
        }
        
        // Mostra o nascondi la scheda
        card.style.display = showCard ? '' : 'none';
    });
}
