<!-- view/formulario.php -->
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Formulario Usuario</title>
  <link rel="stylesheet" href="/public/css/estilos.css">
</head>
<body>
<header role="banner">
  <h1>Formulario</h1>
  <nav role="navigation" aria-label="Principal">
    <a href="/public/index.php?action=list">Lista</a>
    <a href="/public/index.php?action=logout">Cerrar sesión</a>
  </nav>
</header>

<main role="main">
  <?php if (!empty($_SESSION['msg'])) { echo '<p role="status">'.htmlspecialchars($_SESSION['msg']).'</p>'; unset($_SESSION['msg']); } ?>
  <section aria-labelledby="form-title">
    <h2 id="form-title"><?= isset($user) ? "Editar usuario" : "Registrar usuario" ?></h2>
    <form method="post" action="/public/index.php?action=<?= isset($user) ? 'edit' : 'create' ?>" novalidate>
      <?php if (isset($user)): ?>
        <input type="hidden" name="id" value="<?= htmlspecialchars($user['id']) ?>">
      <?php endif; ?>
      <label for="nombre">Nombre</label>
      <input id="nombre" name="nombre" type="text" maxlength="100" required aria-required="true" value="<?= isset($user) ? htmlspecialchars($user['nombre']) : '' ?>">
      <button type="submit"><?= isset($user) ? "Actualizar" : "Registrar" ?></button>
    </form>
  </section>
</main>

<footer role="contentinfo">
  <p>Proyecto Web2</p>
</footer>
</body>
</html>
