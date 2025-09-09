<?php

$errors   = (isset($errors)   && is_array($errors))   ? $errors   : array();
$old      = (isset($old)      && is_array($old))      ? $old      : array();
$students = (isset($students) && is_array($students)) ? $students : array();


$base = isset($base) ? $base : rtrim(dirname(isset($_SERVER['SCRIPT_NAME']) ? $_SERVER['SCRIPT_NAME'] : ''), '/');


function h($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function oldv($k,$def=''){ global $old; return h(isset($old[$k]) ? $old[$k] : $def); }
function err($k){ global $errors; return isset($errors[$k]) ? '<small style="color:#d40202">'.h($errors[$k]).'</small>' : ''; }
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Alumnos — Vista básica</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body{font-family:system-ui,-apple-system,Segoe UI,Roboto,Arial;max-width:920px;margin:30px auto;padding:0 16px;}
        h1{margin-bottom:10px}
        fieldset{border:1px solid #ddd;padding:16px;border-radius:10px;margin-bottom:16px;}
        label{display:block;margin:.5rem 0 .25rem;}
        input[type=text], input[type=date], input[type=url], input[type=password]{width:100%;padding:.5rem;border:1px solid #ccc;border-radius:8px}
        .row{display:grid;grid-template-columns:repeat(3,1fr);gap:12px}
        .row-2{display:grid;grid-template-columns:repeat(2,1fr);gap:12px}
        .actions{display:flex;gap:12px;align-items:center}
        table{width:100%;border-collapse:collapse;margin-top:18px}
        th,td{border:1px solid #e5e5e5;padding:8px;text-align:left;font-size:14px}
        th{background:#f6f6f6}
        .muted{color:#888}
        .badge{display:inline-block;padding:2px 6px;border:1px solid #ddd;border-radius:6px;margin-right:4px}
    </style>
</head>
<body>

<h1>Alumnos</h1>

<form method="post" action="<?= h($base) ?>/student/store" enctype="multipart/form-data" novalidate>
    <fieldset>
        <legend>Datos del alumno</legend>

        <div class="row">
            <div>
                <label>Nombre*</label>
                <input type="text" name="nombre" placeholder="Nombre" value="<?= oldv('nombre') ?>">
                <?= err('nombre') ?>
            </div>
            <div>
                <label>Apellido paterno*</label>
                <input type="text" name="ap_paterno" placeholder="Apellido paterno" value="<?= oldv('ap_paterno') ?>">
                <?= err('ap_paterno') ?>
            </div>
            <div>
                <label>Apellido materno*</label>
                <input type="text" name="ap_materno" placeholder="Apellido materno" value="<?= oldv('ap_materno') ?>">
                <?= err('ap_materno') ?>
            </div>
        </div>

        <div class="row-2">
            <div>
                <label>Fecha de nacimiento*</label>
                <input type="date" name="fecha_nac" value="<?= oldv('fecha_nac') ?>">
                <?= err('fecha_nac') ?>
            </div>
            <div>
                <label>Sexo*</label>
                <div class="actions">
                    <?php $sx = isset($old['sexo']) ? $old['sexo'] : ''; ?>
                    <label><input type="radio" name="sexo" value="M" <?= ($sx==='M' ? 'checked' : '') ?>> Masculino</label>
                    <label><input type="radio" name="sexo" value="F" <?= ($sx==='F' ? 'checked' : '') ?>> Femenino</label>
                    <?= err('sexo') ?>
                </div>
            </div>
        </div>

        <div class="row-2">
            <div>
                <label>Fotografía</label>
                <input type="file" name="foto" accept="image/*">
                <?= err('foto') ?>
            </div>
            <div>
                <label>Contraseña*</label>
                <input type="password" name="password" value="<?= oldv('password') ?>">
                <small>≥2 números, ≥4 letras, ≥2 símbolos (“-” o “@”), min 8 chars.</small>
                <?= err('password') ?>
            </div>
        </div>

        <label>Página personal (URL)</label>
        <input type="url" name="pagina" placeholder="https://..." value="<?= oldv('pagina') ?>">
        <?= err('pagina') ?>

        <label>Observaciones</label>
        <input type="text" name="observaciones" value="<?= oldv('observaciones') ?>">

        <label>Cursos</label>
        <?php $oldCursos = (isset($old['cursos']) && is_array($old['cursos'])) ? $old['cursos'] : array(); ?>
        <label><input type="checkbox" name="cursos[]" value="BD"    <?= in_array('BD', $oldCursos, true) ? 'checked' : '' ?>> BD</label>
        <label><input type="checkbox" name="cursos[]" value="IngSw" <?= in_array('IngSw', $oldCursos, true) ? 'checked' : '' ?>> Ing. de Sw</label>
        <label><input type="checkbox" name="cursos[]" value="Prog"  <?= in_array('Prog', $oldCursos, true) ? 'checked' : '' ?>> Programación</label>
        <?= err('cursos') ?>
    </fieldset>
    <div class="actions">
        <button type="submit">Agregar a la tabla</button>
    </div>
</form>

<hr>

<h2>Tabla de la sesión (<?= count($students) ?>)</h2>

<form method="post" action="<?= h($base) ?>/student/clear">
    <button type="submit">Limpiar tabla (sesión)</button>
</form>

<table>
    <thead>
    <tr>
        <th>Nombre</th>
        <th>Fecha nac.</th>
        <th>Sexo</th>
        <th>Foto</th>
        <th>Contraseña</th>
        <th>Página</th>
        <th>Observaciones</th>
        <th>Cursos</th>
        <th>Agregado</th>
    </tr>
    </thead>
    <tbody>
    <?php if (empty($students)): ?>
        <tr><td colspan="9" class="muted">Aún no hay registros.</td></tr>
    <?php else: foreach ($students as $s): ?>
        <tr>
            <td><?= isset($s['nombre']) ? h($s['nombre']) : '' ?></td>
            <td><?= isset($s['fecha_nac']) ? h($s['fecha_nac']) : '' ?></td>
            <td><?= isset($s['sexo']) ? h($s['sexo']) : '' ?></td>
            <td><?= isset($s['foto']) ? h($s['foto']) : '' ?></td>
            <td><?= isset($s['password']) ? h($s['password']) : '' ?></td>
            <td><?php if (!empty($s['pagina'])): ?><a href="<?= h($s['pagina']) ?>" target="_blank">link</a><?php endif; ?></td>
            <td><?= isset($s['observaciones']) ? h($s['observaciones']) : '' ?></td>
            <td>
                <?php if (isset($s['cursos']) && is_array($s['cursos'])): foreach ($s['cursos'] as $c): ?>
                    <span class="badge"><?= h($c) ?></span>
                <?php endforeach; endif; ?>
            </td>
            <td><?= isset($s['ts']) ? h($s['ts']) : '' ?></td>
        </tr>
    <?php endforeach; endif; ?>
    </tbody>
</table>

</body>
</html>

