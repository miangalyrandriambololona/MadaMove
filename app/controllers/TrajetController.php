<?php

class TrajetController
{
    private $trajetRepo;

    public function __construct($trajetRepo)
    {
        $this->trajetRepo = $trajetRepo;
    }

    public function listerTrajets(): void
    {
        $role = RoleMiddleware::roleActuel();
        $vue = 'visiteur/listeTrajet';
        $recherche = $_GET['q'] ?? '';
        $erreurRecherche = '';

        if (!is_string($recherche)) {
            $recherche = '';
            $erreurRecherche = 'La recherche doit être du texte.';
        } else {
            $recherche = trim($recherche);
            if (mb_strlen($recherche) > 120) {
                $recherche = mb_substr($recherche, 0, 120);
                $erreurRecherche = 'La recherche ne doit pas dépasser 120 caractères.';
            }
        }

        $champsTexte = ['depart', 'destination', 'date_depart', 'categorie'];
        $champsNumeriques = ['prix', 'places_disponibles'];
        $filtres = [];
        $erreursFiltre = [];
        foreach ($champsTexte as $champ) {
            $valeur = $_GET[$champ] ?? '';
            if (!is_string($valeur)) {
                $erreursFiltre[$champ] = 'Le filtre doit être du texte.';
                continue;
            }
            $valeur = trim($valeur);
            if (mb_strlen($valeur) > 100) {
                $erreursFiltre[$champ] = 'Le filtre ne doit pas dépasser 100 caractères.';
                continue;
            }
            $filtres[$champ] = $valeur;
        }
        foreach ($champsNumeriques as $champ) {
            $valeur = $_GET[$champ] ?? '';
            if (!is_string($valeur)) {
                $erreursFiltre[$champ] = 'Le filtre doit être un nombre entier.';
                continue;
            }
            $valeur = trim($valeur);
            if ($valeur === '') {
                $filtres[$champ] = '';
                continue;
            }
            $nombre = filter_var($valeur, FILTER_VALIDATE_INT, [
                'options' => ['min_range' => 0],
            ]);
            if ($nombre === false) {
                $erreursFiltre[$champ] = 'Saisissez un entier positif ou nul.';
                continue;
            }
            $filtres[$champ] = (string) $nombre;
        }

        $tri = $_GET['tri'] ?? 'date_depart';
        if (!is_string($tri) || !in_array($tri, ['date_depart', 'prix', 'places_disponibles'], true)) {
            $erreursFiltre['tri'] = 'Choisissez un champ de tri valide.';
            $tri = 'date_depart';
        }
        $ordre = $_GET['ordre'] ?? 'asc';
        if (!is_string($ordre) || !in_array(strtolower($ordre), ['asc', 'desc'], true)) {
            $erreursFiltre['ordre'] = 'Choisissez un ordre de tri valide.';
            $ordre = 'asc';
        } else {
            $ordre = strtolower($ordre);
        }

        if ($role === 'utilisateur') {
            $vue = 'clients/listeTrajet';
        } elseif (in_array($role, ['gestionnaire', 'administrateur'], true)) {
            $vue = 'admin/listeTrajet';
        }

        $rechercheActive = $recherche !== ''
            || count(array_filter($filtres, static function ($valeur): bool {
                return $valeur !== '';
            })) > 0;

        Flight::render($vue, [
            'trajets' => $erreurRecherche === '' && $erreursFiltre === []
                ? $this->trajetRepo->listerTrajets($filtres, $recherche, $tri, $ordre)
                : [],
            'recherche' => $recherche,
            'erreurRecherche' => $erreurRecherche,
            'filtres' => $filtres,
            'erreursFiltre' => $erreursFiltre,
            'tri' => $tri,
            'ordre' => $ordre,
            'rechercheActive' => $rechercheActive,
        ]);
    }

