<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Example;

final class HomeController extends Controller
{
    public function index()
    {
        $example = new Example();
        $msg = $example->hello();

        return $this->view('home/index', array(
            'title'   => 'Inicio',
            'message' => $msg,
        ));
    }

    public function saludo($nombre)
    {
        return $this->view('home/index', array(
            'title'   => 'Saludo',
            'message' => '¡Hola, ' . htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8') . '!',
        ));
    }
}
