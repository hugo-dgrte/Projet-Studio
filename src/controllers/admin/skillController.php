<?php

requireAdmin();

$skill = new Models\Skill();
$software = new Models\Software();

$error = [];

if (isset($_POST['skill'])) {

	try {
		$skill->setName($_POST['skill']);
	} catch (\Exception $e) {
		$error['skill'] = $e->getMessage();
	}

	if (empty($error)) {
		$skill->register();
		redirectTo('/admin/skill');
	}
}

if (isset($_POST['software'])) {

	try {
		$software->setName($_POST['software']);
	} catch (\Exception $e) {
		$error['software'] = $e->getMessage();
	}

	if (empty($error)) {
		$software->register();
		redirectTo('/admin/skill');
	}
}

if (isset($_POST['id_skill'])) {

	try {
		$skill->setId($_POST['id_skill']);
	} catch (\Exception $e) {
		$error['skill'] = $e->getMessage();
	}

	if (empty($error)) {
		$skill->delete();
		redirectTo('/admin/skill');
	}
}

if (isset($_POST['id_software'])) {

	try {
		$software->setId($_POST['id_software']);
	} catch (\Exception $e) {
		$error['software'] = $e->getMessage();
	}

	if (empty($error)) {
		$software->delete();
		redirectTo('/admin/skill');
	}
}

render('admin/skill', false, [
	'error' => $error,
	'skills' => $skill->getAll(),
	'softwares' => $software->getAll(),
]);
