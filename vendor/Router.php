<?php
class Router {
    private $routes = [];

    public function get($uri, $action) {
        $this->routes['GET'][$uri] = $action;
    }
    
      public function post($uri, $action) {
        $this->routes['POST'][$uri] = $action;
    }

    public function dispatch() {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri = $_GET['url'] ?? '/';

        if ($uri == '/') {
            header('Location: landing.php');
            exit;
        }

        if (isset($this->routes[$method][$uri])) {
            list($controller, $function) = $this->routes[$method][$uri];

            require_once '../app/Controllers/' . $controller . '.php';
            $obj = new $controller();
            $obj->$function();
        } else {
            echo "404 Not Found: $uri";
        }
    }
}
?>
