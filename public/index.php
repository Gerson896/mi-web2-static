<?php
// Punto de entrada: sesión, seguridad y reparto de acciones.

require_once __DIR__ . '/../model/conexion.php';
require_once __DIR__ . '/../model/usuarioModel.php';
require_once __DIR__ . '/../controller/usuarioController.php';

session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));

/** Escapa texto para mostrarlo en HTML. */
function e(mixed $texto): string
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}

function campoCsrf(): string
{
    return '<input type="hidden" name="csrf" value="' . e($_SESSION['csrf']) . '">';
}

// acción => [método HTTP => función del controlador]
$rutas = [
    'list'   => ['GET' => 'listar'],
    'form'   => ['GET' => 'mostrarFormulario'],
    'create' => ['POST' => 'crear'],
    'edit'   => ['POST' => 'editar'],
    'delete' => ['POST' => 'eliminar'],
    'login'  => ['GET' => 'mostrarLogin', 'POST' => 'login'],
    'logout' => ['POST' => 'logout'],
];

$accion = $_GET['action'] ?? 'list';
$metodo = $_SERVER['REQUEST_METHOD'];

if (!is_string($accion) || !isset($rutas[$accion])) {
    http_response_code(404);
    exit('Página no encontrada.');
}
if (!isset($rutas[$accion][$metodo])) {
    http_response_code(405);
    exit('Método no permitido.');
}
if ($metodo === 'POST' && !hash_equals($_SESSION['csrf'], (string) ($_POST['csrf'] ?? ''))) {
    http_response_code(403);
    exit('El formulario caducó. Vuelve atrás y recarga la página.');
}
if ($accion !== 'login' && !isset($_SESSION['usuario_id'])) {
    header('Location: index.php?action=login');
    exit;
}

try {
    $controlador = new UsuarioController(new UsuarioModel(conectar()));
    $controlador->{$rutas[$accion][$metodo]}();
} catch (mysqli_sql_exception $e) {
    error_log($e->getMessage());
    http_response_code(500);
    exit('No fue posible conectar con la base de datos.');
}
