<?php
namespace App\Core;

final class Autoloader
{
    public static function register($basePath)
    {
        spl_autoload_register(function ($class) use ($basePath) {
            $prefix = 'App\\';
            $len = strlen($prefix);
            if (strncmp($prefix, $class, $len) !== 0) {
                return;
            }
            $relative = str_replace('\\', '/', substr($class, $len));
            $file = rtrim($basePath, '/\\') . '/app/' . $relative . '.php';
            if (is_file($file)) {
                require $file;
            }
        });
    }
}
