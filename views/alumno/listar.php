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
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container-fluid">
        <!-- Logo/Marca -->
        <a class="navbar-brand fw-bold" href="index.php">
            <i class="fas fa-graduation-cap me-2"></i>
            Sistema Educativo
        </a>
        
        <!-- Botón hamburguesa para móvil -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <!-- Contenido del navbar -->
        <div class="collapse navbar-collapse" id="navbarContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                
                <!-- Home -->
                <li class="nav-item">
                    <a class="nav-link" href="index.php">
                        <i class="fas fa-home"></i> Inicio
                    </a>
                </li>
                
                <!-- Dropdown Alumnos -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-user-graduate"></i> Alumnos
                    </a>
                    <ul class="dropdown-menu">
                        <li>
                            <a class="dropdown-item" href="?action=listar">
                                <i class="fas fa-list text-primary"></i> Ver Todos
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="?action=crear">
                                <i class="fas fa-plus text-success"></i> Nuevo Alumno
                            </a>
                        </li>
                    </ul>
                </li>
                
                <!-- Dropdown Cursos -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-book"></i> Cursos
                    </a>
                    <ul class="dropdown-menu">
                        <li>
                            <a class="dropdown-item" href="?action=listarCursos">
                                <i class="fas fa-list text-primary"></i> Ver Todos
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="?action=crearCurso">
                                <i class="fas fa-plus text-success"></i> Nuevo Curso
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item" href="?action=asignar">
                                <i class="fas fa-link text-warning"></i> Asignar Alumno a Curso
                            </a>
                        </li>
                    </ul>
                </li>
                
            </ul>
            
            <!-- Botones de la derecha -->
            <div class="d-flex">
                <span class="navbar-text me-3">
                    <i class="fas fa-database"></i> Base de datos: <strong>dam</strong>
                </span>
                <a href="?action=listar" class="btn btn-outline-light btn-sm">
                    <i class="fas fa-users"></i> Alumnos
                </a>
            </div>
        </div>
    </div>
</nav>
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
                    <div class="card-footer bg-white">
                <div class="d-flex gap-2">
                    <a href="?action=listar" class="btn btn-outline-primary">
                        <i class="fas fa-users"></i> Ver Alumnos
                    </a>
                    <a href="?action=listarCursos" class="btn btn-outline-succe>
                        <i class="fas fa-book"></i> Ver Cursos
                    </a>
                    <a href="index.php" class="btn btn-outline-secondary">
                        <i class="fas fa-home"></i> Volver al Inicio
                    </a>
                </div>
            </div>
        </div>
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