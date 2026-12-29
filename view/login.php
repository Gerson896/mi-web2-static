<section class="tarjeta estrecha">
  <h1>Iniciar sesión</h1>
  <form class="campos" method="post" action="index.php?action=login">
    <?= campoCsrf() ?>
    <label for="usuario">Usuario</label>
    <input id="usuario" name="usuario" autocomplete="username" required autofocus>
    <label for="password">Contraseña</label>
    <input id="password" name="password" type="password" autocomplete="current-password" required>
    <button>Ingresar</button>
  </form>
</section>
