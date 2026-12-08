<?php
function h($texte)
{
    return htmlspecialchars((string) $texte, ENT_QUOTES, "UTF-8");
}
?>
<main>
    <div>
        <a href="/clients">Annuler et revenir a la liste</a>
        <h1>Nouveau client</h1>
    </div>

    <?php if (isset($erreurs["global"])): ?>
        <div>
            <p><?= h($erreurs["global"]) ?></p>
        </div>
    <?php endif; ?>

    <form method="POST" action="/clients" onsubmit="document.getElementById('btn-enregistrer').disabled = true;">
        <div>
            <label for="nom_complet">Nom complet</label>
            <input id="nom_complet" type="text" name="nom_complet" value="<?= h($donnees["nom_complet"]) ?>" required>
            <?php if (isset($erreurs["nom_complet"])): ?>
                <p><?= h($erreurs["nom_complet"]) ?></p>
            <?php endif; ?>
        </div>

        <div>
            <label for="telephone">Telephone</label>
            <input id="telephone" type="text" name="telephone" value="<?= h($donnees["telephone"]) ?>" required>
            <?php if (isset($erreurs["telephone"])): ?>
                <p><?= h($erreurs["telephone"]) ?></p>
            <?php endif; ?>
        </div>

        <div>
            <label for="email">E-mail</label>
            <input id="email" type="email" name="email" value="<?= h($donnees["email"]) ?>">
            <?php if (isset($erreurs["email"])): ?>
                <p><?= h($erreurs["email"]) ?></p>
            <?php endif; ?>
        </div>

        <div>
            <label for="adresse">Adresse</label>
            <input id="adresse" type="text" name="adresse" value="<?= h($donnees["adresse"]) ?>" required>
            <?php if (isset($erreurs["adresse"])): ?>
                <p><?= h($erreurs["adresse"]) ?></p>
            <?php endif; ?>
        </div>

        <div>
            <label for="notes">Notes</label>
            <textarea id="notes" name="notes" rows="4"><?= h($donnees["notes"]) ?></textarea>
            <?php if (isset($erreurs["notes"])): ?>
                <p><?= h($erreurs["notes"]) ?></p>
            <?php endif; ?>
        </div>

        <div>
            <button id="btn-enregistrer" type="submit">Enregistrer</button>
            <a href="/clients">Annuler</a>
        </div>
    </form>
</main>