<?php
$pageTitle = 'Liste des trajets — MadaMove';
require_once __DIR__ . '/../partials/header.php';
?>

<h1>Liste des trajets</h1>

<form action="/trajets" method="GET" role="search">
    <label for="recherche-trajets">Rechercher un trajet</label>
    <input type="search" id="recherche-trajets" name="q" maxlength="120"
           placeholder="Départ, destination, date, catégorie, prix ou places"
           value="<?= $e((string) $recherche) ?>">
    <button type="submit">Rechercher</button>
    <?php if ($recherche !== ''): ?>
        <a href="/trajets">Effacer</a>
    <?php endif; ?>
</form>
<p>La recherche couvre le départ, la destination, la date, la catégorie, le prix et les places disponibles.</p>

<?php if ($erreurRecherche !== ''): ?>
    <p class="alert alert-error" role="alert"><?= $e($erreurRecherche) ?></p>
<?php endif; ?>

<?php if (empty($trajets)): ?>
    <p><?= $recherche !== '' ? 'Aucun trajet ne correspond à votre recherche.' : 'Aucun trajet disponible pour le moment.' ?></p>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>Départ</th>
                <th>Destination</th>
                <th>Date de départ</th>
                <th>Catégorie</th>
                <th>Prix</th>
                <th>Places disponibles</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($trajets as $trajet): ?>
                <tr>
                    <td><?= $e((string) $trajet['depart']) ?></td>
                    <td><?= $e((string) $trajet['destination']) ?></td>
                    <td><?= $e((string) $trajet['date_depart']) ?></td>
                    <td><?= $e((string) $trajet['categorie']) ?></td>
                    <td><?= number_format((int) $trajet['prix'], 0, ',', ' ') ?> Ar</td>
                    <td><?= (int) $trajet['places_disponibles'] ?></td>
                    <td>
                        <a href="/trajets/<?= (int) $trajet['id'] ?>">Voir le détail</a>
                        <?php if ((int) $trajet['places_disponibles'] > 0): ?>
                            <form action="/orders/ajout" method="POST">
                                <input type="hidden" name="trajet_id" value="<?= (int) $trajet['id'] ?>">
                                <label for="quantity-<?= (int) $trajet['id'] ?>">Places</label>
                                <input type="number" id="quantity-<?= (int) $trajet['id'] ?>" name="quantity"
                                       min="1" max="<?= (int) $trajet['places_disponibles'] ?>" value="1" required>
                                <button type="submit">Réserver</button>
                            </form>
                        <?php else: ?>
                            <span>Complet</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>