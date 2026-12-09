<link rel="stylesheet" href="/css/style.css">

<?php
if (!function_exists("h")) {
    function h($texte)
    {
        return htmlspecialchars((string) $texte, ENT_QUOTES, "UTF-8");
    }
}
?>
<main>
    <div>
        <h1>Liste des clients</h1>
    </div>

    <?php if ($erreur != ""): ?>
        <div role="alert">
            <p>Erreur : <?= h($erreur) ?></p>
        </div>
    <?php elseif (count($clients) == 0): ?>
        <div>
            <p>Aucun client pour le moment.</p>
        </div>
    <?php else: ?>
        <p>Total : <?= count($clients) ?> client(s)</p>

        <table>
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>E-mail</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($clients as $client): ?>
                    <tr>
                        <td><?= h($client["nom"]) ?></td>
                        <td><?= h($client["email"]) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</main>