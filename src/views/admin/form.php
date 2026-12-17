<?php ob_start() ?>

<?php render('partials/background', true) ?>

<section class="creation">
    <h1 class="creation__titre"><?= $current ? 'Modifier un' : 'Ajouter un' ?> <em>élève.</em></h1>
    <a href="/admin/list" class="bouton bouton--secondaire creation__retour">Retour à la liste</a>
    <?= isset($error['global']) ? '<p class="erreur erreur--globale" role="alert">'.$error['global'].'</p>' : '' ?>

    <form class="formulaire" action="" method="post" enctype="multipart/form-data" novalidate>
        <div class="champ">
            <label for="last_name" class="champ__label">Nom</label>
            <input type="text" id="last_name" name="last_name" class="champ__input" maxlength="50" value="<?= htmlspecialchars($values['last_name'] ?? '') ?>">
            <?= isset($error['last_name']) ? '<p class="erreur" role="alert">'.$error['last_name'].'</p>' : '' ?>
        </div>

        <div class="champ">
            <label for="first_name" class="champ__label">Prénom</label>
            <input type="text" id="first_name" name="first_name" class="champ__input" maxlength="50" value="<?= htmlspecialchars($values['first_name'] ?? '') ?>">
            <?= isset($error['first_name']) ? '<p class="erreur" role="alert">'.$error['first_name'].'</p>' : '' ?>
        </div>

        <div class="champ">
            <label for="email" class="champ__label">Email</label>
            <input type="email" id="email" name="email" class="champ__input" maxlength="150" value="<?= htmlspecialchars($values['email'] ?? '') ?>">
            <?= isset($error['email']) ? '<p class="erreur" role="alert">'.$error['email'].'</p>' : '' ?>
        </div>

        <div class="champ">
            <label for="phone" class="champ__label">Téléphone (facultatif)</label>
            <input type="tel" id="phone" name="phone" class="champ__input" maxlength="20" value="<?= htmlspecialchars($values['phone'] ?? '') ?>">
            <?= isset($error['phone']) ? '<p class="erreur" role="alert">'.$error['phone'].'</p>' : '' ?>
        </div>

        <div class="champ">
            <label for="photo" class="champ__label">Photo (JPG, PNG ou WEBP, 2 Mo maximum)</label>
            <?php if (!empty($current['photo'])): ?>
            <img src="/assets/uploads/<?= htmlspecialchars($current['photo']) ?>" alt="Photo actuelle" class="champ__photo">
            <p class="champ__aide">Laissez vide pour garder cette photo.</p>
            <?php endif ?>
            <input type="file" id="photo" name="photo" class="champ__fichier" accept="image/jpeg,image/png,image/webp">
            <?= isset($error['photo']) ? '<p class="erreur" role="alert">'.$error['photo'].'</p>' : '' ?>
        </div>

        <div class="champ">
            <label for="job_title" class="champ__label">Titre du profil</label>
            <input type="text" id="job_title" name="job_title" class="champ__input" maxlength="100" placeholder="Ex : Monteur vidéo" value="<?= htmlspecialchars($values['job_title'] ?? '') ?>">
            <?= isset($error['job_title']) ? '<p class="erreur" role="alert">'.$error['job_title'].'</p>' : '' ?>
        </div>

        <div class="champ">
            <label for="tagline" class="champ__label">Accroche</label>
            <input type="text" id="tagline" name="tagline" class="champ__input" maxlength="255" value="<?= htmlspecialchars($values['tagline'] ?? '') ?>">
            <?= isset($error['tagline']) ? '<p class="erreur" role="alert">'.$error['tagline'].'</p>' : '' ?>
        </div>

        <div class="champ">
            <label for="id_specialty" class="champ__label">Spécialité</label>
            <select id="id_specialty" name="id_specialty" class="champ__input">
                <option value="">Choisir une spécialité</option>
                <?php foreach($specialties as $specialty): ?>
                <option value="<?= $specialty['id_specialty'] ?>" <?= ($values['id_specialty'] ?? '') == $specialty['id_specialty'] ? 'selected' : '' ?>><?= htmlspecialchars($specialty['name']) ?></option>
                <?php endforeach ?>
            </select>
            <?= isset($error['id_specialty']) ? '<p class="erreur" role="alert">'.$error['id_specialty'].'</p>' : '' ?>
        </div>

        <fieldset class="champ">
            <legend class="champ__label">Niveau</legend>
            <label class="champ__choix">
                <input type="radio" name="level" value="B1" <?= ($values['level'] ?? '') === 'B1' ? 'checked' : '' ?>>
                B1
            </label>
            <label class="champ__choix">
                <input type="radio" name="level" value="B2" <?= ($values['level'] ?? '') === 'B2' ? 'checked' : '' ?>>
                B2
            </label>
            <?= isset($error['level']) ? '<p class="erreur" role="alert">'.$error['level'].'</p>' : '' ?>
        </fieldset>

        <fieldset class="champ">
            <legend class="champ__label">Contrat recherché</legend>
            <label class="champ__choix">
                <input type="radio" name="contract_type" value="internship" <?= ($values['contract_type'] ?? '') === 'internship' ? 'checked' : '' ?>>
                Stage
            </label>
            <label class="champ__choix">
                <input type="radio" name="contract_type" value="apprenticeship" <?= ($values['contract_type'] ?? '') === 'apprenticeship' ? 'checked' : '' ?>>
                Alternance
            </label>
            <label class="champ__choix">
                <input type="radio" name="contract_type" value="both" <?= ($values['contract_type'] ?? '') === 'both' ? 'checked' : '' ?>>
                Stage ou alternance
            </label>
            <?= isset($error['contract_type']) ? '<p class="erreur" role="alert">'.$error['contract_type'].'</p>' : '' ?>
        </fieldset>

        <fieldset class="champ">
            <legend class="champ__label">Compétences (facultatif)</legend>
            <div class="etiquettes">
                <?php foreach($skills as $skill): ?>
                <label class="etiquette">
                    <input type="checkbox" name="skills[]" class="etiquette__case" value="<?= $skill['id_skill'] ?>" <?= in_array($skill['id_skill'], $studentSkills) ? 'checked' : '' ?>>
                    <?= htmlspecialchars($skill['name']) ?>
                </label>
                <?php endforeach ?>
            </div>
        </fieldset>

        <fieldset class="champ">
            <legend class="champ__label">Logiciels (facultatif)</legend>
            <div class="etiquettes">
                <?php foreach($softwares as $software): ?>
                <label class="etiquette">
                    <input type="checkbox" name="softwares[]" class="etiquette__case" value="<?= $software['id_software'] ?>" <?= in_array($software['id_software'], $studentSoftwares) ? 'checked' : '' ?>>
                    <?= htmlspecialchars($software['name']) ?>
                </label>
                <?php endforeach ?>
            </div>
        </fieldset>

        <div class="champ">
            <label for="portfolio_url" class="champ__label">Lien du portfolio (facultatif)</label>
            <input type="url" id="portfolio_url" name="portfolio_url" class="champ__input" maxlength="255" placeholder="https://" value="<?= htmlspecialchars($values['portfolio_url'] ?? '') ?>">
            <?= isset($error['portfolio_url']) ? '<p class="erreur" role="alert">'.$error['portfolio_url'].'</p>' : '' ?>
        </div>

        <fieldset class="bloc">
            <legend class="bloc__titre">Expériences</legend>
            <div class="bloc__liste">
                <?php foreach($experiences as $i => $experience): ?>
                <?php render('partials/experience', true, ['i' => $i, 'values' => $experience, 'error' => $error['experiences'][$i] ?? '']) ?>
                <?php endforeach ?>
            </div>
            <template class="bloc__modele"><?php render('partials/experience', true, ['i' => '__i__', 'values' => [], 'error' => '']) ?></template>
            <button type="button" class="bouton bouton--secondaire bloc__ajouter">Ajouter une expérience</button>
        </fieldset>

        <fieldset class="bloc">
            <legend class="bloc__titre">Formations</legend>
            <div class="bloc__liste">
                <?php foreach($educations as $i => $education): ?>
                <?php render('partials/education', true, ['i' => $i, 'values' => $education, 'error' => $error['educations'][$i] ?? '']) ?>
                <?php endforeach ?>
            </div>
            <template class="bloc__modele"><?php render('partials/education', true, ['i' => '__i__', 'values' => [], 'error' => '']) ?></template>
            <button type="button" class="bouton bouton--secondaire bloc__ajouter">Ajouter une formation</button>
        </fieldset>

        <button type="submit" class="bouton bouton--primaire"><?= $current ? 'Enregistrer les modifications' : 'Ajouter l’élève' ?></button>
    </form>
</section>

<?php
render('default', true, [
	'title' => $current ? 'Modifier un élève' : 'Ajouter un élève',
	'css' => ['background', 'pages/admin'],
	'content' => ob_get_clean(),
]);
?>
