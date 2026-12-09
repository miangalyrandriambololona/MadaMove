
PRAGMA foreign_keys = ON;

DROP TABLE IF EXISTS reservations;
DROP TABLE IF EXISTS trajets;
DROP TABLE IF EXISTS Categories;
DROP TABLE IF EXISTS statuts;
DROP TABLE IF EXISTS utilisateurs;

CREATE TABLE utilisateurs (
    id                INTEGER PRIMARY KEY AUTOINCREMENT,
    nom               TEXT NOT NULL,
    email             TEXT NOT NULL UNIQUE,
    mot_de_passe_hash TEXT NOT NULL,
    role              TEXT NOT NULL DEFAULT 'utilisateur'
                      CHECK (role IN ('utilisateur', 'gestionnaire', 'administrateur'))
);

CREATE TABLE statuts (
    id      INTEGER PRIMARY KEY,
    libelle TEXT NOT NULL UNIQUE
);

CREATE TABLE Categories (
    id      INTEGER PRIMARY KEY AUTOINCREMENT,
    libelle TEXT NOT NULL UNIQUE
);

CREATE TABLE trajets (
    id            INTEGER PRIMARY KEY AUTOINCREMENT,
    depart        TEXT    NOT NULL,
    destination   TEXT    NOT NULL,
    date_depart   TEXT    NOT NULL,                  -- 'YYYY-MM-DD HH:MM:SS'
    prix          INTEGER NOT NULL CHECK (prix >= 0),
    nombre_places INTEGER NOT NULL CHECK (nombre_places > 0),
    categorie_id  INTEGER NOT NULL,
    FOREIGN KEY (categorie_id) REFERENCES Categories(id) ON DELETE RESTRICT
);

CREATE TABLE reservations (
    id             INTEGER PRIMARY KEY AUTOINCREMENT,
    utilisateur_id INTEGER NOT NULL,
    trajet_id      INTEGER NOT NULL,
    nb_places      INTEGER NOT NULL DEFAULT 1 CHECK (nb_places > 0),
    statut_id      INTEGER NOT NULL DEFAULT 1,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id),
    FOREIGN KEY (trajet_id)      REFERENCES trajets(id),
    FOREIGN KEY (statut_id)      REFERENCES statuts(id)
);
