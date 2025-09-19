<?php
// controller/usuarioController.php
require_once __DIR__ . "/../model/usuarioModel.php";
require_once __DIR__ . "/../model/conexion.php";

class UsuarioController {
    private $model;
    public function __construct() {
        global $conexion;
        $this->model = new UsuarioModel($conexion);
    }

    public function crear() {
        $nombre = trim($_POST['nombre'] ?? '');
        if ($nombre === '') {
            $_SESSION['msg'] = "Nombre vacío";
            header("Location: /public/index.php?action=form");
            exit;
        }
        $this->model->crear(htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8'));
        $_SESSION['msg'] = "Usuario registrado.";
        header("Location: /public/index.php?action=list");
    }

    public function listar() {
        $usuarios = $this->model->listar();
        require __DIR__ . "/../view/lista.php";
    }

    public function showForm($id = null) {
        $user = null;
        if ($id) $user = $this->model->obtenerPorId((int)$id);
        require __DIR__ . "/../view/formulario.php";
    }

    public function editar() {
        $id = (int)($_POST['id'] ?? 0);
        $nombre = trim($_POST['nombre'] ?? '');
        if ($id && $nombre !== '') {
            $this->model->actualizar($id, htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8'));
            $_SESSION['msg'] = "Usuario actualizado.";
        }
        header("Location: /public/index.php?action=list");
    }

    public function eliminar() {
        $id = (int)($_GET['id'] ?? 0);
        if ($id) {
            $this->model->eliminar($id);
            $_SESSION['msg'] = "Usuario eliminado.";
        }
        header("Location: /public/index.php?action=list");
    }

    public function login() {
        $usuario = trim($_POST['usuario'] ?? '');
        $password = $_POST['password'] ?? '';
        $id = $this->model->verificarCredenciales($usuario, $password);
        if ($id) {
            $_SESSION['usuario'] = $usuario;
            $_SESSION['usuario_id'] = $id;
            header("Location: /public/index.php");
        } else {
            $_SESSION['msg'] = "Credenciales inválidas";
            header("Location: /public/index.php?action=login");
        }
    }

    public function logout() {
        session_unset();
        session_destroy();
        header("Location: /public/index.php?action=login");
    }
}
?>
