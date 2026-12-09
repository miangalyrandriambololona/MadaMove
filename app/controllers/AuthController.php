<?php

class AuthController
{
    private $userRepo;
    private $userService;

    public function __construct($userRepo, $userService)
    {
        $this->userRepo = $userRepo;
        $this->userService = $userService;
    }

    public function formulaireInscription()
    {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }

        $donnees = array(
            "nom_complet" => "",
            "email" => ""
        );
        $erreurs = array();

        if (isset($_SESSION["old_inscription"])) {
            $donnees = $_SESSION["old_inscription"];
            unset($_SESSION["old_inscription"]);
        }

        if (isset($_SESSION["erreurs_inscription"])) {
            $erreurs = $_SESSION["erreurs_inscription"];
            unset($_SESSION["erreurs_inscription"]);
        }

        Flight::render("auth/inscription", array(
            "donnees" => $donnees,
            "erreurs" => $erreurs
        ));
    }

    public function inscrire()
    {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }

        $donnees = array(
            "nom_complet" => "",
            "email" => ""
        );

        if (isset($_POST["nom_complet"])) {
            $donnees["nom_complet"] = trim($_POST["nom_complet"]);
        }
        if (isset($_POST["email"])) {
            $donnees["email"] = trim($_POST["email"]);
        }

        $donnees["nom_complet"] = preg_replace("/\s+/", " ", $donnees["nom_complet"]);

        $motDePasse = isset($_POST["mot_de_passe"]) ? (string) $_POST["mot_de_passe"] : "";
        $confirmation = isset($_POST["confirmation_mot_de_passe"]) ? (string) $_POST["confirmation_mot_de_passe"] : "";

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

        if ($donnees["email"] == "") {
            $erreurs["email"] = "L'adresse e-mail est obligatoire.";
        } elseif (strlen($donnees["email"]) > 150) {
            $erreurs["email"] = "L'adresse e-mail ne doit pas depasser 150 caracteres.";
        } elseif (!filter_var($donnees["email"], FILTER_VALIDATE_EMAIL)) {
            $erreurs["email"] = "L'adresse e-mail n'est pas valide.";
        }

        if ($motDePasse == "") {
            $erreurs["mot_de_passe"] = "Le mot de passe est obligatoire.";
        } elseif (strlen($motDePasse) < 8) {
            $erreurs["mot_de_passe"] = "Le mot de passe doit contenir au moins 8 caracteres.";
        }

        if ($confirmation == "") {
            $erreurs["confirmation_mot_de_passe"] = "Veuillez confirmer le mot de passe.";
        } elseif ($motDePasse !== $confirmation) {
            $erreurs["confirmation_mot_de_passe"] = "La confirmation du mot de passe ne correspond pas.";
        }

        if (!isset($erreurs["email"])) {
            try {
                if ($this->userRepo->emailExisteDeja($donnees["email"])) {
                    $erreurs["email"] = "Cette adresse e-mail est deja utilisee.";
                }
            } catch (Exception $e) {
                $erreurs["global"] = "Impossible de finaliser l'inscription pour le moment.";
            }
        }

        if (count($erreurs) > 0) {
            $_SESSION["old_inscription"] = $donnees;
            $_SESSION["erreurs_inscription"] = $erreurs;
            Flight::redirect("/inscription");
            return;
        }

        try {
            $hash = $this->userService->hacherMotDePasse($motDePasse);
            $nouvelId = $this->userRepo->creerUtilisateur(array(
                "nom_complet" => $donnees["nom_complet"],
                "email" => $donnees["email"],
                "mot_de_passe_hash" => $hash
            ));

            $_SESSION["utilisateur"] = array(
                "id" => $nouvelId,
                "nom_complet" => $donnees["nom_complet"],
                "email" => $donnees["email"],
                "role" => "utilisateur"
            );
            $_SESSION["flash_succes"] = "Votre compte a bien ete cree.";
            Flight::redirect("/clients");
            return;
        } catch (Exception $e) {
            $erreurs["global"] = "Impossible de finaliser l'inscription pour le moment.";
            $_SESSION["old_inscription"] = $donnees;
            $_SESSION["erreurs_inscription"] = $erreurs;
            Flight::redirect("/inscription");
            return;
        }
    }
}