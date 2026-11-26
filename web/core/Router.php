<?php
class Router {
    private array $routes = [];

    public function get(string $path, array $action): void { $this->add('GET', $path, $action); }
    public function post(string $path, array $action): void { $this->add('POST', $path, $action); }

    private function add(string $method, string $path, array $action): void {
        $this->routes[$method][$path] = $action;
    }

    public function dispatch(string $uri, string $method): void {
        $path = parse_url($uri, PHP_URL_PATH);
        if (isset($this->routes[$method][$path])) {
            [$controller, $action] = $this->routes[$method][$path];
            $instance = new $controller();
            $instance->$action();
        } else {
            http_response_code(404);
            echo "404 Not Found";
        }
    }
}