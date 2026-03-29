<?php
// Start session globally
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Generate CSRF token if one doesn't exist
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Simple autoloader for PSR-4 like behavior
spl_autoload_register(function ($class) {
    // Prefix App\ -> src/
    $prefix = 'App\\';
    $base_dir = __DIR__ . '/../src/';
    
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }
    
    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
    
    if (file_exists($file)) {
        require $file;
    }
});

use App\Router;

$router = new Router();

// Routes definition
$router->get('/', 'HomeController@index');
$router->get('mentions-legales', 'HomeController@mentionsLegales');

$router->get('login', 'AuthController@showLogin');
$router->post('login', 'AuthController@login');
$router->get('logout', 'AuthController@logout');

$router->get('entreprises', 'EntrepriseController@index');
$router->get('entreprises/create', 'EntrepriseController@create');
$router->post('entreprises/create', 'EntrepriseController@create');
$router->get('entreprises/{id}', 'EntrepriseController@show');
$router->get('entreprises/{id}/edit', 'EntrepriseController@edit');
$router->post('entreprises/{id}/edit', 'EntrepriseController@edit');
$router->post('entreprises/{id}/delete', 'EntrepriseController@destroy');
$router->post('entreprises/{id}/evaluate', 'EntrepriseController@evaluate');

$router->get('offres', 'OffreController@index');
$router->get('offres/create', 'OffreController@create');
$router->post('offres/create', 'OffreController@create');
$router->get('offres/{id}', 'OffreController@show');
$router->get('offres/{id}/edit', 'OffreController@edit');
$router->post('offres/{id}/edit', 'OffreController@edit');
$router->post('offres/{id}/delete', 'OffreController@destroy');
$router->post('offres/{id}/apply', 'CandidatureController@apply');

$router->get('users', 'UserController@index');
$router->get('users/create', 'UserController@create');
$router->post('users/create', 'UserController@create');
$router->get('users/{id}/edit', 'UserController@edit');
$router->post('users/{id}/edit', 'UserController@edit');
$router->post('users/{id}/delete', 'UserController@destroy');

$router->get('wishlist', 'WishlistController@index');
$router->post('wishlist/{id}/toggle', 'WishlistController@toggle');

$router->get('candidatures', 'CandidatureController@index');

$url = $_GET['url'] ?? '/';
$method = $_SERVER['REQUEST_METHOD'];

$router->dispatch($url, $method);
