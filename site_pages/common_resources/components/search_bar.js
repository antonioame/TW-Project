/**
 * Classe che gestisce la barra di ricerca riutilizzabile
 */
class SearchBar {
    // Costruttore: Accetta il callback personalizzato per la ricerca
    constructor(options = {}) {
        // Assegna il callback personalizzato o una funzione vuota come fallback
        this.onSearch = options.onSearch || function() {};
        // Seleziona l'elemento input della barra di ricerca
        this.searchBar = document.querySelector('.search-bar');
        // Seleziona il bottone di ricerca
        this.searchBtn = document.querySelector('.search-btn');
        // Avvia l'inizializzazione solo se entrambi gli elementi esistono
        if (this.searchBar && this.searchBtn) {
            this.init();
        }
    }

    // Setup iniziale: registra i listener per gli eventi
    init() {
        // Registra il listener del click sul bottone di ricerca
        this.searchBtn.addEventListener('click', () => {
            this.handleSearch();
        });

        // Registra il listener per il tasto Invio sulla tastiera
        this.searchBar.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') {
                this.handleSearch();
            }
        });

        // Registra il listener per l'evento input (scatta durante la digitazione)
        this.searchBar.addEventListener('input', () => {
            // Ottiene il valore dell'input e lo pulisce dagli spazi
            const query = this.searchBar.value.trim();
            // Chiama il callback personalizzato con la query
            this.onSearch(query);
        });

        // Ingrandisce l'input della barra di ricerca quando riceve il focus
        this.searchBar.addEventListener('focus', () => {
            this.searchBar.style.transform = 'scale(1.02)';
        });
        
        // Ripristina la dimensione originale quando perde il focus (blur)
        this.searchBar.addEventListener('blur', () => {
            this.searchBar.style.transform = 'scale(1)';
        });
    }

    // Esegue la ricerca tramite callback personalizzata
    handleSearch() {
        // Ottiene il valore dell'input e lo pulisce dagli spazi
        const query = this.searchBar.value.trim();
        // Esegue la ricerca solo se la query non è vuota
        if (query) {
            this.onSearch(query);
        }
    }

    // Ottiene il valore attuale della ricerca
    getValue() {
        // Ritorna il valore dell'input pulito dai spazi, o stringa vuota se non trovato
        return this.searchBar ? this.searchBar.value.trim() : '';
    }

    // Imposta il valore della ricerca
    setValue(value) {
        // Assegna un nuovo valore all'input solo se esiste nel DOM
        if (this.searchBar) {
            this.searchBar.value = value;
        }
    }

    // Pulisce il campo di ricerca
    clear() {
        // Azzera il valore dell'input
        this.setValue('');
    }
}
