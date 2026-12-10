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

        if ($role === 'utilisateur') {
            $vue = 'clients/listeTrajet';
        } elseif (in_array($role, ['gestionnaire', 'administrateur'], true)) {
            $vue = 'admin/listeTrajet';
        }

        Flight::render($vue, [
            'trajets' => $this->trajetRepo->listerTrajets(),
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

        Flight::render('trajets/modifier', [
            'trajet' => $trajet,
            'categories' => $this->trajetRepo->listerCategories(),
            'erreurs' => $erreurs,
            'ancienneSaisie' => $ancienneSaisie,
        ]);
    }

    public function modifier(int $id): void
    {
        $trajet = $id > 0 ? $this->trajetRepo->trouverTrajetParId($id) : null;

        if ($trajet === null) {
            $this->afficherIntrouvable();
            return;
        }

        $saisie = Flight::request()->data->getData();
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

        foreach (['depart' => 'départ', 'destination' => 'destination'] as $champ => $libelle) {
            if ($ancienneSaisie[$champ] === '') {
                $erreurs[$champ] = 'Le ' . $libelle . ' est obligatoire.';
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

        if ($erreurs !== []) {
            $_SESSION['trajet_form_errors'] = $erreurs;
            $_SESSION['trajet_form_old'] = $ancienneSaisie;
            Flight::redirect('/trajets/' . $id . '/modifier');
            return;
        }

        try {
            $this->trajetRepo->modifier($id, [
                'depart' => $ancienneSaisie['depart'],
                'destination' => $ancienneSaisie['destination'],
                'date_depart' => $dateDepart->format('Y-m-d H:i:s'),
                'prix' => $prix,
                'nombre_places' => $nombrePlaces,
                'categorie_id' => $categorieId,
            ]);
            $_SESSION['flash_success'] = 'Le trajet a bien été modifié.';
            Flight::redirect('/trajets/' . $id);
        } catch (Throwable $e) {
            error_log('Erreur modification trajet : ' . $e->getMessage());
            $_SESSION['trajet_form_errors'] = [
                'general' => 'Une erreur est survenue lors de la modification du trajet.',
            ];
            $_SESSION['trajet_form_old'] = $ancienneSaisie;
            Flight::redirect('/trajets/' . $id . '/modifier');
        }
    }

    private function afficherIntrouvable(): void
    {
        Flight::response()->status(404);
        Flight::render('erreurs/404', [
            'message' => "Ce trajet n'existe pas ou n'existe plus.",
        ]);
    }
}
