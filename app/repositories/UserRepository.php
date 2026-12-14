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
            'SELECT id, nom, email, mot_de_passe_hash, role,
                    email_verified_at, email_verification_token
             FROM utilisateurs
             WHERE LOWER(email) = :email
             LIMIT 1'
        );
        $stmt->execute([':email' => $emailNormalise]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        return $user !== false ? $user : null;
    }

    public function createUser(array $data, string $verificationToken): int
    {
        $hash = password_hash((string)$data['mot_de_passe'], PASSWORD_DEFAULT);

        $sql = 'INSERT INTO utilisateurs (
                    nom, email, mot_de_passe_hash, role, email_verification_token
                ) VALUES (
                    :nom, :email, :mot_de_passe_hash, :role, :email_verification_token
                )';

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':nom'                       => trim((string)$data['nom']),
            ':email'                     => mb_strtolower(trim((string)$data['email'])),
            ':mot_de_passe_hash'         => $hash,
            ':role'                      => 'utilisateur',
            ':email_verification_token'  => hash('sha256', $verificationToken),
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
    public function findByVerificationToken(string $token): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id FROM utilisateurs
             WHERE email_verification_token IN (:hashed_token, :legacy_token)
               AND email_verified_at IS NULL
             LIMIT 1'
        );
        $stmt->execute([
            ':hashed_token' => hash('sha256', $token),
            ':legacy_token' => $token,
        ]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        return $user !== false ? $user : null;
    }

    public function markEmailAsVerified(int $userId): void
    {
        $stmt = $this->db->prepare(
            'UPDATE utilisateurs
             SET email_verified_at = :now, email_verification_token = NULL
             WHERE id = :id AND email_verified_at IS NULL'
        );
        $stmt->execute([
            ':now' => gmdate('Y-m-d H:i:s'),
            ':id'  => $userId,
        ]);
    }

    public function deleteUnverifiedUser(int $userId, string $token): void
    {
        $stmt = $this->db->prepare(
            'DELETE FROM utilisateurs
             WHERE id = :id
               AND email_verified_at IS NULL
               AND email_verification_token = :token'
        );
        $stmt->execute([
            ':id'    => $userId,
            ':token' => hash('sha256', $token),
        ]);
    }
}