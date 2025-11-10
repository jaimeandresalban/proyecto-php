<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Registro de Estudiantes</title>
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
            margin-bottom: 20px;
        }
        .btn-primary { 
            background: linear-gradient(45deg, #667eea, #764ba2); 
            border: none; 
        }
        .student-card { 
            background: white;
            border-left: 5px solid #667eea;
            transition: transform 0.2s;
        }
        .student-card:hover {
            transform: translateY(-5px);
        }
        .header-section {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
            color: white;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header-section text-center">
            <h1 class="display-4">🎓 Sistema de Registro de Estudiantes</h1>
            <p class="lead">Desarrollado con PHP, MySQL y Bootstrap</p>
            <small>Por: [Andrés Albán] - Estudiante de Desarrollo de Software</small>
        </div>

        <div class="row">
            <!-- Formulario de Registro -->
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">📝 Registrar Nuevo Estudiante</h4>
                    </div>
                    <div class="card-body">
                        <?php if (isset($_GET['success']) && $_GET['success'] == '1'): ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                ✅ <strong>¡Éxito!</strong> Estudiante registrado correctamente.
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <?php if (isset($_GET['success']) && $_GET['success'] == 'eliminado'): ?>
                            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                                🗑️ <strong>¡Estudiante eliminado exitosamente!</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <?php if (isset($_GET['error'])): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                ❌ <strong>Error:</strong> No se pudo registrar el estudiante.
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <form action="guardar.php" method="POST">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="nombre" class="form-label">Nombre completo *</label>
                                    <input type="text" class="form-control" id="nombre" name="nombre" required 
                                           placeholder="Ej: Juan Pérez García">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label">Email *</label>
                                    <input type="email" class="form-control" id="email" name="email" required 
                                           placeholder="Ej: juan@universidad.edu">
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="carrera" class="form-label">Carrera *</label>
                                    <select class="form-select" id="carrera" name="carrera" required>
                                        <option value="">Selecciona una carrera</option>
                                        <option value="Desarrollo de Software">Desarrollo de Software</option>
                                        <option value="Turismo">Turismo</option>
                                        <option value="Diseño de Modas">Diseño de Modas</option>
                                        <option value="Marketing">Marketing</option>
                                        <option value="Arte Culinario">Arte Culinario</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="semestre" class="form-label">Semestre *</label>
                                    <input type="number" class="form-control" id="semestre" name="semestre" 
                                           min="1" max="12" required placeholder="Ej: 5">
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="edad" class="form-label">Edad</label>
                                    <input type="number" class="form-control" id="edad" name="edad" 
                                           min="16" max="50" placeholder="Ej: 21">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="telefono" class="form-label">Teléfono</label>
                                    <input type="tel" class="form-control" id="telefono" name="telefono" 
                                           placeholder="Ej: 555-123-4567">
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-primary btn-lg w-100">
                                🚀 Registrar Estudiante
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Lista de Estudiantes -->
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h4 class="mb-0">👥 Estudiantes Registrados</h4>
                    </div>
                    <div class="card-body">
                        <?php include 'mostrar.php'; ?>
                    </div>
                </div>

                <!-- Estadísticas -->
                <div class="card mt-4">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0">📊 Estadísticas</h5>
                    </div>
                    <div class="card-body">
                        <?php include 'estadisticas.php'; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>