PRAGMA foreign_keys = ON;

INSERT OR IGNORE INTO utilisateurs (id, nom_complet, email, mot_de_passe_hash, role, actif) VALUES
(1, 'Admin MadaMove', 'admin@madamove.mg', '$2y$10$ExempleHashAdminPourTestUniquement12345678901234567890', 'administrateur', 1),
(2, 'Gestionnaire Activite', 'gestionnaire@madamove.mg', '$2y$10$ExempleHashGestionPourTestUniquement123456789012345678', 'gestionnaire', 1),
(3, 'Employe Guichet', 'utilisateur@madamove.mg', '$2y$10$ExempleHashUserPourTestUniquement123456789012345678901', 'utilisateur', 1);

INSERT OR IGNORE INTO clients (id, nom_complet, telephone, email, adresse, notes, supprime_le) VALUES
(1, 'Rakotoarisoa Jean', '034 12 345 67', 'jean.rakoto@exemple.mg', 'Tanjombato, Antananarivo', 'Voyage regulier', NULL),
(2, 'Rasoa Vololona', '033 98 765 43', 'vololona.rasoa@exemple.mg', 'Analakely, Antananarivo', 'Place cote fenetre si possible', NULL),
(3, 'Andrianina Mamy', '032 55 443 21', '', 'Toamasina', 'Bagage supplementaire frequent', NULL),
(4, 'Rabe Solo', '034 00 112 23', '', 'Antsirabe', 'Client archive pour test suppression logique', '2026-12-01 09:00:00');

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