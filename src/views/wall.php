<?php ob_start() ?>

<section class="mur">
    <h1 class="mur__titre">Le mur</h1>
    <form class="filtres" method="get" action="/wall">
        <fieldset class="filtres__etat">
            <legend class="filtres__legende">État</legend>
            <label class="filtre">
                <input type="radio" name="status" value="toutes" <?= $status === 'toutes' ? 'checked' : '' ?>>
                Toutes
            </label>
            <label class="filtre">
                <input type="radio" name="status" value="scellees" <?= $status === 'scellees' ? 'checked' : '' ?>>
                Scellées
            </label>
            <label class="filtre">
                <input type="radio" name="status" value="ouvertes" <?= $status === 'ouvertes' ? 'checked' : '' ?>>
                Ouvertes
            </label>
        </fieldset>

        <label class="filtres__destinataire">Destinataire
            <select name="recipient" class="filtres__select">
                <option value="">Tous</option>
                <?php foreach($recipients as $name): ?>
                <option <?= $name === $recipient ? 'selected' : '' ?>><?= htmlspecialchars($name) ?></option>
                <?php endforeach ?>
            </select>
        </label>

        <button type="submit" class="bouton bouton--primaire">Filtrer</button>
        <a href="/wall" class="bouton bouton--secondaire">Réinitialiser</a>
    </form>

    <?php if (empty($capsules)): ?>
    <div class="mur__vide">
        <p class="mur__vide-texte">Aucune capsule ne correspond à ces filtres.</p>
    </div>
    <?php endif ?>

    <div class="mur__grille">
        <?php foreach($capsules as $capsule): ?>
        <?php $ouverte = $capsule['jours_restants'] <= 0; ?>
        <a href="/details?id=<?= $capsule['id_capsule'] ?>" class="capsule capsule--<?= $ouverte ? 'ouverte' : 'scellee' ?> capsule--<?= classeTheme($capsule['id_theme']) ?>">
            <div class="capsule__badges">
                <span class="capsule__theme"><?= $capsule['nom_theme'] ?></span>
                <span class="capsule__etat"><?= $ouverte ? 'Ouverte' : 'Scellée' ?></span>
            </div>
            <h2 class="capsule__titre"><?= htmlspecialchars($capsule['titre']) ?></h2>
            <p class="capsule__meta">De <?= htmlspecialchars($capsule['auteur']) ?> · Pour <?= htmlspecialchars($capsule['destinataire']) ?></p>
            <p class="capsule__message"><?= $ouverte ? htmlspecialchars(mb_substr($capsule['message'], 0, 49))."..." :'<img src="/assets/img/gribouillis.svg" alt="message caché">' ?></p>
            <?php if (!$ouverte): ?>
            <p class="capsule__restant">S’ouvre dans <?= timeLeft($capsule['date_ouverture']) ?></p>
            <?php endif ?>
            <p class="capsule__date"><?= $ouverte ? 'Ouverte le' : 'Ouverture le' ?> <?= date('d/m/Y', strtotime($capsule['date_ouverture'])) ?></p>
        </a>
        <?php endforeach ?>
    </div>
</section>


<?php
render('default', true, [
	'title' => 'Le mur',
	'css' => 'pages/wall',
	'content' => ob_get_clean(),
]);
?>