    public function afficherDetail(int $id): void
    {
        $trajet = $id > 0 ? $this->trajetRepo->trouverTrajetParId($id) : null;

        if ($trajet === null) {
            $this->afficherIntrouvable();
            return;
        }

        Flight::render('trajets/detail', [
            'trajet' => $trajet,
        ]);
    }

    public function modifierFormulaire(int $id): void
    {
        $trajet = $id > 0 ? $this->trajetRepo->trouverTrajetParId($id) : null;

        if ($trajet === null) {
            $this->afficherIntrouvable();
            return;
        }

        $erreurs = $_SESSION['trajet_form_errors'] ?? [];
        $ancienneSaisie = $_SESSION['trajet_form_old'] ?? [
            'depart' => $trajet['depart'],
            'destination' => $trajet['destination'],
            'date_depart' => str_replace(' ', 'T', substr($trajet['date_depart'], 0, 16)),
            'prix' => (string) $trajet['prix'],
            'nombre_places' => (string) $trajet['nombre_places'],
            'categorie_id' => (string) $trajet['categorie_id'],
        ];
        unset($_SESSION['trajet_form_errors'], $_SESSION['trajet_form_old']);

        Flight::render('trajets/formulaire', [
            'categories' => $this->trajetRepo->listerCategories(),
            'erreurs' => $erreurs,
            'ancienneSaisie' => $ancienneSaisie,
            'titrePage' => 'Modifier le trajet',
            'actionFormulaire' => '/trajets/' . $id . '/modifier',
            'urlAnnulation' => '/trajets/' . $id,
            'libelleBouton' => 'Enregistrer les modifications',
        ]);
    }

    public function modifier(int $id): void
    {
        $trajet = $id > 0 ? $this->trajetRepo->trouverTrajetParId($id) : null;

        if ($trajet === null) {
            $this->afficherIntrouvable();
            return;
        }

        $validation = $this->validerSaisie(Flight::request()->data->getData());
        if ($validation['erreurs'] !== []) {
            $_SESSION['trajet_form_errors'] = $validation['erreurs'];
            $_SESSION['trajet_form_old'] = $validation['ancienneSaisie'];
            Flight::redirect('/trajets/' . $id . '/modifier');
            return;
        }

        try {
            $modificationReussie = $this->trajetRepo->modifier($id, $validation['donnees']);
            if (!$modificationReussie) {
                throw new RuntimeException('La requête de modification du trajet a échoué.');
            }
            $_SESSION['flash_success'] = 'Le trajet a bien été modifié.';
            Flight::redirect('/trajets/' . $id);
        } catch (Throwable $e) {
            error_log('Erreur modification trajet : ' . $e->getMessage());
            $_SESSION['trajet_form_errors'] = [
                'general' => 'Une erreur est survenue lors de la modification du trajet.',
            ];
            $_SESSION['trajet_form_old'] = $validation['ancienneSaisie'];
            Flight::redirect('/trajets/' . $id . '/modifier');
        }
    }

    public function creerFormulaire(): void
    {
        $erreurs = $_SESSION['trajet_create_errors'] ?? [];
        $ancienneSaisie = $_SESSION['trajet_create_old'] ?? [
            'depart' => '',
            'destination' => '',
            'date_depart' => '',
            'prix' => '',
            'nombre_places' => '',
            'categorie_id' => '',
        ];
        unset($_SESSION['trajet_create_errors'], $_SESSION['trajet_create_old']);

        Flight::render('trajets/formulaire', [
            'categories' => $this->trajetRepo->listerCategories(),
            'erreurs' => $erreurs,
            'ancienneSaisie' => $ancienneSaisie,
            'titrePage' => 'Créer un trajet',
            'actionFormulaire' => '/trajets/nouveau',
            'urlAnnulation' => '/trajets',
            'libelleBouton' => 'Créer le trajet',
        ]);
    }

