<?php
namespace Src;

class Router {

    private array $routes = [];

    public function add(string $method, string $path, callable $handler) {
        $this->routes[] = compact('method', 'path', 'handler');
    }

    public function run() {
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $method = $_SERVER['REQUEST_METHOD'];

        // BASE PATH OTOMATIS
        // Ambil direktori tempat index.php berada
        $base = str_replace('\\', '/', dirname(dirname($_SERVER['SCRIPT_NAME'])));
        
        // Normalisasi base menjadi tanpa trailing slash
        if ($base !== '/') {
            $uri = preg_replace('#^' . preg_quote($base) . '#', '', $uri);
        }

        // Jika hasil kosong, anggap root (“/”)
        if ($uri === '') {
            $uri = '/';
        }

        foreach ($this->routes as $route) {
            if ($route['method'] === $method && $route['path'] === $uri) {
                call_user_func($route['handler']);
                return;
            }
        }

        http_response_code(404);
        echo json_encode(["success" => false, "error" => "Route not found"]);
    }
}