<?php
function redirectTo($path)
{
	header('Location: ' . $path);
	exit();
}

function render($path, $template = false, $data = [])
{
	extract($data);
	if ($template) {
		require "templates/$path.php";
	} else {
		require "views/$path.php";
	}
}

function requireAdmin() {
	if (empty($_SESSION['id_admin'])) {
		redirectTo('/');
	}
}

function contractLabel($type)
{
	$labels = [
		'internship' => 'Stage',
		'apprenticeship' => 'Alternance',
		'both' => 'Stage ou alternance',
	];

	return $labels[$type] ?? '';
}

function specialtyTemplate($id)
{
	$templates = [
		1 => 'template-dev.png',
		2 => 'template-design.png',
		3 => 'template-marketing.png',
	];

	return $templates[$id] ?? '';
}

function periodLabel($start, $end)
{
	$months = ['janv.', 'févr.', 'mars', 'avr.', 'mai', 'juin', 'juil.', 'août', 'sept.', 'oct.', 'nov.', 'déc.'];

	$from = new DateTime($start);
	$to = $end ? new DateTime($end) : new DateTime();

	$label = $months[$from->format('n') - 1] . ' ' . $from->format('Y') . ' – ';
	$label .= $end ? $months[$to->format('n') - 1] . ' ' . $to->format('Y') : 'aujourd\'hui';

	$gap = $from->diff($to);
	$total = max(1, $gap->y * 12 + $gap->m + ($gap->d >= 15 ? 1 : 0));
	$years = intdiv($total, 12);
	$rest = $total % 12;

	$duration = $years > 0 ? $years . ' an' . ($years > 1 ? 's' : '') : '';
	$duration .= $years > 0 && $rest > 0 ? ' ' : '';
	$duration .= $rest > 0 ? $rest . ' mois' : '';

	return $label . ' · ' . $duration;
}
