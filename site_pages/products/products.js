/**
 * Gestione della pagina dei prodotti (catalogo)
 */

// Visualizza i dettagli del gioco
function viewGameDetails(gameId) {
    console.log('Visualizzazione dettagli per il gioco:', gameId);
    // Reindirizza alla pagina singola del gioco
    // gameId contiene il titolo del gioco
    window.location.href = `../template_page/game_template.php?title=${encodeURIComponent(gameId)}`;
}

// Funzione per filtrare i giochi (per prossima implementazione)
function filterGames(criteria) {
    const cards = document.querySelectorAll('.game-card');
    
    cards.forEach(card => {
        // Logica di filtraggio in base ai criteri
        // TODO
    });
}

// Funzione per ordinare i giochi (per prossima implementazione)
function sortGames(sortBy) {
    const grid = document.querySelector('.products-grid');
    const cards = Array.from(document.querySelectorAll('.game-card'));
    
    // Logica di ordinamento in base al criterio
    // Da implementare in base alle esigenze
}
