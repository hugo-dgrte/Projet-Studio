<?php

namespace Models;

use Exception;
use PDO;

class Student extends Database
{
	private $id;
	private $last_name;
	private $first_name;
	private $email;
	private $phone;
	private $photo;
	private $photoTmp;
	private $oldPhoto;
	private $job_title;
	private $tagline;
	private $level;
	private $contract_type;
	private $portfolio_url;
	private $id_specialty;

	public function getId()
	{
		return $this->id;
	}

	public function setId($value)
	{
		$value = trim($value ?? '');

		if (!preg_match('/^[0-9]+$/', $value)) throw new Exception('Élève inconnu');

		$this->id = $value;
	}


	public function getLast_name()
	{
		return $this->last_name;
	}

	public function setLast_name($value)
	{
		$value = trim($value ?? '');

		if ($value === '') throw new Exception('Nom requis');
		if (mb_strlen($value) > 50) throw new Exception('Le nom ne doit pas dépasser 50 caractères');

		$this->last_name = $value;
	}


	public function getFirst_name()
	{
		return $this->first_name;
	}

	public function setFirst_name($value)
	{
		$value = trim($value ?? '');

		if ($value === '') throw new Exception('Prénom requis');
		if (mb_strlen($value) > 50) throw new Exception('Le prénom ne doit pas dépasser 50 caractères');

		$this->first_name = $value;
	}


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

