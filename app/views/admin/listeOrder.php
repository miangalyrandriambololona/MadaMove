<?php
$pageTitle = 'Commandes à valider — MadaMove';
require_once __DIR__ . '/../partials/header.php';
$filtres = $filtres ?? [];
$erreursFiltre = $erreursFiltre ?? [];
$aDesFiltres = count(array_filter($filtres, static function ($valeur): bool {
    return $valeur !== '';
})) > 0;
?>

<h1>Commandes à valider</h1>

<form action="/admin/reservations" method="GET">
    <fieldset>
        <legend>Filtres par colonne</legend>
        <div>
            <label for="filter-order-id">N° commande</label>
            <input id="filter-order-id" type="number" min="0" name="order_id"
                   value="<?= $e((string) ($filtres['order_id'] ?? '')) ?>">
            <?php if (!empty($erreursFiltre['order_id'])): ?>
                <small class="error"><?= $e($erreursFiltre['order_id']) ?></small>
            <?php endif; ?>
        </div>
        <div>
            <label for="filter-client">Client</label>
            <input id="filter-client" type="text" name="client"
                   value="<?= $e((string) ($filtres['client'] ?? '')) ?>">
            <?php if (!empty($erreursFiltre['client'])): ?>
                <small class="error"><?= $e($erreursFiltre['client']) ?></small>
            <?php endif; ?>
        </div>
        <div>
            <label for="filter-created-at">Date de commande</label>
            <input id="filter-created-at" type="text" name="created_at"
                   placeholder="AAAA-MM-JJ" value="<?= $e((string) ($filtres['created_at'] ?? '')) ?>">
            <?php if (!empty($erreursFiltre['created_at'])): ?>
                <small class="error"><?= $e($erreursFiltre['created_at']) ?></small>
            <?php endif; ?>
        </div>
        <div>
            <label for="filter-trajet">Trajet</label>
            <input id="filter-trajet" type="text" name="trajet"
                   value="<?= $e((string) ($filtres['trajet'] ?? '')) ?>">
            <?php if (!empty($erreursFiltre['trajet'])): ?>
                <small class="error"><?= $e($erreursFiltre['trajet']) ?></small>
            <?php endif; ?>
        </div>
        <div>
            <label for="filter-date-depart">Date de départ</label>
            <input id="filter-date-depart" type="text" name="date_depart"
                   placeholder="AAAA-MM-JJ" value="<?= $e((string) ($filtres['date_depart'] ?? '')) ?>">
            <?php if (!empty($erreursFiltre['date_depart'])): ?>
                <small class="error"><?= $e($erreursFiltre['date_depart']) ?></small>
            <?php endif; ?>
        </div>
        <div>
            <label for="filter-quantity">Places</label>
            <input id="filter-quantity" type="number" min="0" name="quantity"
                   value="<?= $e((string) ($filtres['quantity'] ?? '')) ?>">
            <?php if (!empty($erreursFiltre['quantity'])): ?>
                <small class="error"><?= $e($erreursFiltre['quantity']) ?></small>
            <?php endif; ?>
        </div>
        <div>
            <label for="filter-price">Prix unitaire (Ar)</label>
            <input id="filter-price" type="number" min="0" name="price"
                   value="<?= $e((string) ($filtres['price'] ?? '')) ?>">
            <?php if (!empty($erreursFiltre['price'])): ?>
                <small class="error"><?= $e($erreursFiltre['price']) ?></small>
            <?php endif; ?>
        </div>
        <div>
            <label for="filter-line-total">Sous-total (Ar)</label>
            <input id="filter-line-total" type="number" min="0" name="line_total"
                   value="<?= $e((string) ($filtres['line_total'] ?? '')) ?>">
            <?php if (!empty($erreursFiltre['line_total'])): ?>
                <small class="error"><?= $e($erreursFiltre['line_total']) ?></small>
            <?php endif; ?>
        </div>
        <div>
            <label for="filter-total-price">Total commande (Ar)</label>
            <input id="filter-total-price" type="number" min="0" name="total_price"
                   value="<?= $e((string) ($filtres['total_price'] ?? '')) ?>">
            <?php if (!empty($erreursFiltre['total_price'])): ?>
                <small class="error"><?= $e($erreursFiltre['total_price']) ?></small>
            <?php endif; ?>
        </div>
        <button type="submit">Filtrer</button>
        <a href="/admin/reservations">Réinitialiser</a>
    </fieldset>
</form>

<?php if ($erreursFiltre !== []): ?>
    <p role="alert">Corrigez les filtres invalides pour afficher les commandes.</p>
<?php elseif ($orders === []): ?>
    <p><?= $aDesFiltres ? 'Aucune commande ne correspond aux filtres.' : 'Aucune commande n’est en attente de validation.' ?></p>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>N° commande</th>
                <th>Client</th>
                <th>Date de commande</th>
                <th>Trajet</th>
                <th>Date de départ</th>
                <th>Places</th>
                <th>Prix unitaire</th>
                <th>Sous-total</th>
                <th>Total commande</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php $orderPrecedent = null; ?>
            <?php foreach ($orders as $order): ?>
                <tr>
                    <td>#<?= (int) $order['order_id'] ?></td>
                    <td><?= $e((string) $order['client']) ?></td>
                    <td><?= $e((string) $order['created_at']) ?></td>
                    <td><?= $e((string) $order['depart']) ?> – <?= $e((string) $order['destination']) ?></td>
                    <td><?= $e((string) $order['date_depart']) ?></td>
                    <td><?= (int) $order['quantity'] ?></td>
                    <td><?= number_format((int) $order['price'], 0, ',', ' ') ?> Ar</td>
                    <td><?= number_format((int) $order['line_total'], 0, ',', ' ') ?> Ar</td>
                    <td><?= number_format((int) $order['total_price'], 0, ',', ' ') ?> Ar</td>
                    <td>
                        <?php if ($orderPrecedent !== (int) $order['order_id']): ?>
                            <form action="/admin/orders/<?= (int) $order['order_id'] ?>/valider" method="POST">
                                <button type="submit">Valider</button>
                            </form>
                            <form action="/admin/orders/<?= (int) $order['order_id'] ?>/refuser" method="POST">
                                <button type="submit">Refuser</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php $orderPrecedent = (int) $order['order_id']; ?>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
