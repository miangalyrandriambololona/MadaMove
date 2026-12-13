<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$config = require __DIR__ . '/../../app/config.php';
$db = new PDO('sqlite:' . $config['chemin_base_sqlite']);
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$stmt = $db->query("SELECT sql FROM sqlite_master WHERE type = 'table' AND name = 'order'");
$schema = $stmt->fetchColumn();
$stmt->closeCursor();
if ($schema === false) {
    throw new RuntimeException('La table order est absente; la migration est impossible.');
}
if (stripos((string) $schema, "'rejected'") !== false) {
    echo "Le statut rejected est déjà disponible.", PHP_EOL;
    exit;
}

$stmt = $db->query("SELECT COUNT(*) FROM sqlite_master WHERE type = 'table' AND name = 'orderLine'");
$orderLineExists = (int) $stmt->fetchColumn() > 0;
$stmt->closeCursor();
if (!$orderLineExists) {
    throw new RuntimeException('La table orderLine est absente; la migration est impossible.');
}

$db->exec('PRAGMA foreign_keys = OFF');

try {
    $db->beginTransaction();
    $db->exec(
        'CREATE TABLE "order_new" (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            user_id INTEGER NOT NULL,
            total_price INTEGER NOT NULL DEFAULT 0 CHECK (total_price >= 0),
            status TEXT NOT NULL DEFAULT \'pending\'
                CHECK (status IN (\'pending\', \'validated\', \'cancelled\', \'rejected\')),
            created_at TEXT NOT NULL DEFAULT (datetime(\'now\')),
            updated_at TEXT NOT NULL DEFAULT (datetime(\'now\')),
            FOREIGN KEY (user_id) REFERENCES utilisateurs(id) ON DELETE RESTRICT
        )'
    );
    $db->exec(
        'INSERT INTO "order_new" (id, user_id, total_price, status, created_at, updated_at)
         SELECT id, user_id, total_price, status, created_at, updated_at
         FROM "order"'
    );
    $db->exec('DROP TABLE "order"');
    $db->exec('ALTER TABLE "order_new" RENAME TO "order"');
    $db->exec(
        'CREATE UNIQUE INDEX one_pending_order_per_user
         ON "order" (user_id)
         WHERE status = \'pending\''
    );

    $violations = $db->query('PRAGMA foreign_key_check')->fetchAll(PDO::FETCH_ASSOC);
    if ($violations !== []) {
        throw new RuntimeException('La migration créerait des références invalides.');
    }

    $db->commit();
    echo "Le statut rejected a été ajouté; commandes et lignes conservées.", PHP_EOL;
} catch (Throwable $e) {
    if ($db->inTransaction()) {
        $db->rollBack();
    }
    throw $e;
} finally {
    $db->exec('PRAGMA foreign_keys = ON');
}
