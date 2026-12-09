<link rel="stylesheet" href="/css/style.css">

<?php
if (!function_exists("h")) {
    function h($texte)
    {
        return htmlspecialchars((string) $texte, ENT_QUOTES, "UTF-8");
    }
}

if (!function_exists("formaterDate")) {
    function formaterDate($date)
    {
        $objet = DateTime::createFromFormat("Y-m-d H:i:s", (string) $date);
        if ($objet === false) {
            return (string) $date;
        }
        return $objet->format("d/m/Y H:i");
    }
}

if (!function_exists("formaterPrix")) {
    function formaterPrix($prix)
    {
        return number_format((int) $prix, 0, ",", " ") . " Ar";
    }
}
?>
<main>
    <div>
        <a href="/clients?page=<?= (int) $page ?>">Retour a la liste</a>
    </div>
    <div>
        <a href="/clients?page=<?= (int) $page ?>">Retour a la liste</a>
        <a href="/clients/<?= (int) $client["id"] ?>/edit">Modifier</a>
        <a href="/clients/<?= (int)$client["id"] ?>/delete">Supprimer</a>
    </div>

    <?php if ($erreur != ""): ?>
        <div role="alert">
            <p>Erreur : <?= h($erreur) ?></p>
        </div>
    <?php else: ?>
        <h1>Detail du client</h1>
        <h2><?= h($client["nom"]) ?></h2>

        <p>E-mail : <?= h($client["email"]) ?></p>

        <section>
            <h3>Reservations (<?= count($reservations) ?>)</h3>

            <?php if (count($reservations) == 0): ?>
                <p>Aucune reservation pour ce client pour le moment.</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Trajet</th>
                            <th>Date de depart</th>
                            <th>Places</th>
                            <th>Montant</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($reservations as $reservation): ?>
                            <tr>
                                <td><?= h($reservation["depart"]) ?> - <?= h($reservation["destination"]) ?></td>
                                <td><?= h(formaterDate($reservation["date_depart"])) ?></td>
                                <td><?= (int) $reservation["nb_places"] ?></td>
                                <td><?= h(formaterPrix($reservation["montant"])) ?></td>
                                <td><?= h($reservation["statut"]) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </section>
    <?php endif; ?>
</main>