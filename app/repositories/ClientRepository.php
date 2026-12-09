<?php

class ClientRepository
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }


    public function compterClients()
    {
        $sql = "SELECT COUNT(*) FROM utilisateurs WHERE role = 'utilisateur'";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return (int) $stmt->fetchColumn();
    }

    public function listerClients($parPage, $decalage)
    {
        $sql = "SELECT id, nom, email FROM utilisateurs WHERE role = 'utilisateur' ORDER BY nom ASC, id ASC LIMIT :limite OFFSET :decalage";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(":limite", (int) $parPage, PDO::PARAM_INT);
        $stmt->bindValue(":decalage", (int) $decalage, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}