<?php
require_once __DIR__ . '/includes/auth.php';
if (current_user()) { header('Location: index.php'); exit; }

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario  = trim($_POST['usuario'] ?? '');
    $password = $_POST['password'] ?? '';
    if (login($usuario, $password)) { header('Location: index.php'); exit; }
    $err = 'Usuario o contraseña incorrectos.';
}
?><!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Acceso · <?= e(APP_NAME) ?></title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body class="loginbody">
  <form class="loginCard" method="post" autocomplete="on">
    <div class="brand">
      <img src="assets/logo.png" alt="MGEP">
      <div><h1>Planta Norte · MES</h1><div class="s">Fabrika Konektatua · acceso</div></div>
    </div>
    <h2>Iniciar sesión</h2>
    <div class="fld"><label>Usuario</label><input name="usuario" autocomplete="username" required autofocus></div>
    <div class="fld"><label>Contraseña</label><input name="password" type="password" autocomplete="current-password" required></div>
    <button class="btn" type="submit">Entrar</button>
    <?php if ($err): ?><div class="loginErr"><?= e($err) ?></div><?php endif; ?>
    <div class="hint"><b>Usuarios de demostración</b> (contraseña <code>1234</code>, admin <code>admin</code>):
      operario · calidad · manto · jefa · admin</div>
  </form>
</body>
</html>
