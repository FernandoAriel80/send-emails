<?php
declare(strict_types=1);

namespace Utils;

class Router
{

    private static $routes = [];


    public static function get(string $url, callable $callback)
    {
        $url = trim($url, '/');
        self::$routes['GET'][$url] = $callback;
    }

    public static function post(string $url, callable $callback)
    {
        $url = trim($url, '/');
        self::$routes['POST'][$url] = $callback;
    }

    public static function put(string $url, callable $callback)
    {
        $url = trim($url, '/');
        self::$routes['PUT'][$url] = $callback;
    }

    public static function delete(string $url, callable $callback)
    {
        $url = trim($url, '/');
        self::$routes['DELETE'][$url] = $callback;
    }



    public static function dispatch($errorPath = '')
    {
        $url = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $url = trim($url, '/');
        $method = $_SERVER['REQUEST_METHOD'];
        $routes = self::$routes[$method] ?? [];

        foreach ($routes as $route => $callback) {

            if (strpos($route, ':') !== false) {
                $route = preg_replace('#:[a-zA-Z]+#', '([^/]+)', $route);
            }

            if (preg_match("#^$route$#", $url, $matches)) {
                $params = array_slice($matches, 1);
                $response = $callback(...$params);

                if (is_array($response) || is_object($response)) {
                    //echo $response;
                    echo json_encode($response);
                } else {
                    echo $response;
                }

                return;
            }
        }

        $path = dirname(__DIR__, 1) . "/{$errorPath}.php";

        if (file_exists($path)) {
            ob_start();
            include $path;
            echo ob_get_clean();
        } else {
            http_response_code(404);
            echo '<h1>404 - Página no encontrada</h1>';
        }
    }
}