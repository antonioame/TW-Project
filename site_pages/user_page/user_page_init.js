import { initUIEvents } from "./user_page_ui_handler.js";
import { initValidation } from "../common_resources/javascript/form_validation.js";
import { initProfile } from "./user_page_profile_init.js";
import { formInit } from "./user_page_form_init.js";

// Attiva i listener dell’interfaccia (abilitazione alla modifica, switch sezioni)
initUIEvents();

// Inizializza la validazione lato client dei form
initValidation();

// Recupera i dati del profilo e li inizializza nella pagina
initProfile();

// Inizializza la gestione dei submit dei form
formInit();