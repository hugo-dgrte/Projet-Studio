<?php ob_start() ?>

<section class="creation">
    <div class="creation__intro">
        <h1 class="creation__titre">Sceller une capsule</h1>
        <p class="creation__texte">Écris ton message, choisis une date : il restera fermé jusque-là. Le destinataire verra seulement l’extérieur de la capsule et le temps restant.</p>
        <?= isset($error['global']) ? '<p class="erreur erreur--globale" role="alert">'.$error['global'].'</p>' : '' ?>
    </div>

    <form class="formulaire" action="" method="post">
        <div class="champ">
            <label for="title" class="champ__label">Titre</label>
            <input type="text" id="title" name="title" class="champ__input" placeholder="Ex : Mon premier jour de cours" value="<?= htmlspecialchars($_POST['title'] ?? '') ?>">
            <?= isset($error['title']) ? '<p class="erreur" role="alert">'.$error['title'].'</p>' : '' ?>
        </div>

        <div class="champ">
            <label for="message" class="champ__label">Message</label>
            <textarea id="message" name="message" rows="5" class="champ__input champ__input--zone" placeholder="Écris ton message ici…"><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea>
            <?= isset($error['message']) ? '<p class="erreur" role="alert">'.$error['message'].'</p>' : '' ?>
        </div>

        <div class="formulaire__ligne">
            <div class="champ">
                <label for="author" class="champ__label">Ton prénom ou pseudo</label>
                <input type="text" id="author" name="author" class="champ__input" placeholder="Ex : Lina" value="<?= htmlspecialchars($_POST['author'] ?? '') ?>">
                <?= isset($error['author']) ? '<p class="erreur" role="alert">'.$error['author'].'</p>' : '' ?>
            </div>

            <div class="champ">
                <label for="recipient" class="champ__label">Destinataire</label>
                <input type="text" id="recipient" name="recipient" class="champ__input" placeholder="Ex : Camille" value="<?= htmlspecialchars($_POST['recipient'] ?? '') ?>">
                <?= isset($error['recipient']) ? '<p class="erreur" role="alert">'.$error['recipient'].'</p>' : '' ?>
            </div>
        </div>

        <fieldset class="themes">
            <legend class="champ__label themes__legende">Thème</legend>
            <div class="themes__grille">
                <label class="theme theme--souvenir">
                    <input type="radio" name="id_theme" value="1" <?= ($_POST['id_theme'] ?? '') == 1 ? 'checked' : '' ?>>
                    Souvenir
                </label>
                <label class="theme theme--objectif">
                    <input type="radio" name="id_theme" value="2" <?= ($_POST['id_theme'] ?? '') == 2 ? 'checked' : '' ?>>
                    Objectif
                </label>
                <label class="theme theme--humour">
                    <input type="radio" name="id_theme" value="3" <?= ($_POST['id_theme'] ?? '') == 3 ? 'checked' : '' ?>>
                    Humour
                </label>
                <label class="theme theme--defi">
                    <input type="radio" name="id_theme" value="4" <?= ($_POST['id_theme'] ?? '') == 4 ? 'checked' : '' ?>>
                    Défi
                </label>
            </div>
            <?= isset($error['id_theme']) ? '<p class="erreur" role="alert">'.$error['id_theme'].'</p>' : '' ?>
        </fieldset>

        <div class="formulaire__ligne formulaire__ligne--bas">
            <div class="champ">
                <label for="date" class="champ__label">Date d’ouverture</label>
                <input type="date" id="date" name="date" class="champ__input" aria-describedby="date-aide" value="<?= htmlspecialchars($_POST['date'] ?? '') ?>">
                <?= isset($error['date']) ? '<p class="erreur" role="alert">'.$error['date'].'</p>' : '' ?>
            </div>
            <p id="date-aide" class="champ__aide">Au plus tôt demain. La capsule s’ouvrira ce jour-là.</p>
        </div>

        <button type="submit" class="bouton bouton--primaire">Sceller la capsule</button>
    </form>
</section>

<?php
render('default', true, [
	'title' => 'Sceller une capsule',
	'css' => 'pages/create',
	'content' => ob_get_clean(),
]);
?>
