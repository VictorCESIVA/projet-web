<?php
namespace App\Controllers;

use App\Models\User;

class AuthController extends Controller {
    public function showLogin() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (isset($_SESSION['user_id'])) {
            $this->redirect('');
        }
        $this->render('auth/login', ['title' => 'Connexion']);
    }

    public function login() {
        $this->checkCsrfToken();
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        $userModel = new User();
        $user = $userModel->findByEmail($email);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_role'] = (int)$user['role_id'];
            $_SESSION['user_nom'] = $user['nom'];
            $_SESSION['user_prenom'] = $user['prenom'];
            $this->redirect('offres');
        } else {
            $_SESSION['error'] = "Identifiants incorrects.";
            $this->redirect('login');
        }
    }

    public function logout() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        session_destroy();
        session_start();
        $this->redirect('login');
    }
}
