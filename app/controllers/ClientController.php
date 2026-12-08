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
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION["utilisateur"]) || !isset($_SESSION["utilisateur"]["id"])) {
            Flight::redirect("/connexion");
            return;
        }

        $role = "utilisateur";
        if (isset($_SESSION["utilisateur"]["role"])) {
            $role = $_SESSION["utilisateur"]["role"];
        }

        $recherche = "";
        if (isset($_GET["q"])) {
            $recherche = trim($_GET["q"]);
        }

        $etat = "actifs";
        if (isset($_GET["etat"]) && $_GET["etat"] != "") {
            $etat = $_GET["etat"];
        }

        if ($etat == "archives" && $role != "gestionnaire" && $role != "administrateur") {
            $etat = "actifs";
        }

        $tri = "date_creation";
        if (isset($_GET["tri"]) && $_GET["tri"] != "") {
            $tri = $_GET["tri"];
        }

        $sens = "DESC";
        if (isset($_GET["sens"]) && $_GET["sens"] != "") {
            $sens = $_GET["sens"];
        }

        $parPage = 10;
        if (isset($_GET["par_page"])) {
            $choixParPage = (int) $_GET["par_page"];
            if ($choixParPage == 2 || $choixParPage == 5 || $choixParPage == 10 || $choixParPage == 20 || $choixParPage == 50) {
                $parPage = $choixParPage;
            }
        }

        $page = 1;
        if (isset($_GET["page"]) && (int) $_GET["page"] > 0) {
            $page = (int) $_GET["page"];
        }

        $erreur = "";
        $clients = array();
        $total = 0;
        $totalPages = 1;

        try {
            $total = $this->clientRepo->compterClients($recherche, $etat);
            $totalPages = (int) ceil($total / $parPage);
            if ($totalPages < 1) {
                $totalPages = 1;
            }
            if ($page > $totalPages) {
                $page = $totalPages;
            }
            $offset = ($page - 1) * $parPage;
            $clients = $this->clientRepo->listerClients($recherche, $etat, $tri, $sens, $parPage, $offset);
        } catch (Exception $e) {
            $erreur = "Impossible d'afficher la liste des clients pour le moment.";
        }

        $debutAffichage = 0;
        $finAffichage = 0;
        if ($total > 0) {
            $debutAffichage = (($page - 1) * $parPage) + 1;
            $finAffichage = $debutAffichage + count($clients) - 1;
        }

        $messageSucces = "";
        if (isset($_SESSION["flash_succes"])) {
            $messageSucces = $_SESSION["flash_succes"];
            unset($_SESSION["flash_succes"]);
        }

        Flight::render("clients/liste", array(
            "clients" => $clients,
            "recherche" => $recherche,
            "etat" => $etat,
            "tri" => $tri,
            "sens" => $sens,
            "page" => $page,
            "parPage" => $parPage,
            "total" => $total,
            "totalPages" => $totalPages,
            "debutAffichage" => $debutAffichage,
            "finAffichage" => $finAffichage,
            "role" => $role,
            "erreur" => $erreur,
            "messageSucces" => $messageSucces
        ));
    }

    public function detail($id)
    {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION["utilisateur"]) || !isset($_SESSION["utilisateur"]["id"])) {
            Flight::redirect("/connexion");
            return;
        }

        $role = "utilisateur";
        if (isset($_SESSION["utilisateur"]["role"])) {
            $role = $_SESSION["utilisateur"]["role"];
        }

        $idNum = (int) $id;
        if ($idNum <= 0) {
            Flight::response()->status(404);
            Flight::render("clients/introuvable", array("message" => "Client introuvable."));
            return;
        }

        $erreur = "";
        $client = null;
        $commandes = array();

        try {
            $client = $this->clientRepo->trouverParId($idNum);
            if ($client === null) {
                Flight::response()->status(404);
                Flight::render("clients/introuvable", array("message" => "Ce client n'existe pas."));
                return;
            }

            if (!empty($client["supprime_le"]) && $role != "gestionnaire" && $role != "administrateur") {
                Flight::response()->status(404);
                Flight::render("clients/introuvable", array("message" => "Ce client n'est plus disponible."));
                return;
            }

            $commandes = $this->clientRepo->listerCommandesClient($idNum);
        } catch (Exception $e) {
            $erreur = "Impossible d'afficher le detail du client pour le moment.";
        }

        Flight::render("clients/detail", array(
            "client" => $client,
            "commandes" => $commandes,
            "role" => $role,
            "erreur" => $erreur
        ));
    }
}