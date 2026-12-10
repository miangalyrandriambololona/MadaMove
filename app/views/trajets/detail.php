<?php
$pageTitle = 'Détail du trajet — MadaMove';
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
    <dd><?= $e((string) $trajet['date_depart']) ?></dd>

    <dt>Catégorie</dt>
    <dd><?= $e((string) $trajet['categorie']) ?></dd>

    <dt>Prix</dt>
    <dd><?= number_format((int) $trajet['prix'], 0, ',', ' ') ?> Ar</dd>

    <dt>Places disponibles</dt>
    <dd><?= (int) $trajet['nombre_places'] ?></dd>
</dl>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
