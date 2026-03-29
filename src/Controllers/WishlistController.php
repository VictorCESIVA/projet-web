<?php
namespace App\Controllers;

use App\Models\Wishlist;

class WishlistController extends Controller {
    public function index() {
        $this->requireRole([3]);
        
        $model = new Wishlist();
        $wishlist = $model->getAllByEtudiant($_SESSION['user_id']);
        
        $this->render('wishlist/index', [
            'wishlist' => $wishlist,
            'title' => 'Ma Wishlist'
        ]);
    }

    public function toggle($offre_id) {
        $this->requireRole([3]);
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
             $this->redirect('offres');
        }
        $this->checkCsrfToken();
        
        $model = new Wishlist();
        $id = (int)$offre_id;
        $etudiant_id = $_SESSION['user_id'];
        
        if ($model->has($etudiant_id, $id)) {
            $model->remove($etudiant_id, $id);
            $_SESSION['success'] = "Offre retirée de la wishlist.";
        } else {
            $model->add($etudiant_id, $id);
            $_SESSION['success'] = "Offre ajoutée à la wishlist.";
        }
        
        $referrer = $_SERVER['HTTP_REFERER'] ?? '/cesi-stages/public/offres';
        header("Location: " . $referrer);
        exit;
    }
}
