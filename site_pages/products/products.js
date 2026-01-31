/**
 * Gestione della pagina dei prodotti (catalogo)
 */

// Reindirizza alla pagina specifica del gioco selezionato
function viewGameDetails(gameId) {
    console.log('Visualizzazione dettagli per il gioco:', gameId);
    // Reindirizza passando il titolo come parametro 
    window.location.href = `../template_page/game_template.php?title=${encodeURIComponent(gameId)}`;
}

// Array per tenere traccia dei generi selezionati dall'utente
let selectedGenres = [];

// Inizializzazione al caricamento della pagina
document.addEventListener('DOMContentLoaded', function() {
    // Configura i listener per i filtri di genere 
    initGenreFilters();
    
    // Verifica se è stato passato un genere (filtro) iniziale via URL (Metodo GET)
    const initialGenreElement = document.getElementById('initialGenre');
    if (initialGenreElement) {
        const initialGenre = initialGenreElement.getAttribute('data-genre');
        
        if (initialGenre) {
            // Aggiunge il genere selezionato all'array
            selectedGenres.push(initialGenre);
            
            // Attiva il filtro corrispettivo
            const genreFilter = document.querySelector(`.genre-filter[data-genre="${initialGenre}"]`);
            if (genreFilter) {
                genreFilter.classList.add('active');
            }
            
            // Applica il filtro
            filterGamesByGenre();
        }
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
            filterGamesByGenre();
        });
    });
}

// Filtra le schede dei giochi in base ai generi selezionati
function filterGamesByGenre() {
    // Seleziona tutte le schede gioco della griglia
    const gameCards = document.querySelectorAll('.game-card');
    
    gameCards.forEach(card => {
        // Se nessun genere è selezionato, mostra tutte le schede
        if (selectedGenres.length === 0) {
            card.style.display = '';
            return;
        }
        
        // Estrae i generi della scheda dal testo dei tag
        const gameGenreTags = card.querySelectorAll('.genre-tag');
        const gameGenres = Array.from(gameGenreTags).map(tag => tag.textContent.trim());
        
        // Verifica se almeno un genere della scheda corrisponde ai filtri selezionati
        const hasMatchingGenre = selectedGenres.some(selectedGenre => 
            gameGenres.some(gameGenre => 
                gameGenre.toLowerCase() === selectedGenre.toLowerCase()
            )
        );
        
        // Mostra o nascondi la scheda in base al risultato del filtro
        card.style.display = hasMatchingGenre ? '' : 'none';
    });
}
