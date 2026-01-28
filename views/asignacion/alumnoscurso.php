<!DOCTYPE html>
<html >
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alumnos del Curso</title>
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
            <div class="card-header bg-primary text-white">
                <h3>
                    <i class="fas fa-book"></i> 
                    Alumnos del Curso: 
                    <?php if($curso): ?>
                        <strong><?= htmlspecialchars($curso['nombre_curso']) ?></strong>
                        <span class="badge bg-light text-dark"><?= htmlspecialchars($curso['codigo_curso']) ?></span>
                    <?php endif; ?>
                </h3>
            </div>
            <div class="card-body">
                
                <?php if (!$curso): ?>
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle"></i> No se encontró el curso
                    </div>
                <?php elseif (empty($alumnos)): ?>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i> No hay alumnos asignados a este curso todavía.
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-primary">
                                <tr>
                                    <th>ID</th>
                                    <th>Nombre Completo</th>
                                    <th>Edad</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($alumnos as $alumno): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($alumno['id_alumno']) ?></td>
                                        <td>
                                            <strong><?= htmlspecialchars($alumno['apellido'] . ', ' . $alumno['nombre']) ?></strong>
                                        </td>
                                        <td><?= htmlspecialchars($alumno['edad']) ?> años</td>
                                        <td>
                                            <a href="?action=borrarAsignacion&id_alumno=<?= $alumno['id_alumno'] ?>&id_curso=<?= $curso['id_curso'] ?>" 
                                               class="btn btn-sm btn-danger"
                                               onclick="return confirm('¿Desasignar este alumno del curso?')">
                                                <i class="fas fa-user-times"></i> Desasignar
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>

                <div class="mt-3">
                    <a href="?action=listarCursos" class="btn btn-primary">
                        <i class="fas fa-book"></i> Ver Cursos
                    </a>
                    <a href="?action=listarAsignaciones" class="btn btn-secondary">
                        <i class="fas fa-list"></i> Ver Asignaciones
                    </a>
                    <a href="index.php" class="btn btn-outline-secondary">
                        <i class="fas fa-home"></i> Inicio
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>