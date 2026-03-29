<?php
namespace App\Models;

use PDO;

class Entreprise extends Model {
    public function getAll($limit = 10, $offset = 0) {
        $stmt = $this->db()->prepare("
            SELECT e.*, 
                   IFNULL(AVG(ev.note), 0) as moyenne_notes,
                   (SELECT COUNT(DISTINCT c.etudiant_id) FROM candidatures c 
                    JOIN offres o ON c.offre_id = o.id 
                    WHERE o.entreprise_id = e.id) as nb_candidats
            FROM entreprises e
            LEFT JOIN evaluations ev ON e.id = ev.entreprise_id
            GROUP BY e.id
            ORDER BY e.nom ASC
            LIMIT :limit OFFSET :offset
        ");
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    public function count() {
        return $this->db()->query("SELECT COUNT(*) FROM entreprises")->fetchColumn();
    }
    
    public function create(array $data) {
        $stmt = $this->db()->prepare("INSERT INTO entreprises (nom, description, email, telephone, ville) VALUES (:nom, :description, :email, :telephone, :ville)");
        return $stmt->execute($data);
    }

    public function findById(int $id) {
        $stmt = $this->db()->prepare("SELECT * FROM entreprises WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function update(int $id, array $data) {
        $fields = "";
        foreach(array_keys($data) as $key) {
            $fields .= "$key = :$key, ";
        }
        $fields = rtrim($fields, ", ");
        $data['id'] = $id;
        
        $stmt = $this->db()->prepare("UPDATE entreprises SET $fields WHERE id = :id");
        return $stmt->execute($data);
    }
    
    public function delete(int $id) {
        $stmt = $this->db()->prepare("DELETE FROM entreprises WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function search(array $filters, int $limit = 10, int $offset = 0) {
        $where  = ['1=1'];
        $params = [];
        if (!empty($filters['nom'])) {
            $where[] = 'e.nom LIKE :nom';
            $params[':nom'] = '%' . $filters['nom'] . '%';
        }
        if (!empty($filters['ville'])) {
            $where[] = 'e.ville LIKE :ville';
            $params[':ville'] = '%' . $filters['ville'] . '%';
        }
        $whereStr = implode(' AND ', $where);
        $stmt = $this->db()->prepare("
            SELECT e.*,
                   IFNULL(AVG(ev.note), 0) as moyenne_notes,
                   (SELECT COUNT(DISTINCT c.etudiant_id) FROM candidatures c
                    JOIN offres o ON c.offre_id = o.id WHERE o.entreprise_id = e.id) as nb_candidats
            FROM entreprises e
            LEFT JOIN evaluations ev ON e.id = ev.entreprise_id
            WHERE $whereStr
            GROUP BY e.id ORDER BY e.nom ASC LIMIT :limit OFFSET :offset
        ");
        foreach ($params as $k => $v) { $stmt->bindValue($k, $v); }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function countSearch(array $filters) {
        $where  = ['1=1'];
        $params = [];
        if (!empty($filters['nom'])) {
            $where[] = 'nom LIKE :nom';
            $params[':nom'] = '%' . $filters['nom'] . '%';
        }
        if (!empty($filters['ville'])) {
            $where[] = 'ville LIKE :ville';
            $params[':ville'] = '%' . $filters['ville'] . '%';
        }
        $whereStr = implode(' AND ', $where);
        $stmt = $this->db()->prepare("SELECT COUNT(*) FROM entreprises e WHERE $whereStr");
        foreach ($params as $k => $v) { $stmt->bindValue($k, $v); }
        $stmt->execute();
        return $stmt->fetchColumn();
    }
}
