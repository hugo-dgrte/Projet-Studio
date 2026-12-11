<?php 

$capsule = new Models\Capsule();

$error = [];

if (!empty($_POST)) {

	try {
		$capsule->setTitle($_POST['title']);
	} catch (\Exception $e) {
		$error['title'] = $e->getMessage();
	}
	try {
		$capsule->setMessage($_POST['message']);
	} catch (\Exception $e) {
		$error['message'] = $e->getMessage();
	}
	try {
		$capsule->setAuthor($_POST['author']);
	} catch (\Exception $e) {
		$error['author'] = $e->getMessage();
	}
	try {
		$capsule->setDate($_POST['date']);
	} catch (\Exception $e) {
		$error['date'] = $e->getMessage();
	}
	try {
		$capsule->setRecipient($_POST['recipient']);
	} catch (\Exception $e) {
		$error['recipient'] = $e->getMessage();
	}
	try {
		$capsule->setId_theme($_POST['id_theme'] ?? '');
	} catch (\Exception $e) {
		$error['id_theme'] = $e->getMessage();
	}

	if (empty($error)) {
		if ($capsule->register()) {
			redirectTo('/wall');
		} else {
			$error['global'] = 'Echec de l\'enregistrement';
		}
	}
}

render('create', false, [
	'error' => $error,
]);
