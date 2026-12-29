<section class="tarjeta">
  <div class="titulo">
    <h1>Usuarios</h1>
    <a class="boton" href="index.php?action=form">Nuevo usuario</a>
  </div>
  <form class="buscador" method="get" role="search">
    <input type="hidden" name="action" value="list">
    <input type="search" name="q" value="<?= e($busqueda) ?>" placeholder="Buscar por nombre" aria-label="Buscar por nombre">
    <button class="secundario">Buscar</button>
  </form>
  <?php if (!$usuarios): ?>
    <p class="vacio">No hay usuarios que mostrar.</p>
  <?php else: ?>
    <div class="desplazable">
      <table>
        <thead><tr><th>Nombre</th><th>Registro</th><th>Acciones</th></tr></thead>
        <tbody>
        <?php foreach ($usuarios as $u): ?>
          <tr>
            <td><?= e($u['nombre']) ?></td>
            <td><?= e(date('d/m/Y', strtotime($u['creado_en']))) ?></td>
            <td class="acciones">
              <a class="boton secundario" href="index.php?action=form&amp;id=<?= e($u['id']) ?>">Editar</a>
              <form method="post" action="index.php?action=delete" onsubmit="return confirm('¿Eliminar este usuario?')">
                <?= campoCsrf() ?>
                <input type="hidden" name="id" value="<?= e($u['id']) ?>">
                <button class="peligro">Eliminar</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</section>
