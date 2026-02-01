// Classe che gestisce il carosello dei giochi
class GameCarousel {
    // Costruttore: inizializza riferimenti agli elementi e stato
    constructor() {
        this.track = document.querySelector('.carousel-track'); // contenitore scorrevole
        this.cards = Array.from(document.querySelectorAll('.game-card')); // lista card
        this.prevBtn = document.querySelector('.carousel-btn.prev'); // bottone precedente
        this.nextBtn = document.querySelector('.carousel-btn.next'); // bottone successivo
        this.dots = Array.from(document.querySelectorAll('.dot')); // indicatori di pagina
        this.currentIndex = 0; // indice card attiva di default (prima card)
        this.autoplayInterval = null; // riferimento intervallo autoplay
        this.progressFill = document.querySelector('.progress-fill'); // barra di progresso
        
        // Verifica che gli elementi essenziali del carosello esistano
        if (!this.track || this.cards.length === 0) {
            console.error('Carosello: elementi essenziali mancanti');
            return;
        }
        
        this.init(); // avvia setup
    }

    // Setup iniziale: posiziona carosello, registra eventi e avvia autoplay
    init() {
        this.updateCarousel(false); // posiziona senza animazione iniziale
        this.attachEventListeners(); // registra listener UI
        this.startAutoplay(); // avvia autoplay
        this.handleVideoHover(); // gestisce hover video nelle card
    }

    // Registra gli event listener per i bottoni e le card
    attachEventListeners() {
        this.nextBtn.addEventListener('click', () => {
            this.next(); // vai alla card successiva
            this.resetAutoplay(); // resetta autoplay
        });

        this.prevBtn.addEventListener('click', () => {
            this.prev(); // vai alla card precedente
            this.resetAutoplay(); // resetta autoplay
        });

        // Click su card rende la card attiva
        this.cards.forEach((card, index) => {
            card.addEventListener('click', () => {
                this.currentIndex = index; // set indice attivo
                this.updateCarousel(); // aggiorna layout
                this.resetAutoplay(); // reset autoplay
            });
        });
    }

    // Gestisce play/pause dei video quando si entra o si esce con il mouse
    handleVideoHover() {
        this.cards.forEach(card => {
            const video = card.querySelector('.game-video'); // video della card
            
            if (!video) return;
            
            // Forza muted per Chrome
            video.muted = true;
            
            card.addEventListener('mouseenter', () => {
                // Ferma l'autoplay del carosello
                clearInterval(this.autoplayInterval);
                
                // Ferma l'animazione della barra di progresso (solo se esiste)
                if (this.progressFill) {
                    this.progressFill.style.animationPlayState = 'paused';
                }
                
                if (video && (video.src || video.querySelector('source'))) {
                    // Assicura che il video sia muted (per Chrome)
                    video.muted = true;
                    
                    // Prova a fare play direttamente
                    const playPromise = video.play();
                    
                    if (playPromise !== undefined) {
                        playPromise
                            .then(() => {
                                // Play riuscito
                            })
                            .catch(error => {
                                // Se fallisce, prova a ricaricare e riprovare
                                console.log('Primo tentativo fallito, ricarico:', error.message);
                                video.load();
                                setTimeout(() => {
                                    video.play().catch(e => console.log('Secondo tentativo fallito:', e.message));
                                }, 100);
                            });
                    }
                }
            });

            card.addEventListener('mouseleave', () => {
                if (video) {
                    video.pause(); // ferma video
                    video.currentTime = 0; // riporta all'inizio
                }
                
                // Riavvia l'autoplay del carosello
                this.startAutoplay();
            });
        });
    }

    // Muove indice alla card successiva e aggiorna
    next() {
        if (this.cards.length === 0) return; // sicurezza: nessuna card
        this.currentIndex = (this.currentIndex + 1) % this.cards.length; // ciclico
        this.updateCarousel();
    }

    // Muove indice alla card precedente e aggiorna
    prev() {
        if (this.cards.length === 0) return; // sicurezza: nessuna card
        this.currentIndex = (this.currentIndex - 1 + this.cards.length) % this.cards.length; // ciclico indietro
        this.updateCarousel();
    }

