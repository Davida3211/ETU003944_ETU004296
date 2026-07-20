-- =====================================================================
-- NovaCash - Simulation d'un operateur de Mobile Money
-- Script de creation des tables, vues et donnees de demarrage
-- Moteur : SQLite 3 (base embarquee)
-- =====================================================================

PRAGMA foreign_keys = ON;

-- ---------------------------------------------------------------------
-- Table : administrateurs (acces a l'espace operateur)
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS administrateurs;
CREATE TABLE administrateurs (
    id            INTEGER PRIMARY KEY AUTOINCREMENT,
    nom_utilisateur TEXT NOT NULL UNIQUE,
    mot_de_passe  TEXT NOT NULL,
    date_creation TEXT NOT NULL DEFAULT (datetime('now'))
);

-- Compte operateur par defaut : admin / admin123
INSERT INTO administrateurs (nom_utilisateur, mot_de_passe, date_creation) VALUES
('admin', '$2b$10$dRQRzyoUpg175gF5eUVU5uIUJZuSkvAyP3diiD3ouGnsS1dapVPAu', datetime('now'));

-- ---------------------------------------------------------------------
-- Table : prefixes valables de l'operateur NovaCash
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS prefixes;
CREATE TABLE prefixes (
    id            INTEGER PRIMARY KEY AUTOINCREMENT,
    prefixe       TEXT NOT NULL UNIQUE,
    actif         INTEGER NOT NULL DEFAULT 1,
    date_creation TEXT NOT NULL DEFAULT (datetime('now'))
);

INSERT INTO prefixes (prefixe, actif) VALUES
('020', 1),
('040', 1);

-- ---------------------------------------------------------------------
-- Table : operateurs (pour la logique inter-operateurs)
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS operateurs;
CREATE TABLE operateurs (
    id            INTEGER PRIMARY KEY AUTOINCREMENT,
    nom           TEXT NOT NULL,
    code          TEXT NOT NULL UNIQUE,
    actif         INTEGER NOT NULL DEFAULT 1,
    date_creation TEXT NOT NULL DEFAULT (datetime('now'))
);

INSERT INTO operateurs (nom, code, actif) VALUES
('NovaCash', 'NC', 1),
('Orange', 'OR', 1);

-- ---------------------------------------------------------------------
-- Table : prefixes associes a un operateur
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS operateur_prefixes;
CREATE TABLE operateur_prefixes (
    id            INTEGER PRIMARY KEY AUTOINCREMENT,
    operateur_id  INTEGER NOT NULL REFERENCES operateurs(id) ON DELETE CASCADE,
    prefixe       TEXT NOT NULL,
    actif         INTEGER NOT NULL DEFAULT 1,
    date_creation TEXT NOT NULL DEFAULT (datetime('now'))
);

INSERT INTO operateur_prefixes (operateur_id, prefixe, actif) VALUES
(1, '020', 1),
(1, '040', 1),
(2, '032', 1),
(2, '033', 1),
(2, '034', 1),
(2, '038', 1);

-- ---------------------------------------------------------------------
-- Table : parametres generaux
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS parametres;
CREATE TABLE parametres (
    id            INTEGER PRIMARY KEY AUTOINCREMENT,
    cle           TEXT NOT NULL UNIQUE,
    valeur        TEXT NOT NULL
);

INSERT INTO parametres (cle, valeur) VALUES
('pourcentage_autre_operateur', '0');

-- ---------------------------------------------------------------------
-- Table : types d'operations (depot, retrait, transfert)
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS types_operation;
CREATE TABLE types_operation (
    id      INTEGER PRIMARY KEY AUTOINCREMENT,
    code    TEXT NOT NULL UNIQUE,
    libelle TEXT NOT NULL
);

INSERT INTO types_operation (code, libelle) VALUES
('depot', 'Depot'),
('retrait', 'Retrait'),
('transfert', 'Transfert');

-- ---------------------------------------------------------------------
-- Table : baremes de frais par tranche de montant (modifiable)
-- Le depot est gratuit : seuls retrait et transfert generent des frais.
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS baremes_frais;
CREATE TABLE baremes_frais (
    id                 INTEGER PRIMARY KEY AUTOINCREMENT,
    type_operation_id  INTEGER NOT NULL REFERENCES types_operation(id) ON DELETE CASCADE,
    montant_min        REAL NOT NULL,
    montant_max        REAL NOT NULL,
    frais              REAL NOT NULL
);

-- Bareme applique au Retrait (type_operation_id = 2)
INSERT INTO baremes_frais (type_operation_id, montant_min, montant_max, frais) VALUES
(2, 100,      1000,     50),
(2, 1001,     5000,     50),
(2, 5001,     10000,    100),
(2, 10001,    25000,    200),
(2, 25001,    50000,    400),
(2, 50001,    100000,   800),
(2, 100001,   250000,   1500),
(2, 250001,   500000,   1500),
(2, 500001,   1000000,  2500),
(2, 1000001,  2000000,  3000);

-- Bareme applique au Transfert (type_operation_id = 3)
INSERT INTO baremes_frais (type_operation_id, montant_min, montant_max, frais) VALUES
(3, 100,      1000,     50),
(3, 1001,     5000,     50),
(3, 5001,     10000,    100),
(3, 10001,    25000,    200),
(3, 25001,    50000,    400),
(3, 50001,    100000,   800),
(3, 100001,   250000,   1500),
(3, 250001,   500000,   1500),
(3, 500001,   1000000,  2500),
(3, 1000001,  2000000,  3000);

-- ---------------------------------------------------------------------
-- Table : clients (comptes crees automatiquement a la premiere connexion)
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS clients;
CREATE TABLE clients (
    id            INTEGER PRIMARY KEY AUTOINCREMENT,
    telephone     TEXT NOT NULL UNIQUE,
    solde         REAL NOT NULL DEFAULT 0,
    date_creation TEXT NOT NULL DEFAULT (datetime('now'))
);

-- ---------------------------------------------------------------------
-- Table : transactions (historique des operations clients)
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS transactions;
CREATE TABLE transactions (
    id                     INTEGER PRIMARY KEY AUTOINCREMENT,
    client_id              INTEGER NOT NULL REFERENCES clients(id) ON DELETE CASCADE,
    type_operation_id      INTEGER NOT NULL REFERENCES types_operation(id),
    montant                REAL NOT NULL,
    frais                  REAL NOT NULL DEFAULT 0,
    client_contrepartie_id INTEGER REFERENCES clients(id),
    destinataire_telephone TEXT,
    solde_apres            REAL NOT NULL,
    date_transaction        TEXT NOT NULL DEFAULT (datetime('now'))
);

-- ---------------------------------------------------------------------
-- Table : regroupement des destinataires d'un transfert multi
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS transferts_multi;
CREATE TABLE transferts_multi (
    id              INTEGER PRIMARY KEY AUTOINCREMENT,
    transfert_id    INTEGER NOT NULL REFERENCES transactions(id) ON DELETE CASCADE,
    destinataire_id INTEGER NOT NULL REFERENCES clients(id) ON DELETE CASCADE,
    montant         REAL NOT NULL,
    date_creation   TEXT NOT NULL DEFAULT (datetime('now'))
);

-- ---------------------------------------------------------------------
-- Vue : gains generes par les frais (retrait et transfert uniquement)
-- ---------------------------------------------------------------------
DROP VIEW IF EXISTS v_gains_par_type;
CREATE VIEW v_gains_par_type AS
SELECT
    t.id            AS type_operation_id,
    t.libelle       AS type_operation,
    COUNT(tr.id)    AS nombre_operations,
    COALESCE(SUM(tr.frais), 0) AS total_frais
FROM types_operation t
LEFT JOIN transactions tr ON tr.type_operation_id = t.id
WHERE t.code IN ('retrait', 'transfert')
GROUP BY t.id, t.libelle;

-- ---------------------------------------------------------------------
-- Vue : situation des comptes clients
-- ---------------------------------------------------------------------
DROP VIEW IF EXISTS v_situation_clients;
CREATE VIEW v_situation_clients AS
SELECT
    c.id,
    c.telephone,
    c.solde,
    c.date_creation,
    (SELECT COUNT(*) FROM transactions tr WHERE tr.client_id = c.id) AS nombre_operations
FROM clients c
ORDER BY c.date_creation DESC;
