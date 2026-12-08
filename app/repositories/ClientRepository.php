<?php

class ClientRepository
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function compterClients($recherche, $etat)
    {
        $sql = "SELECT COUNT(*) FROM clients WHERE 1 = 1";
        $params = array();

        if ($etat == "archives") {
            $sql = $sql . " AND supprime_le IS NOT NULL";
        } elseif ($etat == "tous") {
            $sql = $sql;
        } else {
            $sql = $sql . " AND supprime_le IS NULL";
        }

        if ($recherche != "") {
            $sql = $sql . " AND (nom_complet LIKE :recherche OR telephone LIKE :recherche OR adresse LIKE :recherche)";
            $params[":recherche"] = "%" . $recherche . "%";
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return (int) $stmt->fetchColumn();
    }

    public function listerClients($recherche, $etat, $tri, $sens, $parPage, $offset)
    {
        $colonne = "date_creation";
        if ($tri == "nom_complet") {
            $colonne = "nom_complet";
        } elseif ($tri == "telephone") {
            $colonne = "telephone";
        } elseif ($tri == "adresse") {
            $colonne = "adresse";
        }

        $ordre = "DESC";
        if (strtoupper($sens) == "ASC") {
            $ordre = "ASC";
        }

        $sql = "SELECT id, nom_complet, telephone, email, adresse, notes, supprime_le, date_creation FROM clients WHERE 1 = 1";
        $params = array();

        if ($etat == "archives") {
            $sql = $sql . " AND supprime_le IS NOT NULL";
        } elseif ($etat == "tous") {
            $sql = $sql;
        } else {
            $sql = $sql . " AND supprime_le IS NULL";
        }

        if ($recherche != "") {
            $sql = $sql . " AND (nom_complet LIKE :recherche OR telephone LIKE :recherche OR adresse LIKE :recherche)";
            $params[":recherche"] = "%" . $recherche . "%";
        }

        $sql = $sql . " ORDER BY " . $colonne . " " . $ordre . ", id DESC LIMIT :limit OFFSET :offset";

        $stmt = $this->db->prepare($sql);

        foreach ($params as $cle => $valeur) {
            $stmt->bindValue($cle, $valeur, PDO::PARAM_STR);
        }

        $stmt->bindValue(":limit", (int) $parPage, PDO::PARAM_INT);
        $stmt->bindValue(":offset", (int) $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function trouverParId($id)
    {
        $sql = "SELECT id, nom_complet, telephone, email, adresse, notes, supprime_le, date_creation FROM clients WHERE id = :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(":id", (int) $id, PDO::PARAM_INT);
        $stmt->execute();

        $client = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($client === false) {
            return null;
        }

        return $client;
    }

    public function listerCommandesClient($clientId)
    {
        $sql = "SELECT id, date_commande, statut, montant_total, notes FROM commandes WHERE client_id = :client_id ORDER BY id DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(":client_id", (int) $clientId, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function creerClient($donnees)
    {
        $sql = "INSERT INTO clients (nom_complet, telephone, email, adresse, notes, date_creation) VALUES (:nom_complet, :telephone, :email, :adresse, :notes, datetime('now'))";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(":nom_complet", (string) $donnees["nom_complet"], PDO::PARAM_STR);
        $stmt->bindValue(":telephone", (string) $donnees["telephone"], PDO::PARAM_STR);
        $stmt->bindValue(":email", (string) $donnees["email"], PDO::PARAM_STR);
        $stmt->bindValue(":adresse", (string) $donnees["adresse"], PDO::PARAM_STR);
        $stmt->bindValue(":notes", (string) $donnees["notes"], PDO::PARAM_STR);
        $stmt->execute();

        return (int) $this->db->lastInsertId();
    }
public function clientExisteDeja($nomComplet, $telephone, $email, $adresse)
    {
        $sql = "SELECT id FROM clients WHERE supprime_le IS NULL AND LOWER(nom_complet) = LOWER(:nom_complet) AND telephone = :telephone AND LOWER(email) = LOWER(:email) AND LOWER(adresse) = LOWER(:adresse) LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(":nom_complet", (string) $nomComplet, PDO::PARAM_STR);
        $stmt->bindValue(":telephone", (string) $telephone, PDO::PARAM_STR);
        $stmt->bindValue(":email", (string) $email, PDO::PARAM_STR);
        $stmt->bindValue(":adresse", (string) $adresse, PDO::PARAM_STR);
        $stmt->execute();

        $ligne = $stmt->fetch(PDO::FETCH_ASSOC);
        return $ligne !== false;
    }
}