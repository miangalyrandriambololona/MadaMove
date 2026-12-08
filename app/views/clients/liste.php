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

        <select name="par_page">
            <option value="2" <?php if ($parPage == 2) echo "selected"; ?>>2 par page</option>
            <option value="5" <?php if ($parPage == 5) echo "selected"; ?>>5 par page</option>
            <option value="10" <?php if ($parPage == 10) echo "selected"; ?>>10 par page</option>
            <option value="20" <?php if ($parPage == 20) echo "selected"; ?>>20 par page</option>
            <option value="50" <?php if ($parPage == 50) echo "selected"; ?>>50 par page</option>
        </select>

        <button type="submit">Valider</button>
        <a href="/clients">Reinitialiser</a>
    </form>

    <?php if ($total > 0): ?>
        <p>Affichage de <?= (int) $debutAffichage ?> a <?= (int) $finAffichage ?> sur <?= (int) $total ?> client(s) (Page <?= (int) $page ?> / <?= (int) $totalPages ?>)</p>
    <?php else: ?>
        <p>Total : 0 client(s)</p>
    <?php endif; ?>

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
                        <a href="<?= h(urlListe(array("q" => $recherche, "etat" => $etat, "tri" => "nom_complet", "sens" => $sensSuivantNom, "par_page" => $parPage, "page" => $page))) ?>">
                            Nom complet
                        </a>
                    </th>
                    <th>
                        <a href="<?= h(urlListe(array("q" => $recherche, "etat" => $etat, "tri" => "telephone", "sens" => $sensSuivantTel, "par_page" => $parPage, "page" => $page))) ?>">
                            Telephone
                        </a>
                    </th>
                    <th>
                        <a href="<?= h(urlListe(array("q" => $recherche, "etat" => $etat, "tri" => "adresse", "sens" => $sensSuivantAdresse, "par_page" => $parPage, "page" => $page))) ?>">
                            Adresse
                        </a>
                    </th>
                    <th>
                        <a href="<?= h(urlListe(array("q" => $recherche, "etat" => $etat, "tri" => "date_creation", "sens" => $sensSuivantDate, "par_page" => $parPage, "page" => $page))) ?>">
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
                                <form method="POST" action="/clients/<?= (int) $client["id"] ?>/supprimer" onsubmit="return confirm('Voulez-vous vraiment supprimer ce client ?');" style="display:inline;">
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
                <?php if ($page > 1): ?>
                    <a href="<?= h(urlListe(array("q" => $recherche, "etat" => $etat, "tri" => $tri, "sens" => $sens, "par_page" => $parPage, "page" => $page - 1))) ?>">
                        Precedent
                    </a>
                <?php endif; ?>

                <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                    <a href="<?= h(urlListe(array("q" => $recherche, "etat" => $etat, "tri" => $tri, "sens" => $sens, "par_page" => $parPage, "page" => $p))) ?>">
                        <?php if ($p == $page): ?>
                            <strong>[<?= $p ?>]</strong>
                        <?php else: ?>
                            <?= $p ?>
                        <?php endif; ?>
                    </a>
                <?php endfor; ?>

                <?php if ($page < $totalPages): ?>
                    <a href="<?= h(urlListe(array("q" => $recherche, "etat" => $etat, "tri" => $tri, "sens" => $sens, "par_page" => $parPage, "page" => $page + 1))) ?>">
                        Suivant
                    </a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</main>