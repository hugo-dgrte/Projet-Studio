<?php

namespace Models;

use PDO;

class Specialty extends Database
{
	public function getAll()
	{
		$queryExecute = $this->db->prepare("SELECT * FROM specialty ORDER BY name");
		$queryExecute->execute();
		return $queryExecute->fetchAll(PDO::FETCH_ASSOC);
	}
}
