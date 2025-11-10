<?php
include 'conexion.php';

// Obtener el ID del estudiante a editar
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    header("Location: index.php");
    exit();
}

// Obtener datos del estudiante
$sql = "SELECT * FROM estudiantes WHERE id = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows == 0) {
    header("Location: index.php");
    exit();
}

$estudiante = $resultado->fetch_assoc();
$stmt->close();

// Procesar el formulario de edición
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    $carrera = trim($_POST['carrera']);
    $semestre = intval($_POST['semestre']);
    $edad = !empty($_POST['edad']) ? intval($_POST['edad']) : NULL;
    $telefono = !empty($_POST['telefono']) ? trim($_POST['telefono']) : NULL;

    // Validaciones
    if (empty($nombre) || empty($email) || empty($carrera) || empty($semestre)) {
        $error = "Todos los campos obligatorios deben ser completados";
    } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "El formato del email no es válido";
    } else {
        // Verificar si el email ya existe en otro estudiante
        $sql_check = "SELECT id FROM estudiantes WHERE email = ? AND id != ?";
        $stmt_check = $conexion->prepare($sql_check);
        $stmt_check->bind_param("si", $email, $id);
        $stmt_check->execute();
        $resultado_check = $stmt_check->get_result();
        
        if ($resultado_check->num_rows > 0) {
            $error = "El email ya está registrado por otro estudiante";
        } else {
            // Actualizar el estudiante
            $sql_update = "UPDATE estudiantes SET nombre=?, email=?, carrera=?, semestre=?, edad=?, telefono=? WHERE id=?";
            $stmt_update = $conexion->prepare($sql_update);
            $stmt_update->bind_param("sssiisi", $nombre, $email, $carrera, $semestre, $edad, $telefono, $id);
            
            if ($stmt_update->execute()) {
                header("Location: index.php?success=editado");
                exit();
            } else {
                $error = "Error al actualizar el estudiante: " . $conexion->error;
            }
            
            $stmt_update->close();
        }
        
        $stmt_check->close();
    }
}

$conexion->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Estudiante - Sistema de Registro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); 
            min-height: 100vh;
            padding: 20px;
        }
        .card { 
            border: none; 
            border-radius: 15px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.2); 
        }
        .btn-primary { 
            background: linear-gradient(45deg, #667eea, #764ba2); 
            border: none; 
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header bg-warning text-dark">
                        <h4 class="mb-0">✏️ Editar Estudiante</h4>
                    </div>
                    <div class="card-body">
                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                ❌ <strong>Error:</strong> <?php echo $error; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="nombre" class="form-label">Nombre completo *</label>
                                    <input type="text" class="form-control" id="nombre" name="nombre" required 
                                           value="<?php echo htmlspecialchars($estudiante['nombre']); ?>">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label">Email *</label>
                                    <input type="email" class="form-control" id="email" name="email" required 
                                           value="<?php echo htmlspecialchars($estudiante['email']); ?>">
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="carrera" class="form-label">Carrera *</label>
                                    <select class="form-select" id="carrera" name="carrera" required>
                                        <option value="">Selecciona una carrera</option>
                                        <option value="Desarrollo de Software" <?php echo $estudiante['carrera'] == 'Desarrollo de Software' ? 'selected' : ''; ?>>Desarrollo de Software</option>
                                        <option value="Turismo" <?php echo $estudiante['carrera'] == 'Turismo' ? 'selected' : ''; ?>>Turismo</option>
                                        <option value="Diseño de Modas" <?php echo $estudiante['carrera'] == 'Diseño de Modas' ? 'selected' : ''; ?>>Diseño de Modas</option>
                                        <option value="Marketing" <?php echo $estudiante['carrera'] == 'Marketing' ? 'selected' : ''; ?>>Marketing</option>
                                        <option value="Arte Culinario" <?php echo $estudiante['carrera'] == 'Arte Culinario' ? 'selected' : ''; ?>>Arte Culinario</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="semestre" class="form-label">Semestre *</label>
                                    <input type="number" class="form-control" id="semestre" name="semestre" 
                                           min="1" max="12" required 
                                           value="<?php echo $estudiante['semestre']; ?>">
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="edad" class="form-label">Edad</label>
                                    <input type="number" class="form-control" id="edad" name="edad" 
                                           min="16" max="50" 
                                           value="<?php echo $estudiante['edad']; ?>">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="telefono" class="form-label">Teléfono</label>
                                    <input type="tel" class="form-control" id="telefono" name="telefono" 
                                           value="<?php echo htmlspecialchars($estudiante['telefono']); ?>">
                                </div>
                            </div>
                            
                            <div class="d-flex justify-content-between">
                                <a href="index.php" class="btn btn-secondary">← Volver</a>
                                <button type="submit" class="btn btn-warning">💾 Guardar Cambios</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>