<?php

// ini buat bikin routernya, btw yg putnya belum ada, baru post sama get
class Router {
    private $routes = [];

    public function get($path, $callback) {
        $this->routes['GET'][$path] = $callback;
    }

    public function post($path, $callback) {
        $this->routes['POST'][$path] = $callback;
    }

    public function handle($url) {
        $method = $_SERVER['REQUEST_METHOD'];
        header("Content-Type: application/json");

        if (!isset($this->routes[$method][$url])) {
            http_response_code(404);
            echo json_encode(["error" => "Route not found"]);
            return;
        }

        call_user_func($this->routes[$method][$url]);
    }
}

// Ini route yang dipanggil + di create, yang atas template aja yaa
$router = new Router();
$router->get("/users", [new UserController(), 'index']);
$router->post("/users/create", [new UserController(), 'store']);
$router->get("/users/page", [new UserController(), 'pageIndex']);
