<?php ob_start() ?>

<?php render('partials/background', true) ?>

<section class="connexion">
    <h1 class="connexion__titre">Connexion <em>admin.</em></h1>
    <?= isset($error['global']) ? '<p class="erreur erreur--globale" role="alert">'.$error['global'].'</p>' : '' ?>

    <div class="retour">
        <a href="/" class="btn"><svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.25" d="m12 19l-7-7l7-7m7 7H5"/></svg>Retour au site</a>
    </div>
    
    <form class="formulaire" action="/login" method="post" novalidate>
        <div class="champ">
            <label for="email" class="champ__label">Email</label>
            <input type="email" id="email" name="email" class="champ__input" autocomplete="username" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
            <?= isset($error['email']) ? '<p class="erreur" role="alert">'.$error['email'].'</p>' : '' ?>
        </div>

        <div class="champ">
            <label for="password" class="champ__label">Mot de passe</label>
            <input type="password" id="password" name="password" class="champ__input" autocomplete="current-password">
            <?= isset($error['password']) ? '<p class="erreur" role="alert">'.$error['password'].'</p>' : '' ?>
        </div>

        <button type="submit" class="bouton bouton--primaire">Se connecter</button>
    </form>
</section>

<?php
render('default', true, [
	'title' => 'Connexion admin',
	'css' => ['background', 'pages/admin'],
	'content' => ob_get_clean(),
]);
?>