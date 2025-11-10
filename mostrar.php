<?php
include 'database.php';

try {
    $stmt = $pdo->query("SELECT * FROM estudiantes WHERE activo = TRUE ORDER BY fecha_registro DESC");
    $estudiantes = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if ($estudiantes && count($estudiantes) > 0) {
        echo '<div class="table-responsive">';
        echo '<table class="table table-hover">';
        echo '<thead class="table-dark">';
        echo '<tr>';
        echo '<th>Nombre</th>';
        echo '<th>Email</th>';
        echo '<th>Carrera</th>';
        echo '<th>Sem</th>';
        echo '<th>Registro</th>';
        echo '<th>Acciones</th>';
        echo '</tr>';
        echo '</thead>';
        echo '<tbody>';
        
        foreach ($estudiantes as $estudiante) {
            echo '<tr class="student-card">';
            echo '<td><strong>' . htmlspecialchars($estudiante['nombre']) . '</strong>';
            if ($estudiante['edad']) {
                echo '<br><small class="text-muted">Edad: ' . $estudiante['edad'] . '</small>';
            }
            echo '</td>';
            echo '<td>' . htmlspecialchars($estudiante['email']) . '</td>';
            echo '<td>' . htmlspecialchars($estudiante['carrera']) . '</td>';
            echo '<td><span class="badge bg-primary">' . $estudiante['semestre'] . '</span></td>';
            echo '<td><small class="text-muted">' . date('d/m/Y', strtotime($estudiante['fecha_registro'])) . '</small></td>';
            
            // BOTÓN ELIMINAR
            echo '<td>';
            echo '<form action="eliminar.php" method="POST" style="display: inline;">';
            echo '<input type="hidden" name="id" value="' . $estudiante['id'] . '">';
            echo '<button type="submit" class="btn btn-danger btn-sm" onclick="return confirm(\'¿Estás seguro de eliminar a ' . htmlspecialchars($estudiante['nombre']) . '?\')">';
            echo '🗑️ Eliminar';
            echo '</button>';
            echo '</form>';
            echo '</td>';
            
            echo '</tr>';
        }
        
        echo '</tbody>';
        echo '</table>';
        echo '</div>';
        
        echo '<div class="text-center mt-3">';
        echo '<span class="badge bg-secondary">Total: ' . count($estudiantes) . ' estudiantes</span>';
        echo '</div>';
        
    } else {
        echo '<div class="text-center py-4">';
        echo '<div class="text-muted">';
        echo '<h5>📭 No hay estudiantes registrados</h5>';
        echo '<p>Usa el formulario para registrar el primer estudiante.</p>';
        echo '</div>';
        echo '</div>';
    }
    
} catch(PDOException $e) {
    echo '<div class="alert alert-warning">';
    echo '⚠️ Error al cargar estudiantes: ' . $e->getMessage();
    echo '</div>';
}
?>