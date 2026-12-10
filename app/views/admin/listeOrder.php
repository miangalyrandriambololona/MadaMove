<?php
$pageTitle = 'Commandes à valider — MadaMove';
require_once __DIR__ . '/../partials/header.php';
?>

<h1>Commandes à valider</h1>

<?php if ($orders === []): ?>
    <p>Aucune commande n’est en attente de validation.</p>
<?php else: ?>
    <?php foreach ($orders as $order): ?>
        <section>
            <h2>Commande #<?= (int) $order['id'] ?> — <?= $e((string) $order['client']) ?></h2>
            <p>Créée le <?= $e((string) $order['created_at']) ?></p>
            <table>
                <thead>
                    <tr>
                        <th>Trajet</th>
                        <th>Date de départ</th>
                        <th>Places demandées</th>
                        <th>Prix unitaire</th>
                        <th>Sous-total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($order['lines'] as $line): ?>
                        <tr>
                            <td><?= $e((string) $line['depart']) ?> – <?= $e((string) $line['destination']) ?></td>
                            <td><?= $e((string) $line['date_depart']) ?></td>
                            <td><?= (int) $line['quantity'] ?></td>
                            <td><?= number_format((int) $line['price'], 0, ',', ' ') ?> Ar</td>
                            <td><?= number_format((int) $line['montant'], 0, ',', ' ') ?> Ar</td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <p><strong>Total : <?= number_format((int) $order['total_price'], 0, ',', ' ') ?> Ar</strong></p>
            <form action="/admin/orders/<?= (int) $order['id'] ?>/valider" method="POST">
                <button type="submit">Valider la commande</button>
            </form>
            <form action="/admin/orders/<?= (int) $order['id'] ?>/refuser" method="POST">
                <button type="submit">Refuser la commande</button>
            </form>
        </section>
    <?php endforeach; ?>
<?php endif; ?>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
