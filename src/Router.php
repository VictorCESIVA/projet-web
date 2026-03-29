<?php
namespace App;

class Router {
    private array $routes = [];

    public function get(string $path, string $action) {
        $this->routes['GET'][$path] = $action;
    }

    public function post(string $path, string $action) {
        $this->routes['POST'][$path] = $action;
    }

    public function dispatch(string $url, string $method) {
        $url = trim($url, '/');
        
        foreach ($this->routes[$method] ?? [] as $route => $action) {
            $routePattern = trim($route, '/');
            
            // Replace {param} with regex mapping (allow digits, letters, underscores, hyphens)
            $routeRegex = preg_replace('/\{([a-zA-Z0-9_]+)\}/', '([a-zA-Z0-9_-]+)', $routePattern);
            $routeRegex = '#^' . $routeRegex . '$#';

            if (preg_match($routeRegex, $url, $matches)) {
                array_shift($matches); // Remove full match
                
                list($controllerClass, $methodName) = explode('@', $action);
                $controllerClass = "App\\Controllers\\" . $controllerClass;
                
                if (class_exists($controllerClass)) {
                    $controller = new $controllerClass();
                    if (method_exists($controller, $methodName)) {
                        return call_user_func_array([$controller, $methodName], $matches);
                    }
                }
            }
        }
        
        // 404 Route
        http_response_code(404);
        require_once __DIR__ . '/Views/404.php';
    }
}
