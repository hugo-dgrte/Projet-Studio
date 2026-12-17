<?php

requireAdmin();

$student = new Models\Student();
$specialty = new Models\Specialty();
$skill = new Models\Skill();
$software = new Models\Software();
$experience = new Models\Experience();
$education = new Models\Education();

$error = [];
$current = false;
$values = [];
$studentSkills = [];
$studentSoftwares = [];
$studentExperiences = [];
$studentEducations = [];
$newExperiences = [];
$newEducations = [];

if (isset($_GET['id'])) {

	try {
		$student->setId($_GET['id']);
	} catch (\Exception $e) {
		redirectTo('/admin/list');
	}

	$current = $student->getById();

	if (!$current) {
		redirectTo('/admin/list');
	}

	$values = $current;

	$skill->setId_student($student->getId());
	$studentSkills = $skill->getByStudent();

	$software->setId_student($student->getId());
	$studentSoftwares = $software->getByStudent();

	$experience->setId_student($student->getId());
	$studentExperiences = $experience->getByStudent();

	$education->setId_student($student->getId());
	$studentEducations = $education->getByStudent();
}

if (!empty($_POST)) {

	$values = $_POST;
	$studentSkills = $_POST['skills'] ?? [];
	$studentSoftwares = $_POST['softwares'] ?? [];
	$studentExperiences = $_POST['experiences'] ?? [];
	$studentEducations = $_POST['educations'] ?? [];

	try {
		$student->setLast_name($_POST['last_name'] ?? '');
	} catch (\Exception $e) {
		$error['last_name'] = $e->getMessage();
	}
	try {
		$student->setFirst_name($_POST['first_name'] ?? '');
	} catch (\Exception $e) {
		$error['first_name'] = $e->getMessage();
	}
	try {
		$student->setEmail($_POST['email'] ?? '');
	} catch (\Exception $e) {
		$error['email'] = $e->getMessage();
	}
	try {
		$student->setPhone($_POST['phone'] ?? '');
	} catch (\Exception $e) {
		$error['phone'] = $e->getMessage();
	}
	try {
		$student->setPhoto($_FILES['photo'] ?? null);
	} catch (\Exception $e) {
		$error['photo'] = $e->getMessage();
	}
	try {
		$student->setJob_title($_POST['job_title'] ?? '');
	} catch (\Exception $e) {
		$error['job_title'] = $e->getMessage();
	}
	try {
		$student->setTagline($_POST['tagline'] ?? '');
	} catch (\Exception $e) {
		$error['tagline'] = $e->getMessage();
	}
	try {
		$student->setLevel($_POST['level'] ?? '');
	} catch (\Exception $e) {
		$error['level'] = $e->getMessage();
	}
	try {
		$student->setContract_type($_POST['contract_type'] ?? '');
	} catch (\Exception $e) {
		$error['contract_type'] = $e->getMessage();
	}
	try {
		$student->setPortfolio_url($_POST['portfolio_url'] ?? '');
	} catch (\Exception $e) {
		$error['portfolio_url'] = $e->getMessage();
	}
	try {
		$student->setId_specialty($_POST['id_specialty'] ?? '');
	} catch (\Exception $e) {
		$error['id_specialty'] = $e->getMessage();
	}

	foreach ($studentExperiences as $i => $row) {
		$newExperience = new Models\Experience();

		try {
			$newExperience->setPoste($row['poste']);
			$newExperience->setStatus($row['status']);
			$newExperience->setCompany($row['company']);
			$newExperience->setCity($row['city']);
			$newExperience->setStart_date($row['start_date']);
			$newExperience->setEnd_date($row['end_date']);
			$newExperience->setDescription($row['description']);
		} catch (\Exception $e) {
			$error['experiences'][$i] = $e->getMessage();
		}

		$newExperiences[] = $newExperience;
	}

	foreach ($studentEducations as $i => $row) {
		$newEducation = new Models\Education();

		try {
			$newEducation->setDegree_name($row['degree_name']);
			$newEducation->setSchool($row['school']);
			$newEducation->setCity($row['city']);
			$newEducation->setStart_date($row['start_date']);
			$newEducation->setEnd_date($row['end_date']);
		} catch (\Exception $e) {
			$error['educations'][$i] = $e->getMessage();
		}

		$newEducations[] = $newEducation;
	}

	if (empty($error)) {

		if ($current) {
			$saved = $student->update();
		} else {
			$saved = $student->register();
		}

		if ($saved) {
			$student->uploadPhoto();

			if ($current && $student->getPhoto()) {
				$student->setOldPhoto($current['photo']);
				$student->deletePhoto();
			}

			$skill->setId_student($student->getId());
			$skill->deleteByStudent();
			foreach ($studentSkills as $id) {
				$skill->setId($id);
				$skill->addToStudent();
			}

			$software->setId_student($student->getId());
			$software->deleteByStudent();
			foreach ($studentSoftwares as $id) {
				$software->setId($id);
				$software->addToStudent();
			}

			$experience->setId_student($student->getId());
			$experience->deleteByStudent();
			foreach ($newExperiences as $newExperience) {
				$newExperience->setId_student($student->getId());
				$newExperience->register();
			}

			$education->setId_student($student->getId());
			$education->deleteByStudent();
			foreach ($newEducations as $newEducation) {
				$newEducation->setId_student($student->getId());
				$newEducation->register();
			}

			redirectTo('/admin/list');
		} else {
			$error['global'] = 'Echec de l\'enregistrement';
		}
	} else {
		$error['global'] = 'Certains champs sont à corriger';
	}
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$error['photo'] = 'La photo ne doit pas dépasser 2 Mo';
}

render('admin/form', false, [
	'error' => $error,
	'current' => $current,
	'values' => $values,
	'specialties' => $specialty->getAll(),
	'skills' => $skill->getAll(),
	'softwares' => $software->getAll(),
	'studentSkills' => $studentSkills,
	'studentSoftwares' => $studentSoftwares,
	'experiences' => $studentExperiences,
	'educations' => $studentEducations,
]);
