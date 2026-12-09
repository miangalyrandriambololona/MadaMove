<?php
$e = fn(?string $v): string => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription — MadaMove</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <main class="container">
        <h1>Créer un compte</h1>

        <?php if (!empty($errors['general'])): ?>
            <div class="alert alert-error" role="alert">
                <?= $e($errors['general']) ?>
            </div>
        <?php endif; ?>

        <form id="register-form" action="/inscription" method="POST" novalidate>
            <div>
                <label for="nom">Nom complet *</label>
                <input
                    type="text"
                    id="nom"
                    name="nom"
                    required
                    maxlength="120"
                    value="<?= $e($old['nom'] ?? '') ?>"
                >
                <?php if (!empty($errors['nom'])): ?>
                    <small class="error"><?= $e($errors['nom']) ?></small>
                <?php endif; ?>
            </div>

            <div>
                <label for="email">Adresse e-mail *</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    required
                    maxlength="150"
                    value="<?= $e($old['email'] ?? '') ?>"
                >
                <?php if (!empty($errors['email'])): ?>
                    <small class="error"><?= $e($errors['email']) ?></small>
                <?php endif; ?>
            </div>

            <div>
                <label for="mot_de_passe">Mot de passe *</label>
                <input
                    type="password"
                    id="mot_de_passe"
                    name="mot_de_passe"
                    required
                    minlength="6"
                >
                <small class="hint">6 caractères minimum.</small>
                <?php if (!empty($errors['mot_de_passe'])): ?>
                    <small class="error"><?= $e($errors['mot_de_passe']) ?></small>
                <?php endif; ?>
            </div>

            <div>
                <label for="mot_de_passe_confirmation">Confirmer le mot de passe *</label>
                <input
                    type="password"
                    id="mot_de_passe_confirmation"
                    name="mot_de_passe_confirmation"
                    required
                    minlength="6"
                >
                <?php if (!empty($errors['mot_de_passe_confirmation'])): ?>
                    <small class="error"><?= $e($errors['mot_de_passe_confirmation']) ?></small>
                <?php endif; ?>
            </div>

            <div>
                <button type="submit" id="submit-register-btn">S'inscrire</button>
                <a href="/connexion">Déjà un compte ? Se connecter</a>
            </div>
        </form>
    </main>

    <script>
        (function () {
            const form = document.getElementById('register-form');
            const btn = document.getElementById('submit-register-btn');
            if (!form || !btn) return;

            form.addEventListener('submit', function () {
                btn.disabled = true;
                btn.textContent = 'Inscription...';
            });
        })();
    </script>
</body>
</html>