<?php
namespace App\Controllers;

class StudentController
{
    public function index()
    {
        $errors   = isset($_SESSION['errors'])   ? $_SESSION['errors']   : array();
        $old      = isset($_SESSION['old'])      ? $_SESSION['old']      : array();
        $students = isset($_SESSION['students']) ? $_SESSION['students'] : array();
        unset($_SESSION['errors'], $_SESSION['old']);
        $base = rtrim(dirname(isset($_SERVER['SCRIPT_NAME']) ? $_SERVER['SCRIPT_NAME'] : ''), '/');
        require __DIR__ . '/../Views/student/form.php';
    }

    public function store()
    {
        $data = isset($_POST) && is_array($_POST) ? $_POST : array();
        $data['cursos'] = (isset($data['cursos']) && is_array($data['cursos'])) ? $data['cursos'] : array();

        list($ok, $errors) = $this->validate($data);
        if (!$ok) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old']    = $data;
            $base = rtrim(dirname(isset($_SERVER['SCRIPT_NAME']) ? $_SERVER['SCRIPT_NAME'] : ''), '/');
            header('Location: ' . ($base !== '' ? $base : '') . '/alumnos');
            exit;
        }

        $fileName = null;
        if (isset($_FILES['foto']) && isset($_FILES['foto']['error']) && $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE) {
            $f = $_FILES['foto'];
            if ($f['error'] === UPLOAD_ERR_OK) {
                $orig = $f['name'];
                $baseName = preg_replace('/[^A-Za-z0-9_\-]/', '_', pathinfo($orig, PATHINFO_FILENAME));
                $ext  = strtolower(pathinfo($orig, PATHINFO_EXTENSION));
                $allowed = array('jpg','jpeg','png','gif','webp');
                if (!in_array($ext, $allowed, true)) {
                    $_SESSION['errors'] = array('foto' => 'Formato no permitido (JPG, JPEG, PNG, GIF o WEBP).');
                    $_SESSION['old']    = $data;
                    $base = rtrim(dirname(isset($_SERVER['SCRIPT_NAME']) ? $_SERVER['SCRIPT_NAME'] : ''), '/');
                    header('Location: ' . ($base !== '' ? $base : '') . '/alumnos');
                    exit;
                }
                $fileName = $baseName . '_' . time() . ($ext ? '.' . $ext : '');
                $dir = dirname(dirname(__DIR__)) . '/public/uploads';
                if (!is_dir($dir)) { @mkdir($dir, 0777, true); }
                if (!@move_uploaded_file($f['tmp_name'], $dir . '/' . $fileName)) {
                    $_SESSION['errors'] = array('foto' => 'No se pudo guardar la imagen.');
                    $_SESSION['old']    = $data;
                    $base = rtrim(dirname(isset($_SERVER['SCRIPT_NAME']) ? $_SERVER['SCRIPT_NAME'] : ''), '/');
                    header('Location: ' . ($base !== '' ? $base : '') . '/alumnos');
                    exit;
                }
            } else {
                $_SESSION['errors'] = array('foto' => 'Error al subir la imagen.');
                $_SESSION['old']    = $data;
                $base = rtrim(dirname(isset($_SERVER['SCRIPT_NAME']) ? $_SERVER['SCRIPT_NAME'] : ''), '/');
                header('Location: ' . ($base !== '' ? $base : '') . '/alumnos');
                exit;
            }
        }

