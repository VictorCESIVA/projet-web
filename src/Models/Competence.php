<?php
namespace App\Models;

use PDO;

class Competence extends Model {
    public function getAll() {
        return $this->db()->query("SELECT * FROM competences ORDER BY nom ASC")->fetchAll();
    }
}
