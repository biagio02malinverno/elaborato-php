-- Database "cartellino" dell'elaborato (timbrature presenze).
-- Lo schema originale non era incluso nel progetto: e' ricostruito dalle query dei file PHP.
-- Viene caricato automaticamente da MariaDB al primo avvio del container.
--
-- Account demo:
--   tecnico      / tecnico    -> amministratore (vede personale, inserimento, timbri di tutti)
--   mario.rossi  / password   -> dipendente
--   giulia.bianchi / password -> dipendente
--   luca.verdi   / password   -> stagista

CREATE DATABASE IF NOT EXISTS cartellino CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE cartellino;

CREATE TABLE catutenti (
    IdCategoria INT AUTO_INCREMENT PRIMARY KEY,
    TipoUtente  VARCHAR(50) NOT NULL
);

CREATE TABLE locazione (
    IdLocazione INT AUTO_INCREMENT PRIMARY KEY,
    locazione   VARCHAR(100) NOT NULL
);

CREATE TABLE residenza (
    IdResidenza INT AUTO_INCREMENT PRIMARY KEY,
    NCivico     VARCHAR(10),
    Via         VARCHAR(100),
    Paese       VARCHAR(100),
    Provincia   VARCHAR(50),
    Regione     VARCHAR(50)
);

-- Nessuna foreign key su IdResidenza/IdCategoria/IdLocazione: il form di registrazione
-- puo' inviare IdCategoria = 0 (opzione vuota) e l'applicazione originale lo accettava.
CREATE TABLE utenti (
    username    VARCHAR(50) PRIMARY KEY,
    nome        VARCHAR(50),
    cognome     VARCHAR(50),
    dataNascita DATE,
    mail        VARCHAR(100),
    psw         CHAR(40) NOT NULL,          -- sha1() della password
    IdResidenza INT,
    IdCategoria INT,
    IdLocazione INT
);

CREATE TABLE immagini (
    IdImmagine INT AUTO_INCREMENT PRIMARY KEY,
    immagine   VARCHAR(255),
    username   VARCHAR(50) NOT NULL,
    FOREIGN KEY (username) REFERENCES utenti(username) ON DELETE CASCADE
);

CREATE TABLE timbrocartellino (
    IdTimbro       INT AUTO_INCREMENT PRIMARY KEY,
    oraEntrata     TIME NOT NULL,
    dataC          DATE NOT NULL,
    seSmartworking VARCHAR(5) NOT NULL,     -- 'true' / 'false' (valore del radio button)
    username       VARCHAR(50) NOT NULL,
    FOREIGN KEY (username) REFERENCES utenti(username) ON DELETE CASCADE
);

-- ---------------------------------------------------------------- dati demo
INSERT INTO catutenti (IdCategoria, TipoUtente) VALUES
    (1, 'Amministratore'),
    (2, 'Dipendente'),
    (3, 'Stagista'),
    (4, 'Responsabile');

INSERT INTO locazione (IdLocazione, locazione) VALUES
    (1, 'Sede centrale - Milano'),
    (2, 'Filiale - Como'),
    (3, 'Stabilimento - Varese');

INSERT INTO residenza (IdResidenza, NCivico, Via, Paese, Provincia, Regione) VALUES
    (1, '1',  'Via Roma',        'Milano',   'MI', 'Lombardia'),
    (2, '12', 'Via Garibaldi',   'Como',     'CO', 'Lombardia'),
    (3, '7',  'Corso Matteotti', 'Varese',   'VA', 'Lombardia'),
    (4, '3',  'Via Dante',       'Cantu',    'CO', 'Lombardia');

INSERT INTO utenti (username, nome, cognome, dataNascita, mail, psw, IdResidenza, IdCategoria, IdLocazione) VALUES
    ('tecnico',        'Admin',  'Tecnico', '1980-01-01', 'tecnico@azienda.it',        '047e19bf658ccca0dfe3617c1fad3bdce9b4fdec', 1, 1, 1),
    ('mario.rossi',    'Mario',  'Rossi',   '1990-05-14', 'mario.rossi@azienda.it',    '5baa61e4c9b93f3f0682250b6cf8331b7ee68fd8', 2, 2, 2),
    ('giulia.bianchi', 'Giulia', 'Bianchi', '1995-09-30', 'giulia.bianchi@azienda.it', '5baa61e4c9b93f3f0682250b6cf8331b7ee68fd8', 3, 4, 3),
    ('luca.verdi',     'Luca',   'Verdi',   '2002-02-11', 'luca.verdi@azienda.it',     '5baa61e4c9b93f3f0682250b6cf8331b7ee68fd8', 4, 3, 1);

INSERT INTO immagini (immagine, username) VALUES
    ('immagini/user_12345.jpg', 'tecnico'),
    ('immagini/user_12345.jpg', 'mario.rossi'),
    ('immagini/user_12345.jpg', 'giulia.bianchi'),
    ('immagini/user_12345.jpg', 'luca.verdi');

-- La soglia "in orario / in ritardo" in timbri_di_tutti.php e' alle 17:00:00
INSERT INTO timbrocartellino (oraEntrata, dataC, seSmartworking, username) VALUES
    ('08:55:12', '2021-05-10', 'false', 'mario.rossi'),
    ('09:02:40', '2021-05-10', 'true',  'giulia.bianchi'),
    ('17:20:05', '2021-05-10', 'false', 'luca.verdi'),
    ('08:47:31', '2021-05-11', 'true',  'mario.rossi'),
    ('18:03:10', '2021-05-11', 'true',  'giulia.bianchi'),
    ('09:10:00', '2021-05-11', 'false', 'luca.verdi');
