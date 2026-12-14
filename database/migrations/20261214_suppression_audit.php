<?php

return function (PDO $pdo): void {
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS audit_logs (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            user_id INTEGER NULL,
            action_type TEXT NOT NULL CHECK (action_type IN ('soft_delete', 'hard_delete')),
            entity_type TEXT NOT NULL,
            entity_id INTEGER NOT NULL,
            details TEXT NULL,
            created_at TEXT NOT NULL DEFAULT (datetime('now'))
        )
    ");

    $pdo->exec("CREATE INDEX IF NOT EXISTS idx_audit_logs_entity ON audit_logs(entity_type, entity_id)");
    $pdo->exec("CREATE INDEX IF NOT EXISTS idx_audit_logs_action ON audit_logs(action_type)");
};