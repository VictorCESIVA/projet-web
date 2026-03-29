<?php
namespace App\Controllers;

use App\Models\Offre;
use App\Models\Entreprise;
use App\Models\Competence;

class OffreController extends Controller {
    public function index() {
        $this->requireAuth();

        $page   = max(1, (int)($_GET['page'] ?? 1));
        $limit  = 10;
        $offset = ($page - 1) * $limit;
        $model  = new Offre();

        $filters = [
            'titre'            => trim($_GET['titre'] ?? ''),
            'entreprise'       => trim($_GET['entreprise'] ?? ''),
            'competence'       => trim($_GET['competence'] ?? ''),
            'remuneration_min' => $_GET['remuneration_min'] ?? '',
            'remuneration_max' => $_GET['remuneration_max'] ?? '',
            'duree'            => $_GET['duree'] ?? '',
        ];
        $hasFilters = !empty(array_filter($filters, fn($v) => $v !== ''));

        if ($hasFilters) {
            $offres = $model->search($filters, $limit, $offset);
            $total  = $model->countSearch($filters);
        } else {
            $offres = $model->getAll($limit, $offset);
            $total  = $model->count();
        }
        $totalPages = max(1, (int)ceil($total / $limit));

        $wishlistOffres = [];
        if (($_SESSION['user_role'] ?? 0) === 3) {
            $wl = new \App\Models\Wishlist();
            $wishlistOffres = array_column($wl->getAllByEtudiant($_SESSION['user_id']), 'offre_id');
        }

        $this->render('offres/index', [
            'offres'         => $offres,
            'page'           => $page,
            'totalPages'     => $totalPages,
            'wishlistOffres' => $wishlistOffres,
            'filters'        => $filters,
            'stats'          => $model->getStats(),
            'title'          => 'Offres de Stage',
            'description'    => 'Consultez toutes les offres de stage disponibles pour les étudiants CESI.',
        ]);
    }

    public function show($id) {
        $this->requireAuth();

        $model = new Offre();
        $offre = $model->findById((int)$id);
        if (!$offre) { $this->redirect('offres'); }

        $competences = $model->getCompetences((int)$id);
        $hasApplied  = false;
        $inWishlist  = false;

        if (($_SESSION['user_role'] ?? 0) === 3) {
            $hasApplied = (new \App\Models\Candidature())->hasApplied($_SESSION['user_id'], (int)$id);
            $inWishlist = (new \App\Models\Wishlist())->has($_SESSION['user_id'], (int)$id);
        }

        $this->render('offres/show', [
            'offre'       => $offre,
            'competences' => $competences,
            'hasApplied'  => $hasApplied,
            'inWishlist'  => $inWishlist,
            'title'       => htmlspecialchars($offre['titre'], ENT_QUOTES),
            'description' => htmlspecialchars(mb_substr($offre['description'] ?? '', 0, 155), ENT_QUOTES),
        ]);
    }

    public function create() {
        $this->requireRole([1, 2]);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->checkCsrfToken();

            $titre         = trim($_POST['titre'] ?? '');
            $description   = trim($_POST['description'] ?? '');
            $entreprise_id = (int)($_POST['entreprise_id'] ?? 0);
            $remuneration  = (float)($_POST['remuneration'] ?? 0);
            $date_debut    = $_POST['date_debut'] ?? '';
            $duree         = (int)($_POST['duree'] ?? 0);

            if (!$titre || !$entreprise_id || !$duree) {
                $_SESSION['error'] = "Veuillez remplir tous les champs obligatoires.";
            } else {
                $model    = new Offre();
                $offre_id = $model->create([
                    'entreprise_id' => $entreprise_id,
                    'titre'         => $titre,
                    'description'   => $description,
                    'remuneration'  => $remuneration,
                    'date_debut'    => $date_debut ?: null,
                    'duree'         => $duree,
                ]);
                foreach (($_POST['competences'] ?? []) as $cid) {
                    $model->addCompetence((int)$offre_id, (int)$cid);
                }
                $_SESSION['success'] = "Offre créée avec succès.";
                $this->redirect("offres/$offre_id");
            }
        }

        $this->render('offres/create', [
            'entreprises' => (new Entreprise())->getAll(100, 0),
            'competences' => (new Competence())->getAll(),
            'title'       => 'Nouvelle offre',
        ]);
    }

    public function edit($id) {
        $this->requireRole([1, 2]);

        $model = new Offre();
        $offre = $model->findById((int)$id);
        if (!$offre) { $this->redirect('offres'); }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->checkCsrfToken();

            $titre         = trim($_POST['titre'] ?? '');
            $description   = trim($_POST['description'] ?? '');
            $entreprise_id = (int)($_POST['entreprise_id'] ?? 0);
            $remuneration  = (float)($_POST['remuneration'] ?? 0);
            $date_debut    = $_POST['date_debut'] ?? '';
            $duree         = (int)($_POST['duree'] ?? 0);

            if (!$titre || !$entreprise_id || !$duree) {
                $_SESSION['error'] = "Veuillez remplir tous les champs obligatoires.";
            } else {
                $model->update((int)$id, [
                    'entreprise_id' => $entreprise_id,
                    'titre'         => $titre,
                    'description'   => $description,
                    'remuneration'  => $remuneration,
                    'date_debut'    => $date_debut ?: null,
                    'duree'         => $duree,
                ]);
                $model->clearCompetences((int)$id);
                foreach (($_POST['competences'] ?? []) as $cid) {
                    $model->addCompetence((int)$id, (int)$cid);
                }
                $_SESSION['success'] = "Offre mise à jour.";
                $this->redirect("offres/$id");
            }
        }

        $this->render('offres/edit', [
            'offre'            => $offre,
            'entreprises'      => (new Entreprise())->getAll(100, 0),
            'allCompetences'   => (new Competence())->getAll(),
            'offreCompetences' => array_column($model->getCompetences((int)$id), 'id'),
            'title'            => 'Modifier l\'offre',
        ]);
    }

    public function destroy($id) {
        $this->requireRole([1, 2]);
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { $this->redirect('offres'); }
        $this->checkCsrfToken();
        (new Offre())->delete((int)$id);
        $_SESSION['success'] = "Offre supprimée.";
        $this->redirect('offres');
    }
}
