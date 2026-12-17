<?php

namespace Models;

use Exception;
use PDO;

class Skill extends Database
{
	private $id;
	private $name;
	private $id_student;

	public function getId()
	{
		return $this->id;
	}

	public function setId($value)
	{
		$value = trim($value ?? '');

		if (!preg_match('/^[0-9]+$/', $value)) throw new Exception('Compétence inconnue');

		$this->id = $value;
	}


	public function getName()
	{
		return $this->name;
	}

	public function setName($value)
	{
		$value = trim($value ?? '');

		if ($value === '') throw new Exception('Nom requis');
		if (mb_strlen($value) > 100) throw new Exception('Le nom ne doit pas dépasser 100 caractères');

		$this->name = $value;

		if ($this->nameExists()) throw new Exception('Cette compétence existe déjà');
	}


	public function getId_student()
	{
		return $this->id_student;
	}

	public function setId_student($value)
	{
		$this->id_student = $value;
	}


	public function getAll()
	{
		$queryExecute = $this->db->prepare("SELECT * FROM skill ORDER BY name");
		$queryExecute->execute();
		return $queryExecute->fetchAll(PDO::FETCH_ASSOC);
	}

	public function getByStudent()
	{
		$queryExecute = $this->db->prepare("SELECT id_skill FROM student_skill WHERE id_student = :id_student");
		$queryExecute->bindValue(':id_student', $this->id_student, PDO::PARAM_INT);
		$queryExecute->execute();
		return $queryExecute->fetchAll(PDO::FETCH_COLUMN);
	}

	public function addToStudent()
	{
		$queryExecute = $this->db->prepare("INSERT INTO student_skill (id_student, id_skill) VALUES (:id_student, :id)");
		$queryExecute->bindValue(':id_student', $this->id_student, PDO::PARAM_INT);
		$queryExecute->bindValue(':id', $this->id, PDO::PARAM_INT);

		return $queryExecute->execute();
	}

	public function deleteByStudent()
	{
		$queryExecute = $this->db->prepare("DELETE FROM student_skill WHERE id_student = :id_student");
		$queryExecute->bindValue(':id_student', $this->id_student, PDO::PARAM_INT);

		return $queryExecute->execute();
	}

	public function nameExists()
	{
		$queryExecute = $this->db->prepare("SELECT COUNT(*) FROM skill WHERE name = :name");
		$queryExecute->bindValue(':name', $this->name, PDO::PARAM_STR);
		$queryExecute->execute();
		return $queryExecute->fetchColumn() > 0;
	}

	public function register()
	{
		$queryExecute = $this->db->prepare("INSERT INTO skill (name) VALUES (:name)");
		$queryExecute->bindValue(':name', $this->name, PDO::PARAM_STR);

		return $queryExecute->execute();
	}

	public function delete()
	{
		$queryExecute = $this->db->prepare("DELETE FROM skill WHERE id_skill = :id");
		$queryExecute->bindValue(':id', $this->id, PDO::PARAM_INT);

		return $queryExecute->execute();
	}

	public function getNamesByStudent()
	{
		$queryExecute = $this->db->prepare("SELECT skill.name FROM skill JOIN student_skill ON skill.id_skill = student_skill.id_skill WHERE student_skill.id_student = :id_student ORDER BY skill.name");
		$queryExecute->bindValue(':id_student', $this->id_student, PDO::PARAM_INT);
		$queryExecute->execute();
		return $queryExecute->fetchAll(PDO::FETCH_COLUMN);
	}
}
