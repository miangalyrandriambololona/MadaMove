<?php

declare(strict_types=1);

class UserRepository
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function emailExiste(string $email): bool
    {
        $emailNormalise = mb_strtolower(trim($email));
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM utilisateurs WHERE LOWER(email) = :email');
        $stmt->execute([':email' => $emailNormalise]);

        return (int)$stmt->fetchColumn() > 0;
    }

    public function findByEmail(string $email): ?array
    {
        $emailNormalise = mb_strtolower(trim($email));
        $stmt = $this->db->prepare(
            'SELECT id, nom, email, mot_de_passe_hash, role
             FROM utilisateurs
             WHERE LOWER(email) = :email
             LIMIT 1'
        );
        $stmt->execute([':email' => $emailNormalise]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        return $user !== false ? $user : null;
    }

    public function createUser(array $data): int
    {
        $hash = password_hash((string)$data['mot_de_passe'], PASSWORD_DEFAULT);

        $sql = 'INSERT INTO utilisateurs (nom, email, mot_de_passe_hash, role)
                VALUES (:nom, :email, :mot_de_passe_hash, :role)';

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':nom'               => trim((string)$data['nom']),
            ':email'             => mb_strtolower(trim((string)$data['email'])),
            ':mot_de_passe_hash' => $hash,
            ':role'              => 'utilisateur',
        ]);

        return (int)$this->db->lastInsertId();
    }
public function updatePassword(int $userId, string $plainPassword): bool
    {
        $hash = password_hash($plainPassword, PASSWORD_DEFAULT);

        $sql  = 'UPDATE utilisateurs SET mot_de_passe_hash = :hash WHERE id = :id';
        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':hash' => $hash,
            ':id'   => $userId,
        ]);
    }
}