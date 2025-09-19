<?php
// public/index.php
session_start();
require_once __DIR__ . "/../controller/usuarioController.php";
require_once __DIR__ . "/../model/conexion.php";

$controller = new UsuarioController();

$action = $_GET['action'] ?? 'home';

switch($action) {
    case 'create':
        $controller->crear();
        break;
    case 'list':
        $controller->listar();
        break;
    case 'form':
        $id = isset($_GET['id']) ? (int)$_GET['id'] : null;
        $controller->showForm($id);
        break;
    case 'edit':
        $controller->editar();
        break;
    case 'delete':
        $controller->eliminar();
        break;
    case 'login':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') $controller->login();
        else require __DIR__ . "/../view/login.php";
        break;
    case 'logout':
        $controller->logout();
        break;
    default:
        // home protegido
        if (!isset($_SESSION['usuario'])) {
            header("Location: /public/index.php?action=login");
            exit;
        }
        require __DIR__ . "/../view/lista.php";
}
?>
