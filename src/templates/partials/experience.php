<div class="ligne">
    <div class="champ ligne__large">
        <label for="experience_<?= $i ?>_poste" class="champ__label">Intitulé du poste</label>
        <input type="text" id="experience_<?= $i ?>_poste" name="experiences[<?= $i ?>][poste]" class="champ__input" maxlength="100" placeholder="Ex : Développeur web, Graphiste" value="<?= htmlspecialchars($values['poste'] ?? '') ?>">
    </div>

    <div class="champ">
        <label for="experience_<?= $i ?>_status" class="champ__label">Statut</label>
        <input type="text" id="experience_<?= $i ?>_status" name="experiences[<?= $i ?>][status]" class="champ__input" maxlength="50" placeholder="Ex : Stage, CDD" value="<?= htmlspecialchars($values['status'] ?? '') ?>">
    </div>

    <div class="champ">
        <label for="experience_<?= $i ?>_company" class="champ__label">Entreprise</label>
        <input type="text" id="experience_<?= $i ?>_company" name="experiences[<?= $i ?>][company]" class="champ__input" maxlength="100" value="<?= htmlspecialchars($values['company'] ?? '') ?>">
    </div>

    <div class="champ ligne__large">
        <label for="experience_<?= $i ?>_city" class="champ__label">Ville (facultatif)</label>
        <input type="text" id="experience_<?= $i ?>_city" name="experiences[<?= $i ?>][city]" class="champ__input" maxlength="100" value="<?= htmlspecialchars($values['city'] ?? '') ?>">
    </div>

    <div class="champ">
        <label for="experience_<?= $i ?>_start_date" class="champ__label">Début</label>
        <input type="date" id="experience_<?= $i ?>_start_date" name="experiences[<?= $i ?>][start_date]" class="champ__input" value="<?= htmlspecialchars($values['start_date'] ?? '') ?>">
    </div>

    <div class="champ">
        <label for="experience_<?= $i ?>_end_date" class="champ__label">Fin (vide si en cours)</label>
        <input type="date" id="experience_<?= $i ?>_end_date" name="experiences[<?= $i ?>][end_date]" class="champ__input" value="<?= htmlspecialchars($values['end_date'] ?? '') ?>">
    </div>

    <div class="champ ligne__large">
        <label for="experience_<?= $i ?>_description" class="champ__label">Description (facultatif)</label>
        <textarea id="experience_<?= $i ?>_description" name="experiences[<?= $i ?>][description]" class="champ__input" maxlength="500" rows="3"><?= htmlspecialchars($values['description'] ?? '') ?></textarea>
    </div>

    <?= !empty($error) ? '<p class="erreur ligne__large" role="alert">'.$error.'</p>' : '' ?>
    <button type="button" class="ligne__retirer">Retirer cette expérience</button>
</div>
