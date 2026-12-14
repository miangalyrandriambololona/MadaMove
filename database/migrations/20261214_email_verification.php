<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$config = require __DIR__ . '/../../app/config.php';
$db = new PDO('sqlite:' . $config['chemin_base_sqlite']);
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

$tableExists = (int) $db->query(
    "SELECT COUNT(*) FROM sqlite_master WHERE type = 'table' AND name = 'utilisateurs'"
)->fetchColumn() > 0;

if (!$tableExists) {
    throw new RuntimeException('La migration attend la table utilisateurs.');
}

$columns = [];
foreach ($db->query('PRAGMA table_info(utilisateurs)') as $column) {
    $columns[$column['name']] = true;
}

$db->beginTransaction();

try {
    if (!isset($columns['email_verified_at'])) {
        $db->exec('ALTER TABLE utilisateurs ADD COLUMN email_verified_at DATETIME DEFAULT NULL');
    }

    if (!isset($columns['email_verification_token'])) {
        $db->exec('ALTER TABLE utilisateurs ADD COLUMN email_verification_token TEXT DEFAULT NULL');
    }

    $db->exec(
        'UPDATE utilisateurs
         SET email_verified_at = datetime(\'now\')
         WHERE email_verified_at IS NULL AND email_verification_token IS NULL'
    );

    $db->exec(
        'CREATE UNIQUE INDEX IF NOT EXISTS idx_utilisateurs_email_verification_token
         ON utilisateurs (email_verification_token)
         WHERE email_verification_token IS NOT NULL'
    );
    $db->commit();

    echo "Email verification columns and index are ready.", PHP_EOL;
} catch (Throwable $e) {
    if ($db->inTransaction()) {
        $db->rollBack();
    }

    throw $e;
}
