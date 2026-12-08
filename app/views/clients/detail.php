<?php
function h($texte)
{
    return htmlspecialchars((string) $texte, ENT_QUOTES, "UTF-8");
}

$estResponsable = ($role == "gestionnaire" || $role == "administrateur");
?>
<main>
    <div>
        <a href="/clients">Retour a la liste</a>
        <h1>Detail du client</h1>
    </div>

    <?php if ($erreur != ""): ?>
        <div>
            <p><?= h($erreur) ?></p>
        </div>
    <?php elseif ($client != null): ?>
        <div>
            <h2><?= h($client["nom_complet"]) ?></h2>
            <p>Telephone : <?= h($client["telephone"]) ?></p>
            <p>E-mail : <?= h($client["email"]) ?></p>
            <p>Adresse : <?= h($client["adresse"]) ?></p>
            <p>Notes : <?= h($client["notes"]) ?></p>
            <p>Ajoute le : <?= h($client["date_creation"]) ?></p>
            <?php if (!empty($client["supprime_le"])): ?>
                <p>Statut : Archive (<?= h($client["supprime_le"]) ?>)</p>
            <?php else: ?>
                <p>Statut : Actif</p>
            <?php endif; ?>
        </div>

        <div>
            <a href="/clients/<?= (int) $client["id"] ?>/modifier">Modifier</a>
            <?php if ($estResponsable && empty($client["supprime_le"])): ?>
                <form method="POST" action="/clients/<?= (int) $client["id"] ?>/supprimer" style="display:inline;">
                    <button type="submit">Supprimer</button>
                </form>
            <?php endif; ?>
        </div>

        <section>
            <h2>Commandes associees (<?= count($commandes) ?>)</h2>
            <?php if (count($commandes) == 0): ?>
                <p>Aucune commande pour ce client pour le moment.</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Numero</th>
                            <th>Date</th>
                            <th>Statut</th>
                            <th>Montant total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($commandes as $commande): ?>
                            <tr>
                                <td>#<?= (int) $commande["id"] ?></td>
                                <td><?= h($commande["date_commande"]) ?></td>
                                <td><?= h($commande["statut"]) ?></td>
                                <td><?= h($commande["montant_total"]) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </section>
    <?php endif; ?>
</main>