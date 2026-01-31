/**
 * Script per gestire l'effetto scroll dell'header
 * Separato per essere incluso in qualsiasi pagina del sito che utilizzi l'header
 */
// Classe che gestisce l'effetto visivo dell'header durante lo scroll
class HeaderScroll {
    // Costruttore: inizializza il riferimento all'header e avvia il setup
    constructor() {
        this.header = document.querySelector('.header'); // selettore elemento header
        this.init(); // avvia la configurazione degli eventi
    }

    // Setup iniziale: registra il listener per lo scroll della finestra
    init() {
        if (!this.header) return; // esce se l'header non esiste nel DOM
        
        // Listener per gli eventi di scroll della finestra (per poi aggiungere/rimuovere effetti)
        window.addEventListener('scroll', () => {
            const currentScroll = window.pageYOffset; // posizione verticale corrente dello scroll
            
            if (currentScroll > 0) {
                // Aggiunge la classe "scrolled" quando l'utente scorre verso il basso
                this.header.classList.add('scrolled');
            } else {
                // Rimuove la classe "scrolled" quando si torna in cima alla pagina
                this.header.classList.remove('scrolled');
            }
        });
    }
}

// Inizializza quando il DOM è pronto
document.addEventListener('DOMContentLoaded', () => {
    new HeaderScroll(); // crea istanza della classe per attivare l'effetto scroll
});
