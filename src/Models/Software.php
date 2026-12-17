<?php

namespace Models;

use Exception;
use PDO;

class Software extends Database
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

		if (!preg_match('/^[0-9]+$/', $value)) throw new Exception('Logiciel inconnu');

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

		if ($this->nameExists()) throw new Exception('Ce logiciel existe déjà');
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
		$queryExecute = $this->db->prepare("SELECT * FROM software ORDER BY name");
		$queryExecute->execute();
		return $queryExecute->fetchAll(PDO::FETCH_ASSOC);
	}

	public function getByStudent()
	{
		$queryExecute = $this->db->prepare("SELECT id_software FROM student_software WHERE id_student = :id_student");
		$queryExecute->bindValue(':id_student', $this->id_student, PDO::PARAM_INT);
		$queryExecute->execute();
		return $queryExecute->fetchAll(PDO::FETCH_COLUMN);
	}

	public function addToStudent()
	{
		$queryExecute = $this->db->prepare("INSERT INTO student_software (id_student, id_software) VALUES (:id_student, :id)");
		$queryExecute->bindValue(':id_student', $this->id_student, PDO::PARAM_INT);
		$queryExecute->bindValue(':id', $this->id, PDO::PARAM_INT);

		return $queryExecute->execute();
	}

	public function deleteByStudent()
	{
		$queryExecute = $this->db->prepare("DELETE FROM student_software WHERE id_student = :id_student");
		$queryExecute->bindValue(':id_student', $this->id_student, PDO::PARAM_INT);

		return $queryExecute->execute();
	}

	public function nameExists()
	{
		$queryExecute = $this->db->prepare("SELECT COUNT(*) FROM software WHERE name = :name");
		$queryExecute->bindValue(':name', $this->name, PDO::PARAM_STR);
		$queryExecute->execute();
		return $queryExecute->fetchColumn() > 0;
	}

	public function register()
	{
		$queryExecute = $this->db->prepare("INSERT INTO software (name) VALUES (:name)");
		$queryExecute->bindValue(':name', $this->name, PDO::PARAM_STR);

		return $queryExecute->execute();
	}

	public function delete()
	{
		$queryExecute = $this->db->prepare("DELETE FROM software WHERE id_software = :id");
		$queryExecute->bindValue(':id', $this->id, PDO::PARAM_INT);

		return $queryExecute->execute();
	}

	public function getNamesByStudent()
	{
		$queryExecute = $this->db->prepare("SELECT software.name FROM software JOIN student_software ON software.id_software = student_software.id_software WHERE student_software.id_student = :id_student ORDER BY software.name");
		$queryExecute->bindValue(':id_student', $this->id_student, PDO::PARAM_INT);
		$queryExecute->execute();
		return $queryExecute->fetchAll(PDO::FETCH_COLUMN);
	}
}
