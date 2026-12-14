<?php

class AuditLogRepository
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function enregistrer($userId, $action, $cibleType = null, $cibleId = null, $details = null)
    {
        try {
            $ip = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : null;

            if ($details !== null) {
                $details = mb_substr($details, 0, 255);
            }

            $stmt = $this->db->prepare(
                'INSERT INTO AuditLog (user_id, action, cible_type, cible_id, details, ip)
                 VALUES (:user_id, :action, :cible_type, :cible_id, :details, :ip)'
            );
            $stmt->execute(array(
                ':user_id'    => $userId,
                ':action'     => $action,
                ':cible_type' => $cibleType,
                ':cible_id'   => $cibleId,
                ':details'    => $details,
                ':ip'         => $ip,
            ));
        } catch (Throwable $e) {
            error_log('Erreur journal : ' . $e->getMessage());
        }
    }
    public function getSuppressions(int $limit = 50, int $offset = 0): array
{
    $stmt = $this->db->prepare(
        "SELECT id, user_id, action, cible_type, cible_id, details, ip, created_at
         FROM AuditLog
         WHERE action IN ('suppression_logique', 'suppression_definitive')
         ORDER BY id DESC
         LIMIT :limit OFFSET :offset"
    );
    $stmt->bindValue(':limit', max(1, min(200, $limit)), PDO::PARAM_INT);
    $stmt->bindValue(':offset', max(0, $offset), PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
}