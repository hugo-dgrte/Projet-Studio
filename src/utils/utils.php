<?php
function redirectTo($path)
{
	header('Location: ' . $path);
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

function classeTheme($idTheme)
{
	$themes = [
		1 => 'souvenir', 
		2 => 'objectif', 
		3 => 'humour', 
		4 => 'defi'
	];

	return $themes[$idTheme] ?? '';
}

function timeLeft($date)
{
    $diff = date_diff(date_create('today'), date_create($date));

    if ($diff->y) return "$diff->y an" . ($diff->y > 1 ? 's' : '');
    if ($diff->m) return "$diff->m mois";
    return "$diff->d jour" . ($diff->d > 1 ? 's' : '');
}