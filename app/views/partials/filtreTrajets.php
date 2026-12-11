<?php
$filtres = $filtres ?? [];
$erreursFiltre = $erreursFiltre ?? [];
$tri = $tri ?? 'date_depart';
$ordre = $ordre ?? 'asc';
?>

<form action="/trajets" method="GET" role="search">
    <fieldset>
        <legend>Recherche et filtres des trajets</legend>
        <div>
            <label for="recherche-trajets">Recherche contextuelle</label>
            <input type="search" id="recherche-trajets" name="q" maxlength="120"
                   placeholder="Mots-clés : départ, destination, date, catégorie, prix, places"
                   value="<?= $e((string) $recherche) ?>">
            <small>Chaque mot doit correspondre à au moins un champ du même trajet; les mots peuvent viser des champs différents.</small>
            <?php if ($erreurRecherche !== ''): ?>
                <small class="error"><?= $e($erreurRecherche) ?></small>
            <?php endif; ?>
        </div>

        <div>
            <label for="filtre-depart">Départ</label>
            <input type="text" id="filtre-depart" name="depart" maxlength="100"
                   value="<?= $e((string) ($filtres['depart'] ?? '')) ?>">
            <small>Recherche partielle, sans distinction de casse.</small>
            <?php if (!empty($erreursFiltre['depart'])): ?>
                <small class="error"><?= $e($erreursFiltre['depart']) ?></small>
            <?php endif; ?>
        </div>
        <div>
            <label for="filtre-destination">Destination</label>
            <input type="text" id="filtre-destination" name="destination" maxlength="100"
                   value="<?= $e((string) ($filtres['destination'] ?? '')) ?>">
            <small>Recherche partielle, sans distinction de casse.</small>
            <?php if (!empty($erreursFiltre['destination'])): ?>
                <small class="error"><?= $e($erreursFiltre['destination']) ?></small>
            <?php endif; ?>
        </div>
        <div>
            <label for="filtre-date-depart">Date de départ</label>
            <input type="text" id="filtre-date-depart" name="date_depart" maxlength="100"
                   placeholder="AAAA-MM-JJ"
                   value="<?= $e((string) ($filtres['date_depart'] ?? '')) ?>">
            <small>La date ou l’heure peut être saisie partiellement.</small>
            <?php if (!empty($erreursFiltre['date_depart'])): ?>
                <small class="error"><?= $e($erreursFiltre['date_depart']) ?></small>
            <?php endif; ?>
        </div>
        <div>
            <label for="filtre-categorie">Catégorie</label>
            <input type="text" id="filtre-categorie" name="categorie" maxlength="100"
                   value="<?= $e((string) ($filtres['categorie'] ?? '')) ?>">
            <small>Recherche partielle, sans distinction de casse.</small>
            <?php if (!empty($erreursFiltre['categorie'])): ?>
                <small class="error"><?= $e($erreursFiltre['categorie']) ?></small>
            <?php endif; ?>
        </div>
        <div>
            <label for="filtre-prix">Prix exact (Ar)</label>
            <input type="number" id="filtre-prix" name="prix" min="0" step="1"
                   value="<?= $e((string) ($filtres['prix'] ?? '')) ?>">
            <small>Correspondance exacte en ariary.</small>
            <?php if (!empty($erreursFiltre['prix'])): ?>
                <small class="error"><?= $e($erreursFiltre['prix']) ?></small>
            <?php endif; ?>
        </div>
        <div>
            <label for="filtre-places">Places disponibles exactes</label>
            <input type="number" id="filtre-places" name="places_disponibles" min="0" step="1"
                   value="<?= $e((string) ($filtres['places_disponibles'] ?? '')) ?>">
            <small>Correspondance exacte du nombre de places restantes.</small>
            <?php if (!empty($erreursFiltre['places_disponibles'])): ?>
                <small class="error"><?= $e($erreursFiltre['places_disponibles']) ?></small>
            <?php endif; ?>
        </div>
        <div>
            <label for="tri-trajets">Trier par</label>
            <select id="tri-trajets" name="tri">
                <option value="date_depart" <?= $tri === 'date_depart' ? 'selected' : '' ?>>Date de départ</option>
                <option value="prix" <?= $tri === 'prix' ? 'selected' : '' ?>>Prix</option>
                <option value="places_disponibles" <?= $tri === 'places_disponibles' ? 'selected' : '' ?>>Places disponibles</option>
            </select>
            <small>Choisissez le champ à utiliser pour classer les trajets.</small>
            <?php if (!empty($erreursFiltre['tri'])): ?>
                <small class="error"><?= $e($erreursFiltre['tri']) ?></small>
            <?php endif; ?>
        </div>
        <div>
            <label for="ordre-trajets">Ordre</label>
            <select id="ordre-trajets" name="ordre">
                <option value="asc" <?= $ordre === 'asc' ? 'selected' : '' ?>>Croissant</option>
                <option value="desc" <?= $ordre === 'desc' ? 'selected' : '' ?>>Décroissant</option>
            </select>
            <small>Appliqué au champ de tri sélectionné.</small>
            <?php if (!empty($erreursFiltre['ordre'])): ?>
                <small class="error"><?= $e($erreursFiltre['ordre']) ?></small>
            <?php endif; ?>
        </div>
        <button type="submit">Appliquer</button>
        <a href="/trajets">Réinitialiser</a>
    </fieldset>
</form>
