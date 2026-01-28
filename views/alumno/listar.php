<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Alumnos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container mt-5">
        <div class="card shadow">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <div>
                    <h3><i class="fas fa-database"></i> Lista de Alumnos</h3>
                    <small>Base de datos: dam | Tabla: alumno | Total: <?= count($alumnos) ?></small>
                </div>
                <a href="?action=crear" class="btn btn-success">
                    <i class="fas fa-plus"></i> Nuevo Alumno
                </a>
            </div>
            <div class="card-body">
                
                <?php if(!empty($mensaje)): ?>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i> <?= $mensaje ?>
                    </div>
                <?php endif; ?>
                
                <?php if(!empty($alumnos)): ?>
                    
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th><i class="fas fa-hashtag"></i> ID</th>
                                    <th><i class="fas fa-user"></i> Nombre</th>
                                    <th><i class="fas fa-user"></i> Apellido</th>
                                    <th class="text-center"><i class="fas fa-cogs"></i> Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($alumnos as $alumno): ?>
                                    <tr>
                                        <td><strong><?= $alumno['id'] ?></strong></td>
                                        <td><?= htmlspecialchars($alumno['nombre']) ?></td>
                                        <td><?= htmlspecialchars($alumno['apellido']) ?></td>
                                        <td class="text-center">
                                            <a href="?action=editar&id=<?= $alumno['id'] ?>" 
                                               class="btn btn-sm btn-info" 
                                               title="Editar">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form method="POST" action="?action=borrar" style="display:inline;">
                                                <input type="hidden" name="id" value="<?= $alumno['id'] ?>">
                                                <button type="submit" 
                                                        class="btn btn-sm btn-danger" 
                                                        title="Eliminar"
                                                        onclick="return confirm('¿Eliminar a <?= htmlspecialchars($alumno['nombre']) ?>?')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="alert alert-success mt-3">
                        <i class="fas fa-check-circle"></i>
                        Total de alumnos: <strong><?= count($alumnos) ?></strong>
                    </div>
                    
                <?php else: ?>
                    
                    <div class="text-center py-5">
                        <i class="fas fa-inbox fa-4x text-muted mb-3"></i>
                        <h4 class="text-muted">No hay alumnos registrados</h4>
                        <p class="text-muted">Crea el primer alumno</p>
                        <a href="?action=crear" class="btn btn-success btn-lg mt-3">
                            <i class="fas fa-plus"></i> Crear Primer Alumno
                        </a>
                    </div>
                    
                <?php endif; ?>
                
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>