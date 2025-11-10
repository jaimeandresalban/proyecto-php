<?php
include 'conexion.php';

$sql = "SELECT * FROM estudiantes ORDER BY fecha_registro DESC";
$resultado = $conexion->query($sql);

if ($resultado->num_rows > 0) {
    echo '<div class="table-responsive">';
    echo '<table class="table table-hover">';
    echo '<thead class="table-dark">';
    echo '<tr>';
    echo '<th>Nombre</th>';
    echo '<th>Email</th>';
    echo '<th>Carrera</th>';
    echo '<th>Semestre</th>';
    echo '<th>Acciones</th>';
    echo '</tr>';
    echo '</thead>';
    echo '<tbody>';
    
    while($fila = $resultado->fetch_assoc()) {
        echo '<tr>';
        echo '<td>' . htmlspecialchars($fila['nombre']) . '</td>';
        echo '<td>' . htmlspecialchars($fila['email']) . '</td>';
        echo '<td>' . htmlspecialchars($fila['carrera']) . '</td>';
        echo '<td>' . $fila['semestre'] . '</td>';
        echo '<td>';
        echo '<a href="editar.php?id=' . $fila['id'] . '" class="btn btn-sm btn-warning me-1">✏️ Editar</a>';
        echo '<a href="eliminar.php?id=' . $fila['id'] . '" class="btn btn-sm btn-danger" onclick="return confirm(\'¿Estás seguro de eliminar este estudiante?\')">🗑️ Eliminar</a>';
        echo '</td>';
        echo '</tr>';
    }
    
    echo '</tbody>';
    echo '</table>';
    echo '</div>';
} else {
    echo '<div class="alert alert-info text-center">';
    echo '<h5>📭 No hay estudiantes registrados</h5>';
    echo '<p class="mb-0">Comienza agregando el primer estudiante usando el formulario.</p>';
    echo '</div>';
}

$conexion->close();
?>