<?php

class OrderController
{
private $orderRepo;
private $auditRepo;

public function __construct($orderRepo, $auditRepo = null)
{
    $this->orderRepo = $orderRepo;
    $this->auditRepo = $auditRepo;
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
        $userId = (int)$_SESSION['user_id'];
        $this->orderRepo->supprimerLigne($userId, $lineId);

        if ($this->auditRepo !== null) {
            $this->auditRepo->enregistrer(
                $userId,
                'suppression_definitive',
                'orderLine',
                $lineId,
                'ligne retiree'
            );
        }

        $_SESSION['flash_success'] = 'La réservation a été retirée de votre commande.';
    } catch (DomainException $e) {
        $_SESSION['flash_error'] = $e->getMessage();
    } catch (Throwable $e) {
        error_log('Erreur suppression ligne : ' . $e->getMessage());
        $_SESSION['flash_error'] = 'Impossible de retirer cette réservation pour le moment.';
    }

    Flight::redirect('/ma-commande');
}

    public function listerAValider(): void
    {
        $champsTexte = ['client', 'created_at', 'trajet', 'date_depart'];
        $champsNumeriques = ['order_id', 'quantity', 'price', 'line_total', 'total_price'];
        $filtres = [];
        $erreursFiltre = [];
        foreach ($champsTexte as $champ) {
            $valeur = $_GET[$champ] ?? '';
            if (!is_string($valeur)) {
                $erreursFiltre[$champ] = 'Valeur de filtre invalide.';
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
                $erreursFiltre[$champ] = 'Valeur de filtre invalide.';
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

        Flight::render('admin/listeOrder', [
            'orders' => $erreursFiltre === []
                ? $this->orderRepo->listerOrdersEnAttente($filtres)
                : [],
            'filtres' => $filtres,
            'erreursFiltre' => $erreursFiltre,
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
