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