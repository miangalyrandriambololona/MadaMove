<?php
function h($texte)
{
    return htmlspecialchars((string) $texte, ENT_QUOTES, "UTF-8");
}

function urlListe($params)
{
    return "/clients?" . http_build_query($params);
}

$sensSuivantNom = ($tri == "nom_complet" && strtoupper($sens) == "ASC") ? "DESC" : "ASC";
$sensSuivantTel = ($tri == "telephone" && strtoupper($sens) == "ASC") ? "DESC" : "ASC";
$sensSuivantAdresse = ($tri == "adresse" && strtoupper($sens) == "ASC") ? "DESC" : "ASC";
$sensSuivantDate = ($tri == "date_creation" && strtoupper($sens) == "ASC") ? "DESC" : "ASC";
$estResponsable = ($role == "gestionnaire" || $role == "administrateur");
?>
<main>
    <div>
        <h1>Liste des clients</h1>
        <a href="/clients/nouveau">Ajouter un client</a>
    </div>

    <?php if ($messageSucces != ""): ?>
        <div>
            <p><?= h($messageSucces) ?></p>
        </div>
    <?php endif; ?>

    <form method="GET" action="/clients">
        <input type="text" name="q" value="<?= h($recherche) ?>" placeholder="Rechercher nom, telephone, adresse">

        <?php if ($estResponsable): ?>
            <select name="etat">
                <option value="actifs" <?php if ($etat == "actifs") echo "selected"; ?>>Actifs</option>
                <option value="archives" <?php if ($etat == "archives") echo "selected"; ?>>Archives</option>
                <option value="tous" <?php if ($etat == "tous") echo "selected"; ?>>Tous</option>
            </select>
        <?php endif; ?>

        <select name="tri">
            <option value="date_creation" <?php if ($tri == "date_creation") echo "selected"; ?>>Date d'ajout</option>
            <option value="nom_complet" <?php if ($tri == "nom_complet") echo "selected"; ?>>Nom</option>
            <option value="telephone" <?php if ($tri == "telephone") echo "selected"; ?>>Telephone</option>
            <option value="adresse" <?php if ($tri == "adresse") echo "selected"; ?>>Adresse</option>
        </select>

        <select name="sens">
            <option value="ASC" <?php if (strtoupper($sens) == "ASC") echo "selected"; ?>>Croissant</option>
            <option value="DESC" <?php if (strtoupper($sens) == "DESC") echo "selected"; ?>>Decroissant</option>
        </select>

        <button type="submit">Valider</button>
        <a href="/clients">Reinitialiser</a>
    </form>

    <p>Total : <?= (int) $total ?> client(s)</p>

    <?php if ($erreur != ""): ?>
        <div>
            <p><?= h($erreur) ?></p>
        </div>
    <?php elseif (count($clients) == 0): ?>
        <div>
            <p>Aucun client trouve.</p>
            <a href="/clients">Voir tous les clients</a>
        </div>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>
                        <a href="<?= h(urlListe(array("q" => $recherche, "etat" => $etat, "tri" => "nom_complet", "sens" => $sensSuivantNom, "page" => $page))) ?>">
                            Nom complet
                        </a>
                    </th>
                    <th>
                        <a href="<?= h(urlListe(array("q" => $recherche, "etat" => $etat, "tri" => "telephone", "sens" => $sensSuivantTel, "page" => $page))) ?>">
                            Telephone
                        </a>
                    </th>
                    <th>
                        <a href="<?= h(urlListe(array("q" => $recherche, "etat" => $etat, "tri" => "adresse", "sens" => $sensSuivantAdresse, "page" => $page))) ?>">
                            Adresse
                        </a>
                    </th>
                    <th>
                        <a href="<?= h(urlListe(array("q" => $recherche, "etat" => $etat, "tri" => "date_creation", "sens" => $sensSuivantDate, "page" => $page))) ?>">
                            Date
                        </a>
                    </th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($clients as $client): ?>
                    <tr>
                        <td><?= h($client["nom_complet"]) ?></td>
                        <td><?= h($client["telephone"]) ?></td>
                        <td><?= h($client["adresse"]) ?></td>
                        <td><?= h($client["date_creation"]) ?></td>
                        <td>
                            <a href="/clients/<?= (int) $client["id"] ?>">Detail</a>
                            <a href="/clients/<?= (int) $client["id"] ?>/modifier">Modifier</a>
                            <?php if ($estResponsable && empty($client["supprime_le"])): ?>
                                <form method="POST" action="/clients/<?= (int) $client["id"] ?>/supprimer" style="display:inline;">
                                    <button type="submit">Supprimer</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <?php if ($totalPages > 1): ?>
            <div>
                <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                    <a href="<?= h(urlListe(array("q" => $recherche, "etat" => $etat, "tri" => $tri, "sens" => $sens, "page" => $p))) ?>">
                        <?php if ($p == $page): ?>
                            <strong>[<?= $p ?>]</strong>
                        <?php else: ?>
                            <?= $p ?>
                        <?php endif; ?>
                    </a>
                <?php endfor; ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</main>