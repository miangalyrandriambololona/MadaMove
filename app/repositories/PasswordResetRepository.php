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
}