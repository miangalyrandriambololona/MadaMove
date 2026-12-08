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

        $messageSucces = "";
        if (isset($_SESSION["flash_succes"])) {
            $messageSucces = $_SESSION["flash_succes"];
            unset($_SESSION["flash_succes"]);
        }

        Flight::render("clients/detail", array(
            "client" => $client,
            "commandes" => $commandes,
            "role" => $role,
            "erreur" => $erreur,
            "messageSucces" => $messageSucces
        ));
    }
    public function formulaireCreation()
    {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION["utilisateur"]) || !isset($_SESSION["utilisateur"]["id"])) {
            Flight::redirect("/connexion");
            return;
        }

        $donnees = array(
            "nom_complet" => "",
            "telephone" => "",
            "email" => "",
            "adresse" => "",
            "notes" => ""
        );
        $erreurs = array();

        if (isset($_SESSION["old_client"])) {
            $donnees = $_SESSION["old_client"];
            unset($_SESSION["old_client"]);
        }

        if (isset($_SESSION["erreurs_client"])) {
            $erreurs = $_SESSION["erreurs_client"];
            unset($_SESSION["erreurs_client"]);
        }

        Flight::render("clients/creer", array(
            "donnees" => $donnees,
            "erreurs" => $erreurs
        ));
    }
