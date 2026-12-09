<?php
$pageTitle = 'Accès refusé — MadaMove';
require_once __DIR__ . '/../partials/header.php';
$e = fn(?string $v): string => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
?>

<h1>403 — Accès refusé</h1>
<p><?= $e($message ?? 'Vous n\'avez pas accès à cette page.') ?></p>
<a href="/">Retour à l'accueil</a>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>