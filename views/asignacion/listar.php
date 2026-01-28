<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Asignaciones</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .table-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .btn-action {
            width: 35px;
            height: 35px;
            padding: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <div class="card shadow-lg">
            <div class="card-header table-header text-white py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h3 class="mb-1">
                            <i class="fas fa-link"></i> Lista de Asignaciones
                        </h3>
                        <small>Total de asignaciones: <?= count($asignaciones) ?></small>
                    </div>
                    <div>
                        <a href="?action=crearAsignacion" class="btn btn-light">
                            <i class="fas fa-plus"></i> Nueva Asignación
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="card-body p-0">
                <?php if(empty($asignaciones)): ?>
                    <div class="alert alert-info m-4">
                        <i class="fas fa-info-circle"></i> No hay asignaciones registradas todavía.
                        <a href="?action=crearAsignacion" class="alert-link">Crear la primera asignación</a>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover table-striped mb-0">
                            <thead class="table-dark">
                                <tr>
                                    <th width="5%" class="text-center">#</th>
                                    <th width="30%">
                                        <i class="fas fa-user"></i> Alumno
                                    </th>
                                    <th width="15%">
                                        <i class="fas fa-id-badge"></i> Código Curso
                                    </th>
                                    <th width="35%">
                                        <i class="fas fa-book"></i> Nombre del Curso
                                    </th>
                                    <th width="15%" class="text-center">
                                        <i class="fas fa-cog"></i> Acciones
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $contador = 1;
                                foreach($asignaciones as $asignacion): 
                                ?>
                                    <tr>
                                        <td class="text-center fw-bold"><?= $contador++ ?></td>
                                        <td>
                                            <strong><?= htmlspecialchars($asignacion['apellido_alumno'] . ', ' . $asignacion['nombre_alumno']) ?></strong>
                                        </td>
                                        <td>
                                            <span class="badge bg-primary">
                                                <?= htmlspecialchars($asignacion['codigo_curso']) ?>
                                            </span>
                                        </td>
                                        <td><?= htmlspecialchars($asignacion['nombre_curso']) ?></td>
                                        <td class="text-center">
                                            <a href="?action=borrarAsignacion&id_alumno=<?= $asignacion['id_alumno'] ?>&id_curso=<?= $asignacion['id_curso'] ?>" 
                                               class="btn btn-danger btn-action" 
                                               onclick="return confirm('¿Está seguro de eliminar esta asignación?\n\nAlumno: <?= htmlspecialchars($asignacion['nombre_alumno'] . ' ' . $asignacion['apellido_alumno']) ?>\nCurso: <?= htmlspecialchars($asignacion['nombre_curso']) ?>')"
                                               title="Eliminar asignación">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="card-footer bg-light">
                        <div class="alert alert-success mb-0">
                            <i class="fas fa-check-circle"></i> 
                            Total de asignaciones activas: <strong><?= count($asignaciones) ?></strong>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="card-footer bg-white">
                <div class="d-flex gap-2">
                    <a href="?action=listar" class="btn btn-outline-primary">
                        <i class="fas fa-users"></i> Ver Alumnos
                    </a>
                    <a href="?action=listarCursos" class="btn btn-outline-success">
                        <i class="fas fa-book"></i> Ver Cursos
                    </a>
                    <a href="index.php" class="btn btn-outline-secondary">
                        <i class="fas fa-home"></i> Volver al Inicio
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>