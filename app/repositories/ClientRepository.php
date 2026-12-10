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

        public function trouverParId($id)
    {
        $sql = "SELECT id, nom, email FROM utilisateurs WHERE id = :id AND role = 'utilisateur' LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(":id", (int) $id, PDO::PARAM_INT);
        $stmt->execute();

        $client = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($client === false) {
            return null;
        }

        return $client;
    }


    public function listerReservationsClient($clientId)
    {
        $sql = "SELECT ol.id, o.id AS order_id, ol.quantity AS nb_places,
                       CASE o.status
                           WHEN 'pending' THEN 'En attente'
                           WHEN 'validated' THEN 'Confirmée'
                           WHEN 'rejected' THEN 'Refusée'
                           ELSE 'Annulée'
                       END AS statut,
                       t.depart, t.destination, t.date_depart, ol.price,
                       (ol.price * ol.quantity) AS montant
                FROM orderLine ol
                JOIN \"order\" o ON o.id = ol.order_id
                JOIN trajets t ON t.id = ol.trajet_id
                WHERE o.user_id = :client_id
                ORDER BY o.created_at DESC, o.id DESC, ol.id DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(":client_id", (int) $clientId, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

public function create(array $data): int
    {
        $digitsPhone = preg_replace('/\s+/', '', (string)($data['telephone'] ?? ''));

        $email = trim((string)($data['email'] ?? ''));
        if ($email === '') {
            $email = 'client_' . $digitsPhone . '_' . uniqid() . '@madamove.local';
        }

        $defaultPasswordHash = password_hash(bin2hex(random_bytes(8)), PASSWORD_DEFAULT);

        $sql = 'INSERT INTO utilisateurs (nom, email, mot_de_passe_hash, role)
                VALUES (:nom, :email, :mot_de_passe_hash, :role)';

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':nom'               => $data['nom'],
            ':email'             => $email,
            ':mot_de_passe_hash' => $defaultPasswordHash,
            ':role'              => 'utilisateur',
        ]);

        return (int)$this->db->lastInsertId();
    }

    public function emailExistePourAutre(string $email, int $excludeId): bool
    {
        $sql = 'SELECT COUNT(*) FROM utilisateurs WHERE email = :email AND id != :id';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':email' => $email,
            ':id'    => $excludeId,
        ]);
        return (int)$stmt->fetchColumn() > 0;
    }

    public function update(int $id, array $data): bool
    {
        $digitsPhone = preg_replace('/\s+/', '', (string)($data['telephone'] ?? ''));

        $email = trim((string)($data['email'] ?? ''));
        if ($email === '') {
            $email = 'client_' . $digitsPhone . '_' . uniqid() . '@madamove.local';
        }

        $sql = "UPDATE utilisateurs
                SET nom = :nom, email = :email
                WHERE id = :id AND role = 'utilisateur'";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':nom'   => $data['nom'],
            ':email' => $email,
            ':id'    => $id,
        ]);
    }
    public function aDesReservations(int $clientId): bool
    {
        $sql = 'SELECT COUNT(*) FROM "order" WHERE user_id = :id';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $clientId]);
        return (int)$stmt->fetchColumn() > 0;
    }

    public function delete(int $id): bool
    {
        $sql = "DELETE FROM utilisateurs WHERE id = :id AND role = 'utilisateur'";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }
}