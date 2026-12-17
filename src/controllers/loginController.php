<?php

$admin = new Models\Admin();

$error = [];

if (!empty($_POST)) {

	try {
		$admin->setEmail($_POST['email'] ?? '');
	} catch (\Exception $e) {
		$error['email'] = $e->getMessage();
	}
	try {
		$admin->setPassword($_POST['password'] ?? '');
	} catch (\Exception $e) {
		$error['password'] = $e->getMessage();
	}

	if (empty($error)) {
		$account = $admin->getByEmail();

		if ($account && password_verify($admin->getPassword(), $account['password'])) {
			session_regenerate_id(true);
			$_SESSION['id_admin'] = $account['id_admin'];
			redirectTo('/admin/list');
		} else {
			$error['global'] = 'Identifiants incorrects';
		}
	}
}

render('login', false, [
	'error' => $error,
]);