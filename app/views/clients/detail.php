<?php
function h($texte)
{
    return htmlspecialchars((string) $texte, ENT_QUOTES, "UTF-8");
}

$estArchive = isset($client["supprime_le"]) && $client["supprime_le"] != null && $client["supprime_le"] != "";
$peutGerer = ($role == "gestionnaire" || $role == "administrateur");
?>
<main>
    <div>
        <a href="/clients">Retour a la liste</a>
    </div>

    <?php if (!empty($messageSucces)): ?>
        <div>
            <p><?= h($messageSucces) ?></p>
        </div>
    <?php endif; ?>

    <?php if (!empty($erreur)): ?>
        <div>
            <p><?= h($erreur) ?></p>
        </div>
    <?php endif; ?>

    <?php if ($client !== null): ?>
        <div>
            <h1>Detail du client</h1>
            <h2><?= h($client["nom_complet"]) ?></h2>

            <p>Telephone : <?= h($client["telephone"]) ?></p>
            <p>E-mail : <?= !empty($client["email"]) ? h($client["email"]) : "Non renseigne" ?></p>
            <p>Adresse : <?= h($client["adresse"]) ?></p>
            <p>Notes : <?= !empty($client["notes"]) ? h($client["notes"]) : "Aucune note" ?></p>
            <p>Ajoute le : <?= h($client["date_creation"]) ?></p>
            <p>Statut : <?= $estArchive ? "Archive" : "Actif" ?></p>
        </div>

        <div>
            <a href="/clients/<?= (int) $client["id"] ?>/modifier">Modifier</a>
            <?php if ($peutGerer && !$estArchive): ?>
                <form method="POST" action="/clients/<?= (int) $client["id"] ?>/supprimer" onsubmit="return confirm('Voulez-vous vraiment supprimer ce client ?');" style="display:inline;">                    <button type="submit">Supprimer</button>
                </form>
            <?php endif; ?>
        </div>

        <section>
            <h3>Commandes associees (<?= count($commandes) ?>)</h3>

            <?php if (count($commandes) == 0): ?>
                <p>Aucune commande pour ce client pour le moment.</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Reference</th>
                            <th>Montant total</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($commandes as $commande): ?>
                            <tr>
                                <td><?= (int) $commande["id"] ?></td>
                                <td><?= isset($commande["reference"]) ? h($commande["reference"]) : "-" ?></td>
                                <td><?= isset($commande["montant_total"]) ? h($commande["montant_total"]) : "0" ?></td>
                                <td><?= isset($commande["date_creation"]) ? h($commande["date_creation"]) : "-" ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </section>
    <?php endif; ?>
</main>