<?php
include 'conexion.php';

// Obtener el ID del estudiante a eliminar
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id > 0) {
    // Eliminar el estudiante
    $sql = "DELETE FROM estudiantes WHERE id = ?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        header("Location: index.php?success=eliminado");
    } else {
        header("Location: index.php?error=eliminacion");
    }
    
    $stmt->close();
} else {
    header("Location: index.php");
}

$conexion->close();
?>