<!DOCTYPE html>
<html lang="fr">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="stylesheet" href="/assets/css/style.css">
	<?php foreach ($css ?? [] as $fichier): ?>
		<link rel="stylesheet" href="/assets/css/<?= $fichier ?>.css">
	<?php endforeach ?>
	<title><?= isset($title) ? $title : '' ?></title>
	<script type="importmap">
    {
    "imports": {
    "three": "https://cdn.jsdelivr.net/npm/three@0.170.0/build/three.module.js",
    "three/addons/": "https://cdn.jsdelivr.net/npm/three@0.170.0/examples/jsm/"
    }
	}
    </script>
</head>

<body>
	<?php render('partials/header', true) ?>
	<main>
		<?= $content ?>
	</main>
	<?php render('partials/footer', true) ?>
	<script type="module" src="/assets/js/script.js"></script>
</body>

</html>
