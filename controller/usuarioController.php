<?php
// Recibe las acciones del enrutador, valida los datos y elige la vista.

class UsuarioController
{
    private const ERROR_DUPLICADO = 1062;

    public function __construct(private UsuarioModel $model)
    {
    }

    public function listar(): void
    {
        $busqueda = trim($_GET['q'] ?? '');
        $this->vista('lista', [
            'titulo' => 'Usuarios',
            'busqueda' => $busqueda,
            'usuarios' => $this->model->listar($busqueda),
        ]);
    }

    public function mostrarFormulario(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $usuario = $id ? $this->model->obtenerPorId($id) : null;
        if ($id && !$usuario) {
            $this->redirigir('list', 'El usuario no existe.', 'error');
        }
        $this->vista('formulario', [
            'titulo' => $usuario ? 'Editar usuario' : 'Registrar usuario',
            'usuario' => $usuario,
        ]);
    }

    public function crear(): void
    {
        $this->guardar(0);
    }

    public function editar(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        if (!$this->model->obtenerPorId($id)) {
            $this->redirigir('list', 'El usuario no existe.', 'error');
        }
        $this->guardar($id);
    }

    public function eliminar(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        if ($id === (int) $_SESSION['usuario_id']) {
            $this->redirigir('list', 'No puedes eliminar tu propia cuenta.', 'error');
        }
        $this->model->eliminar($id);
        $this->redirigir('list', 'Usuario eliminado.');
    }

    public function mostrarLogin(): void
    {
        $this->vista('login', ['titulo' => 'Iniciar sesión']);
    }

    public function login(): void
    {
        $usuario = $this->model->verificarCredenciales(trim($_POST['usuario'] ?? ''), $_POST['password'] ?? '');
        if (!$usuario) {
            $this->redirigir('login', 'Usuario o contraseña incorrectos.', 'error');
        }
        session_regenerate_id(true);
        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['usuario'] = $usuario['nombre'];
        $this->redirigir('list');
    }

    public function logout(): void
    {
        $_SESSION = [];
        session_regenerate_id(true);
        $this->redirigir('login', 'Sesión cerrada.');
    }

    private function guardar(int $id): void
    {
        $nombre = trim($_POST['nombre'] ?? '');
        $password = $_POST['password'] ?? '';
        $volver = 'form' . ($id ? "&id=$id" : '');

        if ($nombre === '' || mb_strlen($nombre) > 100) {
            $this->redirigir($volver, 'El nombre debe tener entre 1 y 100 caracteres.', 'error');
        }
        if ((!$id || $password !== '') && strlen($password) < 8) {
            $this->redirigir($volver, 'La contraseña debe tener al menos 8 caracteres.', 'error');
        }

        try {
            $id ? $this->model->actualizar($id, $nombre, $password) : $this->model->crear($nombre, $password);
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() !== self::ERROR_DUPLICADO) {
                throw $e;
            }
            $this->redirigir($volver, 'Ya existe un usuario con ese nombre.', 'error');
        }
        if ($id === (int) $_SESSION['usuario_id']) {
            $_SESSION['usuario'] = $nombre;
        }
        $this->redirigir('list', $id ? 'Usuario actualizado.' : 'Usuario registrado.');
    }

    private function vista(string $nombre, array $datos): void
    {
        $datos['mensaje'] = $_SESSION['mensaje'] ?? null;
        unset($_SESSION['mensaje']);
        extract($datos);
        require __DIR__ . '/../view/partials/cabecera.php';
        require __DIR__ . "/../view/$nombre.php";
        require __DIR__ . '/../view/partials/pie.php';
    }

    private function redirigir(string $accion, string $texto = '', string $tipo = 'exito'): never
    {
        if ($texto !== '') {
            $_SESSION['mensaje'] = ['texto' => $texto, 'tipo' => $tipo];
        }
        header("Location: index.php?action=$accion");
        exit;
    }
}
