<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mot de passe oublié - MadaMove</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <main class="auth-container">
        <h1>Mot de passe oublié</h1>
        <p>Entrez votre adresse e-mail pour recevoir un lien de réinitialisation.</p>

        <?php if (!empty($message)): ?>
            <div class="alert alert-info"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <?php if (!empty($error)): ?>
            <div class="alert alert-error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <form action="/mot-de-passe-oublie" method="POST">
            <label for="email">Adresse e-mail</label>
            <input
                type="email"
                id="email"
                name="email"
                value="<?= htmlspecialchars($email ?? '', ENT_QUOTES, 'UTF-8') ?>"
                required
                autofocus
            >

            <button type="submit">Envoyer la demande</button>
        </form>

        <p><a href="/connexion">Retour à la connexion</a></p>
    </main>
</body>
</html>