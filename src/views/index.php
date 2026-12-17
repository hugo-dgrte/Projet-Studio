 <?php ob_start() ?>

<?php if ($loader): ?>
<div class="loader">
	<div class="loader__barre"></div>
</div>
<?php endif ?>

<?php render('partials/background', true) ?>

<div class="transition<?= $transition ? ' est-ouvre' : '' ?>">
	<img class="transition__logo" src="/assets/img/lettering.png" alt="">
</div>

<section class="grid ecran" id="index">
    <div class="rond"></div>
    <div class="grain"></div>
	<div id="canvas_div"></div>

	<div class="cta">
		<a class="bouton" href="#decouvrir">Je découvre →</a>
		<a class="bouton" href="#profil">Trouver mon profil <span class="gris">· en 5 clics</span></a>
	</div>
</section>

<section class="caroussel ecran" id="decouvrir" hidden>
	<div class="caroussel__scene">
		<div class="caroussel__ondes">
			<div class="onde"></div>
			<div class="onde onde--deux"></div>
			<div class="onde onde--trois"></div>
		</div>
		<div class="caroussel__fondu"></div>
		<div class="caroussel__grain"></div>
	</div>

	<details class="filtre">
		<summary class="bouton filtre__ouvrir">Filtre<?= $specialty . $level . $contract !== '' ? ' · ' . count($students) . ' profil' . (count($students) > 1 ? 's' : '') : '' ?></summary>
		<form class="filtre__formulaire" method="get" action="/#decouvrir">
			<fieldset class="filtre__groupe">
				<legend>Spécialité</legend>
				<label><input type="radio" name="specialite" value="" <?= $specialty === '' ? 'checked' : '' ?>> Toutes</label>
				<?php foreach ($specialties as $item): ?>
				<label><input type="radio" name="specialite" value="<?= $item['id_specialty'] ?>" <?= $specialty == $item['id_specialty'] ? 'checked' : '' ?>> <?= htmlspecialchars($item['name']) ?></label>
				<?php endforeach ?>
			</fieldset>

			<fieldset class="filtre__groupe">
				<legend>Niveau</legend>
				<label><input type="radio" name="niveau" value="" <?= $level === '' ? 'checked' : '' ?>> Tous</label>
				<label><input type="radio" name="niveau" value="B1" <?= $level === 'B1' ? 'checked' : '' ?>> B1</label>
				<label><input type="radio" name="niveau" value="B2" <?= $level === 'B2' ? 'checked' : '' ?>> B2</label>
			</fieldset>

			<fieldset class="filtre__groupe">
				<legend>Contrat</legend>
				<label><input type="radio" name="contrat" value="" <?= $contract === '' ? 'checked' : '' ?>> Tous</label>
				<label><input type="radio" name="contrat" value="internship" <?= $contract === 'internship' ? 'checked' : '' ?>> Stage</label>
				<label><input type="radio" name="contrat" value="apprenticeship" <?= $contract === 'apprenticeship' ? 'checked' : '' ?>> Alternance</label>
			</fieldset>

			<div class="filtre__actions">
				<button type="submit" class="bouton">Appliquer</button>
				<a class="bouton" href="/#decouvrir">Réinitialiser</a>
			</div>
		</form>
	</details>

	<?php if (empty($students)): ?>
	<p class="caroussel__vide">Aucun profil ne correspond à ces critères.<br><a href="/#decouvrir">Voir tous les profils</a></p>
	<?php endif ?>

	<div class="caroussel__albums">
		<?php foreach ($students as $student): ?>
		<button type="button" class="album" data-specialite="<?= $student['id_specialty'] ?>" aria-label="<?= htmlspecialchars($student['first_name'] . ' ' . $student['last_name'] . ', ' . $student['job_title']) ?>" data-job="<?= htmlspecialchars($student['job_title']) ?>" data-infos="<?= $student['level'] ?> - <?= contractLabel($student['contract_type']) ?>">
			<img class="album__template" src="/assets/img/<?= specialtyTemplate($student['id_specialty']) ?>" alt="">
			<?php if (!empty($student['photo'])): ?>
			<img class="album__photo" src="/assets/uploads/<?= htmlspecialchars($student['photo']) ?>" alt="">
			<?php endif ?>
			<span class="album__reflet" aria-hidden="true">
				<img class="album__template" src="/assets/img/<?= specialtyTemplate($student['id_specialty']) ?>" alt="">
				<?php if (!empty($student['photo'])): ?>
				<img class="album__photo" src="/assets/uploads/<?= htmlspecialchars($student['photo']) ?>" alt="">
				<?php endif ?>
			</span>
		</button>
		<?php endforeach ?>
	</div>

	<?php if (!empty($students)): ?>
	<div class="lecteur">
		<button type="button" class="lecteur__ouvrir" aria-label="Voir la fiche de l'élève">
			<svg class="lecteur__lecture" width="19" height="23" viewBox="0 0 19 23" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M0 0V22.5L18.75 11.25L0 0Z" fill="white"/></svg>
			<span class="lecteur__texte">
				<strong class="lecteur__titre"></strong>
				<span class="lecteur__infos"></span>
			</span>
		</button>
		<button type="button" class="lecteur__bouton lecteur__precedent" aria-label="Élève précédent">
			<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M2.4 0H1.71429C0.767512 0 0 0.767512 0 1.71429V22.2857C0 23.2325 0.767512 24 1.71429 24H2.4C3.34677 24 4.11429 23.2325 4.11429 22.2857V1.71429C4.11429 0.767512 3.34677 0 2.4 0Z" fill="white"/><path d="M23.9998 0.857422V23.1431L6.85693 12.0003L23.9998 0.857422Z" fill="white"/></svg>
		</button>
		<button type="button" class="lecteur__bouton lecteur__suivant" aria-label="Élève suivant">
			<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M22.2857 0H21.6C20.6533 0 19.8857 0.767512 19.8857 1.71429V22.2857C19.8857 23.2325 20.6533 24 21.6 24H22.2857C23.2325 24 24 23.2325 24 22.2857V1.71429C24 0.767512 23.2325 0 22.2857 0Z" fill="white"/><path d="M0 0.857422V23.1431L17.1429 12.0003L0 0.857422Z" fill="white"/></svg>
		</button>
	</div>
	<?php endif ?>

	<a href="#" class="bouton caroussel__retour">← Retour à l'accueil</a>

	<div class="details">
		<div class="details__fond"></div>

		<?php foreach ($students as $student): ?>
		<article class="fiche" hidden>
			<button type="button" class="fiche__fermer" aria-label="Fermer la fiche">✕</button>

			<header class="fiche__entete">
				<p class="fiche__nom"><?= htmlspecialchars($student['first_name'] . ' ' . $student['last_name']) ?></p>
				<h2 class="fiche__metier"><?= htmlspecialchars($student['job_title']) ?></h2>
				<div class="fiche__contacts">
					<?php if (!empty($student['phone'])): ?>
					<a class="fiche__pastille" href="tel:<?= htmlspecialchars(str_replace(' ', '', $student['phone'])) ?>"><?= htmlspecialchars($student['phone']) ?></a>
					<?php endif ?>
					<a class="fiche__pastille" href="mailto:<?= htmlspecialchars($student['email']) ?>"><?= htmlspecialchars($student['email']) ?></a>
				</div>
				<p class="fiche__statut"><?= $student['level'] ?> · Recherche : <?= contractLabel($student['contract_type']) ?></p>
				<?php if (!empty($student['tagline'])): ?>
				<p class="fiche__accroche"><?= htmlspecialchars($student['tagline']) ?></p>
				<?php endif ?>
			</header>

			<?php if (!empty($student['skills'])): ?>
			<section class="fiche__section">
				<h3 class="fiche__titre">Compétences</h3>
				<ul class="fiche__pastilles">
					<?php foreach ($student['skills'] as $nom): ?>
					<li class="fiche__pastille"><?= htmlspecialchars($nom) ?></li>
					<?php endforeach ?>
				</ul>
			</section>
			<?php endif ?>

			<?php if (!empty($student['softwares'])): ?>
			<section class="fiche__section">
				<h3 class="fiche__titre">Logiciels</h3>
				<ul class="fiche__pastilles">
					<?php foreach ($student['softwares'] as $nom): ?>
					<li class="fiche__pastille"><?= htmlspecialchars($nom) ?></li>
					<?php endforeach ?>
				</ul>
			</section>
			<?php endif ?>

			<?php if (!empty($student['experiences'])): ?>
			<section class="fiche__section">
				<h3 class="fiche__titre">Expérience</h3>
				<ul class="fiche__parcours">
					<?php foreach ($student['experiences'] as $experience): ?>
					<li class="fiche__etape">
						<h4 class="fiche__intitule"><?= htmlspecialchars($experience['poste']) ?></h4>
						<p class="fiche__structure"><?= htmlspecialchars($experience['company'] . ' · ' . $experience['status']) ?></p>
						<p class="fiche__detail"><?= periodLabel($experience['start_date'], $experience['end_date']) ?></p>
						<?php if (!empty($experience['city'])): ?>
						<p class="fiche__detail"><?= htmlspecialchars($experience['city']) ?></p>
						<?php endif ?>
					</li>
					<?php endforeach ?>
				</ul>
			</section>
			<?php endif ?>

			<?php if (!empty($student['educations'])): ?>
			<section class="fiche__section">
				<h3 class="fiche__titre">Formations</h3>
				<ul class="fiche__parcours">
					<?php foreach ($student['educations'] as $education): ?>
					<li class="fiche__etape">
						<h4 class="fiche__intitule"><?= htmlspecialchars($education['school']) ?></h4>
						<p class="fiche__structure"><?= htmlspecialchars($education['degree_name']) ?></p>
						<p class="fiche__detail"><?= periodLabel($education['start_date'], $education['end_date']) ?></p>
						<?php if (!empty($education['city'])): ?>
						<p class="fiche__detail"><?= htmlspecialchars($education['city']) ?></p>
						<?php endif ?>
					</li>
					<?php endforeach ?>
				</ul>
			</section>
			<?php endif ?>

			<?php if (!empty($student['portfolio_url'])): ?>
			<a class="bouton fiche__portfolio" href="<?= htmlspecialchars($student['portfolio_url']) ?>" target="_blank" rel="noopener">Voir le portfolio →</a>
			<?php endif ?>
		</article>
		<?php endforeach ?>
	</div>
