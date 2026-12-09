<?php
$pageTitle = 'Liste des clients — MadaMove';
require_once __DIR__ . '/../partials/header.php';

if (!function_exists("h")) {
    function h($texte)
    {
        return htmlspecialchars((string) $texte, ENT_QUOTES, "UTF-8");
    }
}

function numerosPages($page, $totalPages)
{
    $numeros = array();
    $precedent = 0;
    for ($p = 1; $p <= $totalPages; $p++) {
        if ($p == 1 || $p == $totalPages || ($p >= $page - 2 && $p <= $page + 2)) {
            if ($precedent != 0 && $p - $precedent > 1) {
                $numeros[] = null;
            }
            $numeros[] = $p;
            $precedent = $p;
        }
    }
    return $numeros;
}

$peutModifier  = class_exists('RoleMiddleware') && RoleMiddleware::aRole(['gestionnaire', 'administrateur']);
$peutSupprimer = class_exists('RoleMiddleware') && RoleMiddleware::aRole(['administrateur']);
?>

<div>
    <h1>Liste des clients</h1>
</div>

<?php if ($erreur != ""): ?>
    <div role="alert">
        <p>Erreur : <?= h($erreur) ?></p>
    </div>
<?php elseif ($total == 0): ?>
    <div>
        <p>Aucun client pour le moment.</p>
    </div>
<?php else: ?>
    <p>Affichage de <?= (int) $debut ?> a <?= (int) $fin ?> sur <?= (int) $total ?> client(s) (page <?= (int) $page ?> sur <?= (int) $totalPages ?>)</p>

    <table>
        <thead>
            <tr>
                <th>Nom</th>
                <th>E-mail</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($clients as $client): ?>
                <tr>
                    <td><?= h($client["nom"]) ?></td>
                    <td><?= h($client["email"]) ?></td>
                    <td>
                        <a href="/clients/<?= (int) $client["id"] ?>?page=<?= (int) $page ?>">Detail</a>
                        <?php if ($peutModifier): ?>
                            <a href="/clients/<?= (int) $client["id"] ?>/edit">Modifier</a>
                        <?php endif; ?>
                        <?php if ($peutSupprimer): ?>
                            <a href="/clients/<?= (int) $client["id"] ?>/delete">Supprimer</a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <?php if ($totalPages > 1): ?>
        <nav aria-label="Pagination">
            <?php if ($page > 1): ?>
                <a href="/clients?page=<?= (int) ($page - 1) ?>">Precedent</a>
            <?php else: ?>
                <span>Precedent</span>
            <?php endif; ?>

            <?php foreach (numerosPages($page, $totalPages) as $numero): ?>
                <?php if ($numero === null): ?>
                    <span>...</span>
                <?php elseif ($numero == $page): ?>
                    <strong aria-current="page">[<?= (int) $numero ?>]</strong>
                <?php else: ?>
                    <a href="/clients?page=<?= (int) $numero ?>"><?= (int) $numero ?></a>
                <?php endif; ?>
            <?php endforeach; ?>

            <?php if ($page < $totalPages): ?>
                <a href="/clients?page=<?= (int) ($page + 1) ?>">Suivant</a>
            <?php else: ?>
                <span>Suivant</span>
            <?php endif; ?>
        </nav>
    <?php endif; ?>
<?php endif; ?>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>