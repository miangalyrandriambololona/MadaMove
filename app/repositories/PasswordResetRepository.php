<?php

declare(strict_types=1);

class PasswordResetRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function creerJeton(int $userId, int $dureeMinutes = 30): string
    {
        $jetonClair = bin2hex(random_bytes(32));
        $jetonHash  = hash('sha256', $jetonClair);
        $expiresAt  = (new DateTimeImmutable('now'))
            ->modify('+' . $dureeMinutes . ' minutes')
            ->format('Y-m-d H:i:s');

        $invalidate = $this->pdo->prepare(
            'UPDATE password_resets
             SET used_at = CURRENT_TIMESTAMP
             WHERE user_id = :user_id AND used_at IS NULL'
        );
        $invalidate->execute(['user_id' => $userId]);

        $stmt = $this->pdo->prepare(
            'INSERT INTO password_resets (user_id, token_hash, expires_at)
             VALUES (:user_id, :token_hash, :expires_at)'
        );
        $stmt->execute([
            'user_id'    => $userId,
            'token_hash' => $jetonHash,
            'expires_at' => $expiresAt,
        ]);

        return $jetonClair;
    }
public function trouverJetonValide(string $tokenBrut): ?array
    {
        if ($tokenBrut === '') {
            return null;
        }

        $tokenHash  = hash('sha256', $tokenBrut);
        $maintenant = (new DateTimeImmutable('now'))->format('Y-m-d H:i:s');

        $sql = 'SELECT id, user_id, expires_at, used_at
                FROM password_resets
                WHERE token_hash = :token_hash
                  AND used_at IS NULL
                  AND expires_at > :maintenant
                ORDER BY id DESC
                LIMIT 1';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':token_hash' => $tokenHash,
            ':maintenant' => $maintenant,
        ]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row !== false ? $row : null;
    }

    public function marquerUtilise(int $id): bool
    {
        $maintenant = (new DateTimeImmutable('now'))->format('Y-m-d H:i:s');
        $sql        = 'UPDATE password_resets SET used_at = :maintenant WHERE id = :id';
        $stmt       = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':maintenant' => $maintenant,
            ':id'         => $id,
        ]);
    }
public function compterDemandesRecentes(int $userId, int $minutes = 15): int
    {
        $limite = (new DateTimeImmutable('now'))
            ->modify('-' . $minutes . ' minutes')
            ->format('Y-m-d H:i:s');

        $sql  = 'SELECT COUNT(*) FROM password_resets WHERE user_id = :user_id AND created_at >= :limite';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':user_id' => $userId,
            ':limite'  => $limite,
        ]);

        return (int)$stmt->fetchColumn();
    }
}