<?php
namespace App\Controllers;

use App\Models\Candidature;

class CandidatureController extends Controller {
    public function index() {
        $this->requireAuth();

        $role  = $_SESSION['user_role'] ?? 0;
        $model = new Candidature();

        if ($role === 3) {
            // Etudiant: see own candidatures
            $candidatures = $model->getAllByEtudiant($_SESSION['user_id'], 50, 0);
            $this->render('candidatures/index', [
                'candidatures' => $candidatures,
                'title'        => 'Mes Candidatures',
            ]);
        } elseif ($role === 2) {
            // Pilote: see candidatures of students in their promotion
            $candidatures = $model->getAllByPilote($_SESSION['user_id']);
            $this->render('candidatures/pilote', [
                'candidatures' => $candidatures,
                'title'        => 'Candidatures de ma promotion',
            ]);
        } else {
            // Admin: see all candidatures
            $candidatures = $model->getAll(100, 0);
            $this->render('candidatures/pilote', [
                'candidatures' => $candidatures,
                'title'        => 'Toutes les candidatures',
            ]);
        }
    }

    public function apply($offre_id) {
        $this->requireRole([3]);
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect("offres/$offre_id");
        }

        $this->checkCsrfToken();

        $uploadDir = __DIR__ . '/../../public/assets/uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $cvPath      = null;
        $lmPath      = null;
        $allowedType = 'application/pdf';

        if (isset($_FILES['cv']) && $_FILES['cv']['error'] === UPLOAD_ERR_OK) {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime  = finfo_file($finfo, $_FILES['cv']['tmp_name']);
            finfo_close($finfo);
            if ($mime === $allowedType && $_FILES['cv']['size'] <= 5000000) {
                $ext    = pathinfo($_FILES['cv']['name'], PATHINFO_EXTENSION);
                $cvPath = uniqid('cv_') . '.' . $ext;
                move_uploaded_file($_FILES['cv']['tmp_name'], $uploadDir . $cvPath);
            }
        }

        if (isset($_FILES['lm']) && $_FILES['lm']['error'] === UPLOAD_ERR_OK) {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime  = finfo_file($finfo, $_FILES['lm']['tmp_name']);
            finfo_close($finfo);
            if ($mime === $allowedType && $_FILES['lm']['size'] <= 5000000) {
                $ext    = pathinfo($_FILES['lm']['name'], PATHINFO_EXTENSION);
                $lmPath = uniqid('lm_') . '.' . $ext;
                move_uploaded_file($_FILES['lm']['tmp_name'], $uploadDir . $lmPath);
            }
        }

        if ($cvPath) {
            $model = new Candidature();
            $model->create([
                'offre_id'    => (int)$offre_id,
                'etudiant_id' => $_SESSION['user_id'],
                'cv_path'     => $cvPath,
                'lm_path'     => $lmPath,
            ]);
            $_SESSION['success'] = "Candidature envoyée avec succès.";
        } else {
            $_SESSION['error'] = "Veuillez fournir un CV valide au format PDF (max 5 MB).";
        }

        $this->redirect("offres/$offre_id");
    }
}
