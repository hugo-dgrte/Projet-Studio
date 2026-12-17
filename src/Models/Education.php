<?php

namespace Models;

use Exception;
use PDO;

class Education extends Database
{
	private $degree_name;
	private $school;
	private $city;
	private $start_date;
	private $end_date;
	private $id_student;

	public function getDegree_name()
	{
		return $this->degree_name;
	}

	public function setDegree_name($value)
	{
		$value = trim($value ?? '');

		if ($value === '') throw new Exception('Diplôme requis');
		if (mb_strlen($value) > 100) throw new Exception('Le diplôme ne doit pas dépasser 100 caractères');

		$this->degree_name = $value;
	}


	public function getSchool()
	{
		return $this->school;
	}

	public function setSchool($value)
	{
		$value = trim($value ?? '');

		if ($value === '') throw new Exception('École requise');
		if (mb_strlen($value) > 100) throw new Exception('L\'école ne doit pas dépasser 100 caractères');

		$this->school = $value;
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
		$queryExecute = $this->db->prepare("SELECT * FROM education WHERE id_student = :id_student ORDER BY start_date DESC");
		$queryExecute->bindValue(':id_student', $this->id_student, PDO::PARAM_INT);
		$queryExecute->execute();
		return $queryExecute->fetchAll(PDO::FETCH_ASSOC);
	}

	public function register()
	{
		$queryExecute = $this->db->prepare("INSERT INTO education (degree_name, school, city, start_date, end_date, id_student)
			VALUES (:degree_name, :school, :city, :start_date, :end_date, :id_student)");
		$queryExecute->bindValue(':degree_name', $this->degree_name, PDO::PARAM_STR);
		$queryExecute->bindValue(':school', $this->school, PDO::PARAM_STR);
		$queryExecute->bindValue(':city', $this->city, PDO::PARAM_STR);
		$queryExecute->bindValue(':start_date', $this->start_date, PDO::PARAM_STR);
		$queryExecute->bindValue(':end_date', $this->end_date, PDO::PARAM_STR);
		$queryExecute->bindValue(':id_student', $this->id_student, PDO::PARAM_INT);

		return $queryExecute->execute();
	}

	public function deleteByStudent()
	{
		$queryExecute = $this->db->prepare("DELETE FROM education WHERE id_student = :id_student");
		$queryExecute->bindValue(':id_student', $this->id_student, PDO::PARAM_INT);

		return $queryExecute->execute();
	}
}
