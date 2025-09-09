<?php
namespace App\Core;

abstract class Controller
{
    protected function view($view, $data = array())
    {
        $viewFile = __DIR__ . '/../Views/' . $view . '.php';
        if (!is_file($viewFile)) {
            throw new \RuntimeException('Vista ' . $view . ' no encontrada');
        }

        if (!is_array($data)) { $data = array(); }
        $base = rtrim(dirname(isset($_SERVER['SCRIPT_NAME']) ? $_SERVER['SCRIPT_NAME'] : ''), '/');
        extract($data, EXTR_OVERWRITE);

        ob_start();
        include $viewFile;
        $content = ob_get_clean();

        $layoutFile = __DIR__ . '/../Views/layouts/main.php';
        if (is_file($layoutFile)) {
            ob_start();
            $pageTitle = isset($data['title']) ? $data['title'] : 'PHP MVC';
            include $layoutFile;
            return ob_get_clean();
        }

        return $content;
    }
}

