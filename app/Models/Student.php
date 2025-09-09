<?php
namespace App\Models;

class Student
{
    public $nombre;
    public $ap_materno;
    public $ap_paterno;
    public $fecha_nac;       // <-- unificado (antes tenías fecha_nacimiento en la propiedad y fecha_nac en el ctor)
    public $sexo;
    public $foto;            // string|null
    public $password;
    public $pagina;          // string|null
    public $observaciones;   // string|null
    public $cursos = array(); // array de strings

    public function __construct($data = array())
    {
        $this->nombre        = isset($data['nombre'])       ? trim($data['nombre'])       : '';
        $this->ap_paterno    = isset($data['ap_paterno'])   ? trim($data['ap_paterno'])   : '';
        $this->ap_materno    = isset($data['ap_materno'])   ? trim($data['ap_materno'])   : '';
        $this->fecha_nac     = isset($data['fecha_nac'])    ? trim($data['fecha_nac'])    : '';
        $this->sexo          = isset($data['sexo'])         ? trim($data['sexo'])         : '';
        $this->foto          = (isset($data['foto']) && $data['foto'] !== '') ? basename($data['foto']) : null;
        $this->password      = isset($data['password'])     ? (string)$data['password']   : '';
        $this->pagina        = (isset($data['pagina']) && $data['pagina'] !== '') ? (string)$data['pagina'] : null;
        $this->observaciones = (isset($data['observaciones']) && $data['observaciones'] !== '') ? (string)$data['observaciones'] : null;

        $this->cursos = array();
        if (isset($data['cursos']) && is_array($data['cursos'])) {
            foreach ($data['cursos'] as $c) {
                if ($c !== '' && $c !== null) {
                    $this->cursos[] = $c;
                }
            }
        }
    }

    public function toArray()
    {
        return array(
            'nombre'        => $this->nombre,
            'ap_paterno'    => $this->ap_paterno,
            'ap_materno'    => $this->ap_materno,
            'fecha_nac'     => $this->fecha_nac,
            'sexo'          => $this->sexo,
            'foto'          => $this->foto,
            'password'      => $this->password,
            'pagina'        => $this->pagina,
            'observaciones' => $this->observaciones,
            'cursos'        => $this->cursos,
        );
    }
}


