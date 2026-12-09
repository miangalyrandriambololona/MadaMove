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

INSERT INTO Categories (id, libelle) VALUES
(1, 'VIP'),
(2, 'Classe'),
(3, 'Economique');

INSERT INTO trajets (id, depart, destination, date_depart, prix, nombre_places, categorie_id) VALUES
(1, 'Antananarivo', 'Antsirabe',    '2026-12-15 06:00:00', 15000, 18, 1),
(2, 'Antananarivo', 'Toamasina',    '2026-12-16 05:30:00', 45000, 18, 2),
(3, 'Antananarivo', 'Mahajanga',    '2026-12-17 05:00:00', 55000, 16, 3),
(4, 'Antananarivo', 'Fianarantsoa', '2026-12-18 06:30:00', 40000, 18, 1);

INSERT INTO reservations (id, utilisateur_id, trajet_id, nb_places, statut_id) VALUES
(1, 3, 1, 2, 2),
(2, 4, 1, 1, 1),
(3, 4, 2, 3, 2),
(4, 3, 3, 1, 3);
