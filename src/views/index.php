<?php ob_start() ?>


<?php
render('default', true, [
	'title' => 'Accueil',
	'css' => 'pages/index',
	'content' => ob_get_clean(),
]);
?>
