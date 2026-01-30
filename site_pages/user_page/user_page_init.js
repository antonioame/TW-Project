import { initUIEvents } from "./user_page_ui_handler.js";
import { initValidation } from "../common_resources/javascript/form_validation.js";
import { initProfile } from "./user_page_profile_init.js";
import { formInit } from "./user_page_form_init.js";

// Inizializzazione generale
initUIEvents(); //Gestisce l'abilitazione alla modifica
initValidation();  //Gestisce i controlli dei form
initProfile(); //Gestisce il recupero e l'inizializzazione dei dati del profilo
formInit(); //Gestisce l'inizializzazione dei form