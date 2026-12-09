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
        $erreur = "";
        $clients = array();

        try {
            $clients = $this->clientRepo->listerClients();
        } catch (Exception $e) {
            error_log("Liste des clients : " . $e->getMessage());
            $erreur = "Impossible d'afficher la liste des clients pour le moment.";
        }

        Flight::render("clients/liste", array(
            "clients" => $clients,
            "erreur" => $erreur
        ));
    }
}