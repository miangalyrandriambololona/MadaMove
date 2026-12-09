<link rel="stylesheet" href="/css/style.css">
<?php
function h($texte)
{
    return htmlspecialchars((string) $texte, ENT_QUOTES, "UTF-8");
}
?>
<main>
    <div>
        <h1>Inscription</h1>
        <a href="/connexion">Deja un compte ? Se connecter</a>
    </div>

    <?php if (isset($erreurs["global"])): ?>
        <div>
            <p><?= h($erreurs["global"]) ?></p>
        </div>
    <?php endif; ?>

    <form method="POST" action="/inscription" onsubmit="document.getElementById('btn-inscription').disabled = true;">
        <div>
            <label for="nom_complet">Nom complet</label>
            <input id="nom_complet" type="text" name="nom_complet" value="<?= h($donnees["nom_complet"]) ?>" required>
            <?php if (isset($erreurs["nom_complet"])): ?>
                <p><?= h($erreurs["nom_complet"]) ?></p>
            <?php endif; ?>
        </div>

        <div>
            <label for="email">E-mail</label>
            <input id="email" type="email" name="email" value="<?= h($donnees["email"]) ?>" required>
            <?php if (isset($erreurs["email"])): ?>
                <p><?= h($erreurs["email"]) ?></p>
            <?php endif; ?>
        </div>

        <div>
            <label for="mot_de_passe">Mot de passe</label>
            <input id="mot_de_passe" type="password" name="mot_de_passe" required>
            <?php if (isset($erreurs["mot_de_passe"])): ?>
                <p><?= h($erreurs["mot_de_passe"]) ?></p>
            <?php endif; ?>
        </div>

        <div>
            <label for="confirmation_mot_de_passe">Confirmer le mot de passe</label>
            <input id="confirmation_mot_de_passe" type="password" name="confirmation_mot_de_passe" required>
            <?php if (isset($erreurs["confirmation_mot_de_passe"])): ?>
                <p><?= h($erreurs["confirmation_mot_de_passe"]) ?></p>
            <?php endif; ?>
        </div>

        <div>
            <button id="btn-inscription" type="submit">S'inscrire</button>
        </div>
    </form>
</main>