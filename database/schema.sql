
PRAGMA foreign_keys = ON;

DROP TABLE IF EXISTS orderLine;
DROP TABLE IF EXISTS "order";
DROP TABLE IF EXISTS reservations;
DROP TABLE IF EXISTS trajets;
DROP TABLE IF EXISTS Categories;
DROP TABLE IF EXISTS statuts;
DROP TABLE IF EXISTS utilisateurs;
DROP TABLE IF EXISTS AuditLog;

CREATE TABLE utilisateurs (
    id                INTEGER PRIMARY KEY AUTOINCREMENT,
    nom               TEXT NOT NULL,
    email             TEXT NOT NULL UNIQUE,
    mot_de_passe_hash TEXT NOT NULL,
    role              TEXT NOT NULL DEFAULT 'utilisateur'
                      CHECK (role IN ('utilisateur', 'gestionnaire', 'administrateur')),
    email_verified_at DATETIME DEFAULT NULL,
    email_verification_token TEXT DEFAULT NULL
    
);

CREATE UNIQUE INDEX idx_utilisateurs_email_verification_token
    ON utilisateurs (email_verification_token)
    WHERE email_verification_token IS NOT NULL;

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

CREATE TABLE "order" (
    id          INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id     INTEGER NOT NULL,
    total_price INTEGER NOT NULL DEFAULT 0 CHECK (total_price >= 0),
    status      TEXT NOT NULL DEFAULT 'pending'
                CHECK (status IN ('pending', 'validated', 'cancelled', 'rejected')),
    created_at  TEXT NOT NULL DEFAULT (datetime('now')),
    updated_at  TEXT NOT NULL DEFAULT (datetime('now')),
    FOREIGN KEY (user_id) REFERENCES utilisateurs(id) ON DELETE RESTRICT
);

CREATE UNIQUE INDEX one_pending_order_per_user
    ON "order" (user_id)
    WHERE status = 'pending';

CREATE TABLE orderLine (
    id       INTEGER PRIMARY KEY AUTOINCREMENT,
    order_id INTEGER NOT NULL,
    trajet_id INTEGER NOT NULL,
    quantity INTEGER NOT NULL DEFAULT 1 CHECK (quantity > 0),
    price    INTEGER NOT NULL CHECK (price >= 0),
    FOREIGN KEY (order_id) REFERENCES "order"(id) ON DELETE CASCADE,
    FOREIGN KEY (trajet_id) REFERENCES trajets(id) ON DELETE RESTRICT,
    UNIQUE (order_id, trajet_id)
);

CREATE INDEX order_line_trajet_idx ON orderLine (trajet_id);


CREATE TABLE IF NOT EXISTS password_resets (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    token_hash TEXT NOT NULL,
    expires_at TEXT NOT NULL,
    used_at TEXT DEFAULT NULL,
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE INDEX IF NOT EXISTS idx_password_resets_token_hash ON password_resets(token_hash);
CREATE INDEX IF NOT EXISTS idx_password_resets_user_id ON password_resets(user_id);

CREATE TABLE IF NOT EXISTS AuditLog (
    id         INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id    INTEGER DEFAULT NULL,
    action     TEXT NOT NULL,
    cible_type TEXT DEFAULT NULL,
    cible_id   INTEGER DEFAULT NULL,
    details    TEXT DEFAULT NULL,
    ip         TEXT DEFAULT NULL,
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES utilisateurs(id) ON DELETE SET NULL
);

CREATE INDEX IF NOT EXISTS idx_auditlog_action ON AuditLog(action);
CREATE INDEX IF NOT EXISTS idx_auditlog_user_id ON AuditLog(user_id);
CREATE INDEX IF NOT EXISTS idx_auditlog_created_at ON AuditLog(created_at);

ALTER TABLE clients ADD COLUMN deleted_at TEXT NULL;