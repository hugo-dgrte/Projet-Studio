<?php

namespace Models;

use Exception;
use PDO;

class Capsule extends Database
{
	private $id;
	private $title;
	private $message;
	private $author;
	private $date;
	private $recipient;
	private $id_theme;
	private $status = 'toutes';

	public function getId()
	{
		return $this->id;
	}

	public function setId($value)
	{
		$value = trim($value ?? '');

		if ($value === '') throw new Exception('Id inconnus');
		if (!preg_match('/^[0-9]+$/', $value)) throw new Exception('L\'id ne doit contenir que des chiffres');

		$this->id = $value;
	}


    public function getTitle()
	{
		return $this->title;
	}

	public function setTitle($value)
	{
		$value = trim($value ?? '');

		if ($value === '') throw new Exception('Titre requis');
		if (mb_strlen($value) > 100) throw new Exception('Le titre ne doit pas dépasser 100 caractères');

		$this->title = $value;
	}


    public function getMessage()
	{
		return $this->message;
	}

	public function setMessage($value)
	{
		$value = trim($value ?? '');

		if ($value === '') throw new Exception('Message requis');

		$this->message = $value;
	}


    public function getAuthor()
	{
		return $this->author;
	}

	public function setAuthor($value)
	{
		$value = trim($value ?? '');

		if ($value === '') throw new Exception('Auteur requis');
		if (mb_strlen($value) > 50) throw new Exception('Le prénom ou pseudo ne doit pas dépasser 50 caractères');

		$this->author = $value;
	}

    public function getDate()
	{
		return $this->date;
	}

	public function setDate($value)
	{
		$value = trim($value ?? '');

		if ($value === '') throw new Exception('Date requise');

		$date = \DateTime::createFromFormat('Y-m-d', $value);
		if (!$date || $date->format('Y-m-d') !== $value) throw new Exception('Date invalide');

		if ($value <= date('Y-m-d')) throw new Exception('La date d\'ouverture doit être au plus tôt demain');

		$this->date = $value;
	}

    public function getRecipient()
	{
		return $this->recipient;
	}

	public function setRecipient($value)
	{
		$value = trim($value ?? '');

		if ($value === '') throw new Exception('Destinataire requis');
		if (mb_strlen($value) > 50) throw new Exception('Le destinataire ne doit pas dépasser 50 caractères');

		$this->recipient = $value;
	}

	public function getId_theme()
	{
		return $this->id_theme;
	}

	public function setId_theme($value)
	{
		$value = trim($value ?? '');

		if ($value === '') throw new Exception('Thème requis');
		if (!preg_match('/^[1-4]$/', $value)) throw new Exception('L\'id du thème doit contenir un chiffre entre 1 et 4');

		$this->id_theme = $value;
	}

	public function getStatus()
	{
		return $this->status;
	}

	public function setStatus($value)
	{
		$value = trim($value ?? '');

		if (!in_array($value, ['toutes', 'ouvertes', 'scellees'])) throw new Exception('Statut inconnu');

		$this->status = $value;
	}

	function getAll() {
        $queryExecute = $this->db->prepare("SELECT capsule.*, theme.*, DATEDIFF(date_ouverture, CURDATE()) AS jours_restants FROM capsule JOIN theme ON capsule.id_theme = theme.id_theme ORDER BY date_creation DESC");
        $queryExecute->execute();
        return $queryExecute->fetchall(PDO::FETCH_ASSOC);
    }

	function getById() {
        $queryExecute = $this->db->prepare("SELECT capsule.*, theme.*, DATEDIFF(date_ouverture, CURDATE()) AS jours_restants FROM capsule JOIN theme ON capsule.id_theme = theme.id_theme WHERE id_capsule = :id");
		$queryExecute->bindValue(':id', $this->id, PDO::PARAM_INT);
        $queryExecute->execute();
        return $queryExecute->fetch(PDO::FETCH_ASSOC);
    }

	public function register()
	{
		$queryExecute = $this->db->prepare("INSERT INTO `capsule`(`titre`, `message`, `auteur`, `date_ouverture`, `destinataire`, `id_theme`) 
			VALUES (:titre, :message, :author, :date, :recipient, :id_theme)");

		$queryExecute->bindValue(':titre', $this->title, PDO::PARAM_STR);
		$queryExecute->bindValue(':message', $this->message, PDO::PARAM_STR);
		$queryExecute->bindValue(':author', $this->author, PDO::PARAM_STR);
		$queryExecute->bindValue(':date', $this->date, PDO::PARAM_STR);
		$queryExecute->bindValue(':recipient', $this->recipient, PDO::PARAM_STR);
		$queryExecute->bindValue(':id_theme', $this->id_theme, PDO::PARAM_INT);

		return $queryExecute->execute();
	}

	function getByFilter() {
		$filters = "";

		if ($this->getStatus() === 'ouvertes') {
			$filters .= " AND capsule.date_ouverture <= CURDATE()";
		}

		if ($this->getStatus() === 'scellees') {
			$filters .= " AND capsule.date_ouverture > CURDATE()";
		}

		if ($this->getRecipient() != "") {
			$filters .= " AND capsule.destinataire = :recipient";
		}

		$queryExecute = $this->db->prepare("SELECT capsule.*, theme.*, DATEDIFF(date_ouverture, CURDATE()) AS jours_restants FROM capsule JOIN theme ON capsule.id_theme = theme.id_theme WHERE 1=1$filters ORDER BY date_creation DESC");

		if ($this->getRecipient() != "") {
			$queryExecute->bindValue(':recipient', $this->getRecipient(), PDO::PARAM_STR);
		}

		$queryExecute->execute();
		return $queryExecute->fetchAll(PDO::FETCH_ASSOC);
	}

	function getRecipients() {
		$queryExecute = $this->db->prepare("SELECT DISTINCT destinataire FROM capsule ORDER BY destinataire ASC");
		$queryExecute->execute();
		return $queryExecute->fetchAll(PDO::FETCH_COLUMN);
	}
}