<?php
include 'database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Obtener y limpiar datos del formulario
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    $carrera = trim($_POST['carrera']);
    $semestre = intval($_POST['semestre']);
    $edad = isset($_POST['edad']) && !empty($_POST['edad']) ? intval($_POST['edad']) : NULL;
    $telefono = isset($_POST['telefono']) && !empty($_POST['telefono']) ? trim($_POST['telefono']) : NULL;

    // Validaciones básicas
    $errores = [];
    
    if (empty($nombre)) {
        $errores[] = "El nombre es requerido";
    }
    
    if (empty($email)) {
        $errores[] = "El email es requerido";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errores[] = "El email no es válido";
    }
    
    if (empty($carrera)) {
        $errores[] = "La carrera es requerida";
    }
    
    if (empty($semestre) || $semestre < 1 || $semestre > 12) {
        $errores[] = "El semestre debe ser entre 1 y 12";
    }

    // Si hay errores, redirigir
    if (!empty($errores)) {
        header("Location: index.php?error=datos_invalidos");
        exit();
    }

    try {
        // Insertar estudiante en la base de datos
        $stmt = $pdo->prepare("INSERT INTO estudiantes (nombre, email, carrera, semestre, edad, telefono) 
                              VALUES (?, ?, ?, ?, ?, ?)");
        
        if ($stmt->execute([$nombre, $email, $carrera, $semestre, $edad, $telefono])) {
            header("Location: index.php?success=1");
            exit();
        } else {
            header("Location: index.php?error=insercion_fallida");
            exit();
        }
        
    } catch(PDOException $e) {
        // Manejar errores específicos
        if ($e->getCode() == 23000) {
            header("Location: index.php?error=email_duplicado");
        } else {
            header("Location: index.php?error=bd_error&mensaje=" . urlencode($e->getMessage()));
        }
        exit();
    }
} else {
    // Si alguien intenta acceder directamente, redirigir al index
    header("Location: index.php");
    exit();
}
?>