public function enregistrerCreation()
    {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION["utilisateur"]) || !isset($_SESSION["utilisateur"]["id"])) {
            Flight::redirect("/connexion");
            return;
        }

        $donnees = array(
            "nom_complet" => "",
            "telephone" => "",
            "email" => "",
            "adresse" => "",
            "notes" => ""
        );

        if (isset($_POST["nom_complet"])) {
            $donnees["nom_complet"] = trim($_POST["nom_complet"]);
        }
        if (isset($_POST["telephone"])) {
            $donnees["telephone"] = trim($_POST["telephone"]);
        }
        if (isset($_POST["email"])) {
            $donnees["email"] = trim($_POST["email"]);
        }
        if (isset($_POST["adresse"])) {
            $donnees["adresse"] = trim($_POST["adresse"]);
        }
        if (isset($_POST["notes"])) {
            $donnees["notes"] = trim($_POST["notes"]);
        }

        $donnees["nom_complet"] = preg_replace("/\s+/", " ", $donnees["nom_complet"]);
        $donnees["telephone"] = preg_replace("/[^0-9]/", "", $donnees["telephone"]);
        $donnees["adresse"] = preg_replace("/\s+/", " ", $donnees["adresse"]);

        $erreurs = array();

        if ($donnees["nom_complet"] == "") {
            $erreurs["nom_complet"] = "Le nom complet est obligatoire.";
        } elseif (strlen($donnees["nom_complet"]) < 2) {
            $erreurs["nom_complet"] = "Le nom complet doit contenir au moins 2 caracteres.";
        } elseif (strlen($donnees["nom_complet"]) > 120) {
            $erreurs["nom_complet"] = "Le nom complet ne doit pas depasser 120 caracteres.";
        } elseif (preg_match("/\d/", $donnees["nom_complet"])) {
            $erreurs["nom_complet"] = "Le nom complet ne doit pas contenir de chiffres.";
        }

        if ($donnees["telephone"] == "") {
            $erreurs["telephone"] = "Le numero de telephone est obligatoire.";
        } elseif (!preg_match("/^(032|033|034|038)[0-9]{7}$/", $donnees["telephone"])) {
            $erreurs["telephone"] = "Le numero de telephone doit contenir 10 chiffres et commencer par 032, 033, 034 ou 038.";
        }

        if ($donnees["email"] != "") {
            if (strlen($donnees["email"]) > 150) {
                $erreurs["email"] = "L'adresse e-mail ne doit pas depasser 150 caracteres.";
            } elseif (!filter_var($donnees["email"], FILTER_VALIDATE_EMAIL)) {
                $erreurs["email"] = "L'adresse e-mail n'est pas valide.";
            }
        }

        if ($donnees["adresse"] == "") {
            $erreurs["adresse"] = "L'adresse est obligatoire.";
        } elseif (strlen($donnees["adresse"]) < 3) {
            $erreurs["adresse"] = "L'adresse doit contenir au moins 3 caracteres.";
        } elseif (strlen($donnees["adresse"]) > 200) {
            $erreurs["adresse"] = "L'adresse ne doit pas depasser 200 caracteres.";
        }

        if (strlen($donnees["notes"]) > 500) {
            $erreurs["notes"] = "Les notes ne doivent pas depasser 500 caracteres.";
        }

        if (!isset($erreurs["nom_complet"]) && !isset($erreurs["telephone"]) && !isset($erreurs["email"]) && !isset($erreurs["adresse"])) {
            try {
                if ($this->clientRepo->clientExisteDeja($donnees["nom_complet"], $donnees["telephone"], $donnees["email"], $donnees["adresse"])) {
                    $erreurs["global"] = "Vous etes deja inscrit.";
                }
            } catch (Exception $e) {
                $erreurs["global"] = "Impossible d'enregistrer le client pour le moment.";
            }
        }

        if (count($erreurs) > 0) {
            $_SESSION["old_client"] = $donnees;
            $_SESSION["erreurs_client"] = $erreurs;
            Flight::redirect("/clients/nouveau");
            return;
        }

        try {
            $nouvelId = $this->clientRepo->creerClient($donnees);
            $_SESSION["flash_succes"] = "Le client a bien ete ajoute.";
            Flight::redirect("/clients/" . $nouvelId);
        } catch (Exception $e) {
            $erreurs["global"] = "Impossible d'enregistrer le client pour le moment.";
            $_SESSION["old_client"] = $donnees;
            $_SESSION["erreurs_client"] = $erreurs;
            Flight::redirect("/clients/nouveau");
        }
    }   
    public function formulaireModification($id)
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

        $client = null;
        try {
            $client = $this->clientRepo->trouverParId($idNum);
        } catch (Exception $e) {
            Flight::render("clients/modifier", array(
                "client" => null,
                "donnees" => array(
                    "nom_complet" => "",
                    "telephone" => "",
                    "email" => "",
                    "adresse" => "",
                    "notes" => ""
                ),
                "erreurs" => array("global" => "Impossible de charger le client pour le moment.")
            ));
            return;
        }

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

        $donnees = array(
            "nom_complet" => isset($client["nom_complet"]) ? $client["nom_complet"] : "",
            "telephone" => isset($client["telephone"]) ? $client["telephone"] : "",
            "email" => isset($client["email"]) ? $client["email"] : "",
            "adresse" => isset($client["adresse"]) ? $client["adresse"] : "",
            "notes" => isset($client["notes"]) ? $client["notes"] : ""
        );
        $erreurs = array();

        if (isset($_SESSION["old_client_edit_" . $idNum])) {
            $donnees = $_SESSION["old_client_edit_" . $idNum];
            unset($_SESSION["old_client_edit_" . $idNum]);
        }

        if (isset($_SESSION["erreurs_client_edit_" . $idNum])) {
            $erreurs = $_SESSION["erreurs_client_edit_" . $idNum];
            unset($_SESSION["erreurs_client_edit_" . $idNum]);
        }

        Flight::render("clients/modifier", array(
            "client" => $client,
            "donnees" => $donnees,
            "erreurs" => $erreurs
        ));
    }

    public function enregistrerModification($id)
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

        $client = null;
        try {
            $client = $this->clientRepo->trouverParId($idNum);
        } catch (Exception $e) {
            $_SESSION["erreurs_client_edit_" . $idNum] = array("global" => "Impossible de modifier le client pour le moment.");
            Flight::redirect("/clients/" . $idNum . "/modifier");
            return;
        }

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

        $donnees = array(
            "nom_complet" => "",
            "telephone" => "",
            "email" => "",
            "adresse" => "",
            "notes" => ""
        );

        if (isset($_POST["nom_complet"])) {
            $donnees["nom_complet"] = trim($_POST["nom_complet"]);
        }
        if (isset($_POST["telephone"])) {
            $donnees["telephone"] = trim($_POST["telephone"]);
        }
        if (isset($_POST["email"])) {
            $donnees["email"] = trim($_POST["email"]);
        }
        if (isset($_POST["adresse"])) {
            $donnees["adresse"] = trim($_POST["adresse"]);
        }
        if (isset($_POST["notes"])) {
            $donnees["notes"] = trim($_POST["notes"]);
        }

        $donnees["nom_complet"] = preg_replace("/\s+/", " ", $donnees["nom_complet"]);
        $donnees["telephone"] = preg_replace("/[^0-9]/", "", $donnees["telephone"]);
        $donnees["adresse"] = preg_replace("/\s+/", " ", $donnees["adresse"]);

        $erreurs = array();

        if ($donnees["nom_complet"] == "") {
            $erreurs["nom_complet"] = "Le nom complet est obligatoire.";
        } elseif (strlen($donnees["nom_complet"]) < 2) {
            $erreurs["nom_complet"] = "Le nom complet doit contenir au moins 2 caracteres.";
        } elseif (strlen($donnees["nom_complet"]) > 120) {
            $erreurs["nom_complet"] = "Le nom complet ne doit pas depasser 120 caracteres.";
        } elseif (preg_match("/\d/", $donnees["nom_complet"])) {
            $erreurs["nom_complet"] = "Le nom complet ne doit pas contenir de chiffres.";
        }

        if ($donnees["telephone"] == "") {
            $erreurs["telephone"] = "Le numero de telephone est obligatoire.";
        } elseif (!preg_match("/^(032|033|034|038)[0-9]{7}$/", $donnees["telephone"])) {
            $erreurs["telephone"] = "Le numero de telephone doit contenir 10 chiffres et commencer par 032, 033, 034 ou 038.";
        }

        if ($donnees["email"] != "") {
            if (strlen($donnees["email"]) > 150) {
                $erreurs["email"] = "L'adresse e-mail ne doit pas depasser 150 caracteres.";
            } elseif (!filter_var($donnees["email"], FILTER_VALIDATE_EMAIL)) {
                $erreurs["email"] = "L'adresse e-mail n'est pas valide.";
            }
        }

        if ($donnees["adresse"] == "") {
            $erreurs["adresse"] = "L'adresse est obligatoire.";
        } elseif (strlen($donnees["adresse"]) < 3) {
            $erreurs["adresse"] = "L'adresse doit contenir au moins 3 caracteres.";
        } elseif (strlen($donnees["adresse"]) > 200) {
            $erreurs["adresse"] = "L'adresse ne doit pas depasser 200 caracteres.";
        }

        if (strlen($donnees["notes"]) > 500) {
            $erreurs["notes"] = "Les notes ne doivent pas depasser 500 caracteres.";
        }

        if (!isset($erreurs["nom_complet"]) && !isset($erreurs["telephone"]) && !isset($erreurs["email"]) && !isset($erreurs["adresse"])) {
            try {
                if ($this->clientRepo->autreClientExisteDeja($idNum, $donnees["nom_complet"], $donnees["telephone"], $donnees["email"], $donnees["adresse"])) {
                    $erreurs["global"] = "Vous etes deja inscrit.";
                }
            } catch (Exception $e) {
                $erreurs["global"] = "Impossible de modifier le client pour le moment.";
            }
        }

        if (count($erreurs) > 0) {
            $_SESSION["old_client_edit_" . $idNum] = $donnees;
            $_SESSION["erreurs_client_edit_" . $idNum] = $erreurs;
            Flight::redirect("/clients/" . $idNum . "/modifier");
            return;
        }

        try {
            $this->clientRepo->modifierClient($idNum, $donnees);
            unset($_SESSION["old_client_edit_" . $idNum]);
            unset($_SESSION["erreurs_client_edit_" . $idNum]);
            $_SESSION["flash_succes"] = "Le client a bien ete modifie.";
            Flight::redirect("/clients/" . $idNum);
            return;
        } catch (Exception $e) {
            $erreurs["global"] = "Impossible de modifier le client pour le moment.";
            $_SESSION["old_client_edit_" . $idNum] = $donnees;
            $_SESSION["erreurs_client_edit_" . $idNum] = $erreurs;
            Flight::redirect("/clients/" . $idNum . "/modifier");
            return;
        }
    } 
    public function supprimer($id)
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

        if ($role != "gestionnaire" && $role != "administrateur") {
            Flight::response()->status(403);
            Flight::render("clients/introuvable", array("message" => "Action non autorisee."));
            return;
        }

        $idNum = (int) $id;
        if ($idNum <= 0) {
            Flight::response()->status(404);
            Flight::render("clients/introuvable", array("message" => "Client introuvable."));
            return;
        }

        try {
            $client = $this->clientRepo->trouverParId($idNum);
            if ($client === null) {
                Flight::response()->status(404);
                Flight::render("clients/introuvable", array("message" => "Ce client n'existe pas."));
                return;
            }

            if (!empty($client["supprime_le"])) {
                $_SESSION["flash_succes"] = "Ce client est deja archive.";
                Flight::redirect("/clients");
                return;
            }

            $this->clientRepo->supprimerClient($idNum);
            $_SESSION["flash_succes"] = "Le client a bien ete supprime.";
            Flight::redirect("/clients");
            return;
        } catch (Exception $e) {
            $_SESSION["flash_succes"] = "";
            Flight::redirect("/clients/" . $idNum);
            return;
        }
    }
}