<?php

$capsules = new Models\Capsule();

if (!empty($_GET)) {
	try {
		$capsules->setStatus($_GET['status'] ?? 'toutes');
	} catch (\Exception $e) {
	}
	try {
		$capsules->setRecipient($_GET['recipient'] ?? '');
	} catch (\Exception $e) {
	}
}

render('wall', false, [
	'capsules' => $capsules->getByFilter(),
	'recipients' => $capsules->getRecipients(),
	'status' => $capsules->getStatus(),
	'recipient' => $capsules->getRecipient() ?? '',
]);