    public function creer(): void
    {
        $validation = $this->validerSaisie(Flight::request()->data->getData());
        if ($validation['erreurs'] !== []) {
            $_SESSION['trajet_create_errors'] = $validation['erreurs'];
            $_SESSION['trajet_create_old'] = $validation['ancienneSaisie'];
            Flight::redirect('/trajets/nouveau');
            return;
        }

        try {
            $trajetId = $this->trajetRepo->creer($validation['donnees']);
            if ($trajetId < 1) {
                throw new RuntimeException('La création du trajet a échoué.');
            }
            $_SESSION['flash_success'] = 'Le trajet a bien été créé.';
            Flight::redirect('/trajets/' . $trajetId);
        } catch (Throwable $e) {
            error_log('Erreur création trajet : ' . $e->getMessage());
            $_SESSION['trajet_create_errors'] = [
                'general' => 'Une erreur est survenue lors de la création du trajet.',
            ];
            $_SESSION['trajet_create_old'] = $validation['ancienneSaisie'];
            Flight::redirect('/trajets/nouveau');
        }
    }

    private function validerSaisie(array $saisie): array
    {
        $valeur = static function (string $champ) use ($saisie): string {
            return isset($saisie[$champ]) && is_scalar($saisie[$champ])
                ? trim((string) $saisie[$champ])
                : '';
        };
        $ancienneSaisie = [
            'depart' => $valeur('depart'),
            'destination' => $valeur('destination'),
            'date_depart' => $valeur('date_depart'),
            'prix' => $valeur('prix'),
            'nombre_places' => $valeur('nombre_places'),
            'categorie_id' => $valeur('categorie_id'),
        ];
        $erreurs = [];

        foreach (['depart', 'destination'] as $champ) {
            if ($ancienneSaisie[$champ] === '') {
                $erreurs[$champ] = $champ === 'depart'
                    ? 'Le lieu de départ est obligatoire.'
                    : 'La destination est obligatoire.';
            } elseif (mb_strlen($ancienneSaisie[$champ]) > 120) {
                $erreurs[$champ] = 'Ce champ ne doit pas dépasser 120 caractères.';
            }
        }

        $dateDepart = DateTime::createFromFormat('!Y-m-d\TH:i', $ancienneSaisie['date_depart']);
        if (
            $dateDepart === false
            || $dateDepart->format('Y-m-d\TH:i') !== $ancienneSaisie['date_depart']
        ) {
            $erreurs['date_depart'] = 'Saisissez une date et une heure de départ valides.';
        }

        $prix = filter_var($ancienneSaisie['prix'], FILTER_VALIDATE_INT);
        if ($prix === false || $prix < 0) {
            $erreurs['prix'] = 'Le prix doit être un nombre entier positif ou nul.';
        }

        $nombrePlaces = filter_var($ancienneSaisie['nombre_places'], FILTER_VALIDATE_INT);
        if ($nombrePlaces === false || $nombrePlaces < 1) {
            $erreurs['nombre_places'] = 'Le nombre de places doit être un entier supérieur à zéro.';
        }

        $categorieId = filter_var($ancienneSaisie['categorie_id'], FILTER_VALIDATE_INT);
        if ($categorieId === false || $categorieId < 1 || !$this->trajetRepo->categorieExiste($categorieId)) {
            $erreurs['categorie_id'] = 'Sélectionnez une catégorie valide.';
        }

        $donnees = null;
        if ($erreurs === []) {
            $donnees = [
                'depart' => $ancienneSaisie['depart'],
                'destination' => $ancienneSaisie['destination'],
                'date_depart' => $dateDepart->format('Y-m-d H:i:s'),
                'prix' => $prix,
                'nombre_places' => $nombrePlaces,
                'categorie_id' => $categorieId,
            ];
        }

        return [
            'ancienneSaisie' => $ancienneSaisie,
            'erreurs' => $erreurs,
            'donnees' => $donnees,
        ];
    }

    private function afficherIntrouvable(): void
    {
        Flight::response()->status(404);
        Flight::render('erreurs/404', [
            'message' => "Ce trajet n'existe pas ou n'existe plus.",
        ]);
    }
}
