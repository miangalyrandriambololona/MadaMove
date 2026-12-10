-- Mot de passe de tous les comptes : Passw0rd!2026

PRAGMA foreign_keys = ON;

INSERT INTO statuts (id, libelle) VALUES
(1, 'En attente'),
(2, 'Confirmée'),
(3, 'Annulée');

INSERT INTO utilisateurs (id, nom, email, mot_de_passe_hash, role) VALUES
(1, 'Hery Andriamanana', 'admin@madamove.mg',        '$2y$10$80rRjA4q20yhoJ9xSmas/uTwi/RiV7O.YXEFfC9yFNWQzojdxUfsy', 'administrateur'),
(2, 'Soa Razafindrabe',  'gestionnaire@madamove.mg', '$2y$10$80rRjA4q20yhoJ9xSmas/uTwi/RiV7O.YXEFfC9yFNWQzojdxUfsy', 'gestionnaire'),
(3, 'Jean Rakotoarisoa', 'jean@exemple.mg',          '$2y$10$80rRjA4q20yhoJ9xSmas/uTwi/RiV7O.YXEFfC9yFNWQzojdxUfsy', 'utilisateur'),
(4, 'Vololona Rasoa',    'vololona@exemple.mg',      '$2y$10$80rRjA4q20yhoJ9xSmas/uTwi/RiV7O.YXEFfC9yFNWQzojdxUfsy', 'utilisateur');

INSERT OR IGNORE INTO categories (id, nom, description) VALUES
(1, 'Billets trajet', 'Places passagers sur les lignes interurbaines'),
(2, 'Colis et bagages', 'Transport de colis et bagages supplementaires');

INSERT OR IGNORE INTO produits (id, categorie_id, nom_produit, prix_unitaire, actif) VALUES
(1, 1, 'Antananarivo -> Mahajanga (1 place)', 55000, 1),
(2, 1, 'Antananarivo -> Toamasina (1 place)', 45000, 1),
(3, 2, 'Colis standard', 15000, 1);

INSERT OR IGNORE INTO commandes (id, client_id, utilisateur_id, statut, montant_total, notes) VALUES
(1, 1, 3, 'confirmee', 110000, 'Depart matin'),
(2, 2, 3, 'en_attente', 60000, 'Confirmation par telephone'),
(3, 3, 2, 'confirmee', 15000, 'Colis depose au bureau');

INSERT OR IGNORE INTO lignes_commande (id, commande_id, produit_id, quantite, prix_unitaire, total_ligne, notes) VALUES
(1, 1, 1, 2, 55000, 110000, '2 places cote a cote'),
(2, 2, 2, 1, 45000, 45000, '1 place'),
(3, 2, 3, 1, 15000, 15000, '1 petit colis'),
(4, 3, 3, 1, 15000, 15000, 'Colis a recuperer a l arrivee');