    // Aggiorna stato visivo del carosello; se animate true usa transizione
    updateCarousel(animate = true) {
        // Verifica che ci siano card e dots
        if (this.cards.length === 0) return;
        
        // Imposta classe active sulla card corrente
        this.cards.forEach((card, index) => {
            card.classList.toggle('active', index === this.currentIndex);
        });

        // Aggiorna indicatori dot (solo se esistono)
        if (this.dots.length > 0) {
            this.dots.forEach((dot, index) => {
                dot.classList.toggle('active', index === this.currentIndex);
            });
        }

        // Calcola offset per centrare la card attiva
        const cardWidth = this.cards[0].offsetWidth; // larghezza base card
        const activeCardWidth = this.cards[this.currentIndex].classList.contains('active') 
            ? this.cards[this.currentIndex].offsetWidth 
            : cardWidth;
        
        const gap = 32; // distanza tra card in px
        const containerWidth = this.track.parentElement.offsetWidth; // larghezza viewport carosello
        const offset = (containerWidth / 2) - (activeCardWidth / 2) - (this.currentIndex * (cardWidth + gap)); // calcolo traduzione
        
        if (animate) {
            this.track.style.transition = 'transform 0.6s cubic-bezier(0.4, 0, 0.2, 1)'; // animazione scorrimento
        } else {
            this.track.style.transition = 'none'; // nessuna animazione
        }
        
        this.track.style.transform = `translateX(${offset}px)`; // applica traslazione
    }

    // Avvia autoplay e riavvia animazione della barra di progresso
    startAutoplay() {
        // Cancella l'intervallo precedente prima di crearne uno nuovo
        clearInterval(this.autoplayInterval);
        
        // Resetta animazione progress bar (solo se esiste)
        if (this.progressFill) {
            this.progressFill.style.animation = 'none';
            setTimeout(() => {
                this.progressFill.style.animation = 'progressAnimation 5s linear infinite';
            }, 10);
        }

        this.autoplayInterval = setInterval(() => {
            this.next(); // ogni 5 secondi vai alla card successiva
        }, 5000);
    }

    // Ferma e riavvia autoplay
    resetAutoplay() {
        clearInterval(this.autoplayInterval);
        this.startAutoplay();
    }
}

// Gestione della barra di ricerca
class SearchBar {
    constructor() {
        this.searchBar = document.querySelector('.search-bar'); // input ricerca
        this.searchBtn = document.querySelector('.search-btn'); // bottone invio
        
        this.init();
    }

    // Registra eventi per invio ricerca e animazioni focus
    init() {
        this.searchBtn.addEventListener('click', () => {
            this.handleSearch(); // click invia ricerca
        });

        this.searchBar.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') {
                this.handleSearch(); // invio da tastiera
            }
        });

        // Effetto visivo al focus dell'input
        this.searchBar.addEventListener('focus', () => {
            this.searchBar.style.transform = 'scale(1.02)';
        });

        this.searchBar.addEventListener('blur', () => {
            this.searchBar.style.transform = 'scale(1)';
        });
    }

    // Reindirizza alla pagina catalogo con la query di ricerca
    handleSearch() {
        const query = this.searchBar.value.trim();
        if (query) {
            // Reindirizza alla pagina catalogo con parametro search (Metodo GET)
            window.location.href = `../products/products.php?search=${encodeURIComponent(query)}`;
        }
    }
}

// Gestione del video hero principale
class HeroVideo {
    constructor() {
        this.video = document.getElementById('heroVideo'); // elemento video hero
        this.init();
    }

    // Tenta di avviare il video al caricamento della pagina
    init() {
        if (this.video) {
            this.video.play().catch(e => {
                console.log('Autoplay video bloccato:', e);
            });
        }
    }
}

// Caricatore video remoto: scarica file e lo imposta come source del video
class RemoteVideoLoader {
    constructor(videoElement) {
        this.video = videoElement; // elemento video target
    }

