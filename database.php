<?php
// Configuración de conexión SIMPLIFICADA
$host = 'localhost';
$usuario = 'root';
$password = '';
$basedatos = 'estudiantes_db';

try {
    // Conexión sin clases complejas
    $pdo = new PDO("mysql:host=$host", $usuario, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Crear base de datos si no existe
    $pdo->exec("CREATE DATABASE IF NOT EXISTS $basedatos");
    $pdo->exec("USE $basedatos");
    
    // Crear tabla estudiantes
    $pdo->exec("CREATE TABLE IF NOT EXISTS estudiantes (
        id INT PRIMARY KEY AUTO_INCREMENT,
        nombre VARCHAR(100) NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        carrera VARCHAR(50) NOT NULL,
        semestre INT NOT NULL,
        edad INT,
        telefono VARCHAR(20),
        fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        activo BOOLEAN DEFAULT TRUE
    )");
    
} catch(PDOException $e) {
    // Error más descriptivo
    die("<div class='alert alert-danger'>❌ Error de base de datos: " . $e->getMessage() . "</div>");
}
?>