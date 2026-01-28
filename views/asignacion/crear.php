<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Asignar Alumno a Curso</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header bg-success text-white">
                        <h3><i class="fas fa-user-plus"></i> Asignar Alumno a Curso</h3>
                    </div>
                    <div class="card-body">
                        
                        <?php if(isset($mensaje) && $mensaje): ?>
                            <div class="alert alert-<?= $tipo ?> alert-dismissible fade show">
                                <?= htmlspecialchars($mensaje) ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST" action="?action=crearAsignacion">
                            
                            <div class="mb-3">
                                <label for="id_alumno" class="form-label">
                                    <i class="fas fa-user"></i> Seleccionar Alumno *
                                </label>
                                <select class="form-select" id="id_alumno" name="id_alumno" required>
                                    <option value="">-- Seleccione un alumno --</option>
                                    <?php if(!empty($alumnos)): ?>
                                        <?php foreach($alumnos as $alumno): ?>
                                            <option value="<?= $alumno['id'] ?>">
                                                <?= htmlspecialchars($alumno['apellido'] . ', ' . $alumno['nombre']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label for="id_curso" class="form-label">
                                    <i class="fas fa-book"></i> Seleccionar Curso *
                                </label>
                                <select class="form-select" id="id_curso" name="id_curso" required>
                                    <option value="">-- Seleccione un curso --</option>
                                    <?php if(!empty($cursos)): ?>
                                        <?php foreach($cursos as $curso): ?>
                                            <option value="<?= $curso['id_curso'] ?>">
                                                [<?= htmlspecialchars($curso['codigo_curso']) ?>] 
                                                <?= htmlspecialchars($curso['nombre_curso']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>
                            
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-success btn-lg">
                                    <i class="fas fa-check"></i> Asignar
                                </button>
                                <a href="?action=listarAsignaciones" class="btn btn-secondary">
                                    <i class="fas fa-list"></i> Ver Asignaciones
                                </a>
                                <a href="index.php" class="btn btn-outline-secondary">
                                    <i class="fas fa-home"></i> Volver al Inicio
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>