        if (!isset($_SESSION['students']) || !is_array($_SESSION['students'])) {
            $_SESSION['students'] = array();
        }
        $_SESSION['students'][] = array(
            'nombre'        => trim((isset($data['nombre']) ? $data['nombre'] : '') . ' ' . (isset($data['ap_paterno']) ? $data['ap_paterno'] : '') . ' ' . (isset($data['ap_materno']) ? $data['ap_materno'] : '')),
            'fecha_nac'     => trim(isset($data['fecha_nac']) ? $data['fecha_nac'] : ''),
            'sexo'          => trim(isset($data['sexo']) ? $data['sexo'] : ''),
            'foto'          => $fileName,
            'password'      => isset($data['password']) ? $data['password'] : '',
            'pagina'        => (isset($data['pagina']) && $data['pagina'] !== '') ? $data['pagina'] : null,
            'observaciones' => (isset($data['observaciones']) && $data['observaciones'] !== '') ? $data['observaciones'] : null,
            'cursos'        => array_values(array_filter($data['cursos'])),
            'ts'            => date('Y-m-d H:i:s'),
        );

        $base = rtrim(dirname(isset($_SERVER['SCRIPT_NAME']) ? $_SERVER['SCRIPT_NAME'] : ''), '/');
        header('Location: ' . ($base !== '' ? $base : '') . '/alumnos');
        exit;
    }

    public function clear()
    {
        if (!empty($_SESSION['students']) && is_array($_SESSION['students'])) {
            $dir = dirname(dirname(__DIR__)) . '/public/uploads';
            foreach ($_SESSION['students'] as $s) {
                if (isset($s['foto']) && $s['foto'] !== '') {
                    @unlink($dir . '/' . $s['foto']);
                }
            }
        }
        unset($_SESSION['students']);
        $base = rtrim(dirname(isset($_SERVER['SCRIPT_NAME']) ? $_SERVER['SCRIPT_NAME'] : ''), '/');
        header('Location: ' . ($base !== '' ? $base : '') . '/alumnos');
        exit;
    }

    private function validate($d)
    {
        $e = array();

        $req = array('nombre'=>'Nombre','ap_paterno'=>'Apellido paterno','ap_materno'=>'Apellido materno');
        foreach ($req as $k => $label) {
            $val = isset($d[$k]) ? trim($d[$k]) : '';
            if ($val === '') { $e[$k] = $label . ' es obligatorio.'; }
        }

        if (empty($d['fecha_nac'])) {
            $e['fecha_nac'] = 'Fecha de nacimiento es obligatoria.';
        } elseif (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $d['fecha_nac'])) {
            $e['fecha_nac'] = 'Formato de fecha inválido (YYYY-MM-DD).';
        }

        $sexoVal = isset($d['sexo']) ? $d['sexo'] : '';
        if (!in_array($sexoVal, array('M','F'), true)) {
            $e['sexo'] = 'Selecciona sexo.';
        }

        $pw = isset($d['password']) ? $d['password'] : '';
        if ($pw === '') {
            $e['password'] = 'La contraseña es obligatoria.';
        } else {
            $digits  = preg_match_all('/\d/', $pw);
            $letters = preg_match_all('/[A-Za-z]/', $pw);
            $symbols = preg_match_all('/[-@]/', $pw);
            $allowed = preg_match('/^[A-Za-z0-9\-@]+$/', $pw);
            if (!$allowed)           $e['password'] = 'Usa solo letras, números, "-" o "@".';
            elseif ($digits < 2)     $e['password'] = 'Debe incluir al menos 2 números.';
            elseif ($letters < 4)    $e['password'] = 'Debe incluir al menos 4 letras.';
            elseif ($symbols < 2)    $e['password'] = 'Debe incluir al menos 2 símbolos "-" o "@".';
            elseif (strlen($pw) < 8) $e['password'] = 'Mínimo 8 caracteres.';
        }

        if (isset($d['pagina']) && $d['pagina'] !== '' && !filter_var($d['pagina'], FILTER_VALIDATE_URL)) {
            $e['pagina'] = 'URL inválida.';
        }

        $validCursos = array('BD','IngSw','Prog');
        if (isset($d['cursos']) && is_array($d['cursos'])) {
            foreach ($d['cursos'] as $c) {
                if (!in_array($c, $validCursos, true)) {
                    $e['cursos'] = 'Curso no válido.';
                    break;
                }
            }
        }

        return array(empty($e), $e);
    }
}
