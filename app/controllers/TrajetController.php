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
}