		if ($this->emailExists()) throw new Exception('Cet email est déjà utilisé par un autre élève');
	}


	public function getPhone()
	{
		return $this->phone;
	}

	public function setPhone($value)
	{
		$value = trim($value ?? '');

		if ($value !== '' && !preg_match('/^[0-9 +.]{10,20}$/', $value)) throw new Exception('Téléphone invalide');

		$this->phone = $value === '' ? null : $value;
	}


	public function getPhoto()
	{
		return $this->photo;
	}

	public function setPhoto($file)
	{
		if (empty($file['name'])) return;

		$extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

		if (!in_array($extension, ['jpg', 'jpeg', 'png', 'webp'])) throw new Exception('La photo doit être en JPG, PNG ou WEBP');
		if ($file['error'] !== UPLOAD_ERR_OK) throw new Exception('La photo ne doit pas dépasser 2 Mo');

		$this->photo = uniqid() . '.' . $extension;
		$this->photoTmp = $file['tmp_name'];
	}


	public function getOldPhoto()
	{
		return $this->oldPhoto;
	}

	public function setOldPhoto($value)
	{
		$this->oldPhoto = $value;
	}


	public function getJob_title()
	{
		return $this->job_title;
	}

	public function setJob_title($value)
	{
		$value = trim($value ?? '');

		if ($value === '') throw new Exception('Titre requis');
		if (mb_strlen($value) > 100) throw new Exception('Le titre ne doit pas dépasser 100 caractères');

		$this->job_title = $value;
	}


	public function getTagline()
	{
		return $this->tagline;
	}

	public function setTagline($value)
	{
		$value = trim($value ?? '');

		if ($value === '') throw new Exception('Accroche requise');
		if (mb_strlen($value) > 255) throw new Exception('L\'accroche ne doit pas dépasser 255 caractères');

		$this->tagline = $value;
	}


	public function getLevel()
	{
		return $this->level;
	}

	public function setLevel($value)
	{
		if (!in_array($value, ['B1', 'B2'], true)) throw new Exception('Niveau requis');

		$this->level = $value;
	}


	public function getContract_type()
	{
		return $this->contract_type;
	}

	public function setContract_type($value)
	{
		if (!in_array($value, ['internship', 'apprenticeship', 'both'], true)) throw new Exception('Contrat requis');

		$this->contract_type = $value;
	}


	public function getPortfolio_url()
	{
		return $this->portfolio_url;
	}

	public function setPortfolio_url($value)
	{
		$value = trim($value ?? '');

		if (mb_strlen($value) > 255) throw new Exception('Le lien ne doit pas dépasser 255 caractères');
		if ($value !== '' && (!filter_var($value, FILTER_VALIDATE_URL) || !preg_match('#^https?://#i', $value))) throw new Exception('Le lien doit commencer par http:// ou https://');

		$this->portfolio_url = $value === '' ? null : $value;
	}


	public function getId_specialty()
	{
		return $this->id_specialty;
	}

	public function setId_specialty($value)
	{
		$value = trim($value ?? '');

		if (!preg_match('/^[0-9]+$/', $value)) throw new Exception('Spécialité requise');

		$this->id_specialty = $value;
	}


	public function getAll()
	{
		$queryExecute = $this->db->prepare("SELECT student.*, specialty.name AS specialty FROM student JOIN specialty ON student.id_specialty = specialty.id_specialty ORDER BY last_name, first_name");
		$queryExecute->execute();
		return $queryExecute->fetchAll(PDO::FETCH_ASSOC);
	}

	function getByFilter() {
		$filters = "";

		if ($this->getId_specialty() != "") {
			$filters .= " AND student.id_specialty = :id_specialty";
		}

		if ($this->getLevel() != "") {
			$filters .= " AND student.level = :level";
		}

		if ($this->getContract_type() != "") {
			$filters .= " AND (student.contract_type = :contract_type OR student.contract_type = 'both')";
		}

		$queryExecute = $this->db->prepare("SELECT student.*, specialty.name AS specialty FROM student JOIN specialty ON student.id_specialty = specialty.id_specialty WHERE 1=1$filters ORDER BY last_name, first_name");

		if ($this->getId_specialty() != "") {
			$queryExecute->bindValue(':id_specialty', $this->getId_specialty(), PDO::PARAM_INT);
		}

		if ($this->getLevel() != "") {
			$queryExecute->bindValue(':level', $this->getLevel(), PDO::PARAM_STR);
		}

		if ($this->getContract_type() != "") {
			$queryExecute->bindValue(':contract_type', $this->getContract_type(), PDO::PARAM_STR);
		}

		$queryExecute->execute();
		return $queryExecute->fetchAll(PDO::FETCH_ASSOC);
	}

	public function getById()
	{
		$queryExecute = $this->db->prepare("SELECT student.*, specialty.name AS specialty FROM student JOIN specialty ON student.id_specialty = specialty.id_specialty WHERE id_student = :id");
		$queryExecute->bindValue(':id', $this->id, PDO::PARAM_INT);
		$queryExecute->execute();
		return $queryExecute->fetch(PDO::FETCH_ASSOC);
	}

	public function emailExists()
	{
		$queryExecute = $this->db->prepare("SELECT COUNT(*) FROM student WHERE email = :email AND id_student != :id");
		$queryExecute->bindValue(':email', $this->email, PDO::PARAM_STR);
		$queryExecute->bindValue(':id', $this->id ?? 0, PDO::PARAM_INT);
		$queryExecute->execute();
		return $queryExecute->fetchColumn() > 0;
	}

	public function register()
	{
		$queryExecute = $this->db->prepare("INSERT INTO student (last_name, first_name, email, phone, photo, job_title, tagline, level, contract_type, portfolio_url, id_specialty)
			VALUES (:last_name, :first_name, :email, :phone, :photo, :job_title, :tagline, :level, :contract_type, :portfolio_url, :id_specialty)");
		$this->bindFields($queryExecute);

		if (!$queryExecute->execute()) return false;

		$this->id = $this->db->lastInsertId();

		return true;
	}

	public function update()
	{
		$queryExecute = $this->db->prepare("UPDATE student SET last_name = :last_name, first_name = :first_name, email = :email, phone = :phone,
			photo = COALESCE(:photo, photo), job_title = :job_title, tagline = :tagline, level = :level, contract_type = :contract_type, portfolio_url = :portfolio_url, id_specialty = :id_specialty
			WHERE id_student = :id");
		$this->bindFields($queryExecute);
		$queryExecute->bindValue(':id', $this->id, PDO::PARAM_INT);

		return $queryExecute->execute();
	}

	private function bindFields($queryExecute)
	{
		$queryExecute->bindValue(':last_name', $this->last_name, PDO::PARAM_STR);
		$queryExecute->bindValue(':first_name', $this->first_name, PDO::PARAM_STR);
		$queryExecute->bindValue(':email', $this->email, PDO::PARAM_STR);
		$queryExecute->bindValue(':phone', $this->phone, PDO::PARAM_STR);
		$queryExecute->bindValue(':photo', $this->photo, PDO::PARAM_STR);
		$queryExecute->bindValue(':job_title', $this->job_title, PDO::PARAM_STR);
		$queryExecute->bindValue(':tagline', $this->tagline, PDO::PARAM_STR);
		$queryExecute->bindValue(':level', $this->level, PDO::PARAM_STR);
		$queryExecute->bindValue(':contract_type', $this->contract_type, PDO::PARAM_STR);
		$queryExecute->bindValue(':portfolio_url', $this->portfolio_url, PDO::PARAM_STR);
		$queryExecute->bindValue(':id_specialty', $this->id_specialty, PDO::PARAM_INT);
	}

	public function uploadPhoto()
	{
		if (empty($this->photo)) return true;

		return move_uploaded_file($this->photoTmp, 'assets/uploads/' . $this->photo);
	}

	public function deletePhoto()
	{
		if (!empty($this->oldPhoto) && file_exists('assets/uploads/' . $this->oldPhoto)) unlink('assets/uploads/' . $this->oldPhoto);
	}

	public function delete()
	{
		$queryExecute = $this->db->prepare("DELETE FROM student WHERE id_student = :id");
		$queryExecute->bindValue(':id', $this->id, PDO::PARAM_INT);

		return $queryExecute->execute();
	}
}