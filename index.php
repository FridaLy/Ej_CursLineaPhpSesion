<?php

session_start();

require_once __DIR__ . '/app/Core/Autoloader.php';
\App\Core\Autoloader::register(__DIR__);

use App\Core\Router;

$router = new Router();

// ---- Rutas
$router->get('/', 'HomeController@index');
$router->get('/saludo/{nombre}', 'HomeController@saludo');

$router->get('/alumnos', 'StudentController@index');
$router->post('/student/store', 'StudentController@store');
$router->post('/student/clear', 'StudentController@clear');


$method     = isset($_SERVER['REQUEST_METHOD']) ? $_SERVER['REQUEST_METHOD'] : 'GET';
$uri        = isset($_SERVER['REQUEST_URI'])    ? $_SERVER['REQUEST_URI']    : '/';
$scriptName = isset($_SERVER['SCRIPT_NAME'])    ? $_SERVER['SCRIPT_NAME']    : '';

$base = rtrim(dirname($scriptName), '/');                // p. ej. "/Ej_CursLineaPhpSesion"
$path = parse_url($uri, PHP_URL_PATH);                   // p. ej. "/Ej_CursLineaPhpSesion/alumnos"
if ($path === null || $path === false) { $path = '/'; }

if ($base !== '' && $base !== '/' && strpos($path, $base) === 0) {
    $path = substr($path, strlen($base));
    if ($path === '') { $path = '/'; }
}
$path = '/' . ltrim($path, '/');                         // asegura formato "/..."

$router->dispatch($method, $path);
