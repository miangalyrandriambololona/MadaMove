<?php
$e = fn(?string $v): string => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
$clientId = (int)($client['id'] ?? 0);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Confirmer la suppression — MadaMove</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <main class="container">
        <h1>Supprimer le client</h1>

        <?php if (!empty($erreur)): ?>
            <div class="alert alert-error" role="alert">
                <?= $e($erreur) ?>
            </div>
        <?php endif; ?>

        <p>Voulez-vous vraiment supprimer définitivement le client <strong><?= $e($client['nom'] ?? '') ?></strong> ?</p>

        <form id="client-delete-form" action="/clients/<?= $clientId ?>/delete" method="POST">
            <button type="submit" id="confirm-delete-btn">Confirmer la suppression</button>
            <a href="/clients/<?= $clientId ?>">Annuler</a>
        </form>
    </main>

    <script>
        (function () {
            const form = document.getElementById('client-delete-form');
            const btn = document.getElementById('confirm-delete-btn');
            if (!form || !btn) return;

            form.addEventListener('submit', function () {
                btn.disabled = true;
                btn.textContent = 'Suppression...';
            });
        })();
    </script>
</body>
</html>