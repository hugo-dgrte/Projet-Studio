<?php

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$student = new Models\Student();

	try {
		$student->setId($_POST['id'] ?? '');
		$current = $student->getById();

		if ($current && $student->delete()) {
			$student->setOldPhoto($current['photo']);
			$student->deletePhoto();
		}
	} catch (\Exception $e) {
	}
}

redirectTo('/admin/list');