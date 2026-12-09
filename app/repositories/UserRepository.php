<?php

class UserRepository
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function trouverParEmail($email)
    {
        $sql = "SELECT id, nom_complet, email, mot_de_passe_hash, role, actif, date_creation FROM utilisateurs WHERE LOWER(TRIM(email)) = LOWER(TRIM(:email)) LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(":email", (string) $email, PDO::PARAM_STR);
        $stmt->execute();

        $ligne = $stmt->fetch(PDO::FETCH_ASSOC);
        return $ligne !== false ? $ligne : null;
    }

    public function trouverParId($id)
    {
        $sql = "SELECT id, nom_complet, email, role, actif, date_creation FROM utilisateurs WHERE id = :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(":id", (int) $id, PDO::PARAM_INT);
        $stmt->execute();

        $ligne = $stmt->fetch(PDO::FETCH_ASSOC);
        return $ligne !== false ? $ligne : null;
    }

    public function emailExisteDeja($email)
    {
        return $this->trouverParEmail($email) !== null;
    }

    public function creerUtilisateur($donnees)
    {
        $sql = "INSERT INTO utilisateurs (nom_complet, email, mot_de_passe_hash, role, actif, date_creation) VALUES (:nom_complet, :email, :mot_de_passe_hash, :role, 1, CURRENT_TIMESTAMP)";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(":nom_complet", (string) $donnees["nom_complet"], PDO::PARAM_STR);
        $stmt->bindValue(":email", (string) $donnees["email"], PDO::PARAM_STR);
        $stmt->bindValue(":mot_de_passe_hash", (string) $donnees["mot_de_passe_hash"], PDO::PARAM_STR);
        $stmt->bindValue(":role", "utilisateur", PDO::PARAM_STR);
        $stmt->execute();

        return (int) $this->db->lastInsertId();
    }
}