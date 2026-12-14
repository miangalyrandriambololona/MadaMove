-- Mot de passe de tous les comptes : Passw0rd!2026

PRAGMA foreign_keys = ON;

INSERT INTO utilisateurs (
    id, nom, email, mot_de_passe_hash, role, email_verified_at
) VALUES
(1, 'Hery Andriamanana', 'admin@madamove.mg',        '$2y$10$80rRjA4q20yhoJ9xSmas/uTwi/RiV7O.YXEFfC9yFNWQzojdxUfsy', 'administrateur', datetime('now')),
(2, 'Soa Razafindrabe',  'gestionnaire@madamove.mg', '$2y$10$80rRjA4q20yhoJ9xSmas/uTwi/RiV7O.YXEFfC9yFNWQzojdxUfsy', 'gestionnaire',   datetime('now')),
(3, 'Jean Rakotoarisoa', 'jean@exemple.mg',          '$2y$10$80rRjA4q20yhoJ9xSmas/uTwi/RiV7O.YXEFfC9yFNWQzojdxUfsy', 'utilisateur',    datetime('now')),
(4, 'Vololona Rasoa',    'vololona@exemple.mg',      '$2y$10$80rRjA4q20yhoJ9xSmas/uTwi/RiV7O.YXEFfC9yFNWQzojdxUfsy', 'utilisateur',    datetime('now'));

INSERT INTO Categories (id, libelle) VALUES
(1, 'VIP'),
(2, 'Classe'),
(3, 'Economique');

INSERT INTO trajets (id, depart, destination, date_depart, prix, nombre_places, categorie_id) VALUES
(1, 'Antananarivo', 'Antsirabe',    '2026-12-15 06:00:00', 15000, 18, 1),
(2, 'Antananarivo', 'Toamasina',    '2026-12-16 05:30:00', 45000, 18, 2),
(3, 'Antananarivo', 'Mahajanga',    '2026-12-17 05:00:00', 55000, 16, 3),
(4, 'Antananarivo', 'Fianarantsoa', '2026-12-18 06:30:00', 40000, 18, 1);

INSERT INTO "order" (id, user_id, total_price, status) VALUES
(1, 3, 75000, 'pending'),
(2, 4, 135000, 'validated'),
(3, 3, 55000, 'cancelled');

INSERT INTO orderLine (id, order_id, trajet_id, quantity, price) VALUES
(1, 1, 1, 2, 15000),
(2, 1, 2, 1, 45000),
(3, 2, 2, 3, 45000),
(4, 3, 3, 1, 55000);
