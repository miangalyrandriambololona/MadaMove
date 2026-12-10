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
            Flight::response()->status(404);
            Flight::render('erreurs/404', [
                'message' => "Ce trajet n'existe pas ou n'existe plus.",
            ]);
            return;
        }

        Flight::render('trajets/detail', [
            'trajet' => $trajet,
        ]);
    }
}
