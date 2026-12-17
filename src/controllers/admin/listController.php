<?php

requireAdmin();

$students = new Models\Student();

render('admin/list', false, [
	'students' => $students->getAll(),
]);
