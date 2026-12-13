<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$flashError   = $_SESSION['flash_error'] ?? null;
$flashSuccess = $_SESSION['flash_success'] ?? null;
unset($_SESSION['flash_error'], $_SESSION['flash_success']);

$e = fn(?string $v): string => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion — MadaMove</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <main class="container">
        <h1>Connexion</h1>

        <?php if (!empty($flashError)): ?>
            <div class="alert alert-error" role="alert">
                <?= $e((string)$flashError) ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($flashSuccess)): ?>
            <div class="alert alert-success" role="status">
                <?= $e((string)$flashSuccess) ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($errors['general'])): ?>
            <div class="alert alert-error" role="alert">
                <?= $e($errors['general']) ?>
            </div>
        <?php endif; ?>

        <form id="login-form" action="/connexion" method="POST" novalidate>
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
                >
                <?php if (!empty($errors['mot_de_passe'])): ?>
                    <small class="error"><?= $e($errors['mot_de_passe']) ?></small>
                <?php endif; ?>
            </div>

            <div>
                <button type="submit" id="submit-login-btn">Se connecter</button>
                <a href="/inscription">Pas encore de compte ? S'inscrire</a>
                <a href="/mot-de-passe-oublie">Mot de passe oublié ?</a>
            </div>
        </form>
    </main>

    <script>
        (function () {
            const form = document.getElementById('login-form');
            const btn = document.getElementById('submit-login-btn');
            if (!form || !btn) return;

            form.addEventListener('submit', function () {
                btn.disabled = true;
                btn.textContent = 'Connexion...';
            });
        })();
    </script>
</body>
</html>