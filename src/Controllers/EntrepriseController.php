<?php
namespace App\Controllers;

use App\Models\Entreprise;
use App\Models\Evaluation;

class EntrepriseController extends Controller {
    public function index() {
        $this->requireAuth();

        $page   = max(1, (int)($_GET['page'] ?? 1));
        $limit  = 10;
        $offset = ($page - 1) * $limit;
        $model  = new Entreprise();

        $filters = [
            'nom'   => trim($_GET['nom'] ?? ''),
            'ville' => trim($_GET['ville'] ?? ''),
        ];
        $hasFilters = !empty(array_filter($filters, fn($v) => $v !== ''));

        if ($hasFilters) {
            $entreprises = $model->search($filters, $limit, $offset);
            $total       = $model->countSearch($filters);
        } else {
            $entreprises = $model->getAll($limit, $offset);
            $total       = $model->count();
        }
        $totalPages = max(1, (int)ceil($total / $limit));

        $this->render('entreprises/index', [
            'entreprises' => $entreprises,
            'page'        => $page,
            'totalPages'  => $totalPages,
            'filters'     => $filters,
            'title'       => 'Entreprises Partenaires',
            'description' => 'Découvrez les entreprises partenaires du CESI pour vos recherches de stage.',
        ]);
    }

    public function show($id) {
        $this->requireAuth();

        $model      = new Entreprise();
        $entreprise = $model->findById((int)$id);
        if (!$entreprise) { $this->redirect('entreprises'); }

        $evaluations = (new Evaluation())->getByEntreprise((int)$id);

        $this->render('entreprises/show', [
            'entreprise'  => $entreprise,
            'evaluations' => $evaluations,
            'title'       => htmlspecialchars($entreprise['nom'], ENT_QUOTES),
        ]);
    }

    public function create() {
        $this->requireRole([1]);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->checkCsrfToken();

            $nom         = trim($_POST['nom'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $email       = trim($_POST['email'] ?? '');
            $telephone   = trim($_POST['telephone'] ?? '');
            $ville       = trim($_POST['ville'] ?? '');

            if (!$nom || !$ville) {
                $_SESSION['error'] = "Le nom et la ville sont obligatoires.";
            } else {
                (new Entreprise())->create([
                    'nom'         => $nom,
                    'description' => $description,
                    'email'       => $email,
                    'telephone'   => $telephone,
                    'ville'       => $ville,
                ]);
                $_SESSION['success'] = "Entreprise créée.";
                $this->redirect('entreprises');
            }
        }

        $this->render('entreprises/create', ['title' => 'Nouvelle entreprise']);
    }

    public function edit($id) {
        $this->requireRole([1]);

        $model      = new Entreprise();
        $entreprise = $model->findById((int)$id);
        if (!$entreprise) { $this->redirect('entreprises'); }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->checkCsrfToken();

            $nom         = trim($_POST['nom'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $email       = trim($_POST['email'] ?? '');
            $telephone   = trim($_POST['telephone'] ?? '');
            $ville       = trim($_POST['ville'] ?? '');

            if (!$nom || !$ville) {
                $_SESSION['error'] = "Le nom et la ville sont obligatoires.";
            } else {
                $model->update((int)$id, [
                    'nom'         => $nom,
                    'description' => $description,
                    'email'       => $email,
                    'telephone'   => $telephone,
                    'ville'       => $ville,
                ]);
                $_SESSION['success'] = "Entreprise mise à jour.";
                $this->redirect("entreprises/$id");
            }
        }

        $this->render('entreprises/edit', [
            'entreprise' => $entreprise,
            'title'      => 'Modifier l\'entreprise',
        ]);
    }

    public function destroy($id) {
        $this->requireRole([1]);
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { $this->redirect('entreprises'); }
        $this->checkCsrfToken();
        (new Entreprise())->delete((int)$id);
        $_SESSION['success'] = "Entreprise supprimée.";
        $this->redirect('entreprises');
    }

    public function evaluate($id) {
        $this->requireRole([3]);
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { $this->redirect("entreprises/$id"); }
        $this->checkCsrfToken();

        $note = (int)($_POST['note'] ?? 0);
        if ($note < 1 || $note > 5) {
            $_SESSION['error'] = "Note invalide (1-5).";
            $this->redirect("entreprises/$id");
        }

        (new Evaluation())->create([
            'entreprise_id' => (int)$id,
            'user_id'       => $_SESSION['user_id'],
            'note'          => $note,
            'commentaire'   => htmlspecialchars(trim($_POST['commentaire'] ?? ''), ENT_QUOTES, 'UTF-8'),
        ]);

        $_SESSION['success'] = "Évaluation ajoutée, merci !";
        $this->redirect("entreprises/$id");
    }
}