</section>

<section class="questionnaire ecran" id="profil" hidden>
	<form class="questionnaire__formulaire" method="get" action="/#decouvrir">
		<fieldset class="questionnaire__etape">
			<legend class="questionnaire__question">Quel est votre projet ?</legend>
			<p class="questionnaire__compteur">1 / 3</p>
			<input type="hidden" name="specialite" value="">
			<button type="button" class="bouton questionnaire__choix" value="1">Créer ou refondre un site web</button>
			<button type="button" class="bouton questionnaire__choix" value="2">Créer des visuels ou une identité</button>
			<button type="button" class="bouton questionnaire__choix" value="3">Lancer une campagne sur les réseaux sociaux</button>
			<button type="button" class="bouton questionnaire__choix" value="">Je ne sais pas encore</button>
		</fieldset>

		<fieldset class="questionnaire__etape" hidden>
			<legend class="questionnaire__question">Quel profil ?</legend>
			<p class="questionnaire__compteur">2 / 3</p>
			<input type="hidden" name="niveau" value="">
			<button type="button" class="bouton questionnaire__choix" value="B1">Un profil à guider (1re année)</button>
			<button type="button" class="bouton questionnaire__choix" value="B2">Un profil plus autonome (2e année)</button>
			<button type="button" class="bouton questionnaire__choix" value="">Peu importe</button>
		</fieldset>

		<fieldset class="questionnaire__etape" hidden>
			<legend class="questionnaire__question">Quel format de collaboration ?</legend>
			<p class="questionnaire__compteur">3 / 3</p>
			<input type="hidden" name="contrat" value="">
			<button type="button" class="bouton questionnaire__choix" value="internship">Une mission ponctuelle de quelques semaines</button>
			<button type="button" class="bouton questionnaire__choix" value="apprenticeship">Un renfort sur l'année, en rythme école-entreprise</button>
			<button type="button" class="bouton questionnaire__choix" value="">Peu importe</button>
		</fieldset>

		<button type="button" class="questionnaire__retour">← Retour</button>
	</form>
</section>

<?php
render('default', true, [
	'title' => 'Accueil',
	'css' => ['background', 'index', 'loader', 'caroussel', 'fiche', 'questionnaire'],
	'content' => ob_get_clean(),
]);
?>