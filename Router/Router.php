<?php 
namespace Router;
class Router
{
    private static $routes = [];

    public static function get(string $path, callable $action)
    {
        self::$routes['GET'][self::normalizePath($path)] = $action;
    }

    public static function post(string $path, callable $action)
    {
        self::$routes['POST'][self::normalizePath($path)] = $action;
    }

    public static function dispatch(string $path, string $method)
    {
        $uri = self::normalizePath($path);
        if (isset(self::$routes[$method][$uri])) {
            return call_user_func(self::$routes[$method][$uri]);
        }
        http_response_code(response_code: 404);
        include  __DIR__ . '/../public_errors/404.php';
    }

    private static function normalizePath(string $path): string
    {
        return '/' . trim($path, '/');
    }
}