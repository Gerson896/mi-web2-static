<?php
// Conexión a MySQL/MariaDB. Los valores por defecto son los de XAMPP;
// se pueden cambiar con variables de entorno.

function conectar(): mysqli
{
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    $conexion = new mysqli(
        getenv('DB_HOST') ?: 'localhost',
        getenv('DB_USER') ?: 'root',
        getenv('DB_PASS') ?: '',
        getenv('DB_NAME') ?: 'web2',
        (int) (getenv('DB_PORT') ?: 3306)
    );
    $conexion->set_charset('utf8mb4');

    return $conexion;
}
