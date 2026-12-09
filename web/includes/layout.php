<?php
// Cabecera + menú (según rol) y pie. Incluir después de auth.php.
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/consultas.php';   // consultas de varias tablas ya hechas

function render_header(string $pageKey, string $title): void {
    $u = current_user();
    ?><!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?> · <?= e(APP_NAME) ?></title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="appbar">
  <img src="assets/logo.png" alt="MGEP">
  <div class="t"><h1><?= e(APP_NAME) ?></h1><div class="s">Fabrika Konektatua · Fase 3</div></div>
  <div class="user">
    <div class="who"><b><?= e($u['nombre']) ?></b><span><?= e(ucfirst($u['rol'])) ?></span></div>
    <a class="btn ghost sm" href="logout.php">Salir</a>
  </div>
</header>
<nav class="menu">
<?php foreach (PAGES as $key => $label): if (can_see($key)):
        $href = $key === 'index' ? 'index.php' : $key . '.php';
        $active = $key === $pageKey ? ' class="active"' : ''; ?>
  <a href="<?= $href ?>"<?= $active ?>><?= e($label) ?></a>
<?php endif; endforeach; ?>
</nav>
<main class="wrap">
<?php
}

function render_footer(): void {
    ?></main>
<footer class="foot">MGEP · ASIR · Fabrika Konektatua · Fase 3 — esqueleto base para el alumnado</footer>
</body>
</html>
<?php
}
