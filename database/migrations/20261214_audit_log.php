<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$config = require __DIR__ . '/../../app/config.php';
$db = new PDO('sqlite:' . $config['chemin_base_sqlite']);
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$db->exec('PRAGMA foreign_keys = ON');

$db->exec(
    'CREATE TABLE IF NOT EXISTS AuditLog (
        id         INTEGER PRIMARY KEY AUTOINCREMENT,
        user_id    INTEGER DEFAULT NULL,
        action     TEXT NOT NULL,
        cible_type TEXT DEFAULT NULL,
        cible_id   INTEGER DEFAULT NULL,
        details    TEXT DEFAULT NULL,
        ip         TEXT DEFAULT NULL,
        created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES utilisateurs(id) ON DELETE SET NULL
    )'
);

$db->exec('CREATE INDEX IF NOT EXISTS idx_auditlog_action ON AuditLog(action)');
$db->exec('CREATE INDEX IF NOT EXISTS idx_auditlog_user_id ON AuditLog(user_id)');
$db->exec('CREATE INDEX IF NOT EXISTS idx_auditlog_created_at ON AuditLog(created_at)');

echo "Table AuditLog prete.", PHP_EOL;