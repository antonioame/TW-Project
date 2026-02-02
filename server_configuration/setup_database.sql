-- =============================================
-- SETUP COMPLETO DEL DATABASE SITO BYTETHEGAMES
-- =============================================
-- 
-- Eseguire questo script con \i {path_assoluto_a_questo_file}
-- dalla CLI di Postgres
-- 
-- Lo script crea:
--   1) Database "TW"
--   2) Ruolo "www" (username: www, password: www)
--   3) Tabelle: games, users
--   4) Dati di esempio per la tabella games
-- 
-- ATTENZIONE: Lo script elimina completamente database e ruolo esistenti!
--      Occorre prima creare un nuovo database (dalla GUI di Postgres),
--      poi connettersi e quindi eseguire questo script
--
-- =====================================================
-- FASE 0: PULIZIA COMPLETA STATO PRECEDENTE
-- =====================================================

-- Termina tutte le connessioni attive al database TW (se esiste)
SELECT pg_terminate_backend(pid)
FROM pg_stat_activity
WHERE datname = 'TW' AND pid <> pg_backend_pid();

-- Elimina il database TW se esiste (con tutte le tabelle e dati)
DROP DATABASE IF EXISTS "TW";

-- Elimina il ruolo www se esiste
DROP ROLE IF EXISTS www;

-- =====================================================
-- FASE 1: CREAZIONE DATABASE E RUOLO
-- =====================================================

-- Crea il database TW (con encoding UTF8)
CREATE DATABASE "TW"
WITH ENCODING = 'UTF8';

