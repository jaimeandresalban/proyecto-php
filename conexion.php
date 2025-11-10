<?php
$servidor = "localhost";
$usuario = "root";
$password = "";  // En producción usar variables de entorno
$basedatos = "sistema_estudiantes";

$conexion = new mysqli($servidor, $usuario, $password, $basedatos);

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

$conexion->set_charset("utf8mb4");
?>