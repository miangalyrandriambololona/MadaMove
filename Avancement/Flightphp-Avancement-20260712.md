# Suivi d'avancement du binôme

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.

## Identité du binôme

| Champ | Valeur |
|---|---|
| Membre 1 (nom, prénom) | KoAlaa69 |
| ETU 1 (numéro étudiant du membre 1) | 4186 (Absent) |
| Membre 2 (nom, prénom) | miangalyrandriambololona |
| ETU 2 (numéro étudiant du membre 2) | 4230 |
| Contexte choisi (gargote, papeterie, autre) | Taxi-brousse |
| Nom du projet | MadaMove |
| Adresse du dépôt Git | https://github.com/miangalyrandriambololona/MadaMove |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Organisation du binôme | Terminé | … |
| 2 | Environnement installé | Terminé | … |
| 3 | Premier « Hello » avec Flight | Terminé | … |
| 4 | Cahier des charges lu et note de recherche commencée | En cours | … |
| 5 | Modèle de données et base SQLite | Terminé | … |
| 6 | Première entité de bout en bout (clients) | Terminé | … |
| 7 | Authentification et rôles |Terminé | … |
| 8 | Maquettes et retours visuels | À faire | … |
| 9 | Jalon de fin de séance | À faire | … |

---

## Étape 1 : Organisation du binôme

- [x] Contexte et nom du projet choisis
- [x] Dépôt Git partagé créé, les deux membres y ont accès
- [x] `.gitignore` en place (au minimum `vendor/`)
- [ ] Règles de travail écrites (branches, messages de commit)

**Répartition du travail pour cette étape :** …

**Difficultés rencontrées :** …

---

## Étape 2 : Environnement

- [x] PHP installé (version : 8.5.2)
- [x] Composer installé (version : 2.9.3)
- [x] Extension `pdo_sqlite` présente (vérifiée avec `php -m`)
- [ ] Environnement identique ou comparable chez les deux membres

**Difficultés rencontrées et solutions trouvées :** …

---

## Étape 3 : Premier « Hello » avec Flight

- [x] FlightPHP installé
- [x] Une première route répond dans le navigateur
- [x] Choix de départ : minimal / squelette (barrer la mention inutile)
- [x] Le rôle de chaque dossier ou fichier principal est compris

**Explication, en 3 lignes, du chemin parcouru par une requête (navigateur, route, réponse) :**

Le navigateur demande l'URL à app/routes.php
La route appelle AuthController, qui demande "hello" à UserService et UserRepository
AuthController affiche hello dans le navigateur

---

## Étape 4 : Cahier des charges et note de recherche

- [x] Cahier des charges lu par les deux membres
- [x] Rôles et droits de chaque rôle définis (tableau ci-dessous)
- [ ] Réponses aux pistes de recherche commencées

**Droits par rôle :**

| Action | Visiteur | Utilisateur | Gestionnaire | Administrateur |
|---|---|---|---|---|
| Consulter l'accueil et la liste des trajets | Oui | Oui | Oui | Oui |
| S'inscrire, se connecter | Oui | Oui | Oui | Oui |
| Voir et modifier son profil et son mot de passe | Non | Oui | Oui | Oui |
| Créer une réservation | Non | Oui | Non | Non |
| Voir ses propres réservations | Non | Oui | Non | Non |
| Voir toutes les réservations | Non | Non | Oui | Oui |
| Modifier le nombre de places d'une réservation | Non | Oui | Oui | Oui |
| Valider une réservation | Non | Non | Oui | Oui |
| Annuler une réservation | Non | Oui | Oui | Oui |
| Voir la liste des utilisateurs | Non | Non | Oui | Oui |
| Créer ou modifier un trajet (prix, places, date) | Non | Non | Non | Oui |
| Supprimer un trajet | Non | Non | Non | Oui |
| Voir le tableau de bord | Non | Non | Oui | Oui |
| Ajouter un compte gestionnaire ou administrateur | Non | Non | Non | Oui |
| Changer le rôle d'un utilisateur | Non | Non | Non | Oui |
**Pistes de recherche traitées :**

| Piste | Réponse en 3 à 5 lignes | Source consultée |
|---|---|---|
| … | … | … |

---

## Étape 5 : Modèle de données et base SQLite

- [x] Attributs, types, clés et contraintes définis pour chaque entité
- [] Schéma du modèle dessiné (image ou fichier ajouté au dépôt)
- [x] Fichier `schema.sql` écrit
- [x] Fichier `seed.sql` avec des données de démonstration
- [x] Base SQLite créée à partir des scripts
- [x] Connexion PDO fonctionnelle

**Entités retenues et choix importants (clés, contraintes, suppression logique ou non) :**

…

**Difficultés rencontrées :** …

---

## Étape 6 : Première entité de bout en bout (clients)

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Liste | [x] | 09/12/2026 | ETU 2 |
| Pagination | [x] |09/12/2026 | ETU 2 |
| Détail | [x] | 09/12/2026|ETU 2  |
| Page 404 pour un identifiant inexistant | [x] |09/12/2026| ETU 2 |
| Formulaire de création avec validation côté serveur | [x] | 09/12/2026 |ETU 2  |
| Modification | [x] | 09/12/2026| ETU 2 |
| Suppression avec confirmation | [x] | 09/12/2026| ETU 2|

**Choix techniques justifiés (organisation du code, gestion des erreurs, validation) :**

…

---

## Étape 7 : Authentification et rôles

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Inscription | [ x] | 09/12/2026 | ETU 2 |
| Connexion avec mot de passe haché | [x] | 09/12/2026 | ETU 2 |
| Déconnexion | [x] | 09/12/2026 | ETU 2 |
| Protection des pages selon le rôle | [x] | 09/12/2026 | ETU 2 |
| Contrôle des droits sur chaque route | [x] | 09/12/2026 | EETU 2 |

**Test de sécurité réalisé (exemple : changer l'identifiant dans l'adresse) et résultat :**

…

---

## Étape 8 : Maquettes et retours visuels

- [ ] Croquis ou maquettes des écrans principaux ajoutés au dépôt
- [ ] Messages de succès et d'erreur présents
- [ ] État « liste vide » présent
- [ ] Indicateur de chargement ou retour après une action

**Décisions de design prises (couleurs, polices, composants) :** …

---

## Étape 9 : Jalon de fin de séance

- [ ] Dépôt Git propre, avec un historique de commits lisible
- [ ] `README` expliquant comment installer et lancer le projet
- [ ] Base SQLite créée par script
- [ ] Liste des clients affichée depuis la base

**Adresse du dernier commit : …**

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| … | … | … | … | … |

---

## Répartition globale du travail

| Membre | Principales contributions |
|---|---|
| Membre 1 | … |
| Membre 2 | … |

---

## Bilan du binôme

**Points réussis :** …

**Difficultés principales du projet :** …

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** …

**Points à reprendre avec l'enseignant :** …
