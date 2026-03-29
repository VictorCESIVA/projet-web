<?php
namespace App\Models;

use PDO;

class Offre extends Model {
    public function getAll(int $limit = 10, int $offset = 0) {
        $stmt = $this->db()->prepare("
            SELECT o.*, e.nom as entreprise_nom, e.ville as entreprise_ville
            FROM offres o
            JOIN entreprises e ON o.entreprise_id = e.id
            ORDER BY o.created_at DESC
            LIMIT :limit OFFSET :offset
        ");
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    public function count() {
        return $this->db()->query("SELECT COUNT(*) FROM offres")->fetchColumn();
    }

    public function findById(int $id) {
        $stmt = $this->db()->prepare("
            SELECT o.*, e.nom as entreprise_nom, e.ville as entreprise_ville, e.email as entreprise_email
            FROM offres o
            JOIN entreprises e ON o.entreprise_id = e.id
            WHERE o.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function getCompetences(int $offre_id) {
        $stmt = $this->db()->prepare("
            SELECT c.* FROM competences c
            JOIN offres_competences oc ON c.id = oc.competence_id
            WHERE oc.offre_id = ?
        ");
        $stmt->execute([$offre_id]);
        return $stmt->fetchAll();
    }

    public function addCompetence(int $offre_id, int $competence_id) {
        $stmt = $this->db()->prepare("INSERT IGNORE INTO offres_competences (offre_id, competence_id) VALUES (?, ?)");
        return $stmt->execute([$offre_id, $competence_id]);
    }

    public function clearCompetences(int $offre_id) {
        $stmt = $this->db()->prepare("DELETE FROM offres_competences WHERE offre_id = ?");
        return $stmt->execute([$offre_id]);
    }

    public function create(array $data) {
        $stmt = $this->db()->prepare("INSERT INTO offres (entreprise_id, titre, description, remuneration, date_debut, duree) VALUES (:entreprise_id, :titre, :description, :remuneration, :date_debut, :duree)");
        $stmt->execute($data);
        return $this->db()->lastInsertId();
    }

    public function update(int $id, array $data) {
        $fields = "";
        foreach(array_keys($data) as $key) {
            if ($key !== 'id') {
                $fields .= "$key = :$key, ";
            }
        }
        $fields = rtrim($fields, ", ");
        $data['id'] = $id;
        
        $stmt = $this->db()->prepare("UPDATE offres SET $fields WHERE id = :id");
        return $stmt->execute($data);
    }

    public function delete(int $id) {
        $stmt = $this->db()->prepare("DELETE FROM offres WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function search(array $filters, int $limit = 10, int $offset = 0) {
        $where  = ['1=1'];
        $params = [];
        if (!empty($filters['titre'])) {
            $where[] = 'o.titre LIKE :titre';
            $params[':titre'] = '%' . $filters['titre'] . '%';
        }
        if (!empty($filters['entreprise'])) {
            $where[] = 'e.nom LIKE :entreprise';
            $params[':entreprise'] = '%' . $filters['entreprise'] . '%';
        }
        if (!empty($filters['competence'])) {
            $where[] = 'EXISTS (SELECT 1 FROM offres_competences oc JOIN competences c ON oc.competence_id = c.id WHERE oc.offre_id = o.id AND c.nom LIKE :competence)';
            $params[':competence'] = '%' . $filters['competence'] . '%';
        }
        if (isset($filters['remuneration_min']) && $filters['remuneration_min'] !== '') {
            $where[] = 'o.remuneration >= :rem_min';
            $params[':rem_min'] = (float)$filters['remuneration_min'];
        }
        if (isset($filters['remuneration_max']) && $filters['remuneration_max'] !== '') {
            $where[] = 'o.remuneration <= :rem_max';
            $params[':rem_max'] = (float)$filters['remuneration_max'];
        }
        if (!empty($filters['duree'])) {
            $where[] = 'o.duree = :duree';
            $params[':duree'] = (int)$filters['duree'];
        }
        $whereStr = implode(' AND ', $where);
        $stmt = $this->db()->prepare("
            SELECT o.*, e.nom as entreprise_nom, e.ville as entreprise_ville
            FROM offres o JOIN entreprises e ON o.entreprise_id = e.id
            WHERE $whereStr ORDER BY o.created_at DESC LIMIT :limit OFFSET :offset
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
        if (!empty($filters['titre'])) {
            $where[] = 'o.titre LIKE :titre';
            $params[':titre'] = '%' . $filters['titre'] . '%';
        }
        if (!empty($filters['entreprise'])) {
            $where[] = 'e.nom LIKE :entreprise';
            $params[':entreprise'] = '%' . $filters['entreprise'] . '%';
        }
        if (!empty($filters['competence'])) {
            $where[] = 'EXISTS (SELECT 1 FROM offres_competences oc JOIN competences c ON oc.competence_id = c.id WHERE oc.offre_id = o.id AND c.nom LIKE :competence)';
            $params[':competence'] = '%' . $filters['competence'] . '%';
        }
        if (isset($filters['remuneration_min']) && $filters['remuneration_min'] !== '') {
            $where[] = 'o.remuneration >= :rem_min';
            $params[':rem_min'] = (float)$filters['remuneration_min'];
        }
        if (isset($filters['remuneration_max']) && $filters['remuneration_max'] !== '') {
            $where[] = 'o.remuneration <= :rem_max';
            $params[':rem_max'] = (float)$filters['remuneration_max'];
        }
        if (!empty($filters['duree'])) {
            $where[] = 'o.duree = :duree';
            $params[':duree'] = (int)$filters['duree'];
        }
        $whereStr = implode(' AND ', $where);
        $stmt = $this->db()->prepare("SELECT COUNT(*) FROM offres o JOIN entreprises e ON o.entreprise_id = e.id WHERE $whereStr");
        foreach ($params as $k => $v) { $stmt->bindValue($k, $v); }
        $stmt->execute();
        return $stmt->fetchColumn();
    }

    public function getStats() {
        $total = $this->db()->query("SELECT COUNT(*) FROM offres")->fetchColumn();
        $avgCandidatures = $this->db()->query("
            SELECT IFNULL(AVG(c.nb), 0)
            FROM (SELECT COUNT(*) as nb FROM candidatures GROUP BY offre_id) c
        ")->fetchColumn();
        $dureeDist = $this->db()->query("
            SELECT duree, COUNT(*) as nb FROM offres GROUP BY duree ORDER BY nb DESC LIMIT 6
        ")->fetchAll();
        $topWishlist = $this->db()->query("
            SELECT o.titre, COUNT(w.id) as nb
            FROM wishlists w JOIN offres o ON w.offre_id = o.id
            GROUP BY w.offre_id ORDER BY nb DESC LIMIT 5
        ")->fetchAll();
        return [
            'total'            => (int)$total,
            'avg_candidatures' => round((float)$avgCandidatures, 1),
            'duree_dist'       => $dureeDist,
            'top_wishlist'     => $topWishlist,
        ];
    }
}
