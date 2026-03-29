<?php
namespace App\Models;

use PDO;

class Wishlist extends Model {
    public function add(int $etudiant_id, int $offre_id) {
        $stmt = $this->db()->prepare("INSERT IGNORE INTO wishlists (etudiant_id, offre_id) VALUES (?, ?)");
        return $stmt->execute([$etudiant_id, $offre_id]);
    }

    public function remove(int $etudiant_id, int $offre_id) {
        $stmt = $this->db()->prepare("DELETE FROM wishlists WHERE etudiant_id = ? AND offre_id = ?");
        return $stmt->execute([$etudiant_id, $offre_id]);
    }

    public function has(int $etudiant_id, int $offre_id) {
        $stmt = $this->db()->prepare("SELECT COUNT(*) FROM wishlists WHERE etudiant_id = ? AND offre_id = ?");
        $stmt->execute([$etudiant_id, $offre_id]);
        return $stmt->fetchColumn() > 0;
    }

    public function getAllByEtudiant(int $etudiant_id) {
        $stmt = $this->db()->prepare("
            SELECT w.offre_id, o.titre, o.duree, o.remuneration,
                   e.nom as entreprise_nom, e.ville as entreprise_ville
            FROM wishlists w
            JOIN offres o ON w.offre_id = o.id
            JOIN entreprises e ON o.entreprise_id = e.id
            WHERE w.etudiant_id = ?
            ORDER BY w.id DESC
        ");
        $stmt->execute([$etudiant_id]);
        return $stmt->fetchAll();
    }
}
