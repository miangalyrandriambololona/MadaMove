<?php
$pageTitle = 'Ma commande — MadaMove';
require_once __DIR__ . '/../partials/header.php';
?>

<h1>Ma commande</h1>

<?php if ($order === null || $order['lines'] === []): ?>
    <p>Votre commande est vide. Choisissez un trajet pour ajouter une réservation.</p>
    <p><a href="/trajets">Voir les trajets</a></p>
<?php else: ?>
    <p>Statut : En attente de validation</p>

    <table>
        <thead>
            <tr>
                <th>Trajet</th>
                <th>Date de départ</th>
                <th>Prix par place</th>
                <th>Places</th>
                <th>Sous-total</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($order['lines'] as $line): ?>
                <tr>
                    <td><?= $e((string) $line['depart']) ?> – <?= $e((string) $line['destination']) ?></td>
                    <td><?= $e((string) $line['date_depart']) ?></td>
                    <td><?= number_format((int) $line['price'], 0, ',', ' ') ?> Ar</td>
                    <td>
                        <form action="/orders/lignes/<?= (int) $line['line_id'] ?>" method="POST">
                            <label for="quantity-<?= (int) $line['line_id'] ?>">Quantité</label>
                            <input type="number" id="quantity-<?= (int) $line['line_id'] ?>"
                                   name="quantity" min="1" value="<?= (int) $line['quantity'] ?>" required>
                            <button type="submit">Modifier</button>
                        </form>
                    </td>
                    <td><?= number_format((int) $line['montant'], 0, ',', ' ') ?> Ar</td>
                    <td>
                        <form action="/orders/lignes/<?= (int) $line['line_id'] ?>/supprimer" method="POST">
                            <button type="submit">Retirer</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <p><strong>Total : <?= number_format((int) $order['total_price'], 0, ',', ' ') ?> Ar</strong></p>
    <p>La commande restera modifiable jusqu’à sa validation par l’administrateur.</p>
<?php endif; ?>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
