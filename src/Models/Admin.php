<?php

namespace Models;

use Exception;
use PDO;

class Admin extends Database
{
	private $email;
	private $password;

	public function getEmail()
	{
		return $this->email;
	}

	public function setEmail($value)
	{
		$value = trim($value ?? '');

		if ($value === '') throw new Exception('Email requis');
		if (mb_strlen($value) > 150) throw new Exception('L\'email ne doit pas dépasser 150 caractères');
		if (!filter_var($value, FILTER_VALIDATE_EMAIL)) throw new Exception('Email invalide');

		$this->email = $value;
	}

	public function getPassword()
	{
		return $this->password;
	}

	public function setPassword($value)
	{
		$value = $value ?? '';

		if ($value === '') throw new Exception('Mot de passe requis');

		$this->password = $value;
	}

	public function getByEmail()
	{
		$queryExecute = $this->db->prepare("SELECT * FROM admin WHERE email = :email");
		$queryExecute->bindValue(':email', $this->email, PDO::PARAM_STR);
		$queryExecute->execute(); 
		return $queryExecute->fetch(PDO::FETCH_ASSOC);
	}
}