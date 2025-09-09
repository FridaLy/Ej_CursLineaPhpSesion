<?php
$title   = isset($title)   ? $title   : 'App';
$content = isset($content) ? $content : '';
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></title>
    <style>/* tus estilos */</style>
</head>
<body>
<div class="container">
    <?= $content /* ya viene definido arriba */ ?>
</div>
</body>
</html>
