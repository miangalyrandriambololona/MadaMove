<?php
$e = fn(?string $v): string => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
$clientId = (int)($client['id'] ?? 0);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier le client — MadaMove</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <main class="container">
        <h1>Modifier le client</h1>

        <?php if (!empty($errors['general'])): ?>
            <div class="alert alert-error" role="alert">
                <?= $e($errors['general']) ?>
            </div>
        <?php endif; ?>

        <form id="client-edit-form" action="/clients/<?= $clientId ?>/edit" method="POST" novalidate>
            <div>
                <label for="nom">Nom *</label>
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
                <label for="telephone">Téléphone *</label>
                <input
                    type="tel"
                    id="telephone"
                    name="telephone"
                    required
                    placeholder="ex: 033 83 098 22"
                    value="<?= $e($old['telephone'] ?? '') ?>"
                >
                <small class="hint">10 chiffres commençant par 033, 032, 034, 038 ou 020 (avec ou sans espaces, ex: 033 83 098 22).</small>
                <?php if (!empty($errors['telephone'])): ?>
                    <small class="error"><?= $e($errors['telephone']) ?></small>
                <?php endif; ?>
            </div>

            <div>
                <label for="email">E-mail (facultatif)</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    maxlength="150"
                    placeholder="facultatif — ex: nom@exemple.mg"
                    value="<?= $e($old['email'] ?? '') ?>"
                >
                <?php if (!empty($errors['email'])): ?>
                    <small class="error"><?= $e($errors['email']) ?></small>
                <?php endif; ?>
            </div>

            <div>
                <label for="adresse">Adresse</label>
                <input
                    type="text"
                    id="adresse"
                    name="adresse"
                    maxlength="255"
                    value="<?= $e($old['adresse'] ?? '') ?>"
                >
                <?php if (!empty($errors['adresse'])): ?>
                    <small class="error"><?= $e($errors['adresse']) ?></small>
                <?php endif; ?>
            </div>

            <div>
                <button type="submit" id="submit-edit-client-btn">Enregistrer les modifications</button>
                <a href="/clients/<?= $clientId ?>">Annuler</a>
            </div>
        </form>
    </main>

    <script>
        (function () {
            const form = document.getElementById('client-edit-form');
            const btn = document.getElementById('submit-edit-client-btn');
            if (!form || !btn) return;

            form.addEventListener('submit', function () {
                btn.disabled = true;
                btn.textContent = 'Enregistrement...';
            });
        })();
    </script>
</body>
</html>