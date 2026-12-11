<?php

class OrderRepository
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function trouverOrderEnAttente(int $userId): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id, user_id, total_price, status, created_at
             FROM "order"
             WHERE user_id = :user_id AND status = \'pending\'
             LIMIT 1'
        );
        $stmt->execute([':user_id' => $userId]);
        $order = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($order === false) {
            return null;
        }

        $order['lines'] = $this->lignesOrder((int) $order['id']);
        return $order;
    }

    public function listerOrdersEnAttente(array $filtres = []): array
    {
        $conditions = ["o.status = 'pending'"];
        $parametres = [];
        $filtresTexte = [
            'client' => 'u.nom',
            'created_at' => 'o.created_at',
            'trajet' => "t.depart || ' ' || t.destination",
            'date_depart' => 't.date_depart',
        ];
        foreach ($filtresTexte as $champ => $expression) {
            if (($filtres[$champ] ?? '') !== '') {
                $conditions[] = $expression . ' LIKE :' . $champ;
                $parametres[':' . $champ] = '%' . $filtres[$champ] . '%';
            }
        }
        $filtresNumeriques = [
            'order_id' => 'o.id',
            'quantity' => 'ol.quantity',
            'price' => 'ol.price',
            'line_total' => '(ol.quantity * ol.price)',
            'total_price' => 'o.total_price',
        ];
        foreach ($filtresNumeriques as $champ => $expression) {
            if (($filtres[$champ] ?? '') !== '') {
                $conditions[] = $expression . ' = CAST(:' . $champ . ' AS INTEGER)';
                $parametres[':' . $champ] = (int) $filtres[$champ];
            }
        }

        $sql = 'SELECT o.id AS order_id, o.user_id, o.total_price, o.created_at,
                       u.nom AS client, ol.id AS line_id, ol.trajet_id,
                       ol.quantity, ol.price, (ol.quantity * ol.price) AS line_total,
                       t.depart, t.destination, t.date_depart
                FROM "order" o
                JOIN utilisateurs u ON u.id = o.user_id
                JOIN orderLine ol ON ol.order_id = o.id
                JOIN trajets t ON t.id = ol.trajet_id
                WHERE ' . implode(' AND ', $conditions) . '
                ORDER BY o.created_at ASC, o.id ASC, ol.id ASC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($parametres);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function ajoutOrder(int $userId, int $trajetId, int $quantity): int
    {
        if ($quantity < 1) {
            throw new DomainException('Le nombre de places doit être supérieur à zéro.');
        }

        return $this->dansTransaction(function () use ($userId, $trajetId, $quantity): int {
            $trajetStmt = $this->db->prepare('SELECT prix FROM trajets WHERE id = :id');
            $trajetStmt->execute([':id' => $trajetId]);
            $prix = $trajetStmt->fetchColumn();
            if ($prix === false) {
                throw new DomainException('Ce trajet n’existe plus.');
            }

            $orderId = $this->trouverOrderIdEnAttente($userId);
            if ($orderId === null) {
                $stmt = $this->db->prepare(
                    'INSERT INTO "order" (user_id, total_price, status)
                     VALUES (:user_id, 0, \'pending\')'
                );
                $stmt->execute([':user_id' => $userId]);
                $orderId = (int) $this->db->lastInsertId();
            }

            $lineStmt = $this->db->prepare(
                'SELECT id, quantity
                 FROM orderLine
                 WHERE order_id = :order_id AND trajet_id = :trajet_id'
            );
            $lineStmt->execute([
                ':order_id' => $orderId,
                ':trajet_id' => $trajetId,
            ]);
            $line = $lineStmt->fetch(PDO::FETCH_ASSOC);
            $newQuantity = $quantity + ($line === false ? 0 : (int) $line['quantity']);

            if (!$this->checkPlace($trajetId, $newQuantity)) {
                throw new DomainException('Il n’y a pas assez de places disponibles pour ce trajet.');
            }

            if ($line === false) {
                $stmt = $this->db->prepare(
                    'INSERT INTO orderLine (order_id, trajet_id, quantity, price)
                     VALUES (:order_id, :trajet_id, :quantity, :price)'
                );
                $stmt->execute([
                    ':order_id' => $orderId,
                    ':trajet_id' => $trajetId,
                    ':quantity' => $newQuantity,
                    ':price' => (int) $prix,
                ]);
            } else {
                $stmt = $this->db->prepare(
                    'UPDATE orderLine SET quantity = :quantity WHERE id = :id'
                );
                $stmt->execute([
                    ':quantity' => $newQuantity,
                    ':id' => (int) $line['id'],
                ]);
            }

            $this->recalculerTotal($orderId);
            return $orderId;
        });
    }

    public function modifierLigne(int $userId, int $lineId, int $quantity): void
    {
        if ($quantity < 1) {
            throw new DomainException('Le nombre de places doit être supérieur à zéro.');
        }

        $this->dansTransaction(function () use ($userId, $lineId, $quantity): void {
            $line = $this->trouverLigneModifiable($userId, $lineId);
            if ($line === null) {
                throw new DomainException('Cette ligne de commande n’est pas modifiable.');
            }
            if (!$this->checkPlace((int) $line['trajet_id'], $quantity)) {
                throw new DomainException('Il n’y a pas assez de places disponibles pour ce trajet.');
            }

            $stmt = $this->db->prepare('UPDATE orderLine SET quantity = :quantity WHERE id = :id');
            $stmt->execute([
                ':quantity' => $quantity,
                ':id' => $lineId,
            ]);
            $this->recalculerTotal((int) $line['order_id']);
        });
    }

    public function supprimerLigne(int $userId, int $lineId): void
    {
        $this->dansTransaction(function () use ($userId, $lineId): void {
            $line = $this->trouverLigneModifiable($userId, $lineId);
            if ($line === null) {
                throw new DomainException('Cette ligne de commande n’est pas modifiable.');
            }

            $orderId = (int) $line['order_id'];
            $stmt = $this->db->prepare('DELETE FROM orderLine WHERE id = :id');
            $stmt->execute([':id' => $lineId]);

            $countStmt = $this->db->prepare('SELECT COUNT(*) FROM orderLine WHERE order_id = :order_id');
            $countStmt->execute([':order_id' => $orderId]);
            if ((int) $countStmt->fetchColumn() === 0) {
                $stmt = $this->db->prepare('DELETE FROM "order" WHERE id = :id');
                $stmt->execute([':id' => $orderId]);
                return;
            }

            $this->recalculerTotal($orderId);
        });
    }

    public function checkPlace(int $trajetId, int $quantity): bool
    {
        if ($quantity < 1) {
            return false;
        }

        $stmt = $this->db->prepare(
            'SELECT t.nombre_places - COALESCE((
                 SELECT SUM(ol.quantity)
                 FROM orderLine ol
                 JOIN "order" o ON o.id = ol.order_id
                 WHERE ol.trajet_id = t.id AND o.status = \'validated\'
             ), 0) AS places_disponibles
             FROM trajets t
             WHERE t.id = :trajet_id'
        );
        $stmt->execute([':trajet_id' => $trajetId]);
        $placesDisponibles = $stmt->fetchColumn();

        return $placesDisponibles !== false && $quantity <= (int) $placesDisponibles;
    }

    public function validOrder(int $orderId): void
    {
        $this->dansTransaction(function () use ($orderId): void {
            $stmt = $this->db->prepare(
                'SELECT status FROM "order" WHERE id = :id'
            );
            $stmt->execute([':id' => $orderId]);
            if ($stmt->fetchColumn() !== 'pending') {
                throw new DomainException('Cette commande n’est pas en attente de validation.');
            }

            $stmt = $this->db->prepare(
                'UPDATE "order"
                 SET updated_at = datetime(\'now\')
                 WHERE id = :id AND status = \'pending\''
            );
            $stmt->execute([':id' => $orderId]);
            if ($stmt->rowCount() !== 1) {
                throw new DomainException('Cette commande a déjà été traitée.');
            }

            $lines = $this->lignesOrder($orderId);
            if ($lines === []) {
                throw new DomainException('Cette commande ne contient aucune réservation.');
            }
            foreach ($lines as $line) {
                if (!$this->checkPlace((int) $line['trajet_id'], (int) $line['quantity'])) {
                    throw new DomainException(
                        'Validation impossible : les places disponibles ne suffisent pas pour tous les trajets.'
                    );
                }
            }

            $stmt = $this->db->prepare(
                'UPDATE "order"
                 SET status = \'validated\', updated_at = datetime(\'now\')
                 WHERE id = :id AND status = \'pending\''
            );
            $stmt->execute([':id' => $orderId]);
            if ($stmt->rowCount() !== 1) {
                throw new DomainException('Cette commande a déjà été traitée.');
            }
        });
    }

    public function refuserOrder(int $orderId): void
    {
        $stmt = $this->db->prepare(
            'UPDATE "order"
             SET status = \'rejected\', updated_at = datetime(\'now\')
             WHERE id = :id AND status = \'pending\''
        );
        $stmt->execute([':id' => $orderId]);

        if ($stmt->rowCount() !== 1) {
            throw new DomainException('Cette commande n’est plus en attente de traitement.');
        }
    }

    private function trouverOrderIdEnAttente(int $userId): ?int
    {
        $stmt = $this->db->prepare(
            'SELECT id FROM "order" WHERE user_id = :user_id AND status = \'pending\' LIMIT 1'
        );
        $stmt->execute([':user_id' => $userId]);
        $orderId = $stmt->fetchColumn();

        return $orderId === false ? null : (int) $orderId;
    }

    private function lignesOrder(int $orderId): array
    {
        $stmt = $this->db->prepare(
            'SELECT ol.id AS line_id, ol.trajet_id, ol.quantity, ol.price,
                    (ol.quantity * ol.price) AS montant,
                    t.depart, t.destination, t.date_depart
             FROM orderLine ol
             JOIN trajets t ON t.id = ol.trajet_id
             WHERE ol.order_id = :order_id
             ORDER BY ol.id ASC'
        );
        $stmt->execute([':order_id' => $orderId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    private function trouverLigneModifiable(int $userId, int $lineId): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT ol.id, ol.order_id, ol.trajet_id
             FROM orderLine ol
             JOIN "order" o ON o.id = ol.order_id
             WHERE ol.id = :line_id AND o.user_id = :user_id AND o.status = \'pending\'
             LIMIT 1'
        );
        $stmt->execute([
            ':line_id' => $lineId,
            ':user_id' => $userId,
        ]);
        $line = $stmt->fetch(PDO::FETCH_ASSOC);

        return $line === false ? null : $line;
    }

    private function recalculerTotal(int $orderId): void
    {
        $stmt = $this->db->prepare(
            'UPDATE "order"
             SET total_price = COALESCE(
                     (SELECT SUM(quantity * price) FROM orderLine WHERE order_id = :order_id),
                     0
                 ),
                 updated_at = datetime(\'now\')
             WHERE id = :id'
        );
        $stmt->execute([
            ':order_id' => $orderId,
            ':id' => $orderId,
        ]);
    }

    private function dansTransaction(callable $operation)
    {
        $this->db->beginTransaction();
        try {
            $resultat = $operation();
            $this->db->commit();
            return $resultat;
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }
}
