<?php

$capsules = new Models\Capsule();

$capsule = false;
$ouverte = false;
$error = [];

if (isset($_GET['id'])) {
    try {
        $capsules->setId($_GET['id']);
    } catch (\Exception $e) {
        $error['id'] = $e->getMessage();
    }

    if (empty($error)) {
        $capsule = $capsules->getById();
    } 

	if (empty($capsule)) {
        $error['global'] = 'Erreur : Capsule inconnue';
    } else {
        $ouverte = $capsule['jours_restants'] <= 0;
	}

} else {
    $error['global'] = 'Erreur : Capsule inconnue';
}

render('details', false, [
    'capsule' => $capsule,
	'ouverte' => $ouverte,
	'error' => $error,
]);
