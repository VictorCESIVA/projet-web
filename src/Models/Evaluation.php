<?php
namespace App\Models;

use PDO;

class Evaluation extends Model {
    public function getByEntreprise(int $entreprise_id) {
        $stmt = $this->db()->prepare("
            SELECT ev.*, u.nom, u.prenom 
            FROM evaluations ev
            JOIN users u ON ev.user_id = u.id
            WHERE ev.entreprise_id = ?
            ORDER BY ev.id DESC
        ");
        $stmt->execute([$entreprise_id]);
        return $stmt->fetchAll();
    }

    public function create(array $data) {
        $stmt = $this->db()->prepare("INSERT INTO evaluations (entreprise_id, user_id, note, commentaire) VALUES (:entreprise_id, :user_id, :note, :commentaire)");
        return $stmt->execute($data);
    }
}
