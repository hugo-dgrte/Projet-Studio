<?php
session_start();

require 'utils/utils.php';
require 'utils/splAutoload.php';

$path = $_SERVER['REDIRECT_URL'];


if ($path == '/') {
	require 'controllers/indexController.php';
} else {
	$path = trim($path, '/');

	$controlleur = 'controllers/' . $path . 'Controller.php';

	if (file_exists($controlleur)) {
		require $controlleur;
	} else {
		require 'views/404.php';
	}
}
