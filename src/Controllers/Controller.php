<?php
namespace App\Controllers;

abstract class Controller {
    protected function render(string $view, array $data = []) {
        extract($data);
        
        ob_start();
        $viewPath = __DIR__ . '/../Views/' . $view . '.php';
        if (file_exists($viewPath)) {
            require $viewPath;
        } else {
            echo "View not found: $view";
        }
        $content = ob_get_clean();
        
        require_once __DIR__ . '/../Views/layout.php';
    }
    
    protected function redirect(string $url) {
        header("Location: /cesi-stages/public/" . ltrim($url, '/'));
        exit;
    }
    
    protected function requireAuth() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (!isset($_SESSION['user_id'])) {
            $_SESSION['error'] = "Veuillez vous connecter pour accéder à cette page.";
            $this->redirect('login');
        }
    }

    protected function requireRole(array $roles) {
        $this->requireAuth();
        if (!in_array($_SESSION['user_role'] ?? 0, $roles)) {
            http_response_code(403);
            die("Accès non autorisé.");
        }
    }

    protected function checkCsrfToken() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (empty($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'])) {
            die("Token CSRF invalide. Veuillez réessayer.");
        }
    }
}
