<?php

$students = new Models\Student();
$specialties = new Models\Specialty();

if (!empty($_GET)) {
	try {
		$students->setId_specialty($_GET['specialite'] ?? '');
	} catch (\Exception $e) {
	}
	try {
		$students->setLevel($_GET['niveau'] ?? '');
	} catch (\Exception $e) {
	}
	try {
		$students->setContract_type($_GET['contrat'] ?? '');
	} catch (\Exception $e) {
	}
}

$list = $students->getByFilter();
shuffle($list);

$skills = new Models\Skill();
$softwares = new Models\Software();
$experiences = new Models\Experience();
$educations = new Models\Education();

foreach ($list as $i => $student) {
	$skills->setId_student($student['id_student']);
	$softwares->setId_student($student['id_student']);
	$experiences->setId_student($student['id_student']);
	$educations->setId_student($student['id_student']);

	$list[$i]['skills'] = $skills->getNamesByStudent();
	$list[$i]['softwares'] = $softwares->getNamesByStudent();
	$list[$i]['experiences'] = $experiences->getByStudent();
	$list[$i]['educations'] = $educations->getByStudent();
}

$loader = empty($_SESSION['loader']);
$_SESSION['loader'] = true;

$transition = !empty($_COOKIE['transition']);
setcookie('transition', '', time() - 3600, '/');

render('index', false, [
	'loader' => $loader,
	'transition' => $transition,
	'students' => $list,
	'specialties' => $specialties->getAll(),
	'specialty' => $students->getId_specialty() ?? '',
	'level' => $students->getLevel() ?? '',
	'contract' => $students->getContract_type() ?? '',
]);