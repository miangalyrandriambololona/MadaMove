<?php

class ClientController
{
    private $clientRepo;

    public function __construct($clientRepo)
    {
        $this->clientRepo = $clientRepo;
    }

        public function index()
    {
        $parPage = 10;

        $page = 1;
        if (isset($_GET["page"])) {
            $valeur = filter_var($_GET["page"], FILTER_VALIDATE_INT, array("options" => array("min_range" => 1)));
            if ($valeur !== false) {
                $page = $valeur;
            }
        }

        $erreur = "";
        $clients = array();
        $total = 0;
        $totalPages = 1;

        try {
            $total = $this->clientRepo->compterClients();
            $totalPages = (int) ceil($total / $parPage);
            if ($totalPages < 1) {
                $totalPages = 1;
            }
            if ($page > $totalPages) {
                $page = $totalPages;
            }
            $decalage = ($page - 1) * $parPage;
            $clients = $this->clientRepo->listerClients($parPage, $decalage);
        } catch (Exception $e) {
            error_log("Liste des clients : " . $e->getMessage());
            $erreur = "Impossible d'afficher la liste des clients pour le moment.";
        }

        $debut = 0;
        $fin = 0;
        if (count($clients) > 0) {
            $debut = (($page - 1) * $parPage) + 1;
            $fin = $debut + count($clients) - 1;
        }

        Flight::render("clients/liste", array(
            "clients" => $clients,
            "erreur" => $erreur,
            "page" => $page,
            "totalPages" => $totalPages,
            "total" => $total,
            "debut" => $debut,
            "fin" => $fin
        ));
    }


        public function detail($id)
    {
        $page = 1;
        if (isset($_GET["page"])) {
            $valeur = filter_var($_GET["page"], FILTER_VALIDATE_INT, array("options" => array("min_range" => 1)));
            if ($valeur !== false) {
                $page = $valeur;
            }
        }

        $idNum = (int) $id;
        if ($idNum <= 0) {
            $this->afficherIntrouvable("Ce client n'existe pas ou n'existe plus.");
            return;
        }

        $erreur = "";
        $client = null;
        $reservations = array();

        try {
            $client = $this->clientRepo->trouverParId($idNum);
            if ($client !== null) {
                $reservations = $this->clientRepo->listerReservationsClient($idNum);
            }
        } catch (Exception $e) {
            error_log("Detail du client : " . $e->getMessage());
            $erreur = "Impossible d'afficher ce client pour le moment.";
        }

        if ($client === null && $erreur == "") {
            $this->afficherIntrouvable("Ce client n'existe pas ou n'existe plus.");
            return;
        }

        if ($erreur != "") {
            Flight::response()->status(500);
        }

        Flight::render("clients/detail", array(
            "client" => $client,
            "reservations" => $reservations,
            "erreur" => $erreur,
            "page" => $page
        ));
    }
    
        private function afficherIntrouvable($message)
    {
        Flight::response()->status(404);
        Flight::render("erreurs/404", array("message" => $message));
    }
}