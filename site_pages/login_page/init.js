import { initUIEvents, toggleSignUpMode } from "./ui_handler.js";
import { initValidation } from "../common_resources/javascript/form_validation.js";
import { formInit } from "./form_init.js";

// Inizializza gli handler dell’interfaccia utente (switch login/signup, navigazione interna)
initUIEvents();

// Inizializza il sistema di validazione lato client dei form
initValidation();

// Inizializza la gestione dei submit dei form
formInit();

// Legge i parametri della URL per configurare lo stato iniziale della pagina
const urlParams = new URLSearchParams(window.location.search);

// Se è presente il parametro "signup", attiva direttamente la modalità registrazione
if (urlParams.has('signup')) toggleSignUpMode();