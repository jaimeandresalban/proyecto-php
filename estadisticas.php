<?php
include 'conexion.php';

// Total de estudiantes
$sql_total = "SELECT COUNT(*) as total FROM estudiantes";
$resultado_total = $conexion->query($sql_total);
$total_estudiantes = $resultado_total->fetch_assoc()['total'];

// Estudiantes por carrera
$sql_carreras = "SELECT carrera, COUNT(*) as cantidad FROM estudiantes GROUP BY carrera";
$resultado_carreras = $conexion->query($sql_carreras);

// Promedio de edad
$sql_edad = "SELECT AVG(edad) as promedio_edad FROM estudiantes WHERE edad IS NOT NULL";
$resultado_edad = $conexion->query($sql_edad);
$promedio_edad = $resultado_edad->fetch_assoc()['promedio_edad'];

// Semestre más común
$sql_semestre = "SELECT semestre, COUNT(*) as cantidad FROM estudiantes GROUP BY semestre ORDER BY cantidad DESC LIMIT 1";
$resultado_semestre = $conexion->query($sql_semestre);
$semestre_comun = $resultado_semestre->fetch_assoc();

echo '<div class="row text-center">';
echo '<div class="col-md-6 mb-3">';
echo '<div class="card bg-light">';
echo '<div class="card-body">';
echo '<h3 class="text-primary">' . $total_estudiantes . '</h3>';
echo '<p class="mb-0">Total Estudiantes</p>';
echo '</div>';
echo '</div>';
echo '</div>';

echo '<div class="col-md-6 mb-3">';
echo '<div class="card bg-light">';
echo '<div class="card-body">';
echo '<h3 class="text-success">' . ($promedio_edad ? round($promedio_edad, 1) : 'N/A') . '</h3>';
echo '<p class="mb-0">Edad Promedio</p>';
echo '</div>';
echo '</div>';
echo '</div>';
echo '</div>';

if ($resultado_carreras->num_rows > 0) {
    echo '<h6 class="mt-3">📈 Estudiantes por Carrera:</h6>';
    echo '<div class="list-group">';
    while($carrera = $resultado_carreras->fetch_assoc()) {
        echo '<div class="list-group-item d-flex justify-content-between align-items-center">';
        echo htmlspecialchars($carrera['carrera']);
        echo '<span class="badge bg-primary rounded-pill">' . $carrera['cantidad'] . '</span>';
        echo '</div>';
    }
    echo '</div>';
}

if ($semestre_comun) {
    echo '<div class="mt-3 p-3 bg-light rounded">';
    echo '<h6>📊 Semestre más común:</h6>';
    echo '<p class="mb-0">Semestre ' . $semestre_comun['semestre'] . ' con ' . $semestre_comun['cantidad'] . ' estudiantes</p>';
    echo '</div>';
}

$conexion->close();
?>