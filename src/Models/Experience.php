<?php

namespace Models;

use Exception;
use PDO;

class Experience extends Database
{
	private $poste;
	private $status;
	private $company;
	private $city;
	private $start_date;
	private $end_date;
	private $description;
	private $id_student;

	public function getPoste()
	{
		return $this->poste;
	}

	public function setPoste($value)
	{
		$value = trim($value ?? '');

		if ($value === '') throw new Exception('Intitulé du poste requis');
		if (mb_strlen($value) > 100) throw new Exception('L\'intitulé ne doit pas dépasser 100 caractères');

		$this->poste = $value;
	}


	public function getStatus()
	{
		return $this->status;
	}

	public function setStatus($value)
	{
		$value = trim($value ?? '');

		if ($value === '') throw new Exception('Statut requis');
		if (mb_strlen($value) > 50) throw new Exception('Le statut ne doit pas dépasser 50 caractères');

		$this->status = $value;
	}


	public function getCompany()
	{
		return $this->company;
	}

	public function setCompany($value)
	{
		$value = trim($value ?? '');

		if ($value === '') throw new Exception('Entreprise requise');
		if (mb_strlen($value) > 100) throw new Exception('L\'entreprise ne doit pas dépasser 100 caractères');

		$this->company = $value;
	}


	public function getCity()
	{
		return $this->city;
	}

	public function setCity($value)
	{
		$value = trim($value ?? '');

		if (mb_strlen($value) > 100) throw new Exception('La ville ne doit pas dépasser 100 caractères');

		$this->city = $value === '' ? null : $value;
	}


	public function getStart_date()
	{
		return $this->start_date;
	}

	public function setStart_date($value)
	{
		$value = trim($value ?? '');

		if ($value === '') throw new Exception('Date de début requise');

		$date = \DateTime::createFromFormat('Y-m-d', $value);
		if (!$date || $date->format('Y-m-d') !== $value) throw new Exception('Date de début invalide');

		$this->start_date = $value;
	}


	public function getEnd_date()
	{
		return $this->end_date;
	}

	public function setEnd_date($value)
	{
		$value = trim($value ?? '');

		if ($value !== '') {
			$date = \DateTime::createFromFormat('Y-m-d', $value);
			if (!$date || $date->format('Y-m-d') !== $value) throw new Exception('Date de fin invalide');
			if ($this->start_date && $value < $this->start_date) throw new Exception('La fin doit être après le début');
		}

		$this->end_date = $value === '' ? null : $value;
	}


	public function getDescription()
	{
		return $this->description;
	}

	public function setDescription($value)
	{
		$value = trim($value ?? '');

		if (mb_strlen($value) > 500) throw new Exception('La description ne doit pas dépasser 500 caractères');

		$this->description = $value === '' ? null : $value;
	}


	public function getId_student()
	{
		return $this->id_student;
	}

	public function setId_student($value)
	{
		$this->id_student = $value;
	}


	public function getByStudent()
	{
		$queryExecute = $this->db->prepare("SELECT * FROM experience WHERE id_student = :id_student ORDER BY start_date DESC");
		$queryExecute->bindValue(':id_student', $this->id_student, PDO::PARAM_INT);
		$queryExecute->execute();
		return $queryExecute->fetchAll(PDO::FETCH_ASSOC);
	}

	public function register()
	{
		$queryExecute = $this->db->prepare("INSERT INTO experience (poste, status, company, city, start_date, end_date, description, id_student)
			VALUES (:poste, :status, :company, :city, :start_date, :end_date, :description, :id_student)");
		$queryExecute->bindValue(':poste', $this->poste, PDO::PARAM_STR);
		$queryExecute->bindValue(':status', $this->status, PDO::PARAM_STR);
		$queryExecute->bindValue(':company', $this->company, PDO::PARAM_STR);
		$queryExecute->bindValue(':city', $this->city, PDO::PARAM_STR);
		$queryExecute->bindValue(':start_date', $this->start_date, PDO::PARAM_STR);
		$queryExecute->bindValue(':end_date', $this->end_date, PDO::PARAM_STR);
		$queryExecute->bindValue(':description', $this->description, PDO::PARAM_STR);
		$queryExecute->bindValue(':id_student', $this->id_student, PDO::PARAM_INT);

		return $queryExecute->execute();
	}

	public function deleteByStudent()
	{
		$queryExecute = $this->db->prepare("DELETE FROM experience WHERE id_student = :id_student");
		$queryExecute->bindValue(':id_student', $this->id_student, PDO::PARAM_INT);

		return $queryExecute->execute();
	}
}
