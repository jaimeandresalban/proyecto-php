<?php
include 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    $carrera = trim($_POST['carrera']);
    $semestre = intval($_POST['semestre']);
    $edad = !empty($_POST['edad']) ? intval($_POST['edad']) : NULL;
    $telefono = !empty($_POST['telefono']) ? trim($_POST['telefono']) : NULL;

    // Validaciones básicas
    if (empty($nombre) || empty($email) || empty($carrera) || empty($semestre)) {
        header("Location: index.php?error=campos_vacios");
        exit();
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: index.php?error=email_invalido");
        exit();
    }

    // Insertar en la base de datos
    $sql = "INSERT INTO estudiantes (nombre, email, carrera, semestre, edad, telefono) 
            VALUES (?, ?, ?, ?, ?, ?)";
    
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("sssiis", $nombre, $email, $carrera, $semestre, $edad, $telefono);
    
    if ($stmt->execute()) {
        header("Location: index.php?success=1");
    } else {
        // Verificar si es error de email duplicado
        if ($conexion->errno == 1062) {
            header("Location: index.php?error=email_duplicado");
        } else {
            header("Location: index.php?error=1");
        }
    }
    
    $stmt->close();
    $conexion->close();
} else {
    header("Location: index.php");
}
?>