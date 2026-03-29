<?php
namespace App\Models;

use PDO;

class User extends Model {
    public function findByEmail(string $email) {
        $stmt = $this->db()->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch();
    }
    
    public function findById(int $id) {
        $stmt = $this->db()->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    public function create(array $data) {
        $stmt = $this->db()->prepare("INSERT INTO users (nom, prenom, email, password, role_id, promo_id) VALUES (:nom, :prenom, :email, :password, :role_id, :promo_id)");
        return $stmt->execute($data);
    }
    
    public function update(int $id, array $data) {
        $fields = "";
        foreach(array_keys($data) as $key) {
            $fields .= "$key = :$key, ";
        }
        $fields = rtrim($fields, ", ");
        $data['id'] = $id;
        
        $stmt = $this->db()->prepare("UPDATE users SET $fields WHERE id = :id");
        return $stmt->execute($data);
    }
    
    public function delete(int $id) {
        $stmt = $this->db()->prepare("DELETE FROM users WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function getAllByRole(int $role_id, int $limit = 10, int $offset = 0) {
        $stmt = $this->db()->prepare("SELECT u.*, p.nom as promo_nom 
                                      FROM users u 
                                      LEFT JOIN promotions p ON u.promo_id = p.id 
                                      WHERE role_id = :role_id 
                                      LIMIT :limit OFFSET :offset");
        $stmt->bindValue(':role_id', $role_id, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    public function countByRole(int $role_id) {
        $stmt = $this->db()->prepare("SELECT COUNT(*) FROM users WHERE role_id = ?");
        $stmt->execute([$role_id]);
        return $stmt->fetchColumn();
    }

    public function search(array $filters, int $limit = 10, int $offset = 0) {
        $where  = ['1=1'];
        $params = [];
        if (isset($filters['role_id']) && $filters['role_id'] !== '') {
            $where[] = 'u.role_id = :role_id';
            $params[':role_id'] = (int)$filters['role_id'];
        }
        if (!empty($filters['nom'])) {
            $where[] = 'u.nom LIKE :nom';
            $params[':nom'] = '%' . $filters['nom'] . '%';
        }
        if (!empty($filters['prenom'])) {
            $where[] = 'u.prenom LIKE :prenom';
            $params[':prenom'] = '%' . $filters['prenom'] . '%';
        }
        if (!empty($filters['email'])) {
            $where[] = 'u.email LIKE :email';
            $params[':email'] = '%' . $filters['email'] . '%';
        }
        $whereStr = implode(' AND ', $where);
        $stmt = $this->db()->prepare("
            SELECT u.*, p.nom as promo_nom
            FROM users u LEFT JOIN promotions p ON u.promo_id = p.id
            WHERE $whereStr LIMIT :limit OFFSET :offset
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
        if (isset($filters['role_id']) && $filters['role_id'] !== '') {
            $where[] = 'role_id = :role_id';
            $params[':role_id'] = (int)$filters['role_id'];
        }
        if (!empty($filters['nom'])) {
            $where[] = 'nom LIKE :nom';
            $params[':nom'] = '%' . $filters['nom'] . '%';
        }
        if (!empty($filters['prenom'])) {
            $where[] = 'prenom LIKE :prenom';
            $params[':prenom'] = '%' . $filters['prenom'] . '%';
        }
        if (!empty($filters['email'])) {
            $where[] = 'email LIKE :email';
            $params[':email'] = '%' . $filters['email'] . '%';
        }
        $whereStr = implode(' AND ', $where);
        $stmt = $this->db()->prepare("SELECT COUNT(*) FROM users u WHERE $whereStr");
        foreach ($params as $k => $v) { $stmt->bindValue($k, $v); }
        $stmt->execute();
        return $stmt->fetchColumn();
    }

    public function getPromotions() {
        return $this->db()->query("SELECT * FROM promotions ORDER BY nom ASC")->fetchAll();
    }
}
