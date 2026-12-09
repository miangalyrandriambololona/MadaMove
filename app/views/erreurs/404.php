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
    <h1>Page introuvable (erreur 404)</h1>
    <p><?= h($message) ?></p>
    <p>
        <a href="/clients">Retour a la liste des clients</a>
    </p>
</main>