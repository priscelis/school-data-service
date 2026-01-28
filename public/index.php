<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Gestión Escolar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .card-hover {
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .card-hover:hover {
            transform: translateY(-10px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        }
        .hero-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 60px 0;
            margin-bottom: 50px;
        }
    </style>
</head>
<body>
    <div class="hero-section">
        <div class="container text-center">
            <h1 class="display-3 fw-bold">
                <i class="fas fa-graduation-cap"></i> Sistema de Gestión Escolar
            </h1>
            <p class="lead">Administra alumnos, cursos y asignaciones de forma eficiente</p>
        </div>
    </div>

    <div class="container mb-5">
        <div class="row g-4">
            
            <!-- Card Alumnos -->
            <div class="col-md-4">
                <div class="card card-hover shadow h-100 border-primary">
                    <div class="card-body text-center">
                        <div class="mb-3">
                            <i class="fas fa-users fa-4x text-primary"></i>
                        </div>
                        <h3 class="card-title">Gestión de Alumnos</h3>
                        <p class="card-text text-muted">
                            Administra la información de los estudiantes
                        </p>
                        <div class="d-grid gap-2">
                            <a href="?action=listar" class="btn btn-primary">
                                <i class="fas fa-list"></i> Ver Alumnos
                            </a>
                            <a href="?action=crear" class="btn btn-outline-primary">
                                <i class="fas fa-user-plus"></i> Nuevo Alumno
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card Cursos -->
            <div class="col-md-4">
                <div class="card card-hover shadow h-100 border-warning">
                    <div class="card-body text-center">
                        <div class="mb-3">
                            <i class="fas fa-book fa-4x text-warning"></i>
                        </div>
                        <h3 class="card-title">Gestión de Cursos</h3>
                        <p class="card-text text-muted">
                            Administra los cursos disponibles
                        </p>
                        <div class="d-grid gap-2">
                            <a href="?action=listarCursos" class="btn btn-warning text-dark">
                                <i class="fas fa-list"></i> Ver Cursos
                            </a>
                            <a href="?action=crearCurso" class="btn btn-outline-warning">
                                <i class="fas fa-plus"></i> Nuevo Curso
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card Asignaciones -->
            <div class="col-md-4">
                <div class="card card-hover shadow h-100 border-success">
                    <div class="card-body text-center">
                        <div class="mb-3">
                            <i class="fas fa-link fa-4x text-success"></i>
                        </div>
                        <h3 class="card-title">Asignaciones</h3>
                        <p class="card-text text-muted">
                            Asigna alumnos a cursos
                        </p>
                        <div class="d-grid gap-2">
                            <a href="?action=listarAsignaciones" class="btn btn-success">
                                <i class="fas fa-list"></i> Ver Asignaciones
                            </a>
                            <a href="?action=crearAsignacion" class="btn btn-outline-success">
                                <i class="fas fa-user-plus"></i> Asignar Alumno
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <footer class="bg-light text-center py-4 mt-5">
        <div class="container">
            <p class="text-muted mb-0">
                <i class="fas fa-graduation-cap"></i> Sistema de Gestión Escolar © 2026
            </p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>