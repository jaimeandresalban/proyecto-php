<?php
include 'database.php';

try {
    // Total de estudiantes activos
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM estudiantes WHERE activo = TRUE");
    $total_result = $stmt->fetch(PDO::FETCH_ASSOC);
    $total = $total_result['total'] ?? 0;

    // Estudiantes por carrera
    $stmt = $pdo->query("SELECT carrera, COUNT(*) as cantidad FROM estudiantes WHERE activo = TRUE GROUP BY carrera");
    $carreras = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Promedio de semestre
    $stmt = $pdo->query("SELECT AVG(semestre) as promedio FROM estudiantes WHERE activo = TRUE");
    $promedio_result = $stmt->fetch(PDO::FETCH_ASSOC);
    $promedio = $promedio_result['promedio'] ?? 0;

    echo '<div class="row text-center">';
    
    // Total estudiantes
    echo '<div class="col-md-4 mb-3">';
    echo '<div class="card bg-light">';
    echo '<div class="card-body">';
    echo '<h3 class="text-primary">' . $total . '</h3>';
    echo '<small>Total Estudiantes</small>';
    echo '</div>';
    echo '</div>';
    echo '</div>';
    
    // Promedio semestre
    echo '<div class="col-md-4 mb-3">';
    echo '<div class="card bg-light">';
    echo '<div class="card-body">';
    echo '<h3 class="text-success">' . ($promedio ? number_format($promedio, 1) : '0.0') . '</h3>';
    echo '<small>Promedio Semestre</small>';
    echo '</div>';
    echo '</div>';
    echo '</div>';
    
    // Carreras
    echo '<div class="col-md-4 mb-3">';
    echo '<div class="card bg-light">';
    echo '<div class="card-body">';
    echo '<h3 class="text-info">' . count($carreras) . '</h3>';
    echo '<small>Carreras Activas</small>';
    echo '</div>';
    echo '</div>';
    echo '</div>';
    
    echo '</div>';

    // Distribución por carrera
    if (count($carreras) > 0 && $total > 0) {
        echo '<div class="mt-3">';
        echo '<h6>📈 Distribución por Carrera:</h6>';
        foreach ($carreras as $carrera) {
            $porcentaje = ($carrera['cantidad'] / $total) * 100;
            echo '<div class="mb-2">';
            echo '<small><strong>' . htmlspecialchars($carrera['carrera']) . '</strong> (' . $carrera['cantidad'] . ' - ' . number_format($porcentaje, 1) . '%)</small>';
            echo '<div class="progress" style="height: 8px;">';
            echo '<div class="progress-bar" role="progressbar" style="width: ' . $porcentaje . '%"></div>';
            echo '</div>';
            echo '</div>';
        }
        echo '</div>';
    } else {
        echo '<div class="text-center text-muted">';
        echo '<small>No hay datos de distribución disponibles</small>';
        echo '</div>';
    }
    
} catch(PDOException $e) {
    echo '<div class="alert alert-warning">';
    echo '<small>⚠️ Las estadísticas no están disponibles temporalmente</small>';
    echo '</div>';
}
?>