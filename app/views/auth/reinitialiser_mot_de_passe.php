<?php $tokenVal = htmlspecialchars((string)($token ?? ''), ENT_QUOTES, 'UTF-8'); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Nouveau mot de passe — MadaMove</title>
</head>
<body>
    <h1>Définir un nouveau mot de passe</h1>

    <?php if (!empty($tokenError)): ?>
        <p><?= htmlspecialchars((string)$tokenError, ENT_QUOTES, 'UTF-8') ?></p>
        <p><a href="/mot-de-passe-oublie">Demander un nouveau lien</a></p>
    <?php else: ?>
        <?php if (!empty($errors['general'])): ?>
            <p><?= htmlspecialchars((string)$errors['general'], ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <form method="POST" action="/reinitialiser-mot-de-passe">
            <input type="hidden" name="token" value="<?= $tokenVal ?>">

            <label for="mot_de_passe">Nouveau mot de passe</label>
            <input type="password" id="mot_de_passe" name="mot_de_passe" required>
            <?php if (!empty($errors['mot_de_passe'])): ?>
                <p><?= htmlspecialchars((string)$errors['mot_de_passe'], ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>

            <label for="mot_de_passe_confirmation">Confirmer le mot de passe</label>
            <input type="password" id="mot_de_passe_confirmation" name="mot_de_passe_confirmation" required>
            <?php if (!empty($errors['mot_de_passe_confirmation'])): ?>
                <p><?= htmlspecialchars((string)$errors['mot_de_passe_confirmation'], ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>

            <button type="submit">Enregistrer le mot de passe</button>
        </form>
    <?php endif; ?>
</body>
</html>