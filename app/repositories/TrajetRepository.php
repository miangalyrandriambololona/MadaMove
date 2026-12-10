<?php

class TrajetRepository
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function listerTrajets()
    {
        $sql = "SELECT t.id, t.depart, t.destination, t.date_depart, t.prix, t.nombre_places,
                       c.libelle AS categorie
                FROM trajets t
                JOIN Categories c ON c.id = t.categorie_id
                ORDER BY t.date_depart ASC, t.id ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function trouverTrajetParId(int $id): ?array
    {
        $sql = "SELECT t.id, t.depart, t.destination, t.date_depart, t.prix, t.nombre_places,
                       c.libelle AS categorie
                FROM trajets t
                JOIN Categories c ON c.id = t.categorie_id
                WHERE t.id = :id
                LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $trajet = $stmt->fetch(PDO::FETCH_ASSOC);

        return $trajet === false ? null : $trajet;
    }
}
