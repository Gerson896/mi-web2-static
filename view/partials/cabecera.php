<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($titulo) ?> · Web 2</title>
  <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
<header class="barra">
  <a class="marca" href="index.php">Web 2 / Usuarios</a>
  <?php if (isset($_SESSION['usuario_id'])): ?>
    <form class="sesion" method="post" action="index.php?action=logout">
      <?= campoCsrf() ?>
      <span><?= e($_SESSION['usuario']) ?></span>
      <button class="secundario">Cerrar sesión</button>
    </form>
  <?php endif; ?>
</header>
<main>
  <?php if ($mensaje): ?>
    <p class="mensaje <?= e($mensaje['tipo']) ?>" role="status"><?= e($mensaje['texto']) ?></p>
  <?php endif; ?>