-- Crea il ruolo www (per l'accesso al database)
CREATE ROLE www
LOGIN
PASSWORD 'www';

-- Assegna il database al ruolo www
ALTER DATABASE "TW" OWNER TO www;

-- =====================================================
-- FASE 2: CONNESSIONE AL DATABASE TW
-- =====================================================

\c TW

ALTER SCHEMA public OWNER TO www;

-- =====================================================
-- FASE 3: CREAZIONE TABELLE
-- =====================================================

-- Tabella games (contiene i giochi disponibili nel catalogo)
CREATE TABLE public.games (
    title text NOT NULL,
    price double precision NOT NULL,
    brief_description text NOT NULL,
    long_description text NOT NULL,
    cover_image text NOT NULL,
    playstation_supported boolean NOT NULL DEFAULT false,
    xbox_supported boolean NOT NULL DEFAULT false,
    nintendo_supported boolean NOT NULL DEFAULT false,
    pc_supported boolean NOT NULL DEFAULT false,
    languages text[] NOT NULL,
    genres text[] NOT NULL,
    rating integer NOT NULL DEFAULT 0,
    release_date date NOT NULL,
    developer text NOT NULL,
    publisher text NOT NULL,
    media text[] NOT NULL
);

-- Tabella users (contiene gli utenti registrati)
CREATE TABLE public.users (
    username text NOT NULL,
    password text NOT NULL,
    mail text NOT NULL,
    name text NOT NULL,
    surname text NOT NULL,
    birthdate date NOT NULL
);

-- =====================================================
-- FASE 4: CONFIGURAZIONE OWNERSHIP E PERMESSI
-- =====================================================

-- Assegna proprietà delle tabelle al ruolo www
ALTER TABLE public.games OWNER TO www;
ALTER TABLE public.users OWNER TO www;

-- Configura le chiavi primarie
ALTER TABLE ONLY public.games
    ADD CONSTRAINT games_pkey PRIMARY KEY (title);
ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_pkey PRIMARY KEY (username);

-- Assegna tutti i privilegi al ruolo www (snippet usato al corso)
GRANT ALL PRIVILEGES ON DATABASE "TW" TO www;
GRANT ALL PRIVILEGES ON ALL TABLES IN SCHEMA public TO www;
GRANT ALL PRIVILEGES ON SCHEMA public TO www;

-- =====================================================
-- FASE 5: POPOLAMENTO TABELLA GAMES
-- =====================================================

-- Cancella eventuali dati esistenti nella tabella games
DELETE FROM public.games;

-- Popola la tabella games con i giochi disponibili
INSERT INTO public.games (
    title, price, brief_description, long_description, cover_image,
    playstation_supported, xbox_supported, nintendo_supported, pc_supported,
    languages, genres, rating, release_date, developer, publisher, media
) VALUES

-- =====================================================
-- DATI PER I GIOCHI
-- =====================================================

-- Call of Duty: Black Ops 7
('Call of Duty: Black Ops 7', 69.99, 
 'Ritorna la leggendaria serie Black Ops con un nuovo capitolo ricco di azione.',
 'Call of Duty: Black Ops 7 porta il capolavoro della serie a nuovi livelli con una campagna single-player avvincente, una modalità multiplayer ad alto ritmo e una nuova esperienza Zombies. Scegli la tua via nel combattimento globale.',
 'assets/games_media/Call_of_Duty_Black_Ops_7/main.jpg',
 true, true, false, true,
 ARRAY['Italiano', 'Inglese', 'Francese', 'Tedesco', 'Spagnolo'],
 ARRAY['FPS', 'Action'],
 88, '2025-10-25', 'Treyarch', 'Activision',
 ARRAY['assets/games_media/Call_of_Duty_Black_Ops_7/screenshot1.jpg', 'assets/games_media/Call_of_Duty_Black_Ops_7/screenshot2.jpg', 'assets/games_media/Call_of_Duty_Black_Ops_7/screenshot3.jpg', 'assets/games_media/Call_of_Duty_Black_Ops_7/screenshot4.jpg', 'assets/games_media/Call_of_Duty_Black_Ops_7/trailer.mp4']),

-- Dead by Daylight
('Dead by Daylight', 19.99,
 'Asimmetrico multiplayer horror: 4 sopravvissuti contro 1 killer letale.',
 'Dead by Daylight è un multiplayer asimmetrico dove un giocatore controlla il Killer e gli altri quattro giocatori controllano i Sopravvissuti. Scappa, nascondi e sopravvivi in un ambiente terrificante, o caccia i tuoi avversari come il Killer in questo horror survival game adrenalinico.',
 'assets/games_media/Dead_by_Daylight/main.jpg',
 true, true, false, true,
 ARRAY['Italiano', 'Inglese', 'Francese'],
 ARRAY['Horror', 'Multiplayer', 'Survival'],
 82, '2016-06-14', 'Behaviour Interactive', 'Behaviour Interactive',
 ARRAY['assets/games_media/Dead_by_Daylight/screenshot1.jpg', 'assets/games_media/Dead_by_Daylight/screenshot2.jpg', 'assets/games_media/Dead_by_Daylight/screenshot3.jpg', 'assets/games_media/Dead_by_Daylight/screenshot4.jpg', 'assets/games_media/Dead_by_Daylight/screenshot5.jpg', 'assets/games_media/Dead_by_Daylight/screenshot6.jpg', 'assets/games_media/Dead_by_Daylight/screenshot7.jpg', 'assets/games_media/Dead_by_Daylight/trailer.mp4']),

-- EA Sports FC 26
('EA Sports FC 26', 59.99,
 'Il calcio definitivo ritorna con la nuova generazione EA Sports FC.',
 'EA Sports FC 26 è il simulatore calcistico più avanzato mai creato. Con grafica ultrarealistica, animazioni fluide e una gameplay profonda, gioca le tue squadre preferite. Costruisci il tuo team in Ultimate Team con milioni di carte giocatore uniche.',
 'assets/games_media/EA_Sports_FC_26/main.jpg',
 true, true, false, true,
 ARRAY['Italiano', 'Inglese', 'Francese', 'Spagnolo'],
 ARRAY['Sports', 'Simulation'],
 85, '2025-09-27', 'EA Sports', 'Electronic Arts',
 ARRAY['assets/games_media/EA_Sports_FC_26/screenshot1.jpg', 'assets/games_media/EA_Sports_FC_26/screenshot2.jpg', 'assets/games_media/EA_Sports_FC_26/screenshot3.jpg', 'assets/games_media/EA_Sports_FC_26/screenshot4.jpg', 'assets/games_media/EA_Sports_FC_26/screenshot5.jpg', 'assets/games_media/EA_Sports_FC_26/screenshot6.jpg', 'assets/games_media/EA_Sports_FC_26/screenshot7.jpg', 'assets/games_media/EA_Sports_FC_26/trailer.mp4']),

-- Euro Truck Simulator 2
('Euro Truck Simulator 2', 19.99,
 'Guida il tuo camion attraverso l''Europa in questo simulatore di trasporto realistico.',
 'Euro Truck Simulator 2 è un simulatore di guida profondo e rilassante dove sei il conducente di un camion. Percorri le strade europee, consegna carichi, guadagna denaro e espandi il tuo impero di trasporto. Con grafica dettagliata e una fisica realistica, ogni viaggio è un''avventura unica.',
 'assets/games_media/Euro_Truck_Simulator_2/main.jpg',
 false, false, false, true,
 ARRAY['Italiano', 'Inglese', 'Tedesco', 'Francese', 'Russo'],
 ARRAY['Simulation', 'Driving'],
 89, '2013-10-19', 'SCS Software', 'SCS Software',
 ARRAY['assets/games_media/Euro_Truck_Simulator_2/screenshot1.jpg', 'assets/games_media/Euro_Truck_Simulator_2/screenshot2.jpg', 'assets/games_media/Euro_Truck_Simulator_2/screenshot3.jpg', 'assets/games_media/Euro_Truck_Simulator_2/screenshot4.jpg', 'assets/games_media/Euro_Truck_Simulator_2/screenshot5.jpg', 'assets/games_media/Euro_Truck_Simulator_2/trailer.mp4', 'assets/games_media/Euro_Truck_Simulator_2/screenshot6.jpg', 'assets/games_media/Euro_Truck_Simulator_2/screenshot7.jpg', 'assets/games_media/Euro_Truck_Simulator_2/screenshot8.jpg']),

-- Forza Horizon 6
('Forza Horizon 6', 69.99,
 'L''avventura di guida più epica e libera della serie Forza Horizon.',
 'Forza Horizon 6 ti porta in una destinazione esotica dove il mondo è il tuo circuito. Guida centinaia di auto, partecipa a competizioni emozionanti, scopri paesaggi mozzafiato e vivi la libertà di guida senza limiti con una grafica di prossima generazione.',
 'assets/games_media/Forza_Horizon_6/main.jpg',
 true, true, false, true,
 ARRAY['Italiano', 'Inglese', 'Francese', 'Spagnolo', 'Tedesco'],
 ARRAY['Racing', 'Action'],
 90, '2025-10-01', 'Playground Games', 'Xbox Game Studios',
 ARRAY['assets/games_media/Forza_Horizon_6/screenshot1.jpg', 'assets/games_media/Forza_Horizon_6/screenshot2.jpg', 'assets/games_media/Forza_Horizon_6/screenshot3.jpg', 'assets/games_media/Forza_Horizon_6/screenshot4.jpg', 'assets/games_media/Forza_Horizon_6/screenshot5.jpg', 'assets/games_media/Forza_Horizon_6/screenshot6.jpg', 'assets/games_media/Forza_Horizon_6/screenshot7.jpg', 'assets/games_media/Forza_Horizon_6/screenshot8.jpg', 'assets/games_media/Forza_Horizon_6/screenshot9.jpg', 'assets/games_media/Forza_Horizon_6/trailer.mp4']),

-- Geometry Dash
('Geometry Dash', 4.99,
 'Un rhythm platformer dai riflessi veloci e dalle sfide estreme.',
 'Geometry Dash è un arcade game rhythm platformer che combina musica, colori e geometria in un''esperienza ipnotizzante. Salta, vola e trasformati mentre eviti ostacoli in sincronia con brani musicali dai designer di livelli talentuosi. Semplice da giocare, impossibile da padroneggiare.',
 'assets/games_media/Geometry_Dash/main.jpg',
 true, true, true, true,
 ARRAY['Inglese', 'Italiano'],
 ARRAY['Arcade', 'Platformer', 'Rhythm'],
 91, '2013-08-13', 'RobTop Games', 'RobTop Games',
 ARRAY['assets/games_media/Geometry_Dash/trailer.mp4', 'assets/games_media/Geometry_Dash/screenshot1.jpg', 'assets/games_media/Geometry_Dash/screenshot2.jpg', 'assets/games_media/Geometry_Dash/screenshot3.jpg', 'assets/games_media/Geometry_Dash/screenshot4.jpg', 'assets/games_media/Geometry_Dash/screenshot5.jpg', 'assets/games_media/Geometry_Dash/screenshot6.jpg', 'assets/games_media/Geometry_Dash/screenshot7.jpg', 'assets/games_media/Geometry_Dash/screenshot8.jpg']),

-- Grand Theft Auto V
('Grand Theft Auto V', 59.99,
 'L''azione criminale definitiva nel cuore di Los Santos.',
 'Grand Theft Auto V segue tre criminali mentre tentano di commettere il colpo perfetto. Gioca come Michael, Trevor e Franklin in un mondo aperto enorme, ricco di crimine, violenza e intrighi. Completa missioni adrenalinici, causa caos urbano e sperimenta una narrazione complessa.',
 'assets/games_media/Grand_Theft_Auto_V/main.jpg',
 true, true, false, true,
 ARRAY['Italiano', 'Inglese', 'Francese', 'Spagnolo', 'Tedesco'],
 ARRAY['Action', 'Adventure', 'Open World'],
 93, '2013-09-17', 'Rockstar Games', 'Rockstar Games',
 ARRAY['assets/games_media/Grand_Theft_Auto_V/screenshot1.jpg', 'assets/games_media/Grand_Theft_Auto_V/screenshot2.jpg', 'assets/games_media/Grand_Theft_Auto_V/screenshot3.jpg', 'assets/games_media/Grand_Theft_Auto_V/screenshot4.jpg', 'assets/games_media/Grand_Theft_Auto_V/screenshot5.jpg', 'assets/games_media/Grand_Theft_Auto_V/screenshot6.jpg', 'assets/games_media/Grand_Theft_Auto_V/screenshot7.jpg', 'assets/games_media/Grand_Theft_Auto_V/screenshot8.jpg', 'assets/games_media/Grand_Theft_Auto_V/trailer.mp4']),

-- NBA 2K26
('NBA 2K26', 69.99,
 'La simulazione di basket più realistica e completa disponibile.',
 'NBA 2K26 offre la massima fedeltà ai giocatori NBA, ai team e ai servizi di gioco. Gioca partite con la nuova generazione di stella NBA, crea il tuo giocatore in MyPlayer e domina il campo con animazioni e audio ultrarealistici. Esperienza di basket autentica per i fan.',
 'assets/games_media/NBA_2K26/main.jpg',
 true, true, false, true,
 ARRAY['Italiano', 'Inglese', 'Francese', 'Spagnolo'],
 ARRAY['Sports', 'Basketball', 'Simulation'],
 84, '2025-09-06', '2K Sports', '2K Games',
 ARRAY['assets/games_media/NBA_2K26/screenshot1.jpg', 'assets/games_media/NBA_2K26/trailer.mp4', 'assets/games_media/NBA_2K26/screenshot2.jpg', 'assets/games_media/NBA_2K26/screenshot3.jpg', 'assets/games_media/NBA_2K26/screenshot4.jpg', 'assets/games_media/NBA_2K26/screenshot5.jpg']),

-- Red Dead Redemption
('Red Dead Redemption', 29.99,
 'Un western epico di crimine, cavalli e redenzione nel selvaggio ovest.',
 'Red Dead Redemption è un''avventura western immersiva dove sei un ex criminale che cerca il riscatto. Cavalca attraverso il selvaggio ovest, affronta banditi, cattura criminali per le autorità e scopri una storia profonda di tradimento e redenzione in un mondo western magnificamente realizzato.',
 'assets/games_media/Red_Dead_Redemption/main.jpg',
 true, true, false, true,
 ARRAY['Italiano', 'Inglese', 'Francese', 'Spagnolo'],
 ARRAY['Action', 'Adventure', 'Western'],
 95, '2010-05-18', 'Rockstar San Diego', 'Rockstar Games',
 ARRAY['assets/games_media/Red_Dead_Redemption/trailer.mp4', 'assets/games_media/Red_Dead_Redemption/screenshot1.jpg', 'assets/games_media/Red_Dead_Redemption/screenshot2.jpg', 'assets/games_media/Red_Dead_Redemption/screenshot3.jpg', 'assets/games_media/Red_Dead_Redemption/screenshot4.jpg', 'assets/games_media/Red_Dead_Redemption/screenshot5.jpg', 'assets/games_media/Red_Dead_Redemption/screenshot6.jpg']),

-- Red Dead Redemption 2
('Red Dead Redemption 2', 59.99,
 'Il capolavoro western: un''epica storia di una banda in declino.',
 'Red Dead Redemption 2 è un''avventura narrativa straordinaria che segue Arthur Morgan e la Van der Linde gang. In un mondo aperto vasto, ricco di dettagli e vivente, navighi il declino della tua banda nel settore selvaggio dell''America del 1899. Una delle storie più affascinanti mai raccontate nei videogiochi.',
 'assets/games_media/Red_Dead_Redemption_2/main.jpg',
 true, true, false, true,
 ARRAY['Italiano', 'Inglese', 'Francese', 'Spagnolo', 'Tedesco'],
 ARRAY['Action', 'Adventure', 'Western'],
 97, '2018-10-26', 'Rockstar Games', 'Rockstar Games',
 ARRAY['assets/games_media/Red_Dead_Redemption_2/screenshot1.jpg', 'assets/games_media/Red_Dead_Redemption_2/screenshot2.jpg', 'assets/games_media/Red_Dead_Redemption_2/screenshot3.jpg', 'assets/games_media/Red_Dead_Redemption_2/screenshot4.jpg', 'assets/games_media/Red_Dead_Redemption_2/screenshot5.jpg', 'assets/games_media/Red_Dead_Redemption_2/screenshot6.jpg', 'assets/games_media/Red_Dead_Redemption_2/trailer.mp4']),

-- The Sims 4
('The Sims 4', 39.99,
 'Crea e gioca il gioco della vita come lo immagini.',
 'The Sims 4 ti permette di creare i tuoi Sims, costruire case stravaganti e vivere vite virtuali affascinanti. Controlla ogni aspetto della loro personalità, relazioni, carriera e aspirazioni. Con una grafica migliorata e gameplay intuitivo, il limite è solo la tua immaginazione.',
 'assets/games_media/The_Sims_4/main.jpg',
 true, true, false, true,
 ARRAY['Italiano', 'Inglese', 'Francese', 'Spagnolo', 'Tedesco'],
 ARRAY['Simulation', 'Life Simulation'],
 83, '2014-09-02', 'Maxis', 'Electronic Arts',
 ARRAY['assets/games_media/The_Sims_4/trailer.mp4', 'assets/games_media/The_Sims_4/screenshot1.jpg', 'assets/games_media/The_Sims_4/screenshot2.jpg', 'assets/games_media/The_Sims_4/screenshot3.jpg', 'assets/games_media/The_Sims_4/screenshot4.jpg']),

-- Tom Clancy's Rainbow Six Siege X
('Tom Clancy''s Rainbow Six Siege X', 49.99,
 'Tattico FPS 5v5 dove ogni colpo conta e la strategia è fondamentale.',
 'Tom Clancy''s Rainbow Six Siege X è un gioco sparatutto tattico competitivo dove precisione, strategia e lavoro di squadra sono essenziali. Scegli dai migliori operatori d''elite del mondo, prepara il terreno e esegui strategie coordinate con i tuoi compagni di squadra per vincere.',
 'assets/games_media/Tom_Clancys_Rainbow_Six_Siege_X/main.jpg',
 true, true, false, true,
 ARRAY['Italiano', 'Inglese', 'Francese', 'Spagnolo', 'Russo'],
 ARRAY['FPS', 'Tactical', 'Multiplayer'],
 87, '2015-12-01', 'Ubisoft Montreal', 'Ubisoft',
 ARRAY['assets/games_media/Tom_Clancys_Rainbow_Six_Siege_X/screenshot1.jpg', 'assets/games_media/Tom_Clancys_Rainbow_Six_Siege_X/trailer.mp4', 'assets/games_media/Tom_Clancys_Rainbow_Six_Siege_X/screenshot2.jpg', 'assets/games_media/Tom_Clancys_Rainbow_Six_Siege_X/screenshot3.jpg', 'assets/games_media/Tom_Clancys_Rainbow_Six_Siege_X/screenshot4.jpg']
);
