<?php

declare(strict_types=1);

class RoleMiddleware
{
    public static function demarrerSession(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
    }

    public static function roleActuel(): string
    {
        self::demarrerSession();

        if (empty($_SESSION['user_id'])) {
            return 'visiteur';
        }

        return (string)($_SESSION['user_role'] ?? 'utilisateur');
    }

    public static function aRole(array $rolesAutorises): bool
    {
        return in_array(self::roleActuel(), $rolesAutorises, true);
    }

    public static function verifierAccesPage(array $rolesAutorises): void
    {
        self::demarrerSession();

        if (empty($_SESSION['user_id'])) {
            $_SESSION['flash_error'] = 'Connectez-vous pour accéder à cette page.';
            Flight::redirect('/connexion');
            exit;
        }

        $role = (string)($_SESSION['user_role'] ?? 'utilisateur');
        if (!in_array($role, $rolesAutorises, true)) {
            Flight::response()->status(403);
            Flight::render('erreurs/403', [
                'message' => 'Accès refusé pour votre rôle (' . $role . ').',
            ]);
            exit;
        }
    }
    public static function verifierAccesRoute(array $rolesAutorises): void
    {
        self::demarrerSession();

        if (empty($_SESSION['user_id'])) {
            $_SESSION['flash_error'] = 'Connectez-vous pour accéder à cette action.';
            Flight::redirect('/connexion');
            exit;
        }

        $role = (string)($_SESSION['user_role'] ?? 'utilisateur');
        if (!in_array($role, $rolesAutorises, true)) {
            Flight::response()->status(403);
            if (file_exists(__DIR__ . '/../views/erreurs/403.php')) {
                Flight::render('erreurs/403', [
                    'message' => 'Action non autorisée pour votre rôle (' . $role . ').',
                ]);
            } else {
                echo '403 — Accès refusé';
            }
            exit;
        }
    }
}