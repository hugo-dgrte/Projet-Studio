<?php ob_start() ?>

<?php render('partials/background', true) ?>

<section class="liste">
    <div class="liste__entete">
        <div>
            <h1 class="liste__titre">Administration</h1>
            <p class="liste__total"><?= count($students) ?> élèves</p>
        </div>
        <a href="/logout" class="icone icone--neutre" aria-label="Se déconnecter" title="Se déconnecter">
            <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 24 24" class="icone__image" aria-hidden="true"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m16 17l5-5l-5-5m5 5H9m0 9H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/></svg>
        </a>
    </div>

    <div class="retour">
        <a href="/" class="btn"><svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.25" d="m12 19l-7-7l7-7m7 7H5"/></svg>Retour au site</a>
    </div>

    <div class="liste__actions">
        <a href="/admin/form" class="bouton bouton--primaire">Ajouter un élève</a>
        <a href="/admin/skill" class="bouton bouton--secondaire">Compétences et logiciels</a>
    </div>



    <?php if (empty($students)): ?>
        <p>Aucun élève pour le moment.</p>
    <?php else: ?>
        <ul class="eleves">
            <?php foreach($students as $student): ?>
                <li class="eleve">
                    <?php if (!empty($student['photo'])): ?>
                        <img src="/assets/uploads/<?= htmlspecialchars($student['photo']) ?>" alt="" class="eleve__photo">
                    <?php endif ?>
                    <div class="eleve__infos">
                        <a href="/admin/form?id=<?= $student['id_student'] ?>" class="eleve__nom"><?= htmlspecialchars($student['first_name'] . ' ' . $student['last_name']) ?></a>
                        <p class="eleve__details"><?= htmlspecialchars($student['level']) ?> · <?= contractLabel($student['contract_type']) ?></p>
                    </div>
                    <form class="eleve__supprimer" action="/admin/delete" method="post" onsubmit="return confirm('Supprimer cet élève ?')">
                        <input type="hidden" name="id" value="<?= $student['id_student'] ?>">
                        <button type="submit" class="icone icone--danger" aria-label="Supprimer <?= htmlspecialchars($student['first_name'] . ' ' . $student['last_name']) ?>">
                            <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 24 24" class="icone__image" aria-hidden="true"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7h16m-10 4v6m4-6v6M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2l1-12M9 7V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v3"/></svg>
                        </button>
                    </form>
                </li>
            <?php endforeach ?>
        </ul>
    <?php endif ?>
</section>

<?php
render('default', true, [
	'title' => 'Administration',
	'css' => ['background', 'pages/admin'],
	'content' => ob_get_clean(),
]);
?>
