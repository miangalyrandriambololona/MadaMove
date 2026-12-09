<?php

class ClientRepository
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }


    public function listerClients()
    {
        $sql = "SELECT id, nom, email FROM utilisateurs WHERE role = 'utilisateur' ORDER BY nom ASC, id ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}