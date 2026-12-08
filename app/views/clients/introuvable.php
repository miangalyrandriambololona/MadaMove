<?php
function h($texte)
{
    return htmlspecialchars((string) $texte, ENT_QUOTES, "UTF-8");
}
?>
<main>
    <h1>Client introuvable</h1>
    <p><?= h($message) ?></p>
    <a href="/clients">Retour a la liste des clients</a>
</main>