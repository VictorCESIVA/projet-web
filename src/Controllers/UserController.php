<?php
namespace App\Controllers;

use App\Models\User;

class UserController extends Controller {
    public function index() {
        $this->requireRole([1, 2]);

        $page   = max(1, (int)($_GET['page'] ?? 1));
        $limit  = 10;
        $offset = ($page - 1) * $limit;
        $model  = new User();

        $role = (int)($_GET['role'] ?? 3);

        $filters = [
            'role_id' => $role,
            'nom'     => trim($_GET['nom'] ?? ''),
            'prenom'  => trim($_GET['prenom'] ?? ''),
            'email'   => trim($_GET['email'] ?? ''),
        ];
        $hasSearch = !empty(array_filter(['nom' => $filters['nom'], 'prenom' => $filters['prenom'], 'email' => $filters['email']], fn($v) => $v !== ''));

        if ($hasSearch) {
            $users  = $model->search($filters, $limit, $offset);
            $total  = $model->countSearch($filters);
        } else {
            $users  = $model->getAllByRole($role, $limit, $offset);
            $total  = $model->countByRole($role);
        }
        $totalPages = max(1, (int)ceil($total / $limit));

        $this->render('users/index', [
            'users'      => $users,
            'role'       => $role,
            'page'       => $page,
            'totalPages' => $totalPages,
            'filters'    => $filters,
            'title'      => $role === 2 ? 'Pilotes' : 'Étudiants',
        ]);
    }

    public function create() {
        $this->requireRole([1]);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->checkCsrfToken();

            $nom      = trim($_POST['nom'] ?? '');
            $prenom   = trim($_POST['prenom'] ?? '');
            $email    = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $role_id  = (int)($_POST['role_id'] ?? 3);
            $promo_id = !empty($_POST['promo_id']) ? (int)$_POST['promo_id'] : null;

            if (!$nom || !$prenom || !$email || !$password) {
                $_SESSION['error'] = "Tous les champs sont obligatoires.";
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $_SESSION['error'] = "Email invalide.";
            } elseif (strlen($password) < 6) {
                $_SESSION['error'] = "Le mot de passe doit contenir au moins 6 caractères.";
            } else {
                (new User())->create([
                    'nom'      => $nom,
                    'prenom'   => $prenom,
                    'email'    => $email,
                    'password' => password_hash($password, PASSWORD_BCRYPT),
                    'role_id'  => $role_id,
                    'promo_id' => $promo_id,
                ]);
                $_SESSION['success'] = "Utilisateur créé.";
                $this->redirect('users?role=' . $role_id);
            }
        }

        $model      = new User();
        $promotions = $model->getPromotions();
        $this->render('users/create', [
            'promotions' => $promotions,
            'title'      => 'Nouvel utilisateur',
        ]);
    }

    public function edit($id) {
        $this->requireRole([1]);

        $model = new User();
        $user  = $model->findById((int)$id);
        if (!$user) { $this->redirect('users'); }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->checkCsrfToken();

            $nom      = trim($_POST['nom'] ?? '');
            $prenom   = trim($_POST['prenom'] ?? '');
            $email    = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $role_id  = (int)($_POST['role_id'] ?? 3);
            $promo_id = !empty($_POST['promo_id']) ? (int)$_POST['promo_id'] : null;

            if (!$nom || !$prenom || !$email) {
                $_SESSION['error'] = "Nom, prénom et email sont obligatoires.";
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $_SESSION['error'] = "Email invalide.";
            } else {
                $data = [
                    'nom'      => $nom,
                    'prenom'   => $prenom,
                    'email'    => $email,
                    'role_id'  => $role_id,
                    'promo_id' => $promo_id,
                ];
                if (!empty($password)) {
                    if (strlen($password) < 6) {
                        $_SESSION['error'] = "Le mot de passe doit contenir au moins 6 caractères.";
                        $promotions = $model->getPromotions();
                        $this->render('users/edit', ['user' => $user, 'promotions' => $promotions, 'title' => 'Modifier l\'utilisateur']);
                        return;
                    }
                    $data['password'] = password_hash($password, PASSWORD_BCRYPT);
                }
                $model->update((int)$id, $data);
                $_SESSION['success'] = "Utilisateur mis à jour.";
                $this->redirect('users?role=' . $role_id);
            }
        }

        $promotions = $model->getPromotions();
        $this->render('users/edit', [
            'user'       => $user,
            'promotions' => $promotions,
            'title'      => 'Modifier l\'utilisateur',
        ]);
    }

    public function destroy($id) {
        $this->requireRole([1]);
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { $this->redirect('users'); }
        $this->checkCsrfToken();

        // Prevent self-deletion
        if ((int)$id === $_SESSION['user_id']) {
            $_SESSION['error'] = "Vous ne pouvez pas supprimer votre propre compte.";
            $this->redirect('users');
        }

        (new User())->delete((int)$id);
        $_SESSION['success'] = "Utilisateur supprimé.";
        $this->redirect('users');
    }
}
