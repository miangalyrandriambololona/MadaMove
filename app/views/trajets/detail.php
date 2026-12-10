<?php
$pageTitle = 'Détail du trajet — MadaMove';
$dateDepart = DateTime::createFromFormat('Y-m-d H:i:s', (string) $trajet['date_depart']);
$dateDepartAffichee = $dateDepart
    ? $dateDepart->format('d/m/Y à H:i')
    : (string) $trajet['date_depart'];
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
    <dd><?= (int) $trajet['nombre_places'] ?></dd>
</dl>

<?php if (RoleMiddleware::aRole(['administrateur'])): ?>
    <p><a href="/trajets/<?= (int) $trajet['id'] ?>/modifier">Modifier ce trajet</a></p>
<?php endif; ?>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
