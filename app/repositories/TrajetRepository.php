<?php

class TrajetRepository
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function listerTrajets(
        array $filtres = [],
        string $recherche = '',
        string $tri = 'date_depart',
        string $ordre = 'asc'
    ): array
    {
        $conditions = [];
        $parametres = [];
        $placesDisponibles = 't.nombre_places - COALESCE(reservees.places_reservees, 0)';
        $filtresTexte = [
            'depart' => 't.depart',
            'destination' => 't.destination',
            'date_depart' => 't.date_depart',
            'categorie' => 'c.libelle',
        ];
        foreach ($filtresTexte as $champ => $expression) {
            if (($filtres[$champ] ?? '') !== '') {
                $parametre = ':filtre_' . $champ;
                $conditions[] = $expression . ' LIKE ' . $parametre;
                $parametres[$parametre] = '%' . $filtres[$champ] . '%';
            }
        }

        $filtresNumeriques = [
            'prix' => 't.prix',
            'places_disponibles' => $placesDisponibles,
        ];
        foreach ($filtresNumeriques as $champ => $expression) {
            if (($filtres[$champ] ?? '') !== '') {
                $parametre = ':filtre_' . $champ;
                $conditions[] = $expression . ' = CAST(' . $parametre . ' AS INTEGER)';
                $parametres[$parametre] = (int) $filtres[$champ];
            }
        }

        $champsRecherche = [
            't.depart',
            't.destination',
            't.date_depart',
            'c.libelle',
            'CAST(t.prix AS TEXT)',
            'CAST((' . $placesDisponibles . ') AS TEXT)',
        ];

        $termes = preg_split('/\s+/u', trim($recherche), -1, PREG_SPLIT_NO_EMPTY);
        foreach ($termes ?: [] as $index => $terme) {
            $correspondances = [];
            foreach ($champsRecherche as $champIndex => $champ) {
                $parametre = ':recherche_' . $index . '_' . $champIndex;
                $correspondances[] = $champ . ' LIKE ' . $parametre;
                $parametres[$parametre] = '%' . $terme . '%';
            }
            $conditions[] = '(' . implode(' OR ', $correspondances) . ')';
        }

        $trisAutorises = [
            'date_depart' => 't.date_depart',
            'prix' => 't.prix',
            'places_disponibles' => $placesDisponibles,
        ];
        if (!isset($trisAutorises[$tri])) {
            $tri = 'date_depart';
        }
        $ordre = strtolower($ordre) === 'desc' ? 'DESC' : 'ASC';

        $sql = "SELECT t.id, t.depart, t.destination, t.date_depart, t.prix, t.nombre_places,
                       $placesDisponibles AS places_disponibles,
                       c.libelle AS categorie
                FROM trajets t
                JOIN Categories c ON c.id = t.categorie_id
                LEFT JOIN (
                    SELECT ol.trajet_id, SUM(ol.quantity) AS places_reservees
                    FROM orderLine ol
                    JOIN \"order\" o ON o.id = ol.order_id
                    WHERE o.status = 'validated'
                    GROUP BY ol.trajet_id
                ) reservees ON reservees.trajet_id = t.id";
        if ($conditions !== []) {
            $sql .= ' WHERE ' . implode(' AND ', $conditions);
        }
        $sql .= ' ORDER BY ' . $trisAutorises[$tri] . ' ' . $ordre . ', t.date_depart ASC, t.id ASC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($parametres);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function trouverTrajetParId(int $id): ?array
    {
        $sql = "SELECT t.id, t.depart, t.destination, t.date_depart, t.prix, t.nombre_places,
                       t.categorie_id,
                       t.nombre_places - COALESCE((
                           SELECT SUM(ol.quantity)
                           FROM orderLine ol
                           JOIN \"order\" o ON o.id = ol.order_id
                           WHERE ol.trajet_id = t.id AND o.status = 'validated'
                       ), 0) AS places_disponibles,
                       c.libelle AS categorie
                FROM trajets t
                JOIN Categories c ON c.id = t.categorie_id
                WHERE t.id = :id
                LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $trajet = $stmt->fetch(PDO::FETCH_ASSOC);

        return $trajet === false ? null : $trajet;
    }

    public function listerCategories(): array
    {
        $stmt = $this->db->query('SELECT id, libelle FROM Categories ORDER BY id ASC');

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function categorieExiste(int $id): bool
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM Categories WHERE id = :id');
        $stmt->execute([':id' => $id]);

        return (int) $stmt->fetchColumn() > 0;
    }

    public function modifier(int $id, array $donnees): bool
    {
        $sql = 'UPDATE trajets
                SET depart = :depart,
                    destination = :destination,
                    date_depart = :date_depart,
                    prix = :prix,
                    nombre_places = :nombre_places,
                    categorie_id = :categorie_id
                WHERE id = :id';
        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':depart' => $donnees['depart'],
            ':destination' => $donnees['destination'],
            ':date_depart' => $donnees['date_depart'],
            ':prix' => $donnees['prix'],
            ':nombre_places' => $donnees['nombre_places'],
            ':categorie_id' => $donnees['categorie_id'],
            ':id' => $id,
        ]);
    }

    public function creer(array $donnees): int
    {
        $sql = 'INSERT INTO trajets
                    (depart, destination, date_depart, prix, nombre_places, categorie_id)
                VALUES
                    (:depart, :destination, :date_depart, :prix, :nombre_places, :categorie_id)';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':depart' => $donnees['depart'],
            ':destination' => $donnees['destination'],
            ':date_depart' => $donnees['date_depart'],
            ':prix' => $donnees['prix'],
            ':nombre_places' => $donnees['nombre_places'],
            ':categorie_id' => $donnees['categorie_id'],
        ]);

        return (int) $this->db->lastInsertId();
    }
}
