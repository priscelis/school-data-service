<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Gestión Educativa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        #sidebar-wrapper {
            min-height: 100vh;
            margin-left: -15rem;
            transition: margin 0.25s ease-out;
        }
        #sidebar-wrapper .sidebar-heading {
            padding: 0.875rem 1.25rem;
            font-size: 1.2rem;
        }
        #page-content-wrapper {
            min-width: 100vw;
        }
        body.sb-sidenav-toggled #sidebar-wrapper {
            margin-left: 0;
        }
        @media (min-width: 768px) {
            #sidebar-wrapper {
                margin-left: 0;
            }
            #page-content-wrapper {
                min-width: 0;
                width: 100%;
            }
            body.sb-sidenav-toggled #sidebar-wrapper {
                margin-left: -15rem;
            }
        }
    </style>
</head>
<body>
    <div class="d-flex" id="wrapper">
        <!-- Sidebar -->
        <div class="bg-dark text-white" id="sidebar-wrapper">
            <div class="sidebar-heading bg-primary text-center py-4">
                <h4><i class="fas fa-graduation-cap"></i> Sistema Educativo</h4>
            </div>
            <div class="list-group list-group-flush">
                <a href="#alumnos" class="list-group-item list-group-item-action bg-dark text-white">
                    <i class="fas fa-user-graduate me-2"></i> Alumnos
                </a>
                <a href="#cursos" class="list-group-item list-group-item-action bg-dark text-white">
                    <i class="fas fa-book me-2"></i> Cursos
                </a>
            </div>
        </div>

        <!-- Page Content -->
        <div id="page-content-wrapper">
            <!-- Navbar -->
            <nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom">
                <div class="container-fluid">
                    <button class="btn btn-primary" id="sidebarToggle">
                        <i class="fas fa-bars"></i>
                    </button>
                    <span class="navbar-brand ms-3">Panel de Administración</span>
                </div>
            </nav>

            <!-- Contenido Principal -->
            <div class="container-fluid p-4">
                
                <!-- Sección Alumnos -->
                <div id="alumnos" class="mb-5">
                    <h2 class="mb-4"><i class="fas fa-user-graduate"></i> Gestión de Alumnos</h2>
                    <div class="row g-4">
                        
                        <!-- Ver Alumnos -->
                        <div class="col-md-6 col-lg-3">
                            <div class="card shadow-sm h-100">
                                <div class="card-body text-center">
                                    <i class="fas fa-list fa-3x text-primary mb-3"></i>
                                    <h5 class="card-title">Ver Alumnos</h5>
                                    <p class="card-text text-muted">Consulta la lista completa</p>
                                    <a href="index.php?action=listar" class="btn btn-primary">
                                        <i class="fas fa-eye"></i> Ver Lista
                                    </a>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Crear Alumno -->
                        <div class="col-md-6 col-lg-3">
                            <div class="card shadow-sm h-100">
                                <div class="card-body text-center">
                                    <i class="fas fa-user-plus fa-3x text-success mb-3"></i>
                                    <h5 class="card-title">Nuevo Alumno</h5>
                                    <p class="card-text text-muted">Registra un nuevo alumno</p>
                                    <a href="index.php?action=crear" class="btn btn-success">
                                        <i class="fas fa-plus"></i> Crear
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Editar Alumno -->
                        <div class="col-md-6 col-lg-3">
                            <div class="card shadow-sm h-100">
                                <div class="card-body text-center">
                                    <i class="fas fa-edit fa-3x text-info mb-3"></i>
                                    <h5 class="card-title">Editar Alumno</h5>
                                    <p class="card-text text-muted">Modificar datos</p>
                                    <a href="?action=editar" class="btn btn-info">
                                        <i class="fas fa-pen"></i> Editar
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Eliminar Alumno -->
                        <div class="col-md-6 col-lg-3">
                            <div class="card shadow-sm h-100">
                                <div class="card-body text-center">
                                    <i class="fas fa-trash-alt fa-3x text-danger mb-3"></i>
                                    <h5 class="card-title">Eliminar Alumno</h5>
                                    <p class="card-text text-muted">Borrar un alumno</p>
                                    <a href="?action=listar" class="btn btn-danger">
                                        <i class="fas fa-trash"></i> Ver para Eliminar
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sección Cursos -->
                <div id="cursos" class="mb-5">
                    <h2 class="mb-4"><i class="fas fa-book"></i> Gestión de Cursos</h2>
                    <div class="row g-4">
                        
                        <!-- Ver Cursos -->
                        <div class="col-md-6 col-lg-3">
                            <div class="card shadow-sm h-100">
                                <div class="card-body text-center">
                                    <i class="fas fa-list fa-3x text-primary mb-3"></i>
                                    <h5 class="card-title">Ver Cursos</h5>
                                    <p class="card-text text-muted">Consulta todos los cursos</p>
                                    <a href="?action=listarCursos" class="btn btn-primary">
                                        <i class="fas fa-eye"></i> Ver Lista
                                    </a>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Crear Curso -->
                        <div class="col-md-6 col-lg-3">
                            <div class="card shadow-sm h-100">
                                <div class="card-body text-center">
                                    <i class="fas fa-plus-circle fa-3x text-success mb-3"></i>
                                    <h5 class="card-title">Nuevo Curso</h5>
                                    <p class="card-text text-muted">Crear un nuevo curso</p>
                                    <a href="?action=crearCurso" class="btn btn-success">
                                        <i class="fas fa-plus"></i> Crear
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Asignar Alumno -->
                        <div class="col-md-6 col-lg-3">
                            <div class="card shadow-sm h-100">
                                <div class="card-body text-center">
                                    <i class="fas fa-user-check fa-3x text-warning mb-3"></i>
                                    <h5 class="card-title">Asignar Alumno</h5>
                                    <p class="card-text text-muted">Asignar alumno a curso</p>
                                    <a href="?action=asignar" class="btn btn-warning">
                                        <i class="fas fa-link"></i> Asignar
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Eliminar Curso -->
                        <div class="col-md-6 col-lg-3">
                            <div class="card shadow-sm h-100">
                                <div class="card-body text-center">
                                    <i class="fas fa-trash-alt fa-3x text-danger mb-3"></i>
                                    <h5 class="card-title">Eliminar Curso</h5>
                                    <p class="card-text text-muted">Borrar un curso</p>
                                    <a href="?action=listarCursos" class="btn btn-danger">
                                        <i class="fas fa-trash"></i> Ver para Eliminar
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('sidebarToggle').addEventListener('click', function() {
            document.body.classList.toggle('sb-sidenav-toggled');
        });
    </script>
</body>
</html>