<?php
namespace App\Core;

final class Router
{
    private $routes = array(
        'GET'  => array(),
        'POST' => array(),
    );

    public function get($pattern, $action)
    {
        $this->add('GET', $pattern, $action);
    }

    public function post($pattern, $action)
    {
        $this->add('POST', $pattern, $action);
    }

    private function add($method, $pattern, $action)
    {

        $regex = preg_replace('#\{([\w]+)\}#', '(?P<$1>[^/]+)', $pattern);
        $regex = '#^' . rtrim($regex, '/') . '/?$#';
        $this->routes[$method][] = array('regex' => $regex, 'action' => $action);
    }

    public function dispatch($method, $uri)
    {
        $path = parse_url($uri, PHP_URL_PATH);
        if ($path === null || $path === false) {
            $path = '/';
        }

        $routesForMethod = isset($this->routes[$method]) ? $this->routes[$method] : array();

        foreach ($routesForMethod as $route) {
            if (preg_match($route['regex'], $path, $matches)) {
                list($controller, $methodName) = explode('@', $route['action']);
                $controllerFqn = 'App\\Controllers\\' . $controller;

                if (!class_exists($controllerFqn)) {
                    http_response_code(500);
                    echo "Controller $controllerFqn no existe";
                    return;
                }

                $instance = new $controllerFqn();

                $params = array();
                foreach ($matches as $k => $v) {
                    if (!is_int($k)) {
                        $params[$k] = $v;
                    }
                }

                echo call_user_func_array(array($instance, $methodName), $params);
                return;
            }
        }

        http_response_code(404);
        echo "404 - Ruta no encontrada";
    }
}
