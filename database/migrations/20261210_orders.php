<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$config = require __DIR__ . '/../../app/config.php';
$db = new PDO('sqlite:' . $config['chemin_base_sqlite']);
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
$db->exec('PRAGMA foreign_keys = ON');

$tableExists = static function (string $name) use ($db): bool {
    $stmt = $db->prepare(
        "SELECT COUNT(*) FROM sqlite_master WHERE type = 'table' AND name = :name"
    );
    $stmt->execute([':name' => $name]);

    return (int) $stmt->fetchColumn() > 0;
};

if (!$tableExists('reservations') || !$tableExists('statuts')) {
    throw new RuntimeException('La migration attend les tables reservations et statuts.');
}
if ($tableExists('order') || $tableExists('orderLine')) {
    throw new RuntimeException('Les tables order/orderLine existent déjà; migration interrompue sans modification.');
}

$reservations = $db->query(
    'SELECT r.utilisateur_id, r.trajet_id, r.nb_places, s.libelle AS statut, t.prix
     FROM reservations r
     JOIN statuts s ON s.id = r.statut_id
     JOIN trajets t ON t.id = r.trajet_id
     ORDER BY r.id ASC'
)->fetchAll();
$reservationCount = (int) $db->query('SELECT COUNT(*) FROM reservations')->fetchColumn();
if (count($reservations) !== $reservationCount) {
    throw new RuntimeException('Certaines réservations ont des références manquantes; migration interrompue.');
}

$statuts = [
    'En attente' => 'pending',
    'Confirmée' => 'validated',
    'Annulée' => 'cancelled',
];

$db->beginTransaction();

try {
    $db->exec(
        'CREATE TABLE "order" (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            user_id INTEGER NOT NULL,
            total_price INTEGER NOT NULL DEFAULT 0 CHECK (total_price >= 0),
            status TEXT NOT NULL DEFAULT \'pending\'
                CHECK (status IN (\'pending\', \'validated\', \'cancelled\')),
            created_at TEXT NOT NULL DEFAULT (datetime(\'now\')),
            updated_at TEXT NOT NULL DEFAULT (datetime(\'now\')),
            FOREIGN KEY (user_id) REFERENCES utilisateurs(id) ON DELETE RESTRICT
        )'
    );
    $db->exec(
        'CREATE TABLE orderLine (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            order_id INTEGER NOT NULL,
            trajet_id INTEGER NOT NULL,
            quantity INTEGER NOT NULL DEFAULT 1 CHECK (quantity > 0),
            price INTEGER NOT NULL CHECK (price >= 0),
            FOREIGN KEY (order_id) REFERENCES "order"(id) ON DELETE CASCADE,
            FOREIGN KEY (trajet_id) REFERENCES trajets(id) ON DELETE RESTRICT,
            UNIQUE (order_id, trajet_id)
        )'
    );
    $db->exec('CREATE INDEX order_line_trajet_idx ON orderLine (trajet_id)');

    $insertOrder = $db->prepare(
        'INSERT INTO "order" (user_id, total_price, status)
         VALUES (:user_id, 0, :status)'
    );
    $insertLine = $db->prepare(
        'INSERT INTO orderLine (order_id, trajet_id, quantity, price)
         VALUES (:order_id, :trajet_id, :quantity, :price)'
    );
    $totaux = [];
    $pendingOrderIds = [];
    $pendingLines = [];

    foreach ($reservations as $reservation) {
        $oldStatus = (string) $reservation['statut'];
        if (!isset($statuts[$oldStatus])) {
            throw new RuntimeException('Statut de réservation inconnu : ' . $oldStatus);
        }

        $userId = (int) $reservation['utilisateur_id'];
        $trajetId = (int) $reservation['trajet_id'];
        $quantity = (int) $reservation['nb_places'];
        $price = (int) $reservation['prix'];
        $status = $statuts[$oldStatus];

        if ($status === 'pending') {
            if (!isset($pendingOrderIds[$userId])) {
                $insertOrder->execute([
                    ':user_id' => $userId,
                    ':status' => 'pending',
                ]);
                $pendingOrderIds[$userId] = (int) $db->lastInsertId();
                $totaux[$pendingOrderIds[$userId]] = 0;
            }

            if (!isset($pendingLines[$userId][$trajetId])) {
                $pendingLines[$userId][$trajetId] = [
                    'quantity' => 0,
                    'price' => $price,
                ];
            }
            $pendingLines[$userId][$trajetId]['quantity'] += $quantity;
            continue;
        }

        $insertOrder->execute([
            ':user_id' => $userId,
            ':status' => $status,
        ]);
        $orderId = (int) $db->lastInsertId();
        $insertLine->execute([
            ':order_id' => $orderId,
            ':trajet_id' => $trajetId,
            ':quantity' => $quantity,
            ':price' => $price,
        ]);
        $totaux[$orderId] = $quantity * $price;
    }

    foreach ($pendingLines as $userId => $lines) {
        $orderId = $pendingOrderIds[$userId];
        foreach ($lines as $trajetId => $line) {
            $insertLine->execute([
                ':order_id' => $orderId,
                ':trajet_id' => (int) $trajetId,
                ':quantity' => $line['quantity'],
                ':price' => $line['price'],
            ]);
            $totaux[$orderId] += $line['quantity'] * $line['price'];
        }
    }

    $updateTotal = $db->prepare('UPDATE "order" SET total_price = :total WHERE id = :id');
    foreach ($totaux as $orderId => $total) {
        $updateTotal->execute([
            ':total' => $total,
            ':id' => $orderId,
        ]);
    }

    $db->exec(
        'CREATE UNIQUE INDEX one_pending_order_per_user
         ON "order" (user_id)
         WHERE status = \'pending\''
    );
    $db->exec('DROP TABLE reservations');
    $db->exec('DROP TABLE statuts');
    $db->commit();

    echo count($reservations) . " reservations migrated; existing users and trajets preserved.", PHP_EOL;
} catch (Throwable $e) {
    if ($db->inTransaction()) {
        $db->rollBack();
    }
    throw $e;
}
