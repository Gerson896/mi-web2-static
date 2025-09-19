<!-- view/login.php -->
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Login</title>
  <link rel="stylesheet" href="/public/css/estilos.css">
</head>
<body>
<main>
  <?php if (!empty($_SESSION['msg'])) { echo '<p role="alert">'.htmlspecialchars($_SESSION['msg']).'</p>'; unset($_SESSION['msg']); } ?>
  <form method="post" action="/public/index.php?action=login" aria-label="Formulario de acceso">
    <label for="usuario">Usuario (nombre)</label>
    <input id="usuario" name="usuario" required>
    <label for="password">Password</label>
    <input id="password" name="password" type="password" required>
    <button type="submit">Ingresar</button>
  </form>
</main>
</body>
</html>
