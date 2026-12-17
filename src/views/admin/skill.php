<?php ob_start() ?>

<?php render('partials/background', true) ?>

<section class="gestion">
    <h1 class="creation__titre">Compétences et <em>logiciels.</em></h1>
    <a href="/admin/list" class="bouton bouton--secondaire creation__retour">Retour à la liste</a>

    <div class="gestion__groupes">
        <div class="formulaire">
            <h2 class="bloc__titre">Compétences</h2>

            <form class="champ" action="/admin/skill" method="post" novalidate>
                <label for="skill" class="champ__label">Nouvelle compétence</label>
                <div class="gestion__ajout">
                    <input type="text" id="skill" name="skill" class="champ__input" maxlength="100" value="<?= htmlspecialchars($_POST['skill'] ?? '') ?>">
                    <button type="submit" class="bouton bouton--primaire">Ajouter</button>
                </div>
                <?= isset($error['skill']) ? '<p class="erreur" role="alert">'.$error['skill'].'</p>' : '' ?>
            </form>

            <ul class="gestion__liste">
                <?php foreach($skills as $skill): ?>
                <li class="gestion__item">
                    <?= htmlspecialchars($skill['name']) ?>
                    <form action="/admin/skill" method="post" onsubmit="return confirm('Supprimer cette compétence ? Tous les élèves qui l\'ont la perdront.')">
                        <input type="hidden" name="id_skill" value="<?= $skill['id_skill'] ?>">
                        <button type="submit" class="icone icone--danger" aria-label="Supprimer <?= htmlspecialchars($skill['name']) ?>">
                            <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 24 24" class="icone__image" aria-hidden="true"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7h16m-10 4v6m4-6v6M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2l1-12M9 7V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v3"/></svg>
                        </button>
                    </form>
                </li>
                <?php endforeach ?>
            </ul>
        </div>

        <div class="formulaire">
            <h2 class="bloc__titre">Logiciels</h2>

            <form class="champ" action="/admin/skill" method="post" novalidate>
                <label for="software" class="champ__label">Nouveau logiciel</label>
                <div class="gestion__ajout">
                    <input type="text" id="software" name="software" class="champ__input" maxlength="100" value="<?= htmlspecialchars($_POST['software'] ?? '') ?>">
                    <button type="submit" class="bouton bouton--primaire">Ajouter</button>
                </div>
                <?= isset($error['software']) ? '<p class="erreur" role="alert">'.$error['software'].'</p>' : '' ?>
            </form>

            <ul class="gestion__liste">
                <?php foreach($softwares as $software): ?>
                <li class="gestion__item">
                    <?= htmlspecialchars($software['name']) ?>
                    <form action="/admin/skill" method="post" onsubmit="return confirm('Supprimer ce logiciel ? Tous les élèves qui l\'ont le perdront.')">
                        <input type="hidden" name="id_software" value="<?= $software['id_software'] ?>">
                        <button type="submit" class="icone icone--danger" aria-label="Supprimer <?= htmlspecialchars($software['name']) ?>">
                            <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 24 24" class="icone__image" aria-hidden="true"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7h16m-10 4v6m4-6v6M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2l1-12M9 7V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v3"/></svg>
                        </button>
                    </form>
                </li>
                <?php endforeach ?>
            </ul>
        </div>
    </div>
</section>

<?php
render('default', true, [
	'title' => 'Compétences et logiciels',
	'css' => ['background', 'pages/admin'],
	'content' => ob_get_clean(),
]);
?>