    // Scarica l'URL fornito e lo assegna come source blob al video
    async load(url) {
        if (!this.video || !url) return; // validazione input

        try {
            const res = await fetch(url, { method: 'GET', mode: 'cors' }); // richiesta fetch
            if (!res.ok) throw new Error(`HTTP ${res.status}`); // errore HTTP

            const blob = await res.blob(); // ottieni blob
            const blobUrl = URL.createObjectURL(blob); // crea URL temporaneo

            // Rimuove eventuali source esistenti
            while (this.video.firstChild) this.video.removeChild(this.video.firstChild);

            const source = document.createElement('source');
            source.src = blobUrl; // assegna blob come source
            source.type = blob.type || 'video/mp4';
            this.video.appendChild(source);

            this.video.load(); // carica nuove sorgenti
            await this.video.play().catch(e => console.log('Autoplay remoto bloccato:', e));
            console.log('Remote hero video caricato da', url);
        } catch (err) {
            console.warn('Impossibile caricare il video remoto, uso fallback locale:', err);
            // fallback: lasciare le sorgenti presenti in HTML
        }
    }
}

// Effetto hover per le card delle categorie
class CategoryCards {
    constructor() {
        this.cards = document.querySelectorAll('.category-card'); // seleziona tutte le card
        this.init();
    }

    // Registra eventi vuoti poiché il CSS gestisce la trasformazione
    init() {
        this.cards.forEach(card => {
            const overlay = card.querySelector('.category-overlay'); // overlay della card
            
            card.addEventListener('mouseenter', () => {
                // effetto gestito via CSS
            });

            card.addEventListener('mouseleave', () => {
                // effetto gestito via CSS
            });
        });
    }
}

// Scrolling fluido per link che puntano a id interni
class SmoothScroll {
    constructor() {
        this.init();
    }

    init() {
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', (e) => {
                const href = anchor.getAttribute('href');
                if (href !== '#') {
                    e.preventDefault(); // previene navigazione standard
                    const target = document.querySelector(href);
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth', // scorrimento animato
                            block: 'start'
                        });
                    }
                }
            });
        });
    }
}

// Animazioni triggerate dallo scorrimento usando Intersection Observer
class ScrollAnimations {
    constructor() {
        this.init();
    }

    init() {
        const observerOptions = {
            threshold: 0.1, // soglia di visibilita
            rootMargin: '0px 0px -100px 0px' // margine per innescare prima
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1'; // rende visibile
                    entry.target.style.transform = 'translateY(0)'; // posizione finale
                }
            });
        }, observerOptions);

        // Imposta stato iniziale e osserva le sezioni
        document.querySelectorAll('section').forEach(section => {
            section.style.opacity = '0';
            section.style.transform = 'translateY(20px)';
            section.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(section);
            });
        }
    }

    // Inizializza tutti i componenti quando il DOM è pronto
    document.addEventListener('DOMContentLoaded', () => {
    new GameCarousel(); // carosello
    new SearchBar(); // ricerca
    new HeroVideo(); // video hero
    new CategoryCards(); // effetti categorie
    new SmoothScroll(); // scrolling fluido
    new ScrollAnimations(); // animazioni sezioni

    // Aggiunge click listener alle card del carosello
    const gameCards = document.querySelectorAll('.game-card');
    gameCards.forEach(card => {
        card.addEventListener('click', function() {
            const gameTitle = this.getAttribute('data-title');
            if (gameTitle) {
                // Reindirizza alla pagina del gioco
                window.location.href = `../template_page/game_template.php?title=${encodeURIComponent(gameTitle)}`;
            }
        });
    });

    // Animazione di caricamento della pagina
    document.body.style.opacity = '0';
    setTimeout(() => {
        document.body.style.transition = 'opacity 0.5s ease';
        document.body.style.opacity = '1';
    }, 100);
});

// Gestione resize finestra per aggiornare il carosello
let resizeTimer;
window.addEventListener('resize', () => {
    clearTimeout(resizeTimer);
    resizeTimer = setTimeout(() => {
        const carousel = document.querySelector('.carousel-track');
        if (carousel) {
            // Invia evento personalizzato per aggiornare il carosello
            window.dispatchEvent(new Event('carouselUpdate'));
        }
    }, 250);
});
