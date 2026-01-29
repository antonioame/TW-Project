import { initUIEvents } from "./ui_handler.js";
import { initValidation } from "../common_resources/javascript/form_validation.js";
import { formInit } from "./form_init.js";

// Inizializzazione generale
initUIEvents();    // Gestisce gli switch di pagina/modalità
initValidation();  // Gestisce i controlli dei form
formInit();        // Gestisce i submit dei form