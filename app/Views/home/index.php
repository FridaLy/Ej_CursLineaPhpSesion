<?php
$base = isset($base) ? $base : rtrim(dirname(isset($_SERVER['SCRIPT_NAME']) ? $_SERVER['SCRIPT_NAME'] : ''), '/');
function h($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Inicio</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        :root { --primary:#d40202; }
        *{box-sizing:border-box;}
        body{font-family:system-ui,-apple-system,Segoe UI,Roboto,Arial;min-height:100vh;margin:0;display:grid;place-items:center;background:#fafafa;}
        .card{max-width:680px;width:92%;background:#fff;border:1px solid #eee;border-radius:16px;padding:28px 24px;box-shadow:0 6px 24px rgba(0,0,0,.06);}
        h1{margin:0 0 8px;font-size:28px;}
        p{margin:0 0 18px;color:#555;}
        .actions{display:flex;gap:12px;flex-wrap:wrap;margin-top:10px}
        a.btn{display:inline-block;padding:10px 16px;border-radius:999px;text-decoration:none;border:1px solid var(--primary);}
        a.btn.primary{background:var(--primary);color:#fff;border-color:var(--primary);}
        a.btn.ghost{color:var(--primary);background:#fff;}
        .hint{font-size:13px;color:#888;margin-top:8px}
    </style>
</head>
<body>
<main class="card">
    <h1>Bienvenido</h1>
    <p>Este es un ejercicio en PHP MVC (sin BD) que guarda los registros en sesión.</p>
    <div class="actions">
        <a class="btn primary" href="<?= h($base) ?>/alumnos">Ir al formulario de alumnos</a>
    </div>
</main>
</body>
</html>
