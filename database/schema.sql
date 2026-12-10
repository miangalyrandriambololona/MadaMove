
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

drop table reservations;

create table order (
    id integer primary key autoincrement,
    user_id integer not null,
    total_price integer not null,
    status text not null default 'pending' check (status in ('pending', 'paid', 'cancelled')),
    created_at text not null default (datetime('now')),
    updated_at text not null default (datetime('now')),
    foreign key (user_id) references utilisateurs(id)
);

create table orderLine (
    id integer primary key autoincrement,
    order_id integer not null,
    trajet_id integer not null,
    quantity integer not null default 1 check (quantity > 0),
    price integer not null check (price >= 0),
    foreign key (order_id) references order(id),
    foreign key (trajet_id) references trajets(id)
);