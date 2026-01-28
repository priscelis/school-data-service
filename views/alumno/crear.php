<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Alumno</title>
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
                        <h3><i class="fas fa-user-plus"></i> Crear Alumno</h3>
                    </div>
                    <div class="card-body">
                        
                        <!-- Mostrar mensaje si existe -->
                        <?php if(isset($mensaje) && $mensaje): ?>
                            <div class="alert alert-<?= $tipo ?> alert-dismissible fade show">
                                <?= $mensaje ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>
                        
                        <!-- FORMULARIO -->
                        <form method="POST" action="?action=crear">
                            
                            <div class="mb-3">
                                <label for="nombre" class="form-label">
                                    <i class="fas fa-user"></i> Nombre *
                                </label>
                                <input type="text" 
                                       class="form-control" 
                                       id="nombre" 
                                       name="nombre" 
                                       placeholder="Ej: Juan"
                                       required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="apellido" class="form-label">
                                    <i class="fas fa-user"></i> Apellido *
                                </label>
                                <input type="text" 
                                       class="form-control" 
                                       id="apellido" 
                                       name="apellido" 
                                       placeholder="Ej: Pérez"
                                       required>
                            </div>
                            
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-success btn-lg">
                                    <i class="fas fa-save"></i> Guardar Alumno
                                </button>
                                <a href="?action=listar" class="btn btn-primary">
                                    <i class="fas fa-list"></i> Ver Lista de Alumnos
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