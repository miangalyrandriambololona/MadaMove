<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$e = fn(?string $v): string => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');

$flashSuccess = $_SESSION['flash_success'] ?? null;
$flashError   = $_SESSION['flash_error'] ?? null;
unset($_SESSION['flash_success'], $_SESSION['flash_error']);

$isLoggedIn = !empty($_SESSION['user_id']);
$userNom    = (string)($_SESSION['user_nom'] ?? '');
$userRole   = (string)($_SESSION['user_role'] ?? 'visiteur');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $e($pageTitle ?? 'MadaMove') ?></title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <header class="site-header">
        <div class="container header-inner">
            <a href="/" class="brand">MadaMove</a>

            <nav class="main-nav" aria-label="Navigation principale">
                <a href="/">Accueil</a>
                <a href="/trajets">Trajets</a>

                <?php if (class_exists('RoleMiddleware') && RoleMiddleware::aRole(['utilisateur', 'gestionnaire', 'administrateur'])): ?>
                    <a href="/clients">Clients</a>
                <?php endif; ?>

                <?php if (class_exists('RoleMiddleware') && RoleMiddleware::aRole(['utilisateur'])): ?>
                    <a href="/ma-commande">Ma commande</a>
                <?php endif; ?>

                <?php if (class_exists('RoleMiddleware') && RoleMiddleware::aRole(['administrateur'])): ?>
                    <a href="/admin/reservations">Réservations à valider</a>
                <?php endif; ?>

                <?php if (class_exists('RoleMiddleware') && RoleMiddleware::aRole(['gestionnaire', 'administrateur'])): ?>
                    <a href="/clients/create">Nouveau client</a>
                <?php endif; ?>
            </nav>

            <div class="auth-zone">
                <?php if ($isLoggedIn): ?>
                    <span class="user-badge">
                        <?= $e($userNom) ?> (<?= $e($userRole) ?>)
                    </span>
                    <form action="/deconnexion" method="POST" class="logout-form">
                        <button type="submit">Se déconnecter</button>
                    </form>
                <?php else: ?>
                    <a href="/connexion">Connexion</a>
                    <a href="/inscription">Inscription</a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <main class="container">
        <?php if (!empty($flashSuccess)): ?>
            <div class="alert alert-success" role="status">
                <?= $e($flashSuccess) ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($flashError)): ?>
            <div class="alert alert-error" role="alert">
                <?= $e($flashError) ?>
            </div>
        <?php endif; ?>