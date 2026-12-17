<div class="ligne">
    <div class="champ ligne__large">
        <label for="education_<?= $i ?>_degree_name" class="champ__label">Diplôme</label>
        <input type="text" id="education_<?= $i ?>_degree_name" name="educations[<?= $i ?>][degree_name]" class="champ__input" maxlength="100" value="<?= htmlspecialchars($values['degree_name'] ?? '') ?>">
    </div>

    <div class="champ">
        <label for="education_<?= $i ?>_school" class="champ__label">École</label>
        <input type="text" id="education_<?= $i ?>_school" name="educations[<?= $i ?>][school]" class="champ__input" maxlength="100" value="<?= htmlspecialchars($values['school'] ?? '') ?>">
    </div>

    <div class="champ">
        <label for="education_<?= $i ?>_city" class="champ__label">Ville (facultatif)</label>
        <input type="text" id="education_<?= $i ?>_city" name="educations[<?= $i ?>][city]" class="champ__input" maxlength="100" value="<?= htmlspecialchars($values['city'] ?? '') ?>">
    </div>

    <div class="champ">
        <label for="education_<?= $i ?>_start_date" class="champ__label">Début</label>
        <input type="date" id="education_<?= $i ?>_start_date" name="educations[<?= $i ?>][start_date]" class="champ__input" value="<?= htmlspecialchars($values['start_date'] ?? '') ?>">
    </div>

    <div class="champ">
        <label for="education_<?= $i ?>_end_date" class="champ__label">Fin (vide si en cours)</label>
        <input type="date" id="education_<?= $i ?>_end_date" name="educations[<?= $i ?>][end_date]" class="champ__input" value="<?= htmlspecialchars($values['end_date'] ?? '') ?>">
    </div>

    <?= !empty($error) ? '<p class="erreur ligne__large" role="alert">'.$error.'</p>' : '' ?>
    <button type="button" class="ligne__retirer">Retirer cette formation</button>
</div>
