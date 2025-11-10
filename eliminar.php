<?php
include 'database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id'])) {
    $id = intval($_POST['id']);
    
    try {
        // Marcar como inactivo en lugar de eliminar
        $stmt = $pdo->prepare("UPDATE estudiantes SET activo = FALSE WHERE id = ?");
        $stmt->execute([$id]);
        
        // Redirigir con mensaje de éxito
        header("Location: index.php?success=eliminado");
        exit();
        
    } catch(PDOException $e) {
        header("Location: index.php?error=eliminar");
        exit();
    }
} else {
    // Si alguien intenta acceder directamente
    header("Location: index.php");
    exit();
}
?>