<?php

class OrderController
{
    private $orderRepo;

    public function __construct($orderRepo)
    {
        $this->orderRepo = $orderRepo;
    }

    public function afficherMaCommande(): void
    {
        $userId = (int) $_SESSION['user_id'];
        Flight::render('orders/maCommande', [
            'order' => $this->orderRepo->trouverOrderEnAttente($userId),
        ]);
    }

    public function ajoutOrder(): void
    {
        $saisie = Flight::request()->data->getData();
        $trajetId = isset($saisie['trajet_id']) && is_scalar($saisie['trajet_id'])
            ? filter_var($saisie['trajet_id'], FILTER_VALIDATE_INT)
            : false;
        $quantity = isset($saisie['quantity']) && is_scalar($saisie['quantity'])
            ? filter_var($saisie['quantity'], FILTER_VALIDATE_INT)
            : false;

        if ($trajetId === false || $trajetId < 1 || $quantity === false || $quantity < 1) {
            $_SESSION['flash_error'] = 'Choisissez un trajet et un nombre de places valide.';
            Flight::redirect('/trajets');
            return;
        }

        try {
            $this->orderRepo->ajoutOrder((int) $_SESSION['user_id'], $trajetId, $quantity);
            $_SESSION['flash_success'] = 'La réservation a été ajoutée à votre commande.';
            Flight::redirect('/ma-commande');
        } catch (DomainException $e) {
            $_SESSION['flash_error'] = $e->getMessage();
            Flight::redirect('/trajets/' . $trajetId);
        } catch (Throwable $e) {
            error_log('Erreur ajout réservation : ' . $e->getMessage());
            $_SESSION['flash_error'] = 'Impossible d’ajouter cette réservation pour le moment.';
            Flight::redirect('/trajets/' . $trajetId);
        }
    }

    public function modifierLigne(int $lineId): void
    {
        $saisie = Flight::request()->data->getData();
        $quantity = isset($saisie['quantity']) && is_scalar($saisie['quantity'])
            ? filter_var($saisie['quantity'], FILTER_VALIDATE_INT)
            : false;
        if ($quantity === false || $quantity < 1) {
            $_SESSION['flash_error'] = 'Le nombre de places doit être un entier supérieur à zéro.';
            Flight::redirect('/ma-commande');
            return;
        }

        try {
            $this->orderRepo->modifierLigne((int) $_SESSION['user_id'], $lineId, $quantity);
            $_SESSION['flash_success'] = 'La quantité de la réservation a été modifiée.';
        } catch (DomainException $e) {
            $_SESSION['flash_error'] = $e->getMessage();
        } catch (Throwable $e) {
            error_log('Erreur modification ligne de commande : ' . $e->getMessage());
            $_SESSION['flash_error'] = 'Impossible de modifier cette réservation pour le moment.';
        }

        Flight::redirect('/ma-commande');
    }

    public function supprimerLigne(int $lineId): void
    {
        try {
            $this->orderRepo->supprimerLigne((int) $_SESSION['user_id'], $lineId);
            $_SESSION['flash_success'] = 'La réservation a été retirée de votre commande.';
        } catch (DomainException $e) {
            $_SESSION['flash_error'] = $e->getMessage();
        } catch (Throwable $e) {
            error_log('Erreur suppression ligne de commande : ' . $e->getMessage());
            $_SESSION['flash_error'] = 'Impossible de retirer cette réservation pour le moment.';
        }

        Flight::redirect('/ma-commande');
    }

    public function listerAValider(): void
    {
        Flight::render('admin/listeOrder', [
            'orders' => $this->orderRepo->listerOrdersEnAttente(),
        ]);
    }

    public function validOrder(int $orderId): void
    {
        try {
            $this->orderRepo->validOrder($orderId);
            $_SESSION['flash_success'] = 'La commande a été validée.';
        } catch (DomainException $e) {
            $_SESSION['flash_error'] = $e->getMessage();
        } catch (Throwable $e) {
            error_log('Erreur validation commande : ' . $e->getMessage());
            $_SESSION['flash_error'] = 'Impossible de valider cette commande pour le moment.';
        }

        Flight::redirect('/admin/reservations');
    }

    public function refuserOrder(int $orderId): void
    {
        try {
            $this->orderRepo->refuserOrder($orderId);
            $_SESSION['flash_success'] = 'La commande a été refusée.';
        } catch (DomainException $e) {
            $_SESSION['flash_error'] = $e->getMessage();
        } catch (Throwable $e) {
            error_log('Erreur refus commande : ' . $e->getMessage());
            $_SESSION['flash_error'] = 'Impossible de refuser cette commande pour le moment.';
        }

        Flight::redirect('/admin/reservations');
    }
}
