<?php ob_start() ?>

<section class="detail">
    <a href="/wall" class="detail__retour">← Retour au mur</a>
    <?php if(isset($error['global'])) : ?>
    <p role="alert"><?= $error['global'] ?></p>
    <? else : ?>
    <div class="detail__contenu">
            <article class="capsule capsule--<?= $ouverte ? 'ouverte' : 'scellee' ?> capsule--<?= classeTheme($capsule['id_theme']) ?> capsule--grande">
                <div class="capsule__badges">
                    <span class="capsule__theme"><?= $capsule['nom_theme'] ?></span>
                    <span class="capsule__etat"><?= $ouverte ? 'Ouverte' : 'Scellée' ?></span>
                </div>
                <h1 class="capsule__titre"><?= htmlspecialchars($capsule['titre']) ?></h1>
                <p class="capsule__meta">De <?= htmlspecialchars($capsule['auteur']) ?> · Pour <?= htmlspecialchars($capsule['destinataire']) ?></p>
                <p class="capsule__message"><?= $ouverte ? htmlspecialchars($capsule['message']) :'<img src="/assets/img/gribouillis.svg" alt="message caché">' ?></p>
                <p class="capsule__date">Écrite le <?= date('d/m/Y', strtotime($capsule['date_creation'])) ?></p>
            </article>

            <div class="carte">
                <p class="carte__petit"><?= $ouverte ? 'Ouverte le' : 'Encore' ?></p>
                <p class="carte__grand"><?= $ouverte ? date('d/m/Y', strtotime($capsule['date_ouverture'])) : timeLeft($capsule['date_ouverture']) ?> </p>
                <p class="carte__moyen"><?= $ouverte ? '' : ' avant l’ouverture' ?></p>
                <p class="carte__texte"><?= $ouverte ? htmlspecialchars($capsule['auteur']).' a écrit ce message le '.date('d/m/Y', strtotime($capsule['date_creation'])).'.' : 'Le message de '.htmlspecialchars($capsule['auteur']).' sera lisible le '.date('d/m/Y', strtotime($capsule['date_ouverture'])).'.'?></p>
            </div>
    </div>
    <?php endif ?>
</section>

<?php
render('default', true, [
	'title' => 'Détails',
	'css' => 'pages/details',
	'content' => ob_get_clean(),
]);
?>
