<?php
$pageTitle = 'Modifier le trajet — MadaMove';
$trajetId = (int) $trajet['id'];
require_once __DIR__ . '/../partials/header.php';
?>

<h1>Modifier le trajet</h1>

<?php if (!empty($erreurs['general'])): ?>
    <p class="alert alert-error" role="alert"><?= $e($erreurs['general']) ?></p>
<?php endif; ?>

<form action="/trajets/<?= $trajetId ?>/modifier" method="POST">
    <div>
        <label for="depart">Départ</label>
        <input type="text" id="depart" name="depart" maxlength="120" required
               value="<?= $e($ancienneSaisie['depart']) ?>">
        <?php if (!empty($erreurs['depart'])): ?>
            <small class="error"><?= $e($erreurs['depart']) ?></small>
        <?php endif; ?>
    </div>

    <div>
        <label for="destination">Destination</label>
        <input type="text" id="destination" name="destination" maxlength="120" required
               value="<?= $e($ancienneSaisie['destination']) ?>">
        <?php if (!empty($erreurs['destination'])): ?>
            <small class="error"><?= $e($erreurs['destination']) ?></small>
        <?php endif; ?>
    </div>

    <div>
        <label for="date_depart">Date et heure de départ</label>
        <input type="datetime-local" id="date_depart" name="date_depart" required
               value="<?= $e($ancienneSaisie['date_depart']) ?>">
        <?php if (!empty($erreurs['date_depart'])): ?>
            <small class="error"><?= $e($erreurs['date_depart']) ?></small>
        <?php endif; ?>
    </div>

    <div>
        <label for="categorie_id">Catégorie</label>
        <select id="categorie_id" name="categorie_id" required>
            <option value="">Choisir une catégorie</option>
            <?php foreach ($categories as $categorie): ?>
                <option value="<?= (int) $categorie['id'] ?>"
                    <?= (string) $categorie['id'] === $ancienneSaisie['categorie_id'] ? 'selected' : '' ?>>
                    <?= $e((string) $categorie['libelle']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <?php if (!empty($erreurs['categorie_id'])): ?>
            <small class="error"><?= $e($erreurs['categorie_id']) ?></small>
        <?php endif; ?>
    </div>

    <div>
        <label for="prix">Prix (Ar)</label>
        <input type="number" id="prix" name="prix" min="0" step="1" required
               value="<?= $e($ancienneSaisie['prix']) ?>">
        <?php if (!empty($erreurs['prix'])): ?>
            <small class="error"><?= $e($erreurs['prix']) ?></small>
        <?php endif; ?>
    </div>

    <div>
        <label for="nombre_places">Nombre de places</label>
        <input type="number" id="nombre_places" name="nombre_places" min="1" step="1" required
               value="<?= $e($ancienneSaisie['nombre_places']) ?>">
        <?php if (!empty($erreurs['nombre_places'])): ?>
            <small class="error"><?= $e($erreurs['nombre_places']) ?></small>
        <?php endif; ?>
    </div>

    <p>
        <button type="submit">Enregistrer les modifications</button>
        <a href="/trajets/<?= $trajetId ?>">Annuler</a>
    </p>
</form>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
