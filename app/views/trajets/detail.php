<?php
$pageTitle = 'Détail du trajet — MadaMove';
$dateDepart = DateTime::createFromFormat('Y-m-d H:i:s', (string) $trajet['date_depart']);
$dateDepartAffichee = $dateDepart
    ? $dateDepart->format('d/m/Y à H:i')
    : (string) $trajet['date_depart'];
$estVisiteur = RoleMiddleware::roleActuel() === 'visiteur';
require_once __DIR__ . '/../partials/header.php';
?>

<p><a href="/trajets">Retour à la liste des trajets</a></p>

<h1>Détail du trajet</h1>

<dl>
    <dt>Départ</dt>
    <dd><?= $e((string) $trajet['depart']) ?></dd>

    <dt>Destination</dt>
    <dd><?= $e((string) $trajet['destination']) ?></dd>

    <dt>Date et heure de départ</dt>
    <dd><?= $e($dateDepartAffichee) ?></dd>

    <dt>Catégorie</dt>
    <dd><?= $e((string) $trajet['categorie']) ?></dd>

    <dt>Prix</dt>
    <dd><?= number_format((int) $trajet['prix'], 0, ',', ' ') ?> Ar</dd>

    <dt>Places disponibles</dt>
    <dd><?= (int) $trajet['places_disponibles'] ?></dd>
</dl>

<?php if (RoleMiddleware::aRole(['utilisateur']) && (int) $trajet['places_disponibles'] > 0): ?>
    <form action="/orders/ajout" method="POST">
        <input type="hidden" name="trajet_id" value="<?= (int) $trajet['id'] ?>">
        <label for="quantity">Nombre de places à réserver</label>
        <input type="number" id="quantity" name="quantity" min="1"
               max="<?= (int) $trajet['places_disponibles'] ?>" value="1" required>
        <button type="submit">Réserver</button>
    </form>
<?php elseif ((int) $trajet['places_disponibles'] <= 0): ?>
    <p>Ce trajet est complet.</p>
<?php elseif ($estVisiteur): ?>
    <p><a href="/connexion">Connectez-vous pour réserver</a></p>
<?php endif; ?>

<?php if (RoleMiddleware::aRole(['administrateur'])): ?>
    <p><a href="/trajets/<?= (int) $trajet['id'] ?>/modifier">Modifier ce trajet</a></p>
<?php endif; ?>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
