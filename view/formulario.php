<section class="tarjeta estrecha">
  <h1><?= e($titulo) ?></h1>
  <form class="campos" method="post" action="index.php?action=<?= $usuario ? 'edit' : 'create' ?>">
    <?= campoCsrf() ?>
    <?php if ($usuario): ?>
      <input type="hidden" name="id" value="<?= e($usuario['id']) ?>">
    <?php endif; ?>
    <label for="nombre">Nombre</label>
    <input id="nombre" name="nombre" maxlength="100" required value="<?= e($usuario['nombre'] ?? '') ?>">
    <label for="password">Contraseña</label>
    <input id="password" name="password" type="password" minlength="8" autocomplete="new-password"
           aria-describedby="ayuda" <?= $usuario ? '' : 'required' ?>>
    <small id="ayuda"><?= $usuario ? 'Déjala vacía para conservar la actual.' : 'Mínimo 8 caracteres.' ?></small>
    <div class="acciones">
      <button><?= $usuario ? 'Guardar cambios' : 'Registrar' ?></button>
      <a class="boton secundario" href="index.php">Cancelar</a>
    </div>
  </form>
</section>
