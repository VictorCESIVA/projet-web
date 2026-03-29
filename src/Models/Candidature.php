<?php
namespace App\Models;

use PDO;

class Candidature extends Model {
    public function getAllByEtudiant(int $etudiant_id, int $limit = 10, int $offset = 0) {
        $stmt = $this->db()->prepare("
            SELECT c.*, o.titre as offre_titre, e.nom as entreprise_nom
            FROM candidatures c
            JOIN offres o ON c.offre_id = o.id
            JOIN entreprises e ON o.entreprise_id = e.id
            WHERE c.etudiant_id = :etudiant_id
            ORDER BY c.date DESC
            LIMIT :limit OFFSET :offset
        ");
        $stmt->bindValue(':etudiant_id', $etudiant_id, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function countByEtudiant(int $etudiant_id) {
        $stmt = $this->db()->prepare("SELECT COUNT(*) FROM candidatures WHERE etudiant_id = ?");
        $stmt->execute([$etudiant_id]);
        return $stmt->fetchColumn();
    }

    public function getAllByOffre(int $offre_id) {
        $stmt = $this->db()->prepare("
            SELECT c.*, u.nom, u.prenom, u.email
            FROM candidatures c
            JOIN users u ON c.etudiant_id = u.id
            WHERE c.offre_id = ?
            ORDER BY c.date DESC
        ");
        $stmt->execute([$offre_id]);
        return $stmt->fetchAll();
    }
    
    public function hasApplied(int $etudiant_id, int $offre_id) {
        $stmt = $this->db()->prepare("SELECT COUNT(*) FROM candidatures WHERE etudiant_id = ? AND offre_id = ?");
        $stmt->execute([$etudiant_id, $offre_id]);
        return $stmt->fetchColumn() > 0;
    }

    public function create(array $data) {
        $stmt = $this->db()->prepare("INSERT INTO candidatures (offre_id, etudiant_id, cv_path, lm_path) VALUES (:offre_id, :etudiant_id, :cv_path, :lm_path)");
        return $stmt->execute($data);
    }

    public function getAll(int $limit = 50, int $offset = 0) {
        $stmt = $this->db()->prepare("
            SELECT c.*, o.titre as offre_titre, e.nom as entreprise_nom,
                   u.nom as etudiant_nom, u.prenom as etudiant_prenom, u.email as etudiant_email
            FROM candidatures c
            JOIN offres o ON c.offre_id = o.id
            JOIN entreprises e ON o.entreprise_id = e.id
            JOIN users u ON c.etudiant_id = u.id
            ORDER BY c.date DESC LIMIT :limit OFFSET :offset
        ");
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getAllByPilote(int $pilote_id) {
        $stmt = $this->db()->prepare("
            SELECT c.*, o.titre as offre_titre, ent.nom as entreprise_nom,
                   u.nom as etudiant_nom, u.prenom as etudiant_prenom, u.email as etudiant_email
            FROM candidatures c
            JOIN offres o ON c.offre_id = o.id
            JOIN entreprises ent ON o.entreprise_id = ent.id
            JOIN users u ON c.etudiant_id = u.id
            JOIN promotions p ON u.promo_id = p.id
            WHERE p.pilote_id = ?
            ORDER BY c.date DESC
        ");
        $stmt->execute([$pilote_id]);
        return $stmt->fetchAll();
